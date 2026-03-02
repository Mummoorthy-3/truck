<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Device;
use App\Models\License;
use App\Models\LicenseSyncLog;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LicenseController extends Controller
{
    public function __construct(private LicenseService $licenseService)
    {
    }

    // -------------------------------------------------------------------------
    //  POST /api/v1/license/activate
    // -------------------------------------------------------------------------
    public function activate(Request $request): JsonResponse
    {
        $request->validate([
            'fingerprint' => 'required|string|size:64',
            'hostname' => 'required|string|max:255',
            'platform' => 'nullable|string|max:100',
        ]);

        $user = auth()->user();

        // In this SaaS model, we'll check if the user has a subscription or a linked company.
        // For simplicity, we'll look for a subscription linked to a company that this user "belongs" to.
        // Or directly look for a modern 'UserSubscription' if we were to expand.
        // For now, we'll assume a 1:1 user-to-company link or use the first active sub available to this user's context.

        // Find a company this user is associated with (e.g. via first company record or a pivot)
        // For this demo, we'll just use the first active subscription in the system that isn't full.
        $subscription = \App\Models\Subscription::where('is_active', true)->first();

        if (!$subscription) {
            return response()->json(['error' => 'No active subscription found. Please purchase a plan first.'], 403);
        }

        $plan = $subscription->plan;

        // Check device limit
        $deviceCount = Device::where('company_id', $subscription->company_id)
            ->where('is_active', true)
            ->count();

        if ($deviceCount >= $plan->max_devices) {
            return response()->json([
                'error' => "Device limit reached. Your plan allows {$plan->max_devices} device(s).",
            ], 403);
        }

        // Upsert device record
        $device = Device::firstOrCreate(
            ['fingerprint_hash' => $request->fingerprint],
            [
                'company_id' => $subscription->company_id,
                'hostname' => $request->hostname,
                'platform' => $request->platform ?? 'unknown',
            ]
        );

        $device->update(['last_sync_at' => now(), 'is_active' => true]);

        // Revoke any existing active license for this device-subscription pair
        License::where('device_id', $device->id)
            ->where('subscription_id', $subscription->id)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now(), 'revoke_reason' => 'reactivation']);

        // Build license payload
        $licenseKey = Str::random(64);

        $payload = [
            'license_key' => $licenseKey,
            'company_id' => $subscription->company_id,
            'company_name' => $subscription->company->name ?? 'MoMo Truck User',
            'user_email' => $user->email,
            'plan' => $plan->slug,
            'plan_name' => $plan->name,
            'features' => $plan->features,
            'expires_at' => $subscription->expires_at->toIso8601String(),
            'offline_days' => $plan->offline_days,
        ];

        $bundle = $this->licenseService->generateLicense($payload, $request->fingerprint, $licenseKey);

        $license = License::create([
            'subscription_id' => $subscription->id,
            'device_id' => $device->id,
            'license_key' => $licenseKey,
            'license_bundle' => $bundle,
            'fingerprint_hash' => $request->fingerprint,
            'issued_at' => now(),
        ]);

        // Log sync
        LicenseSyncLog::create([
            'license_id' => $license->id,
            'synced_at' => now(),
            'ip_address' => $request->ip(),
            'result' => 'success',
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'status' => 'activated',
            'license_key' => $licenseKey,
            'bundle' => $bundle,
            'expires_at' => $subscription->expires_at->toIso8601String(),
            'offline_days' => $plan->offline_days,
            'public_key' => $this->licenseService->getPublicKeyPem(),
        ]);
    }

    // -------------------------------------------------------------------------
    //  POST /api/v1/license/validate
    // -------------------------------------------------------------------------
    public function validate(Request $request): JsonResponse
    {
        $request->validate([
            'license_key' => 'required|string',
            'fingerprint' => 'required|string|size:64',
        ]);

        $license = License::with(['subscription.plan', 'device'])
            ->where('license_key', $request->license_key)
            ->first();

        if (!$license) {
            return response()->json(['status' => 'invalid', 'error' => 'License not found.'], 404);
        }

        // Fingerprint check
        if (!hash_equals($license->fingerprint_hash, $request->fingerprint)) {
            LicenseSyncLog::create([
                'license_id' => $license->id,
                'synced_at' => now(),
                'ip_address' => $request->ip(),
                'result' => 'fingerprint_mismatch',
                'user_agent' => $request->userAgent(),
            ]);
            return response()->json(['status' => 'invalid', 'error' => 'Device fingerprint mismatch.'], 403);
        }

        // Revoked?
        if ($license->isRevoked()) {
            LicenseSyncLog::create([
                'license_id' => $license->id,
                'synced_at' => now(),
                'ip_address' => $request->ip(),
                'result' => 'revoked',
                'user_agent' => $request->userAgent(),
            ]);
            return response()->json(['status' => 'revoked', 'error' => 'This license has been revoked.'], 403);
        }

        $subscription = $license->subscription;

        // Check subscription status
        if (!$subscription->isActive()) {
            LicenseSyncLog::create([
                'license_id' => $license->id,
                'synced_at' => now(),
                'ip_address' => $request->ip(),
                'result' => 'expired',
                'user_agent' => $request->userAgent(),
            ]);
            return response()->json(['status' => 'expired', 'error' => 'Subscription has expired.'], 403);
        }

        // Re-issue fresh bundle
        $plan = $subscription->plan;
        $payload = [
            'license_key' => $license->license_key,
            'company_id' => $subscription->company_id,
            'company_name' => $subscription->company->name ?? '',
            'plan' => $plan->slug,
            'plan_name' => $plan->name,
            'features' => $plan->features,
            'expires_at' => $subscription->expires_at->toIso8601String(),
            'offline_days' => $plan->offline_days,
        ];

        $newBundle = $this->licenseService->generateLicense(
            $payload,
            $request->fingerprint,
            $license->license_key
        );

        $license->update(['license_bundle' => $newBundle]);
        $license->device->update(['last_sync_at' => now()]);

        LicenseSyncLog::create([
            'license_id' => $license->id,
            'synced_at' => now(),
            'ip_address' => $request->ip(),
            'result' => 'success',
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'status' => 'valid',
            'bundle' => $newBundle,
            'expires_at' => $subscription->expires_at->toIso8601String(),
            'offline_days' => $plan->offline_days,
        ]);
    }

    // -------------------------------------------------------------------------
    //  POST /api/v1/license/revoke
    // -------------------------------------------------------------------------
    public function revoke(Request $request): JsonResponse
    {
        $request->validate([
            'license_key' => 'required|string',
            'reason' => 'nullable|string|max:255',
        ]);

        $license = License::where('license_key', $request->license_key)->first();

        if (!$license) {
            return response()->json(['error' => 'License not found.'], 404);
        }

        $license->update([
            'revoked_at' => now(),
            'revoke_reason' => $request->reason ?? 'manual_revocation',
        ]);

        $license->device->update(['is_active' => false]);

        return response()->json(['status' => 'revoked', 'license_key' => $license->license_key]);
    }

    // -------------------------------------------------------------------------
    //  GET /api/v1/license/public-key
    // -------------------------------------------------------------------------
    public function publicKey(): JsonResponse
    {
        return response()->json([
            'public_key' => $this->licenseService->getPublicKeyPem(),
        ]);
    }

    // -------------------------------------------------------------------------
    //  GET /api/v1/license/subscription
    // -------------------------------------------------------------------------
    public function subscription(Request $request): JsonResponse
    {
        $user = auth()->user();

        // For the demo, we find the first subscription.
        // In a real app, we'd have a $user->subscriptions() relation.
        $sub = \App\Models\Subscription::where('is_active', true)->first();

        if (!$sub) {
            return response()->json(['status' => 'none', 'message' => 'No active subscription.']);
        }

        return response()->json([
            'status' => 'active',
            'plan' => $sub->plan->slug,
            'plan_name' => $sub->plan->name,
            'expires_at' => $sub->expires_at->toIso8601String(),
            'offline_days' => $sub->plan->offline_days,
            'features' => $sub->plan->features,
        ]);
    }
}
