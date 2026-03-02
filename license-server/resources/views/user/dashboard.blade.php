@extends('layouts.user')

@section('content')
    <div style="margin-bottom: 3rem;">
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; margin-bottom: 0.5rem;">Hello,
            {{ explode(' ', auth()->user()->name)[0] }}!
        </h1>
        <p style="color: var(--text-dim);">Manage your Transport Book ecosystem.</p>
    </div>

    <!-- Current Plan Banner -->
    <div style="background: linear-gradient(135deg, var(--surface) 0%, rgba(99, 102, 241, 0.05) 100%); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem; margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <p style="color: var(--text-dim); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Current Plan</p>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <h2 style="font-size: 2rem; margin: 0; color: {{ strtolower($planName) === 'starter' ? 'var(--text-dim)' : 'var(--primary)' }};">{{ $planName }}</h2>
                @if($activeSubscription)
                    <span style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.85rem; font-weight: 600;">Active</span>
                @else
                    <span style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.85rem; font-weight: 600;">Expired</span>
                @endif
            </div>
            @if($activeSubscription)
                <p style="color: var(--text-dim); margin-top: 0.5rem; font-size: 0.95rem;">
                    You have <strong>{{ $daysRemaining }} days</strong> remaining on your billing cycle.
                    <span style="margin: 0 0.5rem; opacity: 0.3;">|</span>
                    Storage Limit: <strong>{{ $activeSubscription->plan->storage_limit_mb }} MB</strong>
                </p>
            @endif
        </div>
        
        @if(strtolower($planName) === 'starter' || !$activeSubscription)
            <div style="background: rgba(99, 102, 241, 0.1); padding: 1.5rem; border-radius: 1rem; border: 1px solid rgba(99, 102, 241, 0.2); max-width: 400px;">
                <h3 style="color: var(--primary); margin-bottom: 0.5rem; font-size: 1.1rem;">Unlock Advanced Features</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1rem;">Upgrade your plan to increase vehicle limits, add more branches, and remove the Starter restrictions!</p>
                <a href="{{ route('plans') }}" style="display: inline-block; background: var(--primary); color: white; padding: 0.6rem 1.25rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: background 0.2s;" onmouseover="this.style.background='#4f46e5'" onmouseout="this.style.background='var(--primary)'">Upgrade Plan &rarr;</a>
            </div>
        @else
            <div style="display: flex; gap: 1rem;">
                <a href="{{ route('documents.index') }}" style="display: inline-block; background: var(--primary); color: white; padding: 0.6rem 1.25rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: background 0.2s;" onmouseover="this.style.background='#4f46e5'" onmouseout="this.style.background='var(--primary)'">📁 Document Center</a>
                <a href="{{ route('plans') }}" style="display: inline-block; border: 1px solid var(--border); color: var(--text); padding: 0.6rem 1.25rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">Manage Subscription</a>
            </div>
        @endif
    </div>

    <!-- KPIs -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; padding: 1.5rem;">
            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 0.5rem;">Total Vehicles</p>
            <p style="font-size: 2rem; font-weight: 700;">{{ $stats['vehicles_count'] }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; padding: 1.5rem;">
            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 0.5rem;">Total Drivers</p>
            <p style="font-size: 2rem; font-weight: 700; color: var(--primary);">{{ $stats['drivers_count'] }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; padding: 1.5rem;">
            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 0.5rem;">Freight Value</p>
            <p style="font-size: 2rem; font-weight: 700; color: var(--accent);">
                ₹{{ number_format($stats['total_freight'], 2) }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; padding: 1.5rem;">
            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 0.5rem;">Expenses</p>
            <p style="font-size: 2rem; font-weight: 700; color: #ef4444;">₹{{ number_format($stats['total_expenses'], 2) }}
            </p>
        </div>
    </div>

    <!-- Analytics Chart -->
    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem; margin-bottom: 3rem;">
        <h2 style="font-size: 1.5rem; margin-bottom: 2rem;">Revenue vs Expenses (Last 6 Months)</h2>
        <div style="position: relative; height: 350px; width: 100%;">
            <canvas id="financeChart"></canvas>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Recent LRs -->
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 style="font-size: 1.25rem; margin: 0;">Recent Lorry Receipts</h2>
                <a href="{{ route('reports.invoices.download') }}" style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-size: 0.85rem; font-weight: 600; border: 1px solid rgba(99, 102, 241, 0.2); transition: all 0.2s;" onmouseover="this.style.background='var(--primary)'; this.style.color='white';" onmouseout="this.style.background='rgba(99, 102, 241, 0.1)'; this.style.color='var(--primary)';">
                    📥 Download All Invoices
                </a>
            </div>
            @if($recent_lrs->isEmpty())
                <p style="color: var(--text-dim);">No recent Lorry Receipts.</p>
            @else
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                            <th style="padding-bottom: 0.5rem;">LR Number</th>
                            <th style="padding-bottom: 0.5rem;">Vehicle</th>
                            <th style="padding-bottom: 0.5rem;">Date</th>
                            <th style="padding-bottom: 0.5rem;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_lrs as $lr)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td style="padding: 1rem 0;">{{ $lr->lr_number }}</td>
                                <td style="padding: 1rem 0;">{{ $lr->vehicle->registration_number ?? 'N/A' }}</td>
                                <td style="padding: 1rem 0; color: var(--text-dim);">
                                    {{ \Carbon\Carbon::parse($lr->lr_date)->format('d M, Y') }}</td>
                                <td style="padding: 1rem 0; font-weight: 600; color: var(--accent);">
                                    ₹{{ number_format($lr->freight_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="margin-top: 1rem; text-align: right;">
                    <a href="{{ route('lorry-receipts.index') }}"
                        style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">View All LRs &rarr;</a>
                </div>
            @endif
        </div>

        <!-- Expiring Documents -->
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem;">
            <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: #ef4444;">Expiring Soon (30 Days)</h2>
            <ul style="list-style: none; padding: 0;">
                @forelse($expiring_vehicles as $veh)
                    <li style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <strong style="display: block; margin-bottom: 0.25rem;">{{ $veh->registration_number }}</strong>
                        <span style="font-size: 0.85rem; color: var(--text-dim);">Check RC, Insurance, Permit, Fitness</span>
                    </li>
                @empty
                    @if($expiring_drivers->isEmpty())
                        <li style="color: var(--text-dim);">No documents expiring soon.</li>
                    @endif
                @endforelse

                @foreach($expiring_drivers as $drv)
                    <li style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <strong style="display: block; margin-bottom: 0.25rem;">Driver: {{ $drv->name }}</strong>
                        <span style="font-size: 0.85rem; color: var(--text-dim);">License expires:
                            {{ \Carbon\Carbon::parse($drv->license_expiry)->format('d M, Y') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financeChart').getContext('2d');
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Total Revenue (₹)',
                        data: chartData.revenue,
                        backgroundColor: '#10b981',
                        borderRadius: 4
                    },
                    {
                        label: 'Total Expenses (₹)',
                        data: chartData.expenses,
                        backgroundColor: '#ef4444',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#9ca3af',
                            font: { family: 'Outfit, sans-serif' }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' }
                    },
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#9ca3af', callback: (value) => '₹' + value }
                    }
                }
            }
        });
    </script>
@endsection