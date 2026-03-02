'use strict';

const { app, BrowserWindow, ipcMain } = require('electron');
const path = require('path');
const { registerIpcHandlers } = require('./ipcHandlers');
const { generateFingerprint } = require('./fingerprint');
const { validateLicense } = require('./licenseManager');
const { startPeriodicSync, stopPeriodicSync } = require('./syncService');
const db = require('./db');
const fs = require('fs');

let mainWindow = null;

function getPublicKey() {
    const keyPath = path.join(
        app.isPackaged ? process.resourcesPath : path.join(__dirname, '../../resources'),
        'public.pem'
    );
    if (!fs.existsSync(keyPath)) return null;
    return fs.readFileSync(keyPath, 'utf8');
}

function getAppKey() {
    return process.env.TM_APP_KEY || 'track-management-default-dev-key-change-in-prod';
}

async function createWindow(page = 'app') {
    if (mainWindow) {
        mainWindow.destroy();
        mainWindow = null;
    }

    const pageMap = {
        activation: 'activation.html',
        login: 'login.html',
        otp: 'otp.html',
        app: 'app.html',
        locked: 'locked.html',
    };

    mainWindow = new BrowserWindow({
        width: 1000,
        height: 680,
        minWidth: 800,
        minHeight: 600,
        title: 'MoMo Truck',
        backgroundColor: '#0f172a',
        webPreferences: {
            preload: path.join(__dirname, '../preload.js'),
            contextIsolation: true,
            nodeIntegration: false,
        },
    });

    await mainWindow.loadFile(
        path.join(__dirname, '../renderer', pageMap[page] ?? 'app.html')
    );

    if (process.argv.includes('--dev')) {
        mainWindow.webContents.openDevTools();
    }
}

async function startup() {
    const { fingerprint, hostname, platform } = await generateFingerprint();

    const publicKeyPem = getPublicKey();
    const appKey = getAppKey();

    if (!publicKeyPem) {
        // First run or missing resources - activation/login required
        await createWindow('login');
        return;
    }

    // In SaaS mode, we check if we have a locally stored sanctum token
    // For this demo, we'll extend db.js to store auth data
    const auth = db.getAuth();
    if (!auth?.token) {
        await createWindow('login');
        return;
    }

    const result = await validateLicense(fingerprint, publicKeyPem, appKey);

    if (!result.valid) {
        console.warn('[Main] License invalid:', result.reason, result.message);
        db.logSync({ syncedAt: new Date().toISOString(), result: result.reason, message: result.message });
        await createWindow('locked');

        // Pass lock reason to the renderer
        mainWindow.webContents.on('did-finish-load', () => {
            mainWindow.webContents.send('lock-reason', result);
        });
        return;
    }

    await createWindow('app');

    // Send license status once renderer loads
    mainWindow.webContents.on('did-finish-load', () => {
        mainWindow.webContents.send('license-status', result);
    });

    // Start periodic background sync
    const cached = db.loadLicense(fingerprint);
    if (cached) {
        startPeriodicSync(cached.license_key, fingerprint, async (syncResult) => {
            if (!syncResult.success && syncResult.status !== 'offline') {
                // Revoked or expired on the server — lock the app
                stopPeriodicSync();
                await createWindow('locked');
                mainWindow.webContents.on('did-finish-load', () => {
                    mainWindow.webContents.send('lock-reason', {
                        valid: false,
                        reason: syncResult.status,
                        message: syncResult.message,
                    });
                });
            } else if (mainWindow) {
                mainWindow.webContents.send('sync-result', syncResult);
            }
        });
    }
}

// ── IPC: Navigate to activation screen after lock ───────────────────────────
ipcMain.handle('navigate:activation', async () => {
    stopPeriodicSync();
    await createWindow('activation');
});

// ── IPC: Post-activation navigation ─────────────────────────────────────────
ipcMain.handle('navigate:app', async () => {
    await startup();
});

app.whenReady().then(async () => {
    registerIpcHandlers();
    await startup();

    app.on('activate', async () => {
        if (BrowserWindow.getAllWindows().length === 0) await startup();
    });
});

app.on('window-all-closed', () => {
    stopPeriodicSync();
    db.close();
    if (process.platform !== 'darwin') app.quit();
});
