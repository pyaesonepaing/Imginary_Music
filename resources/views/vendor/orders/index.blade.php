@extends('layouts.vendor', ['title' => 'Vendor Orders', 'pageTitle' => 'Orders'])

@section('content')
<div class="admin-card">
    <h2 style="font-size:20px;font-weight:800;margin-bottom:18px;">Orders for My Instruments</h2>

    <form method="GET" action="{{ route('vendor.orders.index') }}" style="margin-bottom:15px; display:flex; gap:10px;">
        <input type="date" name="date" class="admin-input" value="{{ request('date') }}">

        <button type="submit" class="admin-btn secondary">Filter</button>

        <a href="{{ route('vendor.orders.index') }}" class="admin-btn secondary">Reset</a>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user?->first_name }} {{ $order->user?->last_name }}</td>
                    <td>{{ $order->status }}</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:18px;">
        {{ $orders->appends(request()->query())->links() }}
    </div>
</div>
@endsection