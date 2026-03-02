<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class PaymentSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'active_gateway' => 'razorpay',
            'razorpay_key' => 'rzp_test_mock_key',
            'razorpay_secret' => 'mock_secret_12345',
            'paytm_merchant_id' => 'MOCK_MID_12345',
            'paytm_merchant_key' => 'MOCK_MKEY_12345',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
