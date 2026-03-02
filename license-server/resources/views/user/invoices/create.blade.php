@extends('layouts.user')

@section('content')
    <div class="mb-8">
        <a href="{{ route('invoices.index') }}"
            style="color: var(--accent); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Invoices
        </a>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700;">Create New Invoice</h1>
    </div>

    <div
        style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2.5rem; max-width: 600px;">
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">INVOICE
                    NUMBER</label>
                <input type="text" name="invoice_number" required
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                    placeholder="e.g. INV-2024-001">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">CUSTOMER
                    NAME / COMPANY</label>
                <input type="text" name="customer_name" required
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                    placeholder="e.g. Acme Logistics">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">FREIGHT
                        AMOUNT</label>
                    <input type="number" step="0.01" name="freight_amount" id="freight" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                        placeholder="0.00">
                </div>
                <div>
                    <label
                        style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">GST
                        AMOUNT (18%)</label>
                    <input type="number" step="0.01" name="gst_amount" id="gst" required
                        style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;"
                        placeholder="0.00">
                </div>
            </div>

            <div style="margin-bottom: 2.5rem;">
                <label
                    style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.9rem; font-weight: 600;">INVOICE
                    DATE</label>
                <input type="date" name="invoice_date" required value="{{ date('Y-m-d') }}"
                    style="width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 1rem;">
                Generate GST Invoice
            </button>
        </form>
    </div>

    <script>
        document.getElementById('freight').addEventListener('input', function () {
            const freight = parseFloat(this.value) || 0;
            document.getElementById('gst').value = (freight * 0.18).toFixed(2);
        });
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection