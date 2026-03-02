@extends('layouts.user')

@section('content')
    <div class="mb-8">
        <a href="{{ route('expenses.index') }}"
            style="color: var(--accent); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Expenses
        </a>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700;">Record Expense</h1>
    </div>

    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2.5rem; max-width: 600px;">
        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">AMOUNT</label>
                    <input type="number" step="0.01" name="amount" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">CATEGORY</label>
                    <select name="category" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                        <option value="Fuel">Fuel</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Toll">Toll</option>
                        <option value="Repair">Repair</option>
                        <option value="Tyre">Tyre</option>
                        <option value="Salary">Salary</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">VEHICLE
                    (OPTIONAL)</label>
                <select name="vehicle_id"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
                    <option value="">Select Vehicle</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->registration_number }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">DESCRIPTION</label>
                <input type="text" name="description"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
            </div>

            <div style="margin-bottom: 2.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">DATE</label>
                <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 1rem;">
                Save Expense
            </button>
        </form>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection