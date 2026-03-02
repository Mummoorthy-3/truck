@extends('layouts.admin')

@section('header')
    <h1>Company Management</h1>
@endsection

@section('content')
    <div class="table-container">
        <div class="section-header">
            <h2>All Companies</h2>
            <button class="btn btn-primary" onclick="testButton(this)">Add New Company</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subscriptions</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $company)
                    <tr>
                        <td style="font-weight: 600;">{{ $company->name }}</td>
                        <td>{{ $company->email }}</td>
                        <td>{{ $company->phone }}</td>
                        <td>{{ $company->subscriptions_count }}</td>
                        <td>
                            <span class="badge {{ $company->is_active ? 'badge-success' : 'badge-warning' }}">
                                {{ $company->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-ghost" style="padding: 0.5rem 1rem;" onclick="testButton(this)">Edit</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 1rem;">
            {{ $companies->links() }}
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