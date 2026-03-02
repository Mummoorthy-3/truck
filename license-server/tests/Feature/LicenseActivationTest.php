<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\LicenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LicenseActivationTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private SubscriptionPlan $plan;
    private Subscription $subscription;
    private string $fingerprint;
    private LicenseService $licenseService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->licenseService = new LicenseService();

        // Ensure RSA keys exist for tests
        if (!$this->licenseService->keysExist()) {
            $this->licenseService->generateKeys();
        }

        $this->plan = SubscriptionPlan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'price' => 29.99,
            'offline_days' => 15,
            'max_devices' => 3,
            'features' => ['core_tracking'],
            'is_active' => true,
        ]);

        $this->company = Company::create([
            'name' => 'Acme Corp',
            'email' => 'acme@test.com',
            'api_token' => Str::random(80),
            'is_active' => true,
        ]);

        $this->subscription = Subscription::create([
            'company_id' => $this->company->id,
            'subscription_plan_id' => $this->plan->id,
            'starts_at' => now(),
            'expires_at' => now()->addYear(),
            'status' => 'active',
        ]);

        $this->fingerprint = hash('sha256', 'intel-core-i9|aa:bb:cc:dd:ee:ff|test-pc');
    }

    // ── Activation Tests ──────────────────────────────────────────────────────

    public function test_activate_with_valid_token_and_fingerprint(): void
    {
        $response = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
            'platform' => 'win32',
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'activated'])
            ->assertJsonStructure([
                'status',
                'license_key',
                'bundle',
                'expires_at',
                'offline_days',
                'public_key',
            ]);

        $this->assertEquals(64, strlen($response->json('license_key')));
        $this->assertNotEmpty($response->json('bundle'));
        $this->assertStringContainsString('PUBLIC KEY', $response->json('public_key'));
    }

    public function test_activate_fails_with_invalid_token(): void
    {
        $response = $this->postJson('/api/v1/license/activate', [
            'api_token' => str_repeat('x', 80),
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ]);
        $response->assertStatus(401);
    }

    public function test_activate_fails_with_expired_subscription(): void
    {
        $this->subscription->update(['expires_at' => now()->subDay(), 'status' => 'expired']);

        $response = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ]);
        $response->assertStatus(403);
    }

    public function test_activate_fails_with_cancelled_subscription(): void
    {
        $this->subscription->update(['status' => 'cancelled']);

        $response = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ]);
        $response->assertStatus(403);
    }

    public function test_activate_enforces_device_limit(): void
    {
        // Plan max_devices = 3; create 3 devices already
        for ($i = 0; $i < 3; $i++) {
            \App\Models\Device::create([
                'company_id' => $this->company->id,
                'fingerprint_hash' => hash('sha256', "cpu{$i}|mac{$i}|host{$i}"),
                'hostname' => "pc-$i",
                'platform' => 'win32',
                'is_active' => true,
            ]);
        }

        $response = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'extra-pc',
        ]);
        $response->assertStatus(403)
            ->assertJsonFragment(['error' => 'Device limit reached. Your plan allows 3 device(s).']);
    }

    public function test_activate_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/license/activate', []);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['api_token', 'fingerprint', 'hostname']);
    }

    public function test_activate_validates_fingerprint_length(): void
    {
        $response = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => 'tooshort',
            'hostname' => 'test-pc',
        ]);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['fingerprint']);
    }

    // ── Validate Tests ────────────────────────────────────────────────────────

    public function test_validate_returns_fresh_bundle_for_valid_license(): void
    {
        // First activate
        $act = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ])->json();

        // Then validate
        $response = $this->postJson('/api/v1/license/validate', [
            'license_key' => $act['license_key'],
            'fingerprint' => $this->fingerprint,
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'valid'])
            ->assertJsonStructure(['status', 'bundle', 'expires_at', 'offline_days']);
    }

    public function test_validate_rejects_wrong_fingerprint(): void
    {
        $act = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ])->json();

        $wrongFp = hash('sha256', 'different-cpu|00:00:00:00:00:00|other-pc');

        $response = $this->postJson('/api/v1/license/validate', [
            'license_key' => $act['license_key'],
            'fingerprint' => $wrongFp,
        ]);
        $response->assertStatus(403)
            ->assertJson(['status' => 'invalid']);
    }

    public function test_validate_returns_404_for_unknown_key(): void
    {
        $response = $this->postJson('/api/v1/license/validate', [
            'license_key' => str_repeat('z', 64),
            'fingerprint' => $this->fingerprint,
        ]);
        $response->assertStatus(404);
    }

    public function test_validate_returns_expired_when_subscription_expires(): void
    {
        $act = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ])->json();

        // Expire the subscription between activation and validation
        $this->subscription->update(['expires_at' => now()->subSecond(), 'status' => 'expired']);

        $response = $this->postJson('/api/v1/license/validate', [
            'license_key' => $act['license_key'],
            'fingerprint' => $this->fingerprint,
        ]);
        $response->assertStatus(403)
            ->assertJson(['status' => 'expired']);
    }

    // ── Revoke Tests ──────────────────────────────────────────────────────────

    public function test_revoke_endpoint_requires_admin_secret(): void
    {
        $response = $this->postJson('/api/v1/license/revoke', [
            'license_key' => str_repeat('k', 64),
        ]);
        $response->assertStatus(403);
    }

    public function test_revoke_with_admin_secret_revokes_license(): void
    {
        $act = $this->postJson('/api/v1/license/activate', [
            'api_token' => $this->company->api_token,
            'fingerprint' => $this->fingerprint,
            'hostname' => 'test-pc',
        ])->json();

        $response = $this->withHeader('X-Admin-Secret', config('app.admin_secret'))
            ->postJson('/api/v1/license/revoke', [
                'license_key' => $act['license_key'],
                'reason' => 'test_revocation',
            ]);
        $response->assertStatus(200)
            ->assertJson(['status' => 'revoked']);

        // Validate after revocation must fail
        $val = $this->postJson('/api/v1/license/validate', [
            'license_key' => $act['license_key'],
            'fingerprint' => $this->fingerprint,
        ]);
        $val->assertStatus(403)
            ->assertJson(['status' => 'revoked']);
    }

    // ── Subscription Status ───────────────────────────────────────────────────

    public function test_subscription_returns_active_plan(): void
    {
        $response = $this->getJson('/api/v1/license/subscription?api_token=' . $this->company->api_token);
        $response->assertStatus(200)
            ->assertJson(['status' => 'active', 'plan' => 'pro'])
            ->assertJsonStructure(['status', 'plan', 'plan_name', 'expires_at', 'offline_days']);
    }

    public function test_subscription_returns_none_when_no_active_sub(): void
    {
        $this->subscription->update(['status' => 'cancelled']);
        $response = $this->getJson('/api/v1/license/subscription?api_token=' . $this->company->api_token);
        $response->assertStatus(200)
            ->assertJson(['status' => 'none']);
    }

    // ── Public Key ───────────────────────────────────────────────────────────

    public function test_public_key_endpoint_returns_pem(): void
    {
        $response = $this->getJson('/api/v1/license/public-key');
        $response->assertStatus(200)
            ->assertJsonStructure(['public_key']);
        $this->assertStringContainsString('PUBLIC KEY', $response->json('public_key'));
    }
}
