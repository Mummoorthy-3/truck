@extends('layouts.public')

@section('content')
    <div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
        <div
            style="background: var(--surface); border: 1px solid var(--border); border-radius: 2rem; padding: 3rem; width: 100%; max-width: 450px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
            <div style="text-align: center; margin-bottom: 2.5rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🚛</div>
                <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; margin-bottom: 0.5rem;">Welcome Back</h1>
                <p style="color: var(--text-dim);">Login to your MoMo Truck account</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; color: var(--text-dim); margin-bottom: 0.5rem; font-size: 0.9rem;">Email
                        Address</label>
                    <input type="email" name="email" required
                        style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff; outline: none; transition: border-color 0.2s;"
                        placeholder="you@example.com">
                    @error('email') <p style="color: var(--accent); font-size: 0.8rem; mt: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 2rem;">
                    <label
                        style="display: block; color: var(--text-dim); margin-bottom: 0.5rem; font-size: 0.9rem;">Password</label>
                    <input type="password" name="password" required
                        style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff; outline: none; transition: border-color 0.2s;"
                        placeholder="••••••••">
                </div>

                <button type="submit" class="btn-primary"
                    style="width: 100%; padding: 1rem; border: none; font-weight: 600; cursor: pointer;">
                    Login
                </button>
            </form>

            <div style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-dim);">
                Don't have an account? <a href="{{ route('signup') }}"
                    style="color: var(--accent); text-decoration: none;">Sign Up</a>
            </div>
        </div>
    </div>
@endsection