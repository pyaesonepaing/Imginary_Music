@extends('layouts.admin', ['title' => 'Coupon Details', 'pageTitle' => 'Coupon '.$coupon->code])

@section('content')
<div class="admin-card">
    <div class="info-list">
        <div class="info-row">
            <span class="info-label">Coupon Code</span>
            <span class="info-value"><strong>{{ $coupon->code }}</strong></span>
        </div>

        <div class="info-row">
            <span class="info-label">Discount Type</span>
            <span class="info-value">
                <span class="type-badge">{{ ucfirst($coupon->discount_type) }}</span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Discount Value</span>
            <span class="info-value">
                @if($coupon->discount_type === 'percentage')
                    {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }}%
                @else
                    ${{ number_format($coupon->discount_value, 2) }}
                @endif
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Minimum Order</span>
            <span class="info-value">{{ $coupon->min_order_amount ? '$' . number_format($coupon->min_order_amount, 2) : '-' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Used Count</span>
            <span class="info-value">{{ $coupon->used_count ?? 0 }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Max Usage</span>
            <span class="info-value">{{ $coupon->max_usage ?? 'Unlimited' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">
                <span class="status-badge {{ $coupon->is_active ? 'coupon-active' : 'coupon-inactive' }}">
                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Valid From</span>
            <span class="info-value">{{ $coupon->valid_from ? $coupon->valid_from->format('d M Y') : '-' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Valid Until</span>
            <span class="info-value">{{ $coupon->valid_until ? $coupon->valid_until->format('d M Y') : '-' }}</span>
        </div>
    </div>

    <div class="form-actions" style="margin-top: 20px;">
        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="admin-btn primary">Edit</a>
        <a href="{{ route('admin.coupons.index', $coupon) }}" class="admin-btn secondary">Back</a>

        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete this coupon?')" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-btn danger">Delete</button>
        </form>
    </div>
</div>
@endsection