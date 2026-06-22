<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store" />
    <title>{{ $title ?? 'Admin Panel' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
</head>
<body>

<div class="admin">
    <aside class="admin-sidebar">

        {{-- ADMIN PROFILE --}}
        <div class="vendor-shop-box admin-shop-box">
            @if(auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" class="vendor-avatar" alt="Admin">
            @else
                <div class="vendor-avatar placeholder">
                    {{ strtoupper(substr(auth()->user()->first_name ?? 'A', 0, 1)) }}
                </div>
            @endif

            <div class="vendor-shop-name admin-shop-name">
                {{ auth()->user()->first_name ?? 'Admin' }} {{ auth()->user()->last_name ?? '' }}
            </div>

            <div class="vendor-shop-role admin-shop-role">
                Administrator
            </div>
        </div>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('profile.edit') }}">My Profile</a>
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="{{ route('admin.instruments.index') }}">Instruments</a>
            <a href="{{ route('admin.orders.index') }}">Orders</a>
            <a href="{{ route('admin.rentals.index') }}">Rentals</a>
            <a href="{{ route('admin.payments.index') }}">Payments</a>
            <a href="{{ route('admin.refunds.index') }}">Refund Requests</a>
            <a href="{{ route('admin.returns.index') }}">Returns</a>
            <a href="{{ route('admin.coupons.index') }}">Coupons</a>
            <a href="{{ route('admin.loyalty_ranges.index') }}">Loyalty Ranges</a>
            <a href="{{ route('admin.contact.index') }}">Contact Messages</a>

            <div class="admin-nav-divider"></div>

            <a href="{{ route('home') }}">Go to Main Website</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-logout-btn">Logout</button>
            </form>
        </nav>
    </aside>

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