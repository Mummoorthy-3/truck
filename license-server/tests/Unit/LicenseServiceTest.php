<?php

namespace Tests\Unit;

use App\Services\LicenseService;
use Tests\TestCase;

class LicenseServiceTest extends TestCase
{
    private LicenseService $service;
    private string $fingerprint;
    private string $licenseKey;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LicenseService();
        $this->fingerprint = hash('sha256', 'test-cpu|aa:bb:cc:dd:ee:ff|test-host');
        $this->licenseKey = str_repeat('k', 64);

        // Generate fresh keys for tests
        if (!$this->service->keysExist()) {
            $this->service->generateKeys();
        }
    }

    public function test_keys_are_generated(): void
    {
        $this->assertTrue($this->service->keysExist());
        $this->assertNotEmpty($this->service->getPublicKeyPem());
    }

    public function test_license_bundle_roundtrip(): void
    {
        $payload = [
            'license_key' => $this->licenseKey,
            'company_id' => 1,
            'company_name' => 'Test Corp',
            'plan' => 'pro',
            'plan_name' => 'Pro',
            'features' => ['core_tracking'],
            'expires_at' => now()->addYear()->toIso8601String(),
            'offline_days' => 15,
        ];

        $bundle = $this->service->generateLicense($payload, $this->fingerprint, $this->licenseKey);
        $decrypted = $this->service->verifyAndDecrypt($bundle, $this->fingerprint, $this->licenseKey);

        $this->assertEquals(1, $decrypted['company_id']);
        $this->assertEquals('pro', $decrypted['plan']);
        $this->assertEquals($this->fingerprint, $decrypted['fingerprint']);
    }

    public function test_tampered_bundle_fails_signature(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/tampered|signature/i');

        $payload = [
            'license_key' => $this->licenseKey,
            'company_id' => 1,
            'plan' => 'pro',
            'expires_at' => now()->addYear()->toIso8601String(),
            'offline_days' => 15,
        ];

        $bundle = $this->service->generateLicense($payload, $this->fingerprint, $this->licenseKey);

        // Tamper with the cipher field
        $data = json_decode(base64_decode($bundle), true);
        $cipherBytes = base64_decode($data['cipher']);
        $cipherBytes[0] = chr(ord($cipherBytes[0]) ^ 0xFF); // flip bits
        $data['cipher'] = base64_encode($cipherBytes);
        $tamperedBundle = base64_encode(json_encode($data));

        $this->service->verifyAndDecrypt($tamperedBundle, $this->fingerprint, $this->licenseKey);
    }

    public function test_wrong_fingerprint_fails_decryption(): void
    {
        $this->expectException(\RuntimeException::class);

        $payload = [
            'license_key' => $this->licenseKey,
            'company_id' => 1,
            'plan' => 'pro',
            'expires_at' => now()->addYear()->toIso8601String(),
            'offline_days' => 15,
        ];

        $bundle = $this->service->generateLicense($payload, $this->fingerprint, $this->licenseKey);

        // Wrong fingerprint → wrong AES key → decryption fails
        $wrongFingerprint = hash('sha256', 'wrong-cpu|00:00:00:00:00:00|wrong-host');
        $this->service->verifyAndDecrypt($bundle, $wrongFingerprint, $this->licenseKey);
    }

    public function test_fingerprint_build_is_deterministic(): void
    {
        $hw = ['cpu' => ' Intel i9 ', 'mac' => 'AA:BB:CC:DD:EE:FF', 'hostname' => 'MyPC'];

        $a = $this->service->buildFingerprint($hw);
        $b = $this->service->buildFingerprint($hw);

        $this->assertEquals($a, $b);
        $this->assertEquals(64, strlen($a)); // SHA-256 hex = 64 chars
    }
}
