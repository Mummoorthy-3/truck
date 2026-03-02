@extends('layouts.user')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">Driver
                Management</h1>
            <p style="color: var(--text-dim);">Manage your drivers and license compliance.</p>
        </div>
        <a href="{{ route('drivers.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Add Driver
        </a>
    </div>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">DRIVER NAME
                    </th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">LICENSE NO
                    </th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">EXPIRY</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">PHONE</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">SALARY</th>
                    <th style="padding: 1.5rem; color: var(--text-dim); font-weight: 600; font-size: 0.9rem;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($drivers as $driver)
                    <tr style="border-bottom: 1px solid var(--border); transition: background 0.2s;"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.2rem 1.5rem; font-weight: 600;">{{ $driver->name }}</td>
                        <td style="padding: 1.2rem 1.5rem;">{{ $driver->license_number }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <span style="display: flex; flex-direction: column;">
                                <span>{{ $driver->license_expiry ? $driver->license_expiry->format('d M Y') : '–' }}</span>
                                @if($driver->license_expiry && $driver->license_expiry->isPast())
                                    <small style="color: #ef4444;">Expired</small>
                                @endif
                            </span>
                        </td>
                        <td style="padding: 1.2rem 1.5rem;">{{ $driver->phone ?? '–' }}</td>
                        <td style="padding: 1.2rem 1.5rem;">₹{{ number_format($driver->salary, 2) }}</td>
                        <td style="padding: 1.2rem 1.5rem;">
                            <div style="display: flex; gap: 0.8rem;">
                                <a href="{{ route('drivers.edit', $driver) }}" style="color: var(--accent);"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('drivers.destroy', $driver) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background: none; border: none; color: #ef4444; cursor: pointer;"
                                        onclick="return confirm('Remove driver records?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: var(--text-dim);">
                            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;">👨‍✈️</div>
                            <p>No drivers found. Recruit your first driver to get started.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection