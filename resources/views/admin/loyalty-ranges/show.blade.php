@extends('layouts.admin', ['title' => 'Loyalty Range Details', 'pageTitle' => 'Loyalty Range #'.$range->id])

@section('content')
<div class="admin-card">
    <div class="info-list">
        <div class="info-row">
            <span class="info-label">Action Type</span>
            <span class="info-value">
                <span class="type-badge">{{ ucfirst($range->action_type) }}</span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Minimum Amount</span>
            <span class="info-value">${{ number_format($range->min_amount, 2) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Maximum Amount</span>
            <span class="info-value">{{ $range->max_amount !== null ? '$' . number_format($range->max_amount, 2) : 'No Limit' }}</span>
        </div>

        <div class="info-row total-row">
            <span class="info-label">Points Awarded</span>
            <span class="info-value">{{ number_format($range->points_awarded, 2) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">
                <span class="status-badge {{ $range->is_active ? 'coupon-active' : 'coupon-inactive' }}">
                    {{ $range->is_active ? 'Active' : 'Inactive' }}
                </span>
            </span>
        </div>
    </div>

    <div class="form-actions" style="margin-top: 20px;">
        <a href="{{ route('admin.loyalty_ranges.edit', $range) }}" class="admin-btn primary">Edit</a>
        <a href="{{ route('admin.loyalty_ranges.index') }}" class="admin-btn secondary">Back</a>

        <form method="POST" action="{{ route('admin.loyalty_ranges.destroy', $range) }}" onsubmit="return confirm('Delete this range?')" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-btn danger">Delete</button>
        </form>
    </div>
</div>
@endsection