@extends('layouts.admin', ['title' => 'Admin Dashboard', 'pageTitle' => 'Dashboard'])

@section('content')
@php
    $totalOrders = \App\Models\Order::count();
    $totalRentals = \App\Models\Rental::count();
    $totalInstruments = \App\Models\Instrument::count();
    $totalUsers = \App\Models\User::count();

    $totalVendors = \App\Models\User::role('vendor')->count();
    $pendingVendorApplications = \App\Models\VendorProfile::where('status', 'pending')->count();
    $approvedVendors = \App\Models\VendorProfile::where('status', 'approved')->count();

    $pendingOrders = \App\Models\Order::where('status', 'pending_payment')->count();
    $paidOrders = \App\Models\Order::where('status', 'paid')->count();
    $completedOrders = \App\Models\Order::where('status', 'completed')->count();

    $activeRentals = \App\Models\Rental::whereIn('status', ['approved', 'active'])->count();
    $returnedRentals = \App\Models\Rental::where('status', 'returned')->count();

    $supportMessages = \App\Models\ContactMessage::count();
    $paymentsCount = \App\Models\Payment::count();

    $latestOrders = \App\Models\Order::latest()->take(6)->get();
    $latestApplications = \App\Models\VendorProfile::with('user')->latest()->take(6)->get();
@endphp

<div class="real-dash-head">
    <div>
        <div class="real-dash-head__eyebrow">Administration</div>
        <h2 class="real-dash-head__title">Dashboard Overview</h2>
    </div>

    <div class="real-dash-head__actions">
        <a href="{{ route('admin.orders.index') }}" class="real-dash-btn real-dash-btn--dark">View Orders</a>
        <a href="{{ route('admin.vendor-applications.index') }}" class="real-dash-btn real-dash-btn--light">Review Applications</a>
    </div>
</div>

<div class="real-kpi-grid">
    <a href="{{ route('admin.orders.index') }}" class="real-kpi">
        <div class="real-kpi__top">
            <span class="real-kpi__label">Orders</span>
            <span class="real-kpi__icon">🧾</span>
        </div>
        <div class="real-kpi__value">{{ $totalOrders }}</div>
        <div class="real-kpi__meta">Pending {{ $pendingOrders }} · Paid {{ $paidOrders }}</div>
    </a>

    <a href="{{ route('admin.rentals.index') }}" class="real-kpi">
        <div class="real-kpi__top">
            <span class="real-kpi__label">Rentals</span>
            <span class="real-kpi__icon">🎵</span>
        </div>
        <div class="real-kpi__value">{{ $totalRentals }}</div>
        <div class="real-kpi__meta">Active {{ $activeRentals }} · Returned {{ $returnedRentals }}</div>
    </a>

    <a href="{{ route('admin.instruments.index') }}" class="real-kpi">
        <div class="real-kpi__top">
            <span class="real-kpi__label">Instruments</span>
            <span class="real-kpi__icon">🎸</span>
        </div>
        <div class="real-kpi__value">{{ $totalInstruments }}</div>
        <div class="real-kpi__meta">All inventory listings</div>
    </a>

    <a href="{{ route('admin.users.index') }}" class="real-kpi">
        <div class="real-kpi__top">
            <span class="real-kpi__label">Users</span>
            <span class="real-kpi__icon">👤</span>
        </div>
        <div class="real-kpi__value">{{ $totalUsers }}</div>
        <div class="real-kpi__meta">Customers and staff accounts</div>
    </a>
</div>

<div class="real-summary-grid">
    <div class="real-panel">
        <div class="real-panel__head">
            <div>
                <h3>Website's Current Status</h3>
            </div>
        </div>

        <div class="real-metric-list">
            <div class="real-metric-row">
                <span>Approved Vendors</span>
                <strong>{{ $approvedVendors }}</strong>
            </div>
            <div class="real-metric-row">
                <span>Pending Vendor Applications</span>
                <strong>{{ $pendingVendorApplications }}</strong>
            </div>
            <div class="real-metric-row">
                <span>Support Messages</span>
                <strong>{{ $supportMessages }}</strong>
            </div>
            <div class="real-metric-row">
                <span>Payments Recorded</span>
                <strong>{{ $paymentsCount }}</strong>
            </div>
            <div class="real-metric-row">
                <span>Completed Orders</span>
                <strong>{{ $completedOrders }}</strong>
            </div>
        </div>
    </div>

    <div class="real-panel">
        <div class="real-panel__head">
            <div>
                <h3>Management Shortcuts</h3>
            </div>
        </div>

        <div class="real-shortcuts">
            <a href="{{ route('admin.categories.index') }}" class="real-shortcut">
                <strong>Categories</strong>
                <span>Manage</span>
            </a>
            <a href="{{ route('admin.instruments.index') }}" class="real-shortcut">
                <strong>Instruments</strong>
                <span>Edit listings</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="real-shortcut">
                <strong>Users</strong>
                <span>View accounts</span>
            </a>
            <a href="{{ route('admin.vendors.index') }}" class="real-shortcut">
                <strong>Vendors</strong>
                <span>Manage sellers</span>
            </a>
            <a href="{{ route('admin.vendor-applications.index') }}" class="real-shortcut">
                <strong>Applications</strong>
                <span>Approve requests</span>
            </a>
            <a href="{{ route('admin.contact.index') }}" class="real-shortcut">
                <strong>Support</strong>
                <span>Review messages</span>
            </a>
        </div>
    </div>
</div>

<div class="real-main-grid">
    <div class="real-panel">
        <div class="real-panel__head">
            <div>
                <h3>Recent Orders</h3>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="real-panel__link">See all</a>
        </div>

        <div class="real-table-wrap">
            <table class="real-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestOrders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="real-badge real-badge--{{ $order->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="text-right">${{ number_format($order->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="real-empty-cell">No recent orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="real-panel">
        <div class="real-panel__head">
            <div>
                <h3>Latest Vendor Applications</h3>
            </div>
            <a href="{{ route('admin.vendor-applications.index') }}" class="real-panel__link">See all</a>
        </div>

        <div class="real-activity-list">
            @forelse($latestApplications as $application)
                <div class="real-activity-item">
                    <div class="real-activity-item__left">
                        <div class="real-activity-item__avatar">
                            {{ strtoupper(substr($application->shop_name ?? 'S', 0, 1)) }}
                        </div>
                        <div>
                            <div class="real-activity-item__title">{{ $application->shop_name }}</div>
                            <div class="real-activity-item__meta">
                                {{ $application->user?->first_name }} {{ $application->user?->last_name }}
                            </div>
                        </div>
                    </div>
                    <div class="real-activity-item__right">
                        <span class="real-badge real-badge--{{ $application->status }}">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="real-empty-box">No vendor applications yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection