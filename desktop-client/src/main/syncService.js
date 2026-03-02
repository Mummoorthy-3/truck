'use strict';

const axios = require('axios');
const { storeLicense } = require('./licenseManager');
const db = require('./db');

const API_URL = process.env.TM_API_URL || 'http://localhost:8000/api/v1';
const API_BASE = `${API_URL}/license`;
const SYNC_INTERVAL_MS = 4 * 60 * 60 * 1000; // 4 hours

let _syncTimer = null;

/**
 * Perform an online validation sync with the server.
 */
async function syncWithServer(licenseKey, fingerprint) {
    try {
        const auth = db.getAuth();
        const response = await axios.post(
            `${API_BASE}/validate`,
            { license_key: licenseKey, fingerprint },
            {
                timeout: 10000,
                headers: auth ? { 'Authorization': `Bearer ${auth.token}` } : {}
            }
        );

        const { status, bundle, expires_at, offline_days } = response.data;

        if (status === 'valid' && bundle) {
            storeLicense({
                licenseKey,
                bundle,
                fingerprint,
                expiresAt: expires_at,
                offlineDays: offline_days,
            });

            db.logSync({ syncedAt: new Date().toISOString(), result: 'success', message: 'Online sync OK' });
            return { success: true, bundle, expires_at, offline_days };
        }

        db.logSync({ syncedAt: new Date().toISOString(), result: status, message: response.data.error });
        return { success: false, status, message: response.data.error };

    } catch (err) {
        if (err.response) {
            const status = err.response.data?.status ?? 'error';
            const message = err.response.data?.error ?? 'Server rejected license.';
            db.logSync({ syncedAt: new Date().toISOString(), result: status, message });
            return { success: false, status, message };
        }
        db.logSync({ syncedAt: new Date().toISOString(), result: 'offline', message: 'Network unreachable.' });
        return { success: false, status: 'offline', message: 'Cannot reach license server.' };
    }
}

/**
 * Activate a new license using the authenticated user context.
 */
async function activateLicense({ fingerprint, hostname, platform }) {
    const auth = db.getAuth();
    const response = await axios.post(
        `${API_BASE}/activate`,
        { fingerprint, hostname, platform },
        {
            timeout: 15000,
            headers: auth ? { 'Authorization': `Bearer ${auth.token}` } : {}
        }
    );

    const { status, license_key, bundle, expires_at, offline_days, public_key } = response.data;

    if (status !== 'activated') {
        throw new Error(response.data.error ?? 'Activation failed.');
    }

    return { licenseKey: license_key, bundle, expiresAt: expires_at, offlineDays: offline_days, publicKey: public_key };
}

/**
 * Login user via API.
 */
async function loginUser(email, password) {
    const response = await axios.post(`${API_URL}/login`, { email, password });
    return response.data;
}

/**
 * Verify OTP via API.
 */
async function verifyOtpUser(email, otp) {
    const { machineIdSync } = require('node-machine-id');
    const deviceName = machineIdSync() || 'Electron-Client';

    const response = await axios.post(`${API_URL}/verify-otp`, {
        email,
        otp,
        device_name: deviceName
    });
    return response.data;
}

/**
 * Sync locally buffered invoices to the cloud.
 */
async function syncLocalInvoices() {
    const auth = db.getAuth();
    if (!auth) return;

    try {
        const fingerprint = ''; // Current session fingerprint logic
        const sqlite = db.getDb(fingerprint);
        const unsynced = sqlite.prepare(`SELECT * FROM local_invoices WHERE synced = 0`).all();

        if (unsynced.length === 0) return;

        const response = await axios.post(
            `${API_URL}/invoices/sync`,
            { invoices: unsynced },
            {
                timeout: 30000,
                headers: { 'Authorization': `Bearer ${auth.token}` }
            }
        );

        if (response.data.status === 'success') {
            const syncedNumbers = response.data.results.synced;
            const stmt = sqlite.prepare(`UPDATE local_invoices SET synced = 1 WHERE invoice_number = ?`);
            for (const num of syncedNumbers) {
                stmt.run(num);
            }
            console.log(`Synced ${syncedNumbers.length} invoices to cloud.`);
        }
    } catch (err) {
        console.error('Failed to sync local invoices:', err.message);
    }
}

function startPeriodicSync(licenseKey, fingerprint, callback) {
    stopPeriodicSync();
    _syncTimer = setInterval(async () => {
        await syncWithServer(licenseKey, fingerprint);
        await syncLocalInvoices();
        if (callback) callback();
    }, SYNC_INTERVAL_MS);

    // Initial run
    syncWithServer(licenseKey, fingerprint).then(() => syncLocalInvoices()).catch(console.error);
}

function stopPeriodicSync() {
    if (_syncTimer) {
        clearInterval(_syncTimer);
        _syncTimer = null;
    }
}

module.exports = {
    syncWithServer,
    activateLicense,
    startPeriodicSync,
    stopPeriodicSync,
    loginUser,
    verifyOtpUser,
    syncLocalInvoices
};
