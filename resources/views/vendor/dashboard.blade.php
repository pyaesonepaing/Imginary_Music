@extends('layouts.vendor', ['title' => 'Vendor Dashboard', 'pageTitle' => 'Dashboard'])

@section('content')
<div class="admin-stats">
    <div class="admin-card stat-card">
        <div class="stat-label">My Instruments</div>
        <div class="stat-value">{{ \App\Models\Instrument::whereNotNull('vendor_id')->count() }}</div>
    </div>

    <div class="admin-card stat-card">
        <div class="stat-label">My Orders</div>
        <div class="stat-value">{{ $orderCount ?? 0 }}</div>
    </div>
</div>

<div class="admin-card" style="margin-top:20px;">
    <h2 style="font-size:20px;font-weight:800;margin-bottom:12px;">Quick Actions</h2>

    <div class="quick-links">
        <a class="admin-btn primary" href="{{ route('vendor.instruments.create') }}">Add Instrument</a>
        <a class="admin-btn primary" href="{{ route('vendor.instruments.index') }}">Manage Instruments</a>
        <a class="admin-btn primary" href="{{ route('vendor.orders.index') }}">View Orders</a>
    </div>
</div>
@endsection