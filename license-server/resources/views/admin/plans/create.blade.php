@extends('layouts.admin')

@section('header')
    <h1>Add Subscription Plan</h1>
@endsection

@section('content')
    <div class="table-container fade-in">
        <form action="{{ route('plans.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Plan Name</label>
                    <input type="text" name="name" required class="form-control"
                        style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Price (Monthly)</label>
                    <input type="number" step="0.01" name="price" required class="form-control"
                        style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Max Devices</label>
                    <input type="number" name="max_devices" required class="form-control"
                        style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim);">Offline Grace Period
                        (Days)</label>
                    <input type="number" name="offline_days" required class="form-control"
                        style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; background: var(--bg); border: 1px solid var(--border); color: var(--text-main);">
                </div>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-main); cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" checked style="width: 1.2rem; height: 1.2rem;">
                    Active Plan (Visible to public)
                </label>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('plans.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Plan</button>
            </div>
        </form>
    </div>
@endsection