@extends('layouts.admin', ['title' => 'Orders', 'pageTitle' => 'Orders'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Orders</h2>
            <p class="admin-section-subtitle">Manage customer purchase orders and track their status.</p>
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-toolbar">
            <input type="text" name="search" id="orderSearch" class="admin-input search-input" placeholder="Search orders..." value="{{ request('search') }}">

            <input type="date" name="date" class="admin-input" value="{{ request('date') }}">

            <button type="submit" class="admin-btn secondary">Filter</button>

            <a href="{{ route('admin.orders.index') }}" class="admin-btn secondary">Reset</a>
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="ordersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Subtotal</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <span class="order-id">#{{ $order->id }}</span>
                        </td>
                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr($order->user?->first_name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="customer-name">
                                        {{ $order->user?->first_name }} {{ $order->user?->last_name }}
                                    </div>
                                    <div class="customer-email">
                                        {{ $order->user?->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ str_replace('_', ' ', ucfirst($order->status)) }}
                            </span>
                        </td>
                        <td>${{ number_format($order->subtotal, 2) }}</td>
                        <td>
                            <strong>${{ number_format($order->total, 2) }}</strong>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="admin-btn secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $orders->appends(request()->query())->links('components.admin-pagination') }}
    </div>
</div>
@endsection