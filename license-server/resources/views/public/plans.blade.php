@extends('layouts.public')

@section('content')
    <section>
        <div class="container" style="text-align: center; margin-bottom: 5rem;">
            <h1 class="text-gradient" style="font-family: 'Outfit', sans-serif; font-size: 3.5rem; margin-bottom: 1rem;">
                Simple, Transparent Pricing</h1>
            <p style="color: var(--text-dim); font-size: 1.1rem;">Choose the plan that fits your growth stage.</p>
        </div>

        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">

                @foreach ($plans as $plan)
                    <!-- Dynamic Plan -->
                    <div class="pricing-card {{ $loop->iteration == 2 ? 'active' : '' }}">
                        @if($loop->iteration == 2)
                            <div class="popular-badge">Most Popular</div>
                        @endif
                        <h3 style="font-family: 'Outfit', sans-serif; margin-bottom: 0.5rem;">{{ $plan->name }}</h3>
                        <div
                            style="font-size: 3rem; font-weight: 800; font-family: 'Outfit', sans-serif; margin-bottom: 1.5rem;">
                            ₹{{ number_format($plan->price, 0) }}<span
                                style="font-size: 1rem; color: var(--text-dim); font-weight: 400;">/mo</span></div>

                        @php
                            $features = $plan->features ? (is_array($plan->features) ? $plan->features : json_decode($plan->features, true)) : [];
                        @endphp

                        <ul class="plan-features">
                            <li>{{ $plan->max_devices }} Devices per License</li>
                            <li>{{ $plan->offline_days }} Days Offline Grace</li>
                            <li>{{ $plan->storage_limit_mb }} MB Secure Document Storage</li>
                            @if($features)
                                @foreach($features as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            @endif
                        </ul>
                        <a href="{{ route('payment.checkout', $plan->id) }}"
                            class="btn {{ $loop->iteration == 2 ? 'btn-primary' : 'btn-outline' }}"
                            style="width: 100%; text-align: center; margin-top: 2rem;">Subscribe Now</a>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <style>
        .pricing-card {
            padding: 3rem 2rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.5rem;
            position: relative;
            transition: transform 0.3s;
        }

        .pricing-card.active {
            border-color: var(--primary);
            background: linear-gradient(135deg, var(--surface) 0%, rgba(99, 102, 241, 0.05) 100%);
            transform: scale(1.05);
            z-index: 10;
        }

        .popular-badge {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            background: var(--primary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .plan-features {
            list-style: none;
            color: var(--text-dim);
        }

        .plan-features li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .plan-features li::before {
            content: "✓";
            color: var(--accent);
            font-weight: bold;
        }
    </style>
@endsection