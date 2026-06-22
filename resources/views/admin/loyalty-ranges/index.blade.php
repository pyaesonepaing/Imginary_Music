@extends('layouts.admin', ['title' => 'Loyalty Ranges', 'pageTitle' => 'Loyalty Ranges'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Loyalty Point Ranges</h2>
            <p class="admin-section-subtitle">Manage point earning rules for purchases and rentals.</p>
        </div>

        <div class="admin-toolbar">
            <input type="text" id="rangeSearch" class="admin-input search-input" placeholder="Search ranges...">
            <a href="{{ route('admin.loyalty_ranges.create') }}" class="admin-btn primary">Add Range</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="rangesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Action Type</th>
                    <th>Min Amount</th>
                    <th>Max Amount</th>
                    <th>Points</th>
                    <th>Status</th>
                    <th style="width: 170px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ranges as $range)
                    <tr>
                        <td><span class="order-id">#{{ $range->id }}</span></td>
                        <td>
                            <span class="type-badge">
                                {{ ucfirst($range->action_type) }}
                            </span>
                        </td>
                        <td>${{ number_format($range->min_amount, 2) }}</td>
                        <td>{{ $range->max_amount !== null ? '$' . number_format($range->max_amount, 2) : 'No Limit' }}</td>
                        <td><strong>{{ number_format($range->points_awarded, 2) }}</strong></td>
                        <td>
                            <span class="status-badge {{ $range->is_active ? 'coupon-active' : 'coupon-inactive' }}">
                                {{ $range->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.loyalty_ranges.show', $range) }}" class="admin-btn secondary">View</a>
                            <a href="{{ route('admin.loyalty_ranges.edit', $range) }}" class="admin-btn secondary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No loyalty ranges found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $ranges->links('components.admin-pagination') }}
    </div>
</div>
@endsection