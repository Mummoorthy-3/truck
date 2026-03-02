@extends('layouts.public')

@section('content')
    <div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
        <div
            style="background: var(--surface); border: 1px solid var(--border); border-radius: 2rem; padding: 3rem; width: 100%; max-width: 450px; text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1.5rem;">🔐</div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; margin-bottom: 1rem;">Verify Identity</h1>
            <p style="color: var(--text-dim); margin-bottom: 2.5rem;">
                We've sent a 6-digit code to your email.<br>
                <span style="color: #fff; font-size: 0.8rem; opacity: 0.6;">(Dev: check storage/logs/laravel.log)</span>
            </p>

            <form action="{{ route('auth.otp.verify') }}" method="POST">
                @csrf
                <div style="margin-bottom: 2rem;">
                    <input type="text" name="otp" maxlength="6" required
                        style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 1rem; padding: 1rem; color: #fff; font-size: 2rem; letter-spacing: 0.8rem; text-align: center; outline: none; font-family: 'Outfit', sans-serif;"
                        placeholder="000000" autofocus>
                    @error('otp') <p style="color: var(--accent); font-size: 0.8rem; margin-top: 1rem;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary"
                    style="width: 100%; padding: 1rem; border: none; font-weight: 600; cursor: pointer;">
                    Verify & Continue
                </button>
            </form>

            <div style="margin-top: 2rem; font-size: 0.9rem; color: var(--text-dim);">
                Didn't get the code? <a href="#"
                    style="color: var(--accent); text-decoration: none; opacity: 0.5; pointer-events: none;">Resend
                    (Disabled)</a>
            </div>
        </div>
    </div>
@endsection