@extends('layouts.vendor', ['title' => 'Order Details', 'pageTitle' => 'Order #'.$order->id])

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
                <span class="info-value">{{ $order->phone ?? $order->user?->phone ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Address</span>
                <span class="info-value">{{ $order->address ?? '-' }}</span>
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
                        {{ ucwords(str_replace('_', ' ', $order->status)) }}
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment</span>
                <span class="info-value">{{ ucfirst($order->payment->status ?? 'pending') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Created</span>
                <span class="info-value">{{ $order->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Update Status</h3>

        <form method="POST" action="{{ route('vendor.orders.status', $order) }}">
            @csrf
            @method('PATCH')

            <div class="admin-form-group">
                <label for="status">Order Status</label>
                <select name="status" id="status" class="admin-input">
                    @foreach(['paid','packed','shipped','completed'] as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>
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
    <h3 class="section-title">Your Items in this Order</h3>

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
                @foreach($vendorItems as $item)
                    <tr>
                        <td>{{ $item->instrument?->name ?? '-' }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>${{ number_format($item->unit_price, 2) }}</td>
                        <td><strong>${{ number_format($item->line_total, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection