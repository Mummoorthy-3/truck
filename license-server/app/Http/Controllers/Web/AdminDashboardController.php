<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Subscription;
use App\Models\License;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'companies_count' => Company::count(),
            'active_subscriptions_count' => Subscription::where('status', 'active')->count(),
            'licenses_count' => License::count(),
            'total_mrr' => Subscription::where('status', 'active')
                ->join('subscription_plans', 'subscriptions.subscription_plan_id', '=', 'subscription_plans.id')
                ->sum('subscription_plans.price'),
        ];

        $recent_subscriptions = Subscription::with(['company', 'plan'])
            ->latest()
            ->limit(10)
            ->get();

        // Chart Data: Signups vs Revenue (Last 6 months)
        $months = [];
        $signupsData = [];
        $revenueData = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth();
            $monthEnd = now()->subMonths($i)->endOfMonth();
            $months[] = $monthStart->format('M Y');

            $signupsData[] = Company::whereBetween('created_at', [$monthStart, $monthEnd])->count();

            $revenueData[] = Subscription::where('status', 'active')
                ->whereBetween('starts_at', [$monthStart, $monthEnd])
                ->join('subscription_plans', 'subscriptions.subscription_plan_id', '=', 'subscription_plans.id')
                ->sum('subscription_plans.price');
        }

        $chartData = [
            'labels' => $months,
            'signups' => $signupsData,
            'revenue' => $revenueData,
        ];

        return view('admin.dashboard', compact('stats', 'recent_subscriptions', 'chartData'));
    }
}
