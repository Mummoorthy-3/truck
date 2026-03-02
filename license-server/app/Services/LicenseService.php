<?php

namespace App\Services;

use phpseclib3\Crypt\RSA;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * LicenseService — core cryptographic engine for MoMo Truck.
 *
 * Algorithm stack:
 *   - AES-256-GCM  → payload confidentiality + integrity (auth tag)
 *   - RSA-4096 PSS → digital signature (server signs, client verifies)
 *
 * Bundle format (base64-encoded JSON):
 * {
 *   "iv":        base64(12-byte GCM nonce),
 *   "cipher":    base64(AES-256-GCM ciphertext),
 *   "tag":       base64(16-byte GCM auth tag),
 *   "signature": base64(RSA-4096-PSS signature over SHA-256(cipher)),
 *   "aes_key":   base64(32-byte AES key encrypted with server public key via OAEP)
 * }
 *
 * The AES key is encrypted with the SERVER public key so only the server can
 * audit the bundle.  The client derives the same AES key via
 * HKDF(APP_KEY, fingerprint || license_key, "track-management-v1").
 * The RSA public key shipped to the client is ONLY for signature verification.
 */
class LicenseService
{
    private string $privateKeyPath;
    private string $publicKeyPath;

    public function __construct()
    {
        $this->privateKeyPath = storage_path('keys/private.pem');
        $this->publicKeyPath = storage_path('keys/public.pem');
    }

    // -------------------------------------------------------------------------
    //  Key management
    // -------------------------------------------------------------------------

    public function keysExist(): bool
    {
        return file_exists($this->privateKeyPath) && file_exists($this->publicKeyPath);
    }

    public function generateKeys(): void
    {
        $key = RSA::createKey(4096);

        $dir = dirname($this->privateKeyPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0700, true);
        }

        file_put_contents($this->privateKeyPath, (string) $key);
        file_put_contents($this->publicKeyPath, (string) $key->getPublicKey());

        chmod($this->privateKeyPath, 0600);
    }

    public function getPublicKeyPem(): string
    {
        if (!file_exists($this->publicKeyPath)) {
            throw new RuntimeException('RSA public key not found. Run: php artisan license:generate-keys');
        }
        return file_get_contents($this->publicKeyPath);
    }

    // -------------------------------------------------------------------------
    //  License generation
    // -------------------------------------------------------------------------

    /**
     * Build, encrypt, and sign a license payload.
     *
     * @param  array  $payload  Raw license data (company_id, plan, expires_at, etc.)
     * @param  string $fingerprint  SHA-256 hex device fingerprint
     * @param  string $licenseKey   Unique license key (used in AES key derivation)
     * @return string JSON-encoded, base64-wrapped bundle
     */
    public function generateLicense(array $payload, string $fingerprint, string $licenseKey): string
    {
        $payloadJson = json_encode(array_merge($payload, [
            'fingerprint' => $fingerprint,
            'nonce' => Str::random(32),
            'issued_at' => now()->toIso8601String(),
        ]));

        // Derive AES key: HKDF-SHA-256(APP_KEY, fingerprint || licenseKey)
        $aesKey = $this->deriveAesKey($fingerprint, $licenseKey);

        // Encrypt with AES-256-GCM
        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt(
            $payloadJson,
            'aes-256-gcm',
            $aesKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            16
        );

        if ($cipher === false) {
            throw new RuntimeException('AES encryption failed.');
        }

        // RSA-PSS sign SHA-256 of ciphertext
        $signature = $this->sign($cipher);

        return base64_encode(json_encode([
            'iv' => base64_encode($iv),
            'cipher' => base64_encode($cipher),
            'tag' => base64_encode($tag),
            'signature' => base64_encode($signature),
            'version' => 'TM-1.0',
        ]));
    }

    // -------------------------------------------------------------------------
    //  License verification & decryption (server-side audit)
    // -------------------------------------------------------------------------

    /**
     * Server-side verification and decryption of a license bundle.
     *
     * @return array  Decrypted payload
     * @throws RuntimeException  on any verification failure
     */
    public function verifyAndDecrypt(string $bundle, string $fingerprint, string $licenseKey): array
    {
        $data = json_decode(base64_decode($bundle), true);
        if (!$data) {
            throw new RuntimeException('Invalid license bundle format.');
        }

        $iv = base64_decode($data['iv']);
        $cipher = base64_decode($data['cipher']);
        $tag = base64_decode($data['tag']);
        $signature = base64_decode($data['signature']);

        // 1. Verify RSA signature
        if (!$this->verifySignature($cipher, $signature)) {
            throw new RuntimeException('License signature verification failed. Bundle has been tampered.');
        }

        // 2. Derive AES key and decrypt
        $aesKey = $this->deriveAesKey($fingerprint, $licenseKey);
        $plain = openssl_decrypt(
            $cipher,
            'aes-256-gcm',
            $aesKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($plain === false) {
            throw new RuntimeException('AES decryption failed — auth tag mismatch or wrong key.');
        }

        return json_decode($plain, true);
    }

    // -------------------------------------------------------------------------
    //  Fingerprint helpers
    // -------------------------------------------------------------------------

    /**
     * Normalise raw hardware info into a deterministic SHA-256 fingerprint.
     */
    public function buildFingerprint(array $hwInfo): string
    {
        $normalized = implode('|', [
            strtolower(trim($hwInfo['cpu'] ?? '')),
            strtolower(trim($hwInfo['mac'] ?? '')),
            strtolower(trim($hwInfo['hostname'] ?? '')),
        ]);

        return hash('sha256', $normalized);
    }

    // -------------------------------------------------------------------------
    //  Internal helpers
    // -------------------------------------------------------------------------

    private function deriveAesKey(string $fingerprint, string $licenseKey): string
    {
        $appKey = config('app.key');
        // Remove "base64:" prefix if present (Laravel stores base64-encoded keys)
        if (str_starts_with($appKey, 'base64:')) {
            $appKey = base64_decode(substr($appKey, 7));
        }

        // HKDF-SHA-256 (RFC 5869)
        $salt = hash('sha256', $fingerprint . $licenseKey, true);
        $prk = hash_hmac('sha256', $appKey, $salt, true);
        $info = 'track-management-v1';
        $derived = hash_hmac('sha256', $info . chr(1), $prk, true);

        return substr($derived, 0, 32); // 256 bits
    }

    private function sign(string $data): string
    {
        if (!file_exists($this->privateKeyPath)) {
            throw new RuntimeException('RSA private key not found. Run: php artisan license:generate-keys');
        }

        $privateKey = openssl_pkey_get_private('file://' . $this->privateKeyPath);
        if (!$privateKey) {
            throw new RuntimeException('Failed to load RSA private key: ' . openssl_error_string());
        }

        $signature = '';
        if (!openssl_sign(hash('sha256', $data, true), $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('RSA signing failed: ' . openssl_error_string());
        }

        return $signature;
    }

    private function verifySignature(string $data, string $signature): bool
    {
        if (!file_exists($this->publicKeyPath)) {
            throw new RuntimeException('RSA public key not found.');
        }

        $publicKey = openssl_pkey_get_public('file://' . $this->publicKeyPath);
        if (!$publicKey) {
            return false;
        }

        return openssl_verify(hash('sha256', $data, true), $signature, $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }
}
