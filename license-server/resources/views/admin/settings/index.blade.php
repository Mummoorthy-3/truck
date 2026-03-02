@extends('layouts.admin')

@section('header')
    <h1>System Settings</h1>
@endsection

@section('content')
    <div class="table-container fade-in">
        <div class="section-header">
            <h2>Payment Gateway Configuration</h2>
        </div>

        @if (session('success'))
            <div
                style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Active Gateway</label>
                <select name="active_gateway" class="form-control"
                    style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                    <option value="razorpay" {{ ($settings['active_gateway'] ?? '') == 'razorpay' ? 'selected' : '' }}>
                        Razorpay</option>
                    <option value="paytm" {{ ($settings['active_gateway'] ?? '') == 'paytm' ? 'selected' : '' }}>Paytm
                    </option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <!-- Razorpay Settings -->
                <div
                    style="background: var(--surface-accent); padding: 1.5rem; border-radius: 0.75rem; border: 1px solid var(--border);">
                    <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit';">Razorpay Credentials</h3>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Key ID</label>
                        <input type="text" name="razorpay_key" value="{{ $settings['razorpay_key'] ?? '' }}"
                            style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Key Secret</label>
                        <input type="password" name="razorpay_secret" value="{{ $settings['razorpay_secret'] ?? '' }}"
                            style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                    </div>
                </div>

                <!-- Paytm Settings -->
                <div
                    style="background: var(--surface-accent); padding: 1.5rem; border-radius: 0.75rem; border: 1px solid var(--border);">
                    <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit';">Paytm Credentials</h3>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Merchant ID</label>
                        <input type="text" name="paytm_merchant_id" value="{{ $settings['paytm_merchant_id'] ?? '' }}"
                            style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Merchant Key</label>
                        <input type="password" name="paytm_merchant_key" value="{{ $settings['paytm_merchant_key'] ?? '' }}"
                            style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
@endsection