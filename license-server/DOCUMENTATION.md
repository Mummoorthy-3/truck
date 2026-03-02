# MoMo Truck | Advanced System Documentation

Welcome to the comprehensive documentation for the **MoMo Truck** License Management and Fleet Operations system. This document is designed for developers and system administrators to understand the inner workings of the platform.

---

## 1. System Architecture

MoMo Truck operates on a **Secure Handshake Architecture** between the Laravel License Server and distributed clients (Electron/Mobile).

### Communication Flow
- **Request Initiation**: Clients send an RSA-signed request containing hardware fingerprint data.
- **Verification**: The server validates the fingerprint against the active subscription in MySQL.
- **Issuance**: If valid, the server signs a "License Bundle" (JWT-like payload) using its **RSA-4096 Private Key**.
- **Local Enforcement**: The client decrypts the bundle using the **Public Key** and stores it locally for offline grace periods.

---

## 2. Database Schema Reference

The system uses a relational MySQL database (`track_management`) with the following core modules:

### A. Licensing & Subscriptions
- **`companies`**: Stores organization data. Each user and device belongs to a company.
- **`subscription_plans`**: Defines tiers (Free, Basic, Pro, Enterprise) with logic for device limits and offline days.
- **`subscriptions`**: Maps companies to plans with expiry dates.
- **`devices`**: Tracks unique hardware identifiers (fingerprints) registered under a company.
- **`licenses`**: The core log of issued cryptographic tokens and their validity status.

### B. Fleet Management (Operations)
- **`vehicles`**: Managed by companies. Tracks registration numbers, RC expiry, and insurance details.
- **`drivers`**: Stores driver profiles, license numbers, and contact info.
- **`trips`**: Logs vehicle movement, income, and associated expenses.
- **`invoices` & `lorry_receipts`**: Financial documents generated for trips.
- **`expenses` & `loans`**: Financial tracking for vehicle maintenance and operational costs.

---

## 3. API Reference

All API requests should include the `Accept: application/json` header.

### Public Endpoints
- **`GET /api/v1/license/public-key`**: Retrieves the server's RSA Public Key for client-side verification.
- **`POST /api/v1/license/verify`**: 
    - **Payload**: `{ "api_token": "...", "fingerprint": "..." }`
    - **Response**: Signed license bundle or error.

### Management Endpoints (Admin)
- **`GET /api/v1/admin/stats`**: High-level dashboard stats (requires Admin Token).
- **`POST /api/v1/admin/licenses/revoke`**: Revokes a specific device license (requires Admin Token).

### User Reports
- **`GET /reports/invoices/download`**: Allows users to download a CSV export of all their invoices for local bookkeeping.

---

## 4. Plan-Based Storage Limits
MoMo Truck provides secure document storage with limits tied to the subscription level:
| Plan | Storage Limit |
| :--- | :--- |
| **Free** | 10 MB |
| **Basic** | 25 MB |
| **Pro** | 50 MB |
| **Enterprise** | 100 MB |

Storage usage is tracked in the **`settings`** table per company, and enforced during document uploads.

---

## 5. Security & Authentication

### Multi-Factor Authentication (MFA)
The administrative panel (`/admin`) is protected by a secondary OTP layer:
1.  **Password**: Standard Bcrypt hash validation.
2.  **OTP**: A dynamic 6-digit code generated upon login.
3.  **Audit**: All OTP attempts are logged for security auditing.

### RSA Key Management
Keys are stored in `storage/app/keys/`:
- `license_private.pem`: **CRITICAL**. Should never be exposed.
- `license_public.pem`: Shared with all approved client applications.

---

## 5. Development & Testing Tools

### Mock Payment Gateway
To facilitate local development without real merchant accounts:
- **How to use**: Choose any paid plan -> On the redirection screen, look for the **"Simulate Success"** banner.
- **Mechanism**: The system injects a `mock_success` flag into the callback, bypasses the signature check (only in `APP_DEBUG=true`), and activates the subscription.

### Troubleshooting Cheatsheet
| Issue | Solution |
| :--- | :--- |
| **Page Expired** | CSRF Tokens mismatch. Run `php artisan config:clear` and use `localhost:8000`. |
| **RSA Signature Fail** | Mismatch between server keys and client binary. Re-sync `license_public.pem`. |
| **MySQL Driver Error** | Ensure `extension=pdo_mysql` is uncommented in `php.ini`. |

---

## 6. Project Credentials Recap
- **URL**: `http://localhost:8000`
- **Admin**: `admin@momotruck.com` / `admin123`
- **Standard User**: `user@momotruck.com` / `user123`
- **OTP Log**: `d:\game\anti\anti\license-server\storage\logs\laravel.log`
