'use strict';

const crypto = require('crypto');
const { validateLicense, storeLicense, deriveAesKey } = require('../../src/main/licenseManager');
const db = require('../../src/main/db');

// ── Minimal mock for db.loadLicense / db.updateLastSeen ──────────────────────
jest.mock('../../src/main/db', () => ({
    loadLicense: jest.fn(),
    updateLastSeen: jest.fn(),
    saveLicense: jest.fn(),
    logSync: jest.fn(),
    getDb: jest.fn(),
}));

const forge = require('node-forge');

// Generate a real RSA-2048 key pair for tests (smaller than 4096 for speed)
let privateKeyPem, publicKeyPem;

beforeAll(() => {
    const keypair = forge.pki.rsa.generateKeyPair({ bits: 2048 });
    privateKeyPem = forge.pki.privateKeyToPem(keypair.privateKey);
    publicKeyPem = forge.pki.publicKeyToPem(keypair.publicKey);
});

// Helper: build a real encrypted+signed bundle
function buildBundle(payload, fingerprint, licenseKey, privKeyPem) {
    const appKey = 'test-app-key-32-bytes-padding!!';
    const aesKey = deriveAesKey(appKey, fingerprint, licenseKey);

    const plaintext = JSON.stringify({ ...payload, fingerprint, nonce: 'abc', issued_at: new Date().toISOString() });
    const iv = crypto.randomBytes(12);
    const cipher = crypto.createCipheriv('aes-256-gcm', aesKey, iv);
    const ciphertext = Buffer.concat([cipher.update(plaintext, 'utf8'), cipher.final()]);
    const tag = cipher.getAuthTag();

    // RSA sign with forge
    const privKey = forge.pki.privateKeyFromPem(privKeyPem);
    const md = forge.md.sha256.create();
    md.update(forge.util.createBuffer(ciphertext).getBytes(), 'raw');
    const sigBytes = privKey.sign(md);

    const bundleObj = {
        iv: Buffer.from(iv).toString('base64'),
        cipher: ciphertext.toString('base64'),
        tag: tag.toString('base64'),
        signature: Buffer.from(sigBytes, 'binary').toString('base64'),
        version: 'TM-1.0',
    };

    return Buffer.from(JSON.stringify(bundleObj)).toString('base64');
}

// ─────────────────────────────────────────────────────────────────────────────

const FINGERPRINT = crypto.createHash('sha256').update('cpu|mac|host').digest('hex');
const LICENSE_KEY = 'k'.repeat(64);
const APP_KEY = 'test-app-key-32-bytes-padding!!';

function makeBundle(overrides = {}) {
    const payload = {
        license_key: LICENSE_KEY,
        company_id: 1,
        company_name: 'Test Corp',
        plan: 'pro',
        plan_name: 'Pro',
        features: [],
        expires_at: new Date(Date.now() + 86400000 * 30).toISOString(),
        offline_days: 15,
        ...overrides,
    };
    return buildBundle(payload, FINGERPRINT, LICENSE_KEY, privateKeyPem);
}

function makeCached(bundle, overrides = {}) {
    return {
        license_key: LICENSE_KEY,
        bundle,
        fingerprint: FINGERPRINT,
        last_sync_at: new Date().toISOString(),
        last_seen_ts: Math.floor(Date.now() / 1000) - 60,
        expires_at: new Date(Date.now() + 86400000 * 30).toISOString(),
        offline_days: 15,
        ...overrides,
    };
}

// ─────────────────────────────────────────────────────────────────────────────

describe('LicenseManager — validateLicense', () => {
    afterEach(() => jest.clearAllMocks());

    test('returns valid for a correctly signed bundle', async () => {
        const bundle = makeBundle();
        db.loadLicense.mockReturnValue(makeCached(bundle));

        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(true);
        expect(result.offlineMode).toBe(false);
    });

    test('returns no_license when DB has no record', async () => {
        db.loadLicense.mockReturnValue(null);
        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(false);
        expect(result.reason).toBe('no_license');
    });

    test('detects tampered ciphertext (signature mismatch)', async () => {
        const bundle = makeBundle();
        // Flip a byte in the cipher
        const obj = JSON.parse(Buffer.from(bundle, 'base64').toString());
        const cBuf = Buffer.from(obj.cipher, 'base64');
        cBuf[0] ^= 0xFF;
        obj.cipher = cBuf.toString('base64');
        const tampered = Buffer.from(JSON.stringify(obj)).toString('base64');

        db.loadLicense.mockReturnValue(makeCached(tampered));
        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(false);
        expect(result.reason).toBe('tampered');
    });

    test('detects expired license', async () => {
        const bundle = makeBundle({ expires_at: new Date(Date.now() - 86400000).toISOString() });
        db.loadLicense.mockReturnValue(makeCached(bundle));
        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(false);
        expect(result.reason).toBe('expired');
    });

    test('detects time rollback', async () => {
        const bundle = makeBundle();
        const futureTs = Math.floor(Date.now() / 1000) + 86400; // 1 day in the future
        db.loadLicense.mockReturnValue(makeCached(bundle, { last_seen_ts: futureTs }));
        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(false);
        expect(result.reason).toBe('time_rollback');
    });

    test('detects offline grace exceeded', async () => {
        const bundle = makeBundle({ offline_days: 5 });
        const oldSync = new Date(Date.now() - 86400000 * 10).toISOString(); // 10 days ago
        db.loadLicense.mockReturnValue(makeCached(bundle, { last_sync_at: oldSync }));
        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(false);
        expect(result.reason).toBe('offline_grace_exceeded');
    });

    test('offline mode with grace remaining', async () => {
        const bundle = makeBundle({ offline_days: 15 });
        const recentSync = new Date(Date.now() - 86400000 * 3).toISOString(); // 3 days ago
        db.loadLicense.mockReturnValue(makeCached(bundle, { last_sync_at: recentSync }));
        const result = await validateLicense(FINGERPRINT, publicKeyPem, APP_KEY);
        expect(result.valid).toBe(true);
        expect(result.offlineMode).toBe(true);
        expect(result.offlineDaysLeft).toBe(12);
    });
});
