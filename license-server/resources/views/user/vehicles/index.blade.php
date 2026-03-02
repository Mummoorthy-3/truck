@extends('layouts.user')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">Fleet
                Management</h1>
            <p style="color: var(--text-dim);">Manage your vehicles and monitor compliance.</p>
        </div>
        <a href="{{ route('vehicles.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Add Vehicle
        </a>
    </div>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">REGISTRATION
                        NO</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">MODEL</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">RC EXPIRY</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">INSURANCE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">STATUS</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                    <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.2rem 1.5rem; font-weight: 600;">{{ $vehicle->registration_number }}</td>
                        <td style="padding: 1.2rem 1.5rem;">{{ $vehicle->model ?? '–' }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <span style="display: flex; flex-direction: column;">
                                <span>{{ $vehicle->rc_expiry ? $vehicle->rc_expiry->format('d M Y') : '–' }}</span>
                                @if($vehicle->rc_expiry && $vehicle->rc_expiry->isPast())
                                    <small style="color: #ef4444;">Expired</small>
                                @endif
                            </span>
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            {{ $vehicle->insurance_expiry ? $vehicle->insurance_expiry->format('d M Y') : '–' }}
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            @if($vehicle->is_active)
                                <span
                                    style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Active</span>
                            @else
                                <span
                                    style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 0.4rem 0.8rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600;">Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="display: flex; gap: 0.8rem;">
                                <a href="{{ route('vehicles.edit', $vehicle) }}" style="color: var(--accent);"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background: none; border: none; color: #ef4444; cursor: pointer;"
                                        onclick="return confirm('Remove this vehicle?')">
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
                            <p>No vehicles found. Add your first vehicle to get started.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection