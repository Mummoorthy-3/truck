'use strict';

const { ipcMain } = require('electron');
const axios = require('axios');
const path = require('path');
const { generateFingerprint } = require('./fingerprint');
const { validateLicense, storeLicense } = require('./licenseManager');
const { syncWithServer, activateLicense, loginUser, verifyOtpUser } = require('./syncService');
const db = require('./db');
const fs = require('fs');

function getPublicKey() {
    const keyPath = path.join(process.resourcesPath ?? path.join(__dirname, '../../resources'), 'public.pem');
    if (!fs.existsSync(keyPath)) {
        throw new Error('public.pem not found in resources. Please reinstall the application.');
    }
    return fs.readFileSync(keyPath, 'utf8');
}

// App key for HKDF — should match Laravel APP_KEY (set via env or bundled config)
function getAppKey() {
    return process.env.TM_APP_KEY || 'track-management-default-dev-key-change-in-prod';
}

function registerIpcHandlers() {
    // ── auth:login ────────────────────────────────────────────────────────
    ipcMain.handle('auth:login', async (_event, { email, password }) => {
        try {
            await loginUser(email, password);
            return { success: true };
        } catch (err) {
            return { success: false, message: err.response?.data?.error ?? err.message };
        }
    });

    // ── auth:verify-otp ───────────────────────────────────────────────────
    ipcMain.handle('auth:verify-otp', async (_event, { email, otp }) => {
        try {
            const data = await verifyOtpUser(email, otp);
            db.setAuth(data.token, data.user);

            // Once authenticated, try picking up the public key and activating
            const response = await axios.get(`${process.env.TM_API_URL || 'http://localhost:8000/api/v1'}/license/public-key`);
            const publicKey = response.data.public_key;

            const keyPath = path.join(
                process.resourcesPath ?? path.join(__dirname, '../../resources'),
                'public.pem'
            );
            fs.mkdirSync(path.dirname(keyPath), { recursive: true });
            fs.writeFileSync(keyPath, publicKey, 'utf8');

            // Trigger activation automatically
            const { fingerprint, hostname, platform } = await generateFingerprint();
            const activationData = await activateLicense({ fingerprint, hostname, platform });

            storeLicense({
                licenseKey: activationData.licenseKey,
                bundle: activationData.bundle,
                fingerprint,
                expiresAt: activationData.expiresAt,
                offlineDays: activationData.offlineDays,
            });

            return { success: true };
        } catch (err) {
            return { success: false, message: err.response?.data?.error ?? err.message };
        }
    });

    // ── license:status ────────────────────────────────────────────────────────
    ipcMain.handle('license:get-status', async () => {
        try {
            const { fingerprint } = await generateFingerprint();
            const publicKeyPem = getPublicKey();
            const appKey = getAppKey();
            const result = await validateLicense(fingerprint, publicKeyPem, appKey);
            return result;
        } catch (err) {
            return { valid: false, reason: 'error', message: err.message };
        }
    });

    // ── license:activate ──────────────────────────────────────────────────────
    ipcMain.handle('license:activate', async (_event) => {
        try {
            const { fingerprint, hostname, platform } = await generateFingerprint();

            const data = await activateLicense({ fingerprint, hostname, platform });

            // Store public key from server if not already present
            const keyPath = path.join(
                process.resourcesPath ?? path.join(__dirname, '../../resources'),
                'public.pem'
            );
            if (!fs.existsSync(keyPath) && data.publicKey) {
                fs.mkdirSync(path.dirname(keyPath), { recursive: true });
                fs.writeFileSync(keyPath, data.publicKey, 'utf8');
            }

            storeLicense({
                licenseKey: data.licenseKey,
                bundle: data.bundle,
                fingerprint,
                expiresAt: data.expiresAt,
                offlineDays: data.offlineDays,
            });

            return { success: true, message: 'License activated successfully.' };
        } catch (err) {
            const msg = err.response?.data?.error ?? err.message ?? 'Activation failed.';
            return { success: false, message: msg };
        }
    });

    // ── license:refresh ───────────────────────────────────────────────────────
    ipcMain.handle('license:refresh', async () => {
        try {
            const { fingerprint } = await generateFingerprint();
            const cached = db.loadLicense(fingerprint);
            if (!cached) {
                return { success: false, message: 'No license to refresh.' };
            }
            const result = await syncWithServer(cached.license_key, fingerprint);
            return result;
        } catch (err) {
            return { success: false, message: err.message };
        }
    });

    // ── tms:offline-billing ──────────────────────────────────────────────────
    ipcMain.handle('tms:add-invoice', async (_event, invoiceData) => {
        try {
            const { fingerprint } = await generateFingerprint();
            const sqlite = db.getDb(fingerprint);

            sqlite.prepare(`
                INSERT INTO local_invoices 
                (invoice_number, customer_name, freight_amount, gst_amount, invoice_date, synced)
                VALUES (?, ?, ?, ?, ?, 0)
            `).run(
                invoiceData.invoice_number,
                invoiceData.customer_name,
                invoiceData.freight_amount,
                invoiceData.gst_amount,
                invoiceData.invoice_date
            );

            // Notify renderer to try background sync
            const { syncLocalInvoices } = require('./syncService');
            syncLocalInvoices();

            return { success: true, message: 'Invoice saved locally.' };
        } catch (err) {
            return { success: false, message: err.message };
        }
    });

    ipcMain.handle('tms:get-sync-status', async () => {
        const { fingerprint } = await generateFingerprint();
        const sqlite = db.getDb(fingerprint);
        const unsyncedCount = sqlite.prepare(`SELECT COUNT(*) as count FROM local_invoices WHERE synced = 0`).get().count;
        return { unsyncedCount };
    });
}

module.exports = { registerIpcHandlers };
