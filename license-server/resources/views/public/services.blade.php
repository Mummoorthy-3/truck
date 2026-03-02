@extends('layouts.public')

@section('content')
    <section>
        <div class="container" style="text-align: center; margin-bottom: 5rem;">
            <h1 class="text-gradient" style="font-family: 'Outfit', sans-serif; font-size: 3.5rem; margin-bottom: 1rem;">
                Unrivaled Protection</h1>
            <p style="color: var(--text-dim); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">A deep dive into the
                technology that powers MoMo Truck licensing.</p>
        </div>

        <div class="container">
            <div
                style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; margin-bottom: 6rem;">
                <div>
                    <h2 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; margin-bottom: 1.5rem;">RSA-4096
                        Signatures</h2>
                    <p style="color: var(--text-dim); margin-bottom: 2rem;">Every license bundle is cryptographically signed
                        using industrial-grade RSA-4096 private keys. This ensures that the client-side library can verify
                        the authenticity of the license without ever needing the private key, making it virtually impossible
                        to forge license bundles.</p>
                    <ul class="plan-features">
                        <li>Asymmetric encryption validation</li>
                        <li>Tamper-proof digital signatures</li>
                        <li>Public key distribution via secure API</li>
                    </ul>
                </div>
                <div
                    style="background: var(--surface); border: 1px solid var(--border); border-radius: 2rem; padding: 2rem; position: relative;">
                    <div
                        style="position: absolute; top: -10px; right: -10px; background: var(--primary); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        1</div>
                    <pre style="font-family: 'Courier New', monospace; font-size: 0.8rem; color: var(--accent);">
        {
          "bundle_id": "TM-10293-84",
          "signature": "MIIBIjANBgkqhkiG9w0BAQEFAAo...",
          "payload": {
            "key": "A9-B1-C2-D3",
            "expiry": "2027-01-01",
            "devices": 3
          }
        }
                            </pre>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
                <div style="order: 2;">
                    <h2 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; margin-bottom: 1.5rem;">Hardware
                        Fingerprinting</h2>
                    <p style="color: var(--text-dim); margin-bottom: 2rem;">Prevent license sharing by binding activation to
                        the physical machine. Our system analyzes CPU architecture, MAC addresses, and motherboard serial
                        numbers to create a unique, deterministic hardware hash.</p>
                    <ul class="plan-features">
                        <li>Cross-platform consistency</li>
                        <li>Non-invasive scanning</li>
                        <li>Privacy-preserving hashing</li>
                    </ul>
                </div>
                <div
                    style="order: 1; height: 300px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(16, 185, 129, 0.1)); border-radius: 2rem; display: flex; align-items: center; justify-content: center;">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="1"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2a10 10 0 1 0 10 10H12V2z"></path>
                        <path d="M12 12L2.7 7.3"></path>
                        <path d="M12 12V21"></path>
                        <path d="M12 12L21.3 7.3"></path>
                    </svg>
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
            content: "→";
            color: var(--primary);
            font-weight: bold;
        }
    </style>
@endsection