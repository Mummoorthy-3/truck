@extends('layouts.user')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">Lorry
                Receipts (LR)</h1>
            <p style="color: var(--text-dim);">Track your shipments and transit documents.</p>
        </div>
        <a href="{{ route('lorry-receipts.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Generate LR
        </a>
    </div>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">LR NO</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">CONSIGNOR /
                        CONSIGNEE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ROUTE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">VEHICLE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">STATUS</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($receipts as $lr)
                    <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.2rem 1.5rem; font-weight: 600;">{{ $lr->lr_number }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="display: flex; flex-direction: column;">
                                <span style="font-size: 0.9rem;">{{ $lr->consignor_name }}</span>
                                <small style="color: var(--text-dim);">To: {{ $lr->consignee_name }}</small>
                            </div>
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="font-size: 0.85rem;">
                                <i class="fas fa-map-marker-alt" style="color: #ef4444;"></i> {{ $lr->origin }}<br>
                                <i class="fas fa-location-arrow" style="color: #22c55e;"></i> {{ $lr->destination }}
                            </div>
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            {{ $lr->vehicle ? $lr->vehicle->registration_number : '–' }}
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            @php
                                $statusColors = [
                                    'pending' => ['#94a3b8', 'rgba(148, 163, 184, 0.1)'],
                                    'in_transit' => ['#6366f1', 'rgba(99, 102, 241, 0.1)'],
                                    'delivered' => ['#22c55e', 'rgba(34, 197, 94, 0.1)'],
                                    'cancelled' => ['#ef4444', 'rgba(239, 68, 68, 0.1)'],
                                ];
                                $color = $statusColors[$lr->status] ?? ['#fff', 'transparent'];
                            @endphp
                            <span
                                style="background: {{ $color[1] }}; color: {{ $color[0] }}; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">
                                {{ ucfirst(str_replace('_', ' ', $lr->status)) }}
                            </span>
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="display: flex; gap: 0.8rem;">
                                <a href="#" style="color: var(--accent);"><i class="fas fa-print"></i></a>
                                <form action="{{ route('lorry-receipts.destroy', $lr) }}" method="POST">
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
                            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;">🚛</div>
                            <p>No Lorry Receipts found. Start a new shipment track.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection