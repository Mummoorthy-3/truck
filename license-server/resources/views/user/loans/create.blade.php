@extends('layouts.user')

@section('content')
    <div class="mb-8">
        <a href="{{ route('loans.index') }}"
            style="color: var(--accent); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Loans
        </a>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700;">Add Loan / EMI Record</h1>
    </div>

    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2.5rem; max-width: 600px;">
        <form action="{{ route('loans.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">VEHICLE</label>
                <select name="vehicle_id" required
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                    <option value="">Select Vehicle</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->registration_number }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">BANK
                    / FINANCIAL INSTITUTION</label>
                <input type="text" name="bank_name"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                    placeholder="e.g. HDFC Bank">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">PRINCIPAL
                        AMOUNT</label>
                    <input type="number" step="0.01" name="principal_amount" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">INTEREST
                        RATE (%)</label>
                    <input type="number" step="0.01" name="interest_rate" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">TENURE
                        (MONTHS)</label>
                    <input type="number" name="tenure_months" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">MONTHLY
                        EMI</label>
                    <input type="number" step="0.01" name="emi_amount" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
            </div>

            <div style="margin-bottom: 2.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">START
                    DATE</label>
                <input type="date" name="start_date" required value="{{ date('Y-m-d') }}"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 1rem;">
                Register Loan
            </button>
        </form>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection