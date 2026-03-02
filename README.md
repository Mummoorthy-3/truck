# MoMo Truck — Central License System

A **Laravel 12** central license authority + **Electron (Node.js)** desktop client with enterprise-grade subscription enforcement.

## Security Architecture

```
[Server: RSA-4096 private key]          [Client: RSA-4096 public key]
        │ Sign SHA256(ciphertext)                │ Verify signature
        ▼                                         ▼
[AES-256-GCM encrypt payload]  ──────►  [AES-256-GCM decrypt payload]
        │                                         │
  AES key = HKDF(APP_KEY, fingerprint || licenseKey, "track-management-v1")
```

**7 Security Layers:**
1. RSA-4096 digital signature → tamper detection
2. AES-256-GCM encryption → payload confidentiality + auth-tag integrity
3. Hardware fingerprint (CPU + MAC + hostname) → copy protection
4. Subscription expiry enforcement (server-controlled)
5. Offline grace period (plan-defined: 7–30 days)
6. Time rollback detection → prevents clock manipulation
7. Encrypted local SQLite → offline data confidentiality

## Project Structure

```
anti/
├── license-server/          Laravel 12 license authority
│   ├── app/
│   │   ├── Console/Commands/GenerateRsaKeys.php
│   │   ├── Http/Controllers/Api/
│   │   │   ├── LicenseController.php  (activate, validate, revoke)
│   │   │   └── AdminController.php    (companies, plans, subscriptions)
│   │   ├── Http/Middleware/AdminSecretMiddleware.php
│   │   ├── Models/                    (Company, Subscription, License, Device…)
│   │   └── Services/LicenseService.php  ← cryptographic core
│   ├── database/migrations/           6 custom migrations
│   ├── database/seeders/LicenseSeeder.php
│   ├── routes/api.php
│   ├── storage/keys/                  RSA key pair (gitignored)
│   └── tests/Unit/LicenseServiceTest.php
│
└── desktop-client/          Electron desktop app
    ├── src/
    │   ├── main/
    │   │   ├── main.js           Electron entry + license startup check
    │   │   ├── fingerprint.js    Hardware fingerprint generation
    │   │   ├── licenseManager.js 7-layer security validation
    │   │   ├── db.js             Encrypted SQLite (AES-256-GCM columns)
    │   │   ├── syncService.js    Online sync + 4h periodic sync
    │   │   └── ipcHandlers.js    IPC bridge for renderer
    │   ├── preload.js            Secure contextBridge
    │   └── renderer/
    │       ├── activation.html   Device activation screen
    │       ├── app.html          Main app shell (dashboard, license view)
    │       └── locked.html       Lock screen with reason codes
    ├── resources/public.pem      RSA public key (copied from server)
    └── tests/unit/licenseManager.test.js
```

## Setup

### 1. License Server (Laravel 12)

```bash
cd license-server

# Copy and configure environment
cp .env.example .env

# Generate app key
php artisan key:generate

# Generate RSA-4096 key pair
php artisan license:generate-keys

# Run migrations
php artisan migrate

# Seed demo data (plans + demo company)
php artisan db:seed --class=LicenseSeeder

# Start server
php artisan serve
```

### 2. Copy Public Key to Desktop Client

```bash
# From license-server/
mkdir -p ../desktop-client/resources
cp storage/keys/public.pem ../desktop-client/resources/public.pem
```

### 3. Desktop Client (Electron)

```bash
cd desktop-client
npm install

# Configure environment
# Edit .env with correct TM_API_URL and TM_APP_KEY

# Start app
npm start
```

---

## API Reference

**Base URL:** `http://localhost:8000/api/v1`

### License Endpoints

| Method | Path | Description |
|--------|------|-------------|
| `POST` | `/license/activate` | Activate license on device |
| `POST` | `/license/validate` | Online validation / sync |
| `GET` | `/license/subscription` | Check subscription status |
| `GET` | `/license/public-key` | Fetch RSA public key |
| `POST` | `/license/revoke` | Revoke license (admin) |

**Activate Body:**
```json
{
  "api_token": "your-80-char-token",
  "fingerprint": "sha256-hex-64-chars",
  "hostname": "my-pc",
  "platform": "win32"
}
```

### Admin Endpoints (require `X-Admin-Secret` header)

| Method | Path | Description |
|--------|------|-------------|
| `GET` | `/admin/companies` | List companies |
| `POST` | `/admin/companies` | Create company (returns API token) |
| `PATCH` | `/admin/companies/{id}/toggle` | Toggle company active |
| `POST` | `/admin/subscriptions` | Create subscription |
| `PATCH` | `/admin/subscriptions/{id}/cancel` | Cancel + revoke licenses |
| `GET` | `/admin/plans` | List plans |
| `POST` | `/admin/plans` | Create plan |

---

## Subscription Plans

| Plan | Price | Offline Days | Max Devices |
|------|-------|-------------|-------------|
| Basic | $9.99 | 7 days | 1 |
| Pro | $29.99 | 15 days | 3 |
| Enterprise | $99.99 | 30 days | 10 |

---

## Running Tests

```bash
# Laravel (from license-server/)
php artisan test --filter LicenseServiceTest

# Electron (from desktop-client/)
npm test
```

## Security Notes

- **`storage/keys/private.pem`** must never be committed or shared. Add `storage/keys/` to `.gitignore`.
- The `TM_APP_KEY` in the Electron `.env` must be kept consistent with the Laravel `APP_KEY` to ensure AES key derivation matches.
- In production, consider storing `TM_APP_KEY` in the Windows Credential Manager / macOS Keychain via `electron-keytar`.
- The `X-Admin-Secret` header value must be a strong random string in production.
