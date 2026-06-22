@extends('layouts.admin', ['title' => 'Vendor Applications', 'pageTitle' => 'Vendor Applications'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Vendor Applications</h3>
            <p class="admin-section-subtitle">Review vendor requests from users.</p>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Shop Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr>
                        <td>#{{ $app->id }}</td>
                        <td>{{ $app->user?->first_name }} {{ $app->user?->last_name }}</td>
                        <td>{{ $app->shop_name }}</td>
                        <td>{{ ucfirst($app->status) }}</td>
                        <td>
                            <a href="{{ route('admin.vendor-applications.show', $app) }}" class="admin-btn secondary sm">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No applications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="admin-pagination-wrap">
        {{ $applications->links('components.admin-pagination') }}
    </div>
</div>
@endsection