@extends('layouts.store', ['title' => 'Dashboard'])

@section('content')
<div class="home-wrap">

  {{-- HERO --}}
  <section class="home-hero">
    <div class="home-hero__inner">
      <div class="home-hero__text">
        <h1>Find Your Sound.</h1>
        <p>
          Buy and rent high-quality instruments from trusted vendors.
          Earn loyalty rewards every time you shop.
        </p>

        <div class="home-hero__actions">
          <a href="{{ route('instruments.index') }}" class="btn-main">
            Shop Instruments
          </a>
          <a href="{{ route('instruments.index', ['type'=>'rent']) }}" class="btn-ghost">
            Rent Now
          </a>
        </div>
      </div>

      <div class="home-hero__image">
        <img src="{{ asset('assets/img/slide1.jpg') }}" alt="Hero">
      </div>
    </div>
  </section>

  {{-- FEATURE STRIP --}}
  <section class="home-features">
    <div class="feature">
      <div class="feature__icon">🚚</div>
      <div>
        <h4>Fast Delivery</h4>
        <p>Secure & reliable shipping nationwide.</p>
      </div>
    </div>

    <div class="feature">
      <div class="feature__icon">🎵</div>
      <div>
        <h4>Flexible Rentals</h4>
        <p>Choose your rental dates easily.</p>
      </div>
    </div>

    <div class="feature">
      <div class="feature__icon">⭐</div>
      <div>
        <h4>Loyalty Rewards</h4>
        <p>Earn points on every order.</p>
      </div>
    </div>

    <div class="feature">
      <div class="feature__icon">🔒</div>
      <div>
        <h4>Secure Checkout</h4>
        <p>Safe payments & protected transactions.</p>
      </div>
    </div>
  </section>

  {{-- CATEGORY GRID --}}
  {{-- CATEGORY GRID --}}
<section class="home-section">
  <div class="section-head">
    <h2>Popular Instrument Types</h2>
    <a href="{{ route('instruments.index') }}">View All</a>
  </div>

  <div class="category-grid category-grid--visual">

    <a class="category-card category-card--image"
       href="{{ route('instruments.index', ['category_id' => 1]) }}"
       style="background-image: linear-gradient(rgba(17,24,39,.45), rgba(17,24,39,.45)), url('{{ asset('assets/img/guitar.jpg') }}');">
      <div class="category-card__content">
        <div class="category-card__name">Guitar</div>
      </div>
    </a>

    <a class="category-card category-card--image"
       href="{{ route('instruments.index', ['category_id' => 4]) }}"
       style="background-image: linear-gradient(rgba(17,24,39,.45), rgba(17,24,39,.45)), url('{{ asset('assets/img/piano.jpg') }}');">
      <div class="category-card__content">
        <div class="category-card__name">Piano</div>
      </div>
    </a>

    <a class="category-card category-card--image"
       href="{{ route('instruments.index', ['category_id' => 7]) }}"
       style="background-image: linear-gradient(rgba(17,24,39,.45), rgba(17,24,39,.45)), url('{{ asset('assets/img/drum.jpg') }}');">
      <div class="category-card__content">
        <div class="category-card__name">Drum</div>
      </div>
    </a>

    <a class="category-card category-card--image"
       href="{{ route('instruments.index', ['category_id' => 10]) }}"
       style="background-image: linear-gradient(rgba(17,24,39,.45), rgba(17,24,39,.45)), url('{{ asset('assets/img/violin.jpg') }}');">
      <div class="category-card__content">
        <div class="category-card__name">Violin</div>
      </div>
    </a>

  </div>
