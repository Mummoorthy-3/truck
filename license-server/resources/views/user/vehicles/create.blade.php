@extends('layouts.user')

@section('content')
    <div class="mb-8">
        <a href="{{ route('vehicles.index') }}"
            style="color: var(--accent); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Fleet
        </a>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700;">Add New Vehicle</h1>
    </div>

    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2.5rem; max-width: 600px;">
        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">REGISTRATION
                    NUMBER</label>
                <input type="text" name="registration_number" required
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff; outline: none; transition: border-color 0.2s;"
                    onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'"
                    placeholder="e.g. MH 12 AB 1234">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">MODEL
                    / TYPE</label>
                <input type="text" name="model"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                    placeholder="e.g. Tata Prima">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">RC
                        EXPIRY</label>
                    <input type="date" name="rc_expiry"
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">INSURANCE
                        EXPIRY</label>
                    <input type="date" name="insurance_expiry"
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 1rem;">
                Register Vehicle
            </button>
        </form>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection