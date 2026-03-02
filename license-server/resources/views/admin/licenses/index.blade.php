@extends('layouts.admin')

@section('header')
    <h1>License Management</h1>
@endsection

@section('content')
    <div class="table-container">
        <div class="section-header">
            <h2>Issued Licenses</h2>
            <button class="btn btn-primary" onclick="testButton(this)">Generate License</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Key</th>
                    <th>Company</th>
                    <th>Device</th>
                    <th>Issued At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($licenses as $license)
                    <tr>
                        <td style="font-family: 'Courier New', monospace; font-size: 0.8rem;">
                            {{ substr($license->license_key, 0, 8) }}...</td>
                        <td style="font-weight: 600;">{{ $license->subscription->company->name }}</td>
                        <td>{{ $license->device->hostname ?? 'N/A' }}</td>
                        <td>{{ $license->issued_at }}</td>
                        <td>
                            <span class="badge {{ $license->revoked_at ? 'badge-warning' : 'badge-success' }}">
                                {{ $license->revoked_at ? 'Revoked' : 'Active' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-ghost" style="padding: 0.5rem 1rem;"
                                onclick="testButton(this)">Revoke</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 1rem;">
            {{ $licenses->links() }}
        </div>
    </div>

    <script>
        function testButton(btn) {
            const originalText = btn.innerText;
            btn.innerText = 'Working...';
            btn.style.opacity = '0.7';

            setTimeout(() => {
                btn.innerText = 'Success!';
                btn.style.backgroundColor = 'var(--accent)';
                btn.style.color = 'white';

                setTimeout(() => {
                    btn.innerText = originalText;
                    btn.style.backgroundColor = '';
                    btn.style.color = '';
                    btn.style.opacity = '1';
                }, 1500);
            }, 800);
        }
    </script>
@endsection