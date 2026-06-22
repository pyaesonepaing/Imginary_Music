@extends('layouts.admin', ['title' => 'Refund Details', 'pageTitle' => 'Refund Request #'.$refundRequest->id])

@section('content')
<div class="order-top-grid">
    <div class="admin-card">
        <h3 class="section-title">Customer Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Name</span>
                <span class="info-value">
                    {{ $refundRequest->user?->first_name }} {{ $refundRequest->user?->last_name }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $refundRequest->user?->email ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Refund Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge refund-status refund-{{ $refundRequest->status }}">
                        {{ ucfirst($refundRequest->status) }}
                    </span>
                </span>
            </div>

            <div class="info-row total-row">
                <span class="info-label">Amount</span>
                <span class="info-value">${{ number_format($refundRequest->amount, 2) }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Type</span>
                <span class="info-value">
                    @if($refundRequest->order_id)
                        <span class="type-badge">Order</span>
                    @elseif($refundRequest->rental_id)
                        <span class="type-badge">Rental</span>
                    @else
                        <span class="type-badge">Unknown</span>
                    @endif
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Created At</span>
                <span class="info-value">{{ $refundRequest->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Update Status</h3>

        <form method="POST" action="{{ route('admin.refunds.status', $refundRequest) }}">
            @csrf
            @method('PATCH')

            <div class="admin-form-group">
                <label for="status">Refund Status</label>
                <select name="status" id="status" class="admin-input">
                    @foreach(['pending','approved','rejected','paid'] as $s)
                        <option value="{{ $s }}" @selected($refundRequest->status == $s)>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="admin-btn primary">Save Changes</button>
        </form>
    </div>
</div>

<div class="admin-card" style="margin-top:20px;">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Reason</h3>
            <p class="admin-section-subtitle">Customer explanation for the refund request.</p>
        </div>
    </div>

    <div class="reason-box">
        {{ $refundRequest->reason ?: 'No reason provided.' }}
    </div>
</div>

<div class="admin-card" style="margin-top:20px;">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Reference Details</h3>
            <p class="admin-section-subtitle">Linked order or rental related to this refund.</p>
        </div>
    </div>

    <div class="info-list">
        @if($refundRequest->order)
            <div class="info-row">
                <span class="info-label">Reference Type</span>
                <span class="info-value"><span class="type-badge">Order</span></span>
            </div>
            <div class="info-row">
                <span class="info-label">Order ID</span>
                <span class="info-value">#{{ $refundRequest->order->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Order Total</span>
                <span class="info-value">${{ number_format($refundRequest->order->total, 2) }}</span>
            </div>
        @elseif($refundRequest->rental)
            <div class="info-row">
                <span class="info-label">Reference Type</span>
                <span class="info-value"><span class="type-badge">Rental</span></span>
            </div>
            <div class="info-row">
                <span class="info-label">Rental ID</span>
                <span class="info-value">#{{ $refundRequest->rental->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Rental Total</span>
                <span class="info-value">${{ number_format($refundRequest->rental->total, 2) }}</span>
            </div>
        @else
            <div class="empty-state" style="text-align:left; padding: 0;">
                No linked order or rental.
            </div>
        @endif
    </div>
</div>
@endsection