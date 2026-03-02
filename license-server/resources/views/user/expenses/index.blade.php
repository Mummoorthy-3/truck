@extends('layouts.user')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                Expenses & ROI</h1>
            <p style="color: var(--text-dim);">Track your operational costs and vehicle profitability.</p>
        </div>
        <a href="{{ route('expenses.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Add Expense
        </a>
    </div>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">DATE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">CATEGORY</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">VEHICLE /
                        DRIVER</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">DESCRIPTION
                    </th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">AMOUNT</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.2rem 1.5rem;">{{ $expense->expense_date->format('d M Y') }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <span
                                style="background: rgba(99, 102, 241, 0.1); color: var(--accent); padding: 0.3rem 0.6rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600;">{{ $expense->category }}</span>
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="display: flex; flex-direction: column;">
                                <span
                                    style="font-weight: 600;">{{ $expense->vehicle ? $expense->vehicle->registration_number : 'General' }}</span>
                                @if($expense->driver)
                                    <small style="color: var(--text-dim);">By: {{ $expense->driver->name }}</small>
                                @endif
                            </div>
                        </td>
                        <td style="padding: 1.2rem 1.5rem; color: var(--text-dim); font-size: 0.9rem;">
                            {{ Str::limit($expense->description, 30) }}</td>
                        <td style="padding: 1.2rem 1.5rem; font-weight: 700; color: #ef4444;">
                            ₹{{ number_format($expense->amount, 2) }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST">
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
                            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;">💸</div>
                            <p>No expenses recorded yet. Log your costs to track ROI.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection