@extends('layouts.admin', ['title' => 'Coupons', 'pageTitle' => 'Coupons'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Coupons</h2>
            <p class="admin-section-subtitle">Manage discount codes and promotion rules.</p>
        </div>

        <div class="admin-toolbar">
            <input type="text" id="couponSearch" class="admin-input search-input" placeholder="Search coupons...">
            <a href="{{ route('admin.coupons.create') }}" class="admin-btn primary">Add Coupon</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="couponsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Min Order</th>
                    <th>Usage</th>
                    <th>Status</th>
                    <th>Valid Until</th>
                    <th style="width: 170px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td><span class="order-id">#{{ $coupon->id }}</span></td>
                        <td><strong>{{ $coupon->code }}</strong></td>
                        <td>
                            <span class="type-badge">
                                {{ ucfirst($coupon->discount_type) }}
                            </span>
                        </td>
                        <td>
                            @if($coupon->discount_type === 'percentage')
                                {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }}%
                            @else
                                ${{ number_format($coupon->discount_value, 2) }}
                            @endif
                        </td>
                        <td>{{ $coupon->min_order_amount ? '$' . number_format($coupon->min_order_amount, 2) : '-' }}</td>
                        <td>{{ $coupon->used_count ?? 0 }} / {{ $coupon->max_usage ?? '∞' }}</td>
                        <td>
                            <span class="status-badge {{ $coupon->is_active ? 'coupon-active' : 'coupon-inactive' }}">
                                {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $coupon->valid_until ? $coupon->valid_until->format('d M Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('admin.coupons.show', $coupon) }}" class="admin-btn secondary">View</a>
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="admin-btn secondary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-state">No coupons found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $coupons->links('components.admin-pagination') }}
    </div>
</div>
@endsection