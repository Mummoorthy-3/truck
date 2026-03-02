@extends('layouts.public')

@section('content')
    <section>
        <div class="container" style="max-width: 800px;">
            <h1 class="text-gradient" style="font-family: 'Outfit', sans-serif; font-size: 3.5rem; margin-bottom: 2rem;">
                Redefining Software Sovereignty</h1>
            <div style="font-size: 1.1rem; color: var(--text-dim); line-height: 1.8;">
                <p style="margin-bottom: 2rem;">Founded in 2026, MoMo Truck was born from a simple observation: existing
                    licensing solutions were either too complex to implement or too easy to bypass. We set out to build a
                    system that respects developer time and end-user productivity.</p>

                <h2 style="color: var(--text-main); font-family: 'Outfit', sans-serif; margin-bottom: 1rem;">Our Mission
                </h2>
                <p style="margin-bottom: 2rem;">To provide industrial-grade licensing infrastructure that feels weightless.
                    We believe that security shouldn't be a burden—it should be a seamless part of the user experience.</p>

                <div
                    style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2.5rem; margin-top: 4rem;">
                    <h3 style="color: var(--text-main); font-family: 'Outfit', sans-serif; margin-bottom: 1rem;">Why
                        MoMo Truck?</h3>
                    <ul class="plan-features">
                        <li><strong>Performance First</strong>: Verification happens in milliseconds.</li>
                        <li><strong>Offline Resilient</strong>: Your software works in the field, literally.</li>
                        <li><strong>Developer Friendly</strong>: Clean APIs, robust docs, and zero-headache integration.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <style>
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
            content: "✦";
            color: var(--primary);
        }
    </style>
@endsection