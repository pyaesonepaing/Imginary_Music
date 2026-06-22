<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store" />
    <title>{{ $title ?? 'Vendor Panel' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
</head>
<body>

@php
    $vendor = auth()->user()->vendorProfile;
@endphp

<div class="admin">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">

        {{-- SHOP PROFILE --}}
        <div class="vendor-shop-box">

            {{-- Profile Image --}}
            @if(auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" class="vendor-avatar">
            @else
                <div class="vendor-avatar placeholder">
                    {{ strtoupper(substr($vendor->shop_name ?? auth()->user()->first_name ?? 'S', 0, 1)) }}
                </div>
            @endif

            {{-- Shop Name --}}
            <div class="vendor-shop-name">
                {{ $vendor->shop_name ?? 'Vendor Shop' }}
            </div>
        </div>

        {{-- NAV --}}
        <nav class="admin-nav">
            <a href="{{ route('vendor.dashboard') }}">Dashboard</a>
            <a href="{{ route('vendor.instruments.index') }}">My Instruments</a>
            <a href="{{ route('vendor.orders.index') }}">Orders</a>
            <a href="{{ route('vendor.earnings.index') }}">Earnings</a>
            <a href="{{ route('vendor.profile.edit') }}">Shop Settings</a>

            <div class="admin-nav-divider"></div>

            <a href="{{ route('home') }}">Go to Store</a>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="admin-logout-btn">Logout</button>
            </form>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="admin-main">

        @if(session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="admin-alert error">{{ session('error') }}</div>
        @endif

        @yield('content')

    </main>

</div>

<script src="{{ asset('assets/js/admin.js') }}"></script>
@push('scripts')
<script>
    setTimeout(() => {
        document.querySelectorAll('.rv-alert').forEach(el => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 3000);
</script>
@endpush
@stack('scripts')
</body>
</html>