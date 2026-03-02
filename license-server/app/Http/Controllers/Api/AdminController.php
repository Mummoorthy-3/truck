<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Admin-facing controller for managing companies and subscriptions.
 * All routes require the X-Admin-Secret header.
 */
class AdminController extends Controller
{
    // -------------------------------------------------------------------------
    //  Companies
    // -------------------------------------------------------------------------

    public function listCompanies(): JsonResponse
    {
        $companies = Company::with('subscriptions.plan')->paginate(20);
        return response()->json($companies);
    }

    public function createCompany(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        $data['api_token'] = Str::random(80);

        $company = Company::create($data);

        return response()->json([
            'company' => $company,
            'api_token' => $data['api_token'],  // show once
        ], 201);
    }

    public function toggleCompany(Request $request, Company $company): JsonResponse
    {
        $company->update(['is_active' => !$company->is_active]);
        return response()->json(['is_active' => $company->is_active]);
    }

    // -------------------------------------------------------------------------
    //  Subscriptions
    // -------------------------------------------------------------------------

    public function createSubscription(Request $request): JsonResponse
    {
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'starts_at' => 'required|date',
            'expires_at' => 'required|date|after:starts_at',
            'payment_reference' => 'nullable|string',
        ]);

        $data['status'] = 'active';

        $subscription = Subscription::create($data);

        return response()->json(['subscription' => $subscription->load('plan')], 201);
    }

    public function cancelSubscription(Subscription $subscription): JsonResponse
    {
        $subscription->update(['status' => 'cancelled']);

        // Revoke all active licenses under this subscription
        $subscription->licenses()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now(), 'revoke_reason' => 'subscription_cancelled']);

        return response()->json(['status' => 'cancelled']);
    }

    // -------------------------------------------------------------------------
    //  Plans
    // -------------------------------------------------------------------------

    public function listPlans(): JsonResponse
    {
        return response()->json(SubscriptionPlan::all());
    }

    public function createPlan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|unique:subscription_plans,slug|regex:/^[a-z0-9\-]+$/',
            'price' => 'required|numeric|min:0',
            'offline_days' => 'required|integer|min:1|max:365',
            'max_devices' => 'required|integer|min:1|max:100',
            'features' => 'nullable|array',
        ]);

        $plan = SubscriptionPlan::create($data);
        return response()->json(['plan' => $plan], 201);
    }
}
