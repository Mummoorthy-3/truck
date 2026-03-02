@extends('layouts.public')

@section('content')
    <section class="hero">
        <div class="container" style="text-align: center;">
            <h1 class="text-gradient"
                style="font-family: 'Outfit', sans-serif; font-size: 4.5rem; line-height: 1.1; margin-bottom: 1.5rem;">
                Gravity-Defying<br>Software Licenses
            </h1>
            <p style="color: var(--text-dim); font-size: 1.25rem; max-width: 700px; margin: 0 auto 3rem;">
                Deploy secure, hardware-locked licensing infrastructure in minutes. Built for developers who demand
                resilience and premium aesthetics.
            </p>
            <div style="display: flex; gap: 1.5rem; justify-content: center;">
                <a href="{{ route('plans') }}" class="btn btn-primary"
                    style="padding: 1rem 2.5rem; font-size: 1.1rem;">Start Free Trial</a>
                <a href="{{ route('services') }}" class="btn btn-outline"
                    style="padding: 1rem 2.5rem; font-size: 1.1rem;">Explore Features</a>
            </div>
        </div>
    </section>

    <section
        style="background: var(--surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 3rem;">
                <div class="feature-card">
                    <div
                        style="width: 48px; height: 48px; background: rgba(99, 102, 241, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; color: var(--primary);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <h3 style="font-family: 'Outfit', sans-serif; margin-bottom: 1rem;">Hardware Locked</h3>
                    <p style="color: var(--text-dim);">Bind licenses to unique hardware fingerprints (CPU, MAC, Hostname) to
                        prevent unauthorized redistribution.</p>
                </div>
                <div class="feature-card">
                    <div
                        style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; color: var(--accent);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </div>
                    <h3 style="font-family: 'Outfit', sans-serif; margin-bottom: 1rem;">Resilient Offline Mode</h3>
                    <p style="color: var(--text-dim);">Users stay productive even without internet. Configurable grace
                        periods ensure security without sacrificing UX.</p>
                </div>
                <div class="feature-card">
                    <div
                        style="width: 48px; height: 48px; background: rgba(99, 102, 241, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; color: var(--primary);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                    <h3 style="font-family: 'Outfit', sans-serif; margin-bottom: 1rem;">RSA-4096 Security</h3>
                    <p style="color: var(--text-dim);">Industrial-grade digital signatures and AES-256-GCM encryption for
                        MoMo Truck license bundles.</p>
                </div>
            </div>
        </div>
    </section>

    <style>
        .hero {
            padding: 160px 5% 120px;
            background:
                radial-gradient(circle at 50% -20%, rgba(99, 102, 241, 0.15) 0%, transparent 60%),
                radial-gradient(circle at 100% 100%, rgba(16, 185, 129, 0.05) 0%, transparent 40%);
        }

        .feature-card {
            padding: 2rem;
            border-radius: 1.5rem;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }
    </style>
@endsection