<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Subscription;
use App\Models\Device;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LicenseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Auth & SaaS Users ─────────────────────────────────────────────
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@momotruck.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $demoUser = User::create([
            'name' => 'John Driver',
            'email' => 'user@momotruck.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
        // ── Plans ──────────────────────────────────────────────────────────
        $free = SubscriptionPlan::create([
            'name' => 'Free',
            'slug' => 'free',
            'price' => 0,
            'offline_days' => 3,
            'max_devices' => 1,
            'features' => ['Basic Access', '1 Device', '3 Days Offline'],
            'storage_limit_mb' => 10,
            'is_active' => true,
        ]);

        $basic = SubscriptionPlan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'price' => 449,
            'offline_days' => 7,
            'max_devices' => 1,
            'features' => ['Core Tracking', 'Basic Reports', 'Support'],
            'storage_limit_mb' => 25,
            'is_active' => true,
        ]);

        $pro = SubscriptionPlan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'price' => 1299,
            'offline_days' => 15,
            'max_devices' => 3,
            'features' => ['Core Tracking', 'Advanced Reports', 'API Access', '24/7 Support'],
            'storage_limit_mb' => 50,
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'Enterprise',
            'slug' => 'enterprise',
            'price' => 4999,
            'offline_days' => 30,
            'max_devices' => 10,
            'features' => ['Custom Fleet Size', 'White-labeling', 'Dedicated Account Manager', 'Custom Priority Support'],
            'storage_limit_mb' => 100,
            'is_active' => true,
        ]);

        // ── Demo Company ──────────────────────────────────────────────────
        $company = Company::create([
            'name' => 'Demo Corp',
            'email' => 'demo@momotruck.com',
            'phone' => '+1-555-0001',
            'api_token' => Str::random(80),
            'is_active' => true,
        ]);

        // ── Active Pro Subscription ───────────────────────────────────────
        Subscription::create([
            'company_id' => $company->id,
            'subscription_plan_id' => $pro->id,
            'starts_at' => now(),
            'expires_at' => now()->addYear(),
            'status' => 'active',
            'payment_reference' => 'DEMO-PAY-001',
        ]);

        $this->command->info("Demo company API token: {$company->api_token}");
        $this->command->info("Plans created: Basic, Pro, Enterprise");
    }
}
