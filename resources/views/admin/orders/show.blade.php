@extends('layouts.admin', ['title' => 'Order Details', 'pageTitle' => 'Order #'.$order->id])

@section('content')
<div class="order-top-grid">
    <div class="admin-card">
        <h3 class="section-title">Customer Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Name</span>
                <span class="info-value">{{ $order->user?->first_name }} {{ $order->user?->last_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $order->user?->email ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone</span>
                <span class="info-value">{{ $order->user?->phone ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Region</span>
                <span class="info-value">{{ $order->user?->region ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Order Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge status-{{ $order->status }}">
                        {{ str_replace('_', ' ', ucfirst($order->status)) }}
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Subtotal</span>
                <span class="info-value">${{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Shipping</span>
                <span class="info-value">${{ number_format($order->shipping_fee, 2) }}</span>
            </div>
            <div class="info-row total-row">
                <span class="info-label">Total</span>
                <span class="info-value">${{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Update Status</h3>

        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
            @csrf
            @method('PATCH')

            <div class="admin-form-group">
                <label for="status">Order Status</label>
                <select name="status" id="status" class="admin-input">
                    @foreach(['pending_payment','paid','packed','shipped','completed','cancelled'] as $s)
                        <option value="{{ $s }}" @selected($order->status == $s)>
                            {{ ucwords(str_replace('_', ' ', $s)) }}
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
            <h3 class="section-title">Order Items</h3>
            <p class="admin-section-subtitle">All instruments included in this order.</p>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Instrument</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->items as $item)
                    <tr>
                        <td>{{ $item->instrument?->name ?? '-' }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>${{ number_format($item->unit_price, 2) }}</td>
                        <td><strong>${{ number_format($item->line_total, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">No order items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($order->payment)
<div class="admin-card" style="margin-top:20px;">
    <h3 class="section-title">Payment Information</h3>

    <div class="info-list">
        <div class="info-row">
            <span class="info-label">Method</span>
            <span class="info-value">{{ ucfirst($order->payment->method) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">
                <span class="status-badge payment-status payment-{{ $order->payment->status }}">
                    {{ ucfirst($order->payment->status) }}
                </span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Amount</span>
            <span class="info-value">${{ number_format($order->payment->amount, 2) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Reference</span>
            <span class="info-value">{{ $order->payment->reference ?? '-' }}</span>
        </div>
    </div>
</div>
@endif
@endsection