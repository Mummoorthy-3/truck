@extends('layouts.admin')

@section('header')
    <h1>Dashboard</h1>
@endsection

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Total Companies</p>
            <p class="stat-value">{{ $stats['companies_count'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Active Subscriptions</p>
            <p class="stat-value" style="color: var(--primary);">{{ $stats['active_subscriptions_count'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Licenses</p>
            <p class="stat-value" style="color: var(--accent);">{{ $stats['licenses_count'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Revenue (MRR)</p>
            <p class="stat-value">${{ number_format($stats['total_mrr'], 2) }}</p>
        </div>
    </div>

    <!-- Analytics Chart Section -->
    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem; margin-top: 2rem; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; margin-bottom: 2rem; color: var(--text);">SaaS Growth Overview (Last 6 Months)</h2>
        <div style="position: relative; height: 350px; width: 100%;">
            <canvas id="growthChart"></canvas>
        </div>
    </div>

    <div class="table-container">
        <div class="section-header">
            <h2>Recent Subscriptions</h2>
            <button class="btn btn-primary" onclick="testButton(this)">Test Action</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Company</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Starts At</th>
                    <th>Expires At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_subscriptions as $sub)
                    <tr>
                        <td style="font-weight: 600;">{{ $sub->company->name }}</td>
                        <td>{{ $sub->plan->name }}</td>
                        <td>
                            <span class="badge {{ $sub->status === 'active' ? 'badge-success' : 'badge-warning' }}">
                                {{ $sub->status }}
                            </span>
                        </td>
                        <td>{{ $sub->starts_at }}</td>
                        <td>{{ $sub->expires_at }}</td>
                        <td>
                            <button class="btn btn-ghost" style="padding: 0.5rem 1rem;"
                                onclick="testButton(this)">Manage</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        function testButton(btn) {
            const originalText = btn.innerText;
            btn.innerText = 'Working...';
            btn.style.opacity = '0.7';

            setTimeout(() => {
                btn.innerText = 'Success!';
                btn.style.backgroundColor = 'var(--accent)';
                btn.style.color = 'white';

                setTimeout(() => {
                    btn.innerText = originalText;
                    btn.style.backgroundColor = '';
                    btn.style.color = '';
                    btn.style.opacity = '1';
                }, 1500);
            }, 800);
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('growthChart').getContext('2d');
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'New Companies Signups',
                        data: chartData.signups,
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Revenue (MRR added $)',
                        data: chartData.revenue,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y1'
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
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#9ca3af' }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#9ca3af' },
                        title: { display: true, text: 'Companies', color: '#6366f1' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { color: '#9ca3af', callback: (value) => '$' + value },
                        title: { display: true, text: 'Revenue $', color: '#10b981' }
                    }
                }
            }
        });
    </script>
@endsection