@extends('layouts.store', ['title' => 'Help Center'])

@section('content')
<div class="rv-container page-wrap">
    <section class="help-hero">
        <div class="help-hero__content">
            <span class="page-badge">Help Center</span>
            <h1>How can we help you today?</h1>
            <p>
                Find quick answers about shopping, rentals, returns, refunds, loyalty points,
                vendor support, and account management.
            </p>

            <div class="help-hero__actions">
                <a href="{{ route('contact') }}" class="btn-main">Contact Support</a>
                <a href="{{ route('faq') }}" class="btn-ghost">View FAQ</a>
            </div>
        </div>

        <div class="help-hero__side">
            <div class="help-stat-card">
                <strong>Fast Support</strong>
                <span>Friendly help for orders, rentals, and account issues.</span>
            </div>
            <div class="help-stat-card">
                <strong>Easy Guidance</strong>
                <span>Clear steps for buying, renting, returns, and loyalty rewards.</span>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="help-grid">
            <div class="help-card">
                <div class="help-card__icon">🛒</div>
                <h3>Shopping Help</h3>
                <p>Learn how to browse instruments, add items to cart, and complete checkout smoothly.</p>
                <a href="{{ route('instruments.index') }}">Browse Instruments</a>
            </div>

            <div class="help-card">
                <div class="help-card__icon">🎼</div>
                <h3>Rental Help</h3>
                <p>Understand rental periods, approval flow, payments, returns, and rental status updates.</p>
                <a href="{{ route('customer.rentals.index') }}">My Rentals</a>
            </div>

            <div class="help-card">
                <div class="help-card__icon">↩️</div>
                <h3>Refund & Return Help</h3>
                <p>See when refund requests are allowed and how return requests are processed.</p>
                <a href="{{ route('faq') }}">Read Policies</a>
            </div>

            <div class="help-card">
                <div class="help-card__icon">👤</div>
                <h3>Account Help</h3>
                <p>Manage your profile, password, wishlist, orders, rentals, and loyalty balance.</p>
                <a href="{{ route('profile.edit') }}">Manage Profile</a>
            </div>

            <div class="help-card">
                <div class="help-card__icon">⭐</div>
                <h3>Loyalty Points</h3>
                <p>Track your points, see earned rewards, and understand how loyalty discounts work.</p>
                <a href="{{ route('customer.loyalty.index') }}">View Loyalty</a>
            </div>

            <div class="help-card">
                <div class="help-card__icon">🏪</div>
                <h3>Vendor Support</h3>
                <p>Get help with seller accounts, shop settings, product listings, and vendor operations.</p>
                <a href="{{ route('contact') }}">Seller Support</a>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="help-quick">
            <div class="help-quick__left">
                <h2>Quick Support Links</h2>
                <p>Jump directly to the page you need most often.</p>
            </div>

            <div class="help-quick__links">
                <a href="{{ route('customer.orders.index') }}">My Orders</a>
                <a href="{{ route('customer.rentals.index') }}">My Rentals</a>
                <a href="{{ route('customer.wishlist.index') }}">Wishlist</a>
                <a href="{{ route('customer.loyalty.index') }}">Loyalty Points</a>
                <a href="{{ route('contact') }}">Contact Support</a>
                <a href="{{ route('faq') }}">FAQ</a>
            </div>
        </div>
    </section>

    <section class="page-section">
        <div class="help-support-cta">
            <div>
                <span class="page-badge">Still Need Help?</span>
                <h2>Talk to our support team</h2>
                <p>
                    We can help with payment issues, order updates, rental concerns,
                    vendor approval, and technical problems.
                </p>
            </div>

            <div class="help-support-cta__actions">
                <a href="{{ route('contact') }}" class="btn-main">Contact Support</a>
            </div>
        </div>
    </section>
</div>
@endsection