@extends('layouts.store', ['title' => 'Shops'])

@section('content')
<div class="rv-container page-wrap">

    <section class="shops-hero">
        <div class="shops-hero__content">
            <span class="page-badge">Vendor Shops</span>
            <h1>Discover trusted music shops</h1>
            <p>
                Explore vendor storefronts, discover their style, and browse instruments
                from sellers across the marketplace.
            </p>

            <div class="shops-hero__actions">
                <a href="{{ route('instruments.index') }}" class="btn-main">Browse All Instruments</a>
            </div>
        </div>

        <div class="shops-hero__side">
            <div class="shops-hero-card">
                <strong>Trusted Vendors</strong>
                <span>Browse shops with curated listings and unique instruments.</span>
            </div>

            <div class="shops-hero-card">
                <strong>Easy Discovery</strong>
                <span>Visit each shop and explore its available gear in one place.</span>
            </div>
        </div>
    </section>

    @if($shops->count())
        <section class="page-section">
            <div class="section-head">
                <h2>All Shops</h2>
                <span class="muted">{{ $shops->total() }} shop{{ $shops->total() > 1 ? 's' : '' }}</span>
            </div>

            <div class="shops-grid-modern">
                @foreach($shops as $shop)
                    <a href="{{ route('shops.show', $shop) }}" class="shop-card-modern">
                        <div class="shop-card-modern__top">
                            <div class="shop-card-modern__avatar">
                                @if(!empty($shop->user?->profile_image))
                                    <img src="{{ asset('storage/' . $shop->user->profile_image) }}" alt="{{ $shop->shop_name }}">
                                @else
                                    {{ strtoupper(substr($shop->shop_name ?? 'S', 0, 1)) }}
                                @endif
                            </div>

                            <div class="shop-card-modern__head">
                                <h3 class="shop-card-modern__title">{{ $shop->shop_name ?? 'Vendor Shop' }}</h3>
                                <p class="shop-card-modern__meta">{{ $shop->region ?? 'Myanmar' }}</p>
                            </div>
                        </div>

                        <p class="shop-card-modern__desc">
                            {{ \Illuminate\Support\Str::limit($shop->description ?? 'Browse this vendor’s available instruments and offerings.', 110) }}
                        </p>

                        <div class="shop-card-modern__foot">
                            <span>View Shop</span>
                            <span class="shop-card-modern__arrow">→</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <div class="shops-pagination">
            {{ $shops->links() }}
        </div>
    @else
        <div class="shops-empty">
            <div class="shops-empty__icon">🏪</div>
            <h3>No vendor shops found</h3>
            <p>Shops will appear here as vendors join the marketplace.</p>
            <a href="{{ route('instruments.index') }}" class="btn-main">Browse Instruments</a>
        </div>
    @endif

</div>
@endsection