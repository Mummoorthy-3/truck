<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\Setting;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(SubscriptionPlan $plan)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->withErrors(['msg' => 'Please login to subscribe.']);
        }

        $activeGateway = Setting::get('active_gateway', 'razorpay');

        if ($activeGateway === 'razorpay') {
            $keyId = Setting::get('razorpay_key');
            $keySecret = Setting::get('razorpay_secret');

            if (!$keyId || !$keySecret) {
                return back()->withErrors(['msg' => 'Payment gateway not configured.']);
            }

            $api = new Api($keyId, $keySecret);

            $orderData = [
                'receipt' => 'rcptid_' . time(),
                'amount' => $plan->price * 100, // amount in paise
                'currency' => 'INR',
                'payment_capture' => 1 // auto capture
            ];

            try {
                $razorpayOrder = $api->order->create($orderData);
                $orderId = $razorpayOrder['id'];

                return view('payment.razorpay', compact('plan', 'orderId', 'keyId', 'user'));
            } catch (\Exception $e) {
                if (config('app.debug')) {
                    $orderId = 'MOCK_ORD_' . time();
                    return view('payment.razorpay', compact('plan', 'orderId', 'keyId', 'user'))->with('mock_mode', true);
                }
                Log::error("Razorpay Error: " . $e->getMessage());
                return back()->withErrors(['msg' => 'Error initiating payment.']);
            }
        } elseif ($activeGateway === 'paytm') {
            $merchantId = Setting::get('paytm_merchant_id');
            $merchantKey = Setting::get('paytm_merchant_key');

            if (!$merchantId || !$merchantKey) {
                return back()->withErrors(['msg' => 'Paytm gateway not configured.']);
            }

            $orderId = 'ORD_' . time();
            $amount = $plan->price;

            // In a real scenario, you'd generate a checksum here using Paytm's library
            // For now, we simulate the form data preparation
            $paytmParams = [
                'MID' => $merchantId,
                'ORDER_ID' => $orderId,
                'CUST_ID' => $user->id,
                'TXN_AMOUNT' => $amount,
                'CHANNEL_ID' => 'WEB',
                'WEBSITE' => 'WEBSTAGING', // or DEFAULT in prod
                'INDUSTRY_TYPE_ID' => 'Retail',
                'CALLBACK_URL' => route('payment.verify'),
            ];

            // Mock Checksum
            $checksum = "mock_checksum_" . time();

            return view('payment.paytm', compact('paytmParams', 'checksum', 'plan'));
        }

        return back()->withErrors(['msg' => 'Invalid active payment gateway.']);
    }

    public function verify(Request $request)
    {
        $activeGateway = Setting::get('active_gateway', 'razorpay');

        if ($activeGateway === 'razorpay') {
            $keyId = Setting::get('razorpay_key');
            $keySecret = Setting::get('razorpay_secret');
            $api = new Api($keyId, $keySecret);

            try {
                $attributes = array(
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature
                );

                if ($request->has('razorpay_mock_success') && config('app.debug')) {
                    // Bypass for local testing
                } else {
                    $api->utility->verifyPaymentSignature($attributes);
                }

                // Signature verified successfully
                $plan = SubscriptionPlan::find($request->plan_id);
                $user = Auth::user();

                // Ensure user has a company (in case of old accounts or admin)
                if (!$user->company_id) {
                    $company = \App\Models\Company::firstOrCreate(
                        ['email' => $user->email],
                        ['name' => $user->name . "'s Company"]
                    );
                    $user->company_id = $company->id;
                    $user->save();
                }

                // Create the Subscription record
                Subscription::create([
                    'company_id' => $user->company_id,
                    'subscription_plan_id' => $plan->id,
                    'starts_at' => now(),
                    'expires_at' => now()->addMonth(), // Assuming monthly rolling
                    'status' => 'active',
                    'payment_reference' => $request->razorpay_payment_id,
                    'meta' => [
                        'gateway' => 'razorpay',
                        'order_id' => $request->razorpay_order_id,
                    ]
                ]);

                return redirect()->route('user.dashboard')->with('success', 'Subscription activated successfully!');

            } catch (\Exception $e) {
                Log::error("Razorpay Verification Error: " . $e->getMessage());
                return redirect()->route('plans')->withErrors(['msg' => 'Payment verification failed.']);
            }
        } elseif ($activeGateway === 'paytm') {
            // Mock verify for Paytm
            if ($request->STATUS == 'TXN_SUCCESS' || $request->has('paytm_mock_success')) {
                $plan = SubscriptionPlan::find($request->plan_id ?? 1); // Mock fallback
                $user = Auth::user();

                if (!$user->company_id) {
                    $company = \App\Models\Company::firstOrCreate(
                        ['email' => $user->email],
                        ['name' => $user->name . "'s Company"]
                    );
                    $user->company_id = $company->id;
                    $user->save();
                }

                Subscription::create([
                    'company_id' => $user->company_id,
                    'subscription_plan_id' => $plan->id,
                    'starts_at' => now(),
                    'expires_at' => now()->addMonth(),
                    'status' => 'active',
                    'payment_reference' => $request->TXNID ?? 'MOCK_TXN_' . time(),
                    'meta' => [
                        'gateway' => 'paytm',
                        'order_id' => $request->ORDERID ?? 'MOCK_ORD',
                    ]
                ]);

                return redirect()->route('user.dashboard')->with('success', 'Subscription activated successfully via Paytm!');
            }
            return redirect()->route('plans')->withErrors(['msg' => 'Paytm transaction failed.']);
        }

        return redirect()->route('plans')->withErrors(['msg' => 'Verification failed. Gateway mismatch.']);
    }
}
