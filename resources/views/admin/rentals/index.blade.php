@extends('layouts.admin', ['title' => 'Rentals', 'pageTitle' => 'Rentals'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Rentals</h2>
            <p class="admin-section-subtitle">Track rental requests, dates, totals, and current status.</p>
        </div>

        <form method="GET" action="{{ route('admin.rentals.index') }}" class="admin-toolbar">
            <input type="text" name="search" id="rentalSearch" class="admin-input search-input" placeholder="Search rentals..." value="{{ request('search') }}">

            <input type="date" name="start_date" class="admin-input" value="{{ request('start_date') }}">

            <input type="date" name="end_date" class="admin-input" value="{{ request('end_date') }}">

            <button type="submit" class="admin-btn secondary">Filter</button>
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="rentalsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total</th>
                    <th style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentals as $rental)
                    <tr>
                        <td>
                            <span class="order-id">#{{ $rental->id }}</span>
                        </td>
                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr($rental->user?->first_name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="customer-name">
                                        {{ $rental->user?->first_name }} {{ $rental->user?->last_name }}
                                    </div>
                                    <div class="customer-email">
                                        {{ $rental->user?->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge rental-status rental-{{ $rental->status }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</td>
                        <td>
                            <strong>${{ number_format($rental->total, 2) }}</strong>
                        </td>
                        <td>
                            <a href="{{ route('admin.rentals.show', $rental) }}" class="admin-btn secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No rentals found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $rentals->appends(request()->query())->links('components.admin-pagination') }}
    </div>
</div>
@endsection