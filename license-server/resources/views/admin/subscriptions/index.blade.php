@extends('layouts.admin')

@section('header')
    <h1>Subscription Management</h1>
@endsection

@section('content')
    <div class="table-container">
        <div class="section-header">
            <h2>All Subscriptions</h2>
            <button class="btn btn-primary" onclick="testButton(this)">Create New Subscription</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Company</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Starts At</th>
                    <th>Expires At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subscriptions as $sub)
                    <tr>
                        <td>#{{ $sub->id }}</td>
                        <td style="font-weight: 600;">{{ $sub->company->name }}</td>
                        <td>{{ $sub->plan->name }}</td>
                        <td>
                            <span class="badge {{ $sub->status === 'active' ? 'badge-success' : 'badge-warning' }}">
                                {{ $sub->status }}
                            </span>
                        </td>
                        <td>{{ $sub->starts_at }}</td>
                        <td>{{ $sub->expires_at }}</td>
                        <td>
                            <button class="btn btn-ghost" style="padding: 0.5rem 1rem;"
                                onclick="testButton(this)">Manage</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 1rem;">
            {{ $subscriptions->links() }}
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