@extends('layouts.admin')

@section('header')
    <h1>Price Plans</h1>
@endsection

@section('content')
    <div class="stats-grid">
        @foreach($plans as $plan)
            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <h3 style="font-family: 'Outfit', sans-serif;">{{ $plan->name }}</h3>
                    <span
                        class="badge {{ $plan->is_active ? 'badge-success' : 'badge-warning' }}">{{ $plan->is_active ? 'Active' : 'Draft' }}</span>
                </div>
                <p class="stat-value" style="font-size: 2.5rem;">${{ number_format($plan->price, 2) }}</p>
                <p class="stat-label">{{ $plan->max_devices }} Devices · {{ $plan->offline_days }} Days Grace</p>
                <div style="margin-top: 2rem; display: flex; gap: 0.5rem;">
                    <button class="btn btn-primary" style="flex: 1;" onclick="testButton(this)">Edit Plan</button>
                    <button class="btn btn-ghost" onclick="testButton(this)">Delete</button>
                </div>
            </div>
        @endforeach

        <a href="{{ route('plans.create') }}" style="text-decoration: none; color: inherit;">
            <div class="stat-card"
                style="display: flex; align-items: center; justify-content: center; border-style: dashed; cursor: pointer; height: 100%;">
                <div style="text-align: center;">
                    <p style="font-size: 3rem; color: var(--text-dim); margin: 0;">+</p>
                    <p style="color: var(--text-dim); margin-top: 0.5rem;">Add New Plan</p>
                </div>
            </div>
        </a>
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
@endsection