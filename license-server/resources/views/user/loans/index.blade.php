@extends('layouts.user')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">Vehicle
                EMI & Loans</h1>
            <p style="color: var(--text-dim);">Track your financing and repayment schedules.</p>
        </div>
        <a href="{{ route('loans.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Add Loan
        </a>
    </div>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">VEHICLE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">BANK /
                        INSTITUTION</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">EMI AMOUNT
                    </th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">PRINCIPAL</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">STATUS</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.2rem 1.5rem; font-weight: 600;">
                            {{ $loan->vehicle ? $loan->vehicle->registration_number : '–' }}</td>
                        <td style="padding: 1.2rem 1.5rem;">{{ $loan->bank_name ?? '–' }}</td>
                        <td style="padding: 1.2rem 1.5rem; font-weight: 700; color: #f8fafc;">
                            ₹{{ number_format($loan->emi_amount, 2) }}</td>
                        <td style="padding: 1.2rem 1.5rem; color: var(--text-dim);">
                            ₹{{ number_format($loan->principal_amount, 2) }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            @if($loan->status == 'active')
                                <span
                                    style="background: rgba(99, 102, 241, 0.1); color: var(--accent); padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Active</span>
                            @else
                                <span
                                    style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Closed</span>
                            @endif
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <form action="{{ route('loans.destroy', $loan) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: var(--text-dim);">
                            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;">🏦</div>
                            <p>No active loans found. Record your vehicle financing here.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection