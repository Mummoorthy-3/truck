'use strict';

const Database = require('better-sqlite3');
const crypto = require('crypto');
const path = require('path');
const { app } = require('electron');

let _db = null;

/**
 * Derive a 32-byte key for encrypting column values.
 * key = SHA-256(fingerprint + APP_SALT)
 */
function deriveDbKey(fingerprint) {
    const salt = 'track-management-db-v1';
    return crypto.createHash('sha256').update(fingerprint + salt).digest();
}

/**
 * Simple column-level AES-256-GCM encryption for sensitive fields.
 */
function encryptField(value, key) {
    const iv = crypto.randomBytes(12);
    const cipher = crypto.createCipheriv('aes-256-gcm', key, iv);
    const encrypted = Buffer.concat([cipher.update(String(value), 'utf8'), cipher.final()]);
    const tag = cipher.getAuthTag();
    return Buffer.concat([iv, tag, encrypted]).toString('base64');
}

function decryptField(blob, key) {
    if (!blob) return null;
    const buf = Buffer.from(blob, 'base64');
    const iv = buf.slice(0, 12);
    const tag = buf.slice(12, 28);
    const data = buf.slice(28);
    const decipher = crypto.createDecipheriv('aes-256-gcm', key, iv);
    decipher.setAuthTag(tag);
    return Buffer.concat([decipher.update(data), decipher.final()]).toString('utf8');
}

function getDbPath() {
    return path.join(app.getPath('userData'), 'track_management.db');
}

function getDb(fingerprint) {
    if (_db) return _db;

    const dbPath = getDbPath();
    _db = new Database(dbPath);

    // Enable WAL for better concurrency
    _db.pragma('journal_mode = WAL');

    // Create tables
    _db.exec(`
    CREATE TABLE IF NOT EXISTS license_cache (
      id             INTEGER PRIMARY KEY,
      license_key    TEXT NOT NULL,
      bundle         TEXT NOT NULL,        -- AES-256-GCM encrypted license bundle
      fingerprint    TEXT NOT NULL,
      last_sync_at   TEXT,
      last_seen_ts   INTEGER NOT NULL DEFAULT 0,
      expires_at     TEXT NOT NULL,
      offline_days   INTEGER NOT NULL DEFAULT 7,
      updated_at     TEXT DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS sync_log (
      id         INTEGER PRIMARY KEY AUTOINCREMENT,
      synced_at  TEXT NOT NULL,
      result     TEXT NOT NULL,
      message    TEXT,
      ip         TEXT
    );

    CREATE TABLE IF NOT EXISTS app_state (
      key   TEXT PRIMARY KEY,
      value TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS local_invoices (
      id               INTEGER PRIMARY KEY AUTOINCREMENT,
      invoice_number   TEXT NOT NULL,
      customer_name    TEXT NOT NULL,
      freight_amount   REAL NOT NULL,
      gst_amount       REAL NOT NULL,
      invoice_date     TEXT NOT NULL,
      synced           INTEGER NOT NULL DEFAULT 0,
      created_at       TEXT DEFAULT CURRENT_TIMESTAMP
    );
  `);

    const encKey = deriveDbKey(fingerprint);
    _db._encKey = encKey;

    return _db;
}

function setState(key, value, fingerprint) {
    const db = getDb(fingerprint);
    const encrypted = encryptField(JSON.stringify(value), db._encKey);
    db.prepare(`INSERT OR REPLACE INTO app_state (key, value) VALUES (?, ?)`).run(key, encrypted);
}

function getState(key, fingerprint) {
    const db = getDb(fingerprint);
    const row = db.prepare(`SELECT value FROM app_state WHERE key = ?`).get(key);
    if (!row) return null;
    try {
        return JSON.parse(decryptField(row.value, db._encKey));
    } catch {
        return null;
    }
}

function saveLicense({ licenseKey, bundle, fingerprint, lastSyncAt, expiresAt, offlineDays }) {
    const db = getDb(fingerprint);
    const encBundle = encryptField(bundle, db._encKey);
    const now = Math.floor(Date.now() / 1000);

    db.prepare(`
    INSERT OR REPLACE INTO license_cache
      (id, license_key, bundle, fingerprint, last_sync_at, last_seen_ts, expires_at, offline_days, updated_at)
    VALUES
      (1, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
  `).run(licenseKey, encBundle, fingerprint, lastSyncAt, now, expiresAt, offlineDays);
}

function loadLicense(fingerprint) {
    const db = getDb(fingerprint);
    const row = db.prepare(`SELECT * FROM license_cache WHERE id = 1`).get();
    if (!row) return null;
    return {
        ...row,
        bundle: decryptField(row.bundle, db._encKey),
    };
}

function updateLastSeen(fingerprint) {
    const db = getDb(fingerprint);
    const now = Math.floor(Date.now() / 1000);
    db.prepare(`UPDATE license_cache SET last_seen_ts = ? WHERE id = 1`).run(now);
}

function logSync({ syncedAt, result, message, ip }) {
    const db = getDb('');
    db.prepare(`INSERT INTO sync_log (synced_at, result, message, ip) VALUES (?, ?, ?, ?)`)
        .run(syncedAt, result, message ?? null, ip ?? null);
}

function close() {
    if (_db) {
        _db.close();
        _db = null;
    }
}

function setAuth(token, user) {
    const db = getDb('');
    const data = JSON.stringify({ token, user, timestamp: Date.now() });
    db.prepare(`INSERT OR REPLACE INTO app_state (key, value) VALUES (?, ?)`).run('auth_session', data);
}

function getAuth() {
    const db = getDb('');
    const row = db.prepare(`SELECT value FROM app_state WHERE key = ?`).get('auth_session');
    if (!row) return null;
    try {
        return JSON.parse(row.value);
    } catch {
        return null;
    }
}

module.exports = {
    getDb, saveLicense, loadLicense, updateLastSeen,
    setState, getState, logSync, close, setAuth, getAuth
};
