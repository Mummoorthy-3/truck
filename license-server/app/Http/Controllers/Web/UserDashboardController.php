<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\LorryReceipt;
use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $activeSubscription = \App\Models\Subscription::with('plan')
            ->where('company_id', $user->company_id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        $planName = $activeSubscription ? $activeSubscription->plan->name : 'No Active Plan';
        $daysRemaining = $activeSubscription ? now()->diffInDays($activeSubscription->expires_at) : 0;

        // Basic KPIs
        $stats = [
            'vehicles_count' => Vehicle::count(),
            'drivers_count' => Driver::count(),
            'total_freight' => LorryReceipt::sum('freight_amount'),
            'total_expenses' => Expense::sum('amount'),
        ];

        // Recent Activity
        $recent_lrs = LorryReceipt::with(['vehicle', 'driver'])->latest()->limit(5)->get();

        // Expiring Documents (next 30 days)
        $expiring_vehicles = Vehicle::where(function ($query) {
            $query->whereBetween('rc_expiry', [now(), now()->addDays(30)])
                ->orWhereBetween('insurance_expiry', [now(), now()->addDays(30)])
                ->orWhereBetween('permit_expiry', [now(), now()->addDays(30)])
                ->orWhereBetween('fitness_expiry', [now(), now()->addDays(30)]);
        })->get();

        $expiring_drivers = Driver::whereBetween('license_expiry', [now(), now()->addDays(30)])->get();

        // Chart Data: Revenue vs Expenses (Last 6 months)
        $months = [];
        $revenueData = [];
        $expenseData = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth();
            $monthEnd = now()->subMonths($i)->endOfMonth();
            $months[] = $monthStart->format('M Y');

            $revenueData[] = Invoice::whereBetween('invoice_date', [$monthStart, $monthEnd])->sum('total_amount');
            $expenseData[] = Expense::whereBetween('expense_date', [$monthStart, $monthEnd])->sum('amount');
        }

        $chartData = [
            'labels' => $months,
            'revenue' => $revenueData,
            'expenses' => $expenseData,
        ];

        return view('user.dashboard', compact('stats', 'recent_lrs', 'expiring_vehicles', 'expiring_drivers', 'chartData', 'activeSubscription', 'planName', 'daysRemaining'));
    }
}
