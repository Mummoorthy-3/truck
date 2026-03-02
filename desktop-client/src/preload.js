'use strict';

const { contextBridge, ipcRenderer } = require('electron');

/**
 * Secure context bridge — exposes a minimal, typed API surface to the renderer.
 * No Node.js APIs leak into the renderer process.
 */
contextBridge.exposeInMainWorld('licenseAPI', {
    // SaaS Auth
    login: (email, password) => ipcRenderer.invoke('auth:login', { email, password }),
    verifyOtp: (email, otp) => ipcRenderer.invoke('auth:verify-otp', { email, otp }),

    // License actions
    // Get current license status
    getStatus: () => ipcRenderer.invoke('license:get-status'),

    // Activate with API token
    activate: (apiToken) => ipcRenderer.invoke('license:activate', { apiToken }),

    // Force online sync
    refresh: () => ipcRenderer.invoke('license:refresh'),

    // Navigation
    goToActivation: () => ipcRenderer.invoke('navigate:activation'),
    goToApp: () => ipcRenderer.invoke('navigate:app'),

    // Listen for server-pushed events
    onLicenseStatus: (cb) => ipcRenderer.on('license-status', (_e, d) => cb(d)),
    onSyncResult: (cb) => ipcRenderer.on('sync-result', (_e, d) => cb(d)),
    onLockReason: (cb) => ipcRenderer.on('lock-reason', (_e, d) => cb(d)),
});