</section>

  {{-- FEATURED INSTRUMENTS --}}
  <section class="home-section">
    <div class="section-head">
      <h2>Featured Instruments</h2>
      <a href="{{ route('instruments.index') }}">Browse All</a>
    </div>

    @php
      $featured = \App\Models\Instrument::with(['images','category'])
                  ->where('status','available')
                  ->latest()
                  ->limit(8)
                  ->get();
    @endphp

    <div class="product-grid">
      @forelse($featured as $i)
        @php $img = $i->images->first()?->path; @endphp

        <a class="product-card" href="{{ route('instruments.show', $i) }}">
          <div class="product-card__img">
            @if($img)
              <img src="{{ asset('storage/'.$img) }}" alt="">
            @else
              <div class="product-card__noimg">No Image</div>
            @endif
          </div>

          <div class="product-card__body">
            <div class="product-card__name">{{ $i->name }}</div>
            <div class="product-card__meta">
              <span>{{ $i->category?->name }}</span>
              <span class="dot">•</span>
              <span>{{ ucfirst($i->status) }}</span>
            </div>

            <div class="product-card__price">
              @if($i->is_for_sale && $i->sale_price)
                ${{ number_format($i->sale_price, 2) }}
              @elseif($i->is_for_rent && $i->rental_price_per_day)
                Rent: ${{ number_format($i->rental_price_per_day, 2) }}/day
              @else
                Contact for price
              @endif
            </div>
          </div>
        </a>
      @empty
        <div class="empty-box">No instruments found. Add some instruments from Admin panel.</div>
      @endforelse
    </div>
  </section>

  {{-- SPECIAL / DEALS --}}
  <section class="home-section">
    <div class="section-head">
      <h2>Special Picks</h2>
      <a href="{{ route('instruments.index', ['type'=>'sale']) }}">View Deals</a>
    </div>

    @php
      $special = \App\Models\Instrument::with(['images','category'])
                ->where('is_for_sale', true)
                ->whereNotNull('sale_price')
                ->orderBy('sale_price', 'asc')
                ->limit(4)
                ->get();
    @endphp

    <div class="special-grid">
      @forelse($special as $i)
        @php $img = $i->images->first()?->path; @endphp
        <a class="special-card" href="{{ route('instruments.show', $i) }}">
          <div class="special-card__img">
            @if($img)
              <img src="{{ asset('storage/'.$img) }}" alt="">
            @endif
          </div>
          <div class="special-card__body">
            <div class="special-tag">Special</div>
            <div class="special-title">{{ $i->name }}</div>
            <div class="special-price">${{ number_format($i->sale_price, 2) }}</div>
            <div class="special-sub">{{ $i->category?->name }}</div>
          </div>
        </a>
      @empty
        <div class="empty-box">No special instruments found.</div>
      @endforelse
    </div>
  </section>

  {{-- RENT NOW STRIP --}}
  <section class="rent-strip">
    <div>
      <h3>Need an instrument for an event?</h3>
      <p>Rent guitars, pianos, drums and more — choose dates and confirm instantly.</p>
    </div>
    <a href="{{ route('instruments.index', ['type'=>'rent']) }}" class="btn-main">Start Renting</a>
  </section>

  {{-- LOYALTY --}}
  @auth
  <section class="home-loyalty">
    <div class="loyalty-card">
      <div>
        <h3>Your Loyalty Points</h3>
        <div class="loyalty-number">
          ⭐ {{ optional(auth()->user()->loyaltyAccount)->balance_points ?? 0 }}
        </div>
      </div>

      <a href="{{ route('customer.loyalty.index') }}" class="btn-main">
        View Details
      </a>
    </div>
  </section>
  @endauth

  {{-- SELL CTA --}}
  <section class="sell-cta">
    <div class="sell-cta__inner">

        <div class="sell-cta__content">
            <h3>Start Selling on Imaginary Music</h3>
            <p>
                Turn your gear into income. Reach thousands of musicians,
                manage your shop, and grow your business with ease.
            </p>

            <div class="sell-cta__actions">
                @auth
                    @if(auth()->user()->hasRole('vendor'))
                        <a href="{{ route('vendor.dashboard') }}" class="btn-dark">
                            Go to Seller Hub
                        </a>
                    @elseif(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="btn-outline-dark">
                            Go to Admin Panel
                        </a>
                    @else
                        <a href="#" class="btn-main">
                            Become a Seller
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-main">
                        Start Selling
                    </a>
                @endauth
            </div>
        </div>

        <div class="sell-cta__visual">
            🎸
        </div>

    </div>
</section>

</div>
@endsection
    