@extends('layouts.user')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                Invoices</h1>
            <p style="color: var(--text-dim);">Manage your logistical billing and GST compliance.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Create Invoice
        </a>
    </div>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">INVOICE NO
                    </th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">CUSTOMER</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">DATE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">TOTAL AMOUNT
                    </th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">PAYMENT</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.2rem 1.5rem; font-weight: 600;">{{ $invoice->invoice_number }}</td>
                        <td style="padding: 1.2rem 1.5rem;">{{ $invoice->customer_name }}</td>
                        <td style="padding: 1.2rem 1.5rem;">{{ $invoice->invoice_date->format('d M Y') }}</td>
                        <td style="padding: 1.2rem 1.5rem;">₹{{ number_format($invoice->total_amount, 2) }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            @if($invoice->payment_status == 'paid')
                                <span
                                    style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Paid</span>
                            @elseif($invoice->payment_status == 'partial')
                                <span
                                    style="background: rgba(234, 179, 8, 0.1); color: #eab308; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Partial</span>
                            @else
                                <span
                                    style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Unpaid</span>
                            @endif
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="display: flex; gap: 0.8rem;">
                                <a href="{{ route('invoices.show', $invoice) }}" style="color: var(--accent);"><i
                                        class="fas fa-eye"></i></a>
                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background: none; border: none; color: #ef4444; cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: var(--text-dim);">
                            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;">📄</div>
                            <p>No invoices found. Generate your first invoice.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection