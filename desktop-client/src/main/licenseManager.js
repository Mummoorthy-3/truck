'use strict';

const crypto = require('crypto');
const forge = require('node-forge');
const db = require('./db');

/**
 * LicenseManager — the core security engine for Track Management desktop client.
 *
 * Security checks performed on every startup:
 *   1. Bundle exists in encrypted local DB
 *   2. RSA digital signature valid (public.pem)
 *   3. AES-256-GCM decryption succeeds (proves bundle integrity + key correctness)
 *   4. Hardware fingerprint matches embedded fingerprint
 *   5. Expiry date check (UTC)
 *   6. Offline grace period enforcement (days since last_sync_at)
 *   7. Time rollback detection (current timestamp >= last_seen_ts)
 */

// AES key derivation — must mirror LicenseService::deriveAesKey() on the server
function deriveAesKey(appKey, fingerprint, licenseKey) {
    // HKDF-SHA-256 (RFC 5869)
    // Remove "base64:" prefix if present and decode, otherwise treat as utf8
    const keyBuffer = appKey.startsWith('base64:') 
        ? Buffer.from(appKey.substring(7), 'base64') 
        : Buffer.from(appKey, 'utf8');
        
    const salt = crypto.createHash('sha256').update(fingerprint + licenseKey).digest();
    const prk = crypto.createHmac('sha256', salt).update(keyBuffer).digest();
    const info = Buffer.from('track-management-v1', 'utf8');
    const okm = crypto.createHmac('sha256', prk).update(Buffer.concat([info, Buffer.from([1])])).digest();
    return okm.slice(0, 32); // 256 bits
}

/**
 * Verify RSA signature using node-forge.
 * publicKeyPem: the PEM-encoded public key bundled in resources/public.pem
 * data: Buffer of ciphertext
 * signature: Buffer of raw RSA signature
 */
function verifyRsaSignature(publicKeyPem, data, signature) {
    try {
        const publicKey = forge.pki.publicKeyFromPem(publicKeyPem);
        const md = forge.md.sha256.create();
        md.update(forge.util.createBuffer(data).getBytes(), 'raw');
        return publicKey.verify(md.digest().bytes(), forge.util.createBuffer(signature).getBytes());
    } catch (err) {
        console.error('[LicenseManager] RSA verify error:', err.message);
        return false;
    }
}

/**
 * Decrypt AES-256-GCM ciphertext.
 */
function decryptAes(aesKey, iv, ciphertext, authTag) {
    const decipher = crypto.createDecipheriv('aes-256-gcm', aesKey, iv);
    decipher.setAuthTag(authTag);
    const plain = Buffer.concat([decipher.update(ciphertext), decipher.final()]);
    return JSON.parse(plain.toString('utf8'));
}

/**
 * Main validation function. Returns:
 * { valid: true, payload, offlineMode, offlineDaysLeft }
 *   OR
 * { valid: false, reason }
 */
async function validateLicense(fingerprint, publicKeyPem, appKey) {
    // 1. Load cached license
    const cached = db.loadLicense(fingerprint);
    if (!cached) {
        return { valid: false, reason: 'no_license', message: 'No license found. Please activate.' };
    }

    // 2. Parse bundle
    let bundleData;
    try {
        bundleData = JSON.parse(Buffer.from(cached.bundle, 'base64').toString('utf8'));
    } catch {
        return { valid: false, reason: 'corrupt_bundle', message: 'License bundle is corrupted.' };
    }

    const iv = Buffer.from(bundleData.iv, 'base64');
    const cipherBuf = Buffer.from(bundleData.cipher, 'base64');
    const tag = Buffer.from(bundleData.tag, 'base64');
    const sigBuf = Buffer.from(bundleData.signature, 'base64');

    // 3. Verify RSA signature
    const sigValid = verifyRsaSignature(publicKeyPem, cipherBuf, sigBuf);
    if (!sigValid) {
        return { valid: false, reason: 'tampered', message: 'License has been tampered with.' };
    }

    // 4. Decrypt payload
    let payload;
    try {
        const aesKey = deriveAesKey(appKey, fingerprint, cached.license_key);
        payload = decryptAes(aesKey, iv, cipherBuf, tag);
    } catch {
        return { valid: false, reason: 'decrypt_failed', message: 'License decryption failed.' };
    }

    // 5. Fingerprint match
    if (!crypto.timingSafeEqual(
        Buffer.from(payload.fingerprint, 'hex'),
        Buffer.from(fingerprint, 'hex')
    )) {
        return { valid: false, reason: 'fingerprint_mismatch', message: 'Device fingerprint mismatch.' };
    }

    // 6. Expiry check
    const expiresAt = new Date(payload.expires_at);
    const now = new Date();
    if (now > expiresAt) {
        return { valid: false, reason: 'expired', message: 'Subscription has expired. Please renew.' };
    }

    // 7. Time rollback detection
    const currentTs = Math.floor(Date.now() / 1000);
    const storedTs = cached.last_seen_ts ?? 0;
    if (currentTs < storedTs - 60) { // 60s tolerance for clock drift
        return { valid: false, reason: 'time_rollback', message: 'System clock manipulation detected.' };
    }

    // 8. Offline grace period
    const offlineDays = payload.offline_days ?? 7;
    let offlineMode = false;
    let offlineDaysLeft = offlineDays;

    if (cached.last_sync_at) {
        const lastSync = new Date(cached.last_sync_at);
        const daysSinceSync = Math.floor((now - lastSync) / (1000 * 60 * 60 * 24));
        offlineDaysLeft = offlineDays - daysSinceSync;

        if (daysSinceSync > offlineDays) {
            return {
                valid: false,
                reason: 'offline_grace_exceeded',
                message: `Offline limit of ${offlineDays} days exceeded. Please connect to the internet.`,
            };
        }

        offlineMode = daysSinceSync > 0;
    }

    // Update last-seen timestamp (anti-rollback ratchet)
    db.updateLastSeen(fingerprint);

    return {
        valid: true,
        payload,
        offlineMode,
        offlineDaysLeft,
        expiresAt,
        plan: payload.plan,
        planName: payload.plan_name,
    };
}

/**
 * Store a freshly received license bundle in the local encrypted DB.
 */
function storeLicense({ licenseKey, bundle, fingerprint, expiresAt, offlineDays }) {
    db.saveLicense({
        licenseKey,
        bundle,
        fingerprint,
        lastSyncAt: new Date().toISOString(),
        expiresAt,
        offlineDays,
    });
}

module.exports = { validateLicense, storeLicense, deriveAesKey };
