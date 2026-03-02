@extends('layouts.user')

@section('content')
    <div class="mb-8">
        <a href="{{ route('drivers.index') }}"
            style="color: var(--accent); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Drivers
        </a>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700;">Onboard New Driver</h1>
    </div>

    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2.5rem; max-width: 600px;">
        <form action="{{ route('drivers.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">FULL
                    NAME</label>
                <input type="text" name="name" required
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff; outline: none;"
                    placeholder="e.g. John Doe">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">LICENSE
                    NUMBER</label>
                <input type="text" name="license_number" required
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                    placeholder="e.g. DL-1234567890">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">LICENSE
                        EXPIRY</label>
                    <input type="date" name="license_expiry"
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">MONTHLY
                        SALARY</label>
                    <input type="number" name="salary"
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                        placeholder="e.g. 25000">
                </div>
            </div>

            <div style="margin-bottom: 2.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">PHONE
                    NUMBER</label>
                <input type="text" name="phone"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                    placeholder="e.g. +91 9876543210">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 1rem;">
                Add Driver Record
            </button>
        </form>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection