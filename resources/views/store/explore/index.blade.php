@extends('layouts.store', ['title' => 'Explore'])

@section('content')
<section class="rv-section page-wrap">
    <div class="rv-container">

        <section class="explore-hero">
            <div class="explore-hero__content">
                <span class="page-badge">Explore</span>
                <h1>Discover instruments by how you want to play</h1>
                <p>
                    Browse curated sale picks, flexible rental options, and featured instruments
                    selected for musicians of every level.
                </p>
            </div>

            <div class="explore-hero__cards">
                <div class="explore-mode-card">
                    <div class="explore-mode-card__icon">🛒</div>
                    <h3>Buy Instruments</h3>
                    <p>Find instruments ready for direct purchase from trusted vendors.</p>
                    <a href="{{ route('instruments.index', ['type' => 'sale']) }}" class="btn-main">
                        Shop for Sale
                    </a>
                </div>

                <div class="explore-mode-card">
                    <div class="explore-mode-card__icon">🎼</div>
                    <h3>Rent Instruments</h3>
                    <p>Choose flexible rental options for practice, events, or performances.</p>
                    <a href="{{ route('instruments.index', ['type' => 'rent']) }}" class="btn-ghost">
                        Shop Rentals
                    </a>
                </div>
            </div>
        </section>

        <section class="page-section">
            <div class="section-head">
                <h2>Featured for Sale</h2>
                <a href="{{ route('instruments.index', ['type' => 'sale']) }}">View All</a>
            </div>

            @if($featuredSale->count())
                <div class="explore-grid">
                    @foreach($featuredSale as $item)
                        @php $img = $item->images->first()?->path; @endphp

                        <article class="explore-card">
                            <a href="{{ route('instruments.show', $item) }}" class="explore-card__media">
                                @if($img)
                                    <img src="{{ asset('storage/'.$img) }}" alt="{{ $item->name }}">
                                @else
                                    <div class="explore-card__placeholder">No Image</div>
                                @endif
                            </a>

                            <div class="explore-card__body">
                                <div class="explore-card__meta">
                                    <span>{{ $item->category?->name ?? 'Instrument' }}</span>
                                    <span class="dot">•</span>
                                    <span>{{ ucfirst($item->status) }}</span>
                                </div>

                                <h3 class="explore-card__title">
                                    <a href="{{ route('instruments.show', $item) }}">{{ $item->name }}</a>
                                </h3>

                                @if($item->brand || $item->model)
                                    <div class="explore-card__sub">
                                        {{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) }}
                                    </div>
                                @endif

                                <div class="explore-card__price">
                                    ${{ number_format($item->sale_price, 2) }}
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="explore-empty">
                    <div class="explore-empty__icon">🛍️</div>
                    <h3>No featured sale items yet</h3>
                    <p>Check back soon for fresh sale picks and new arrivals.</p>
                </div>
            @endif
        </section>

        <section class="page-section">
            <div class="section-head">
                <h2>Featured Rentals</h2>
                <a href="{{ route('instruments.index', ['type' => 'rent']) }}">View All</a>
            </div>

            @if($featuredRental->count())
                <div class="explore-grid">
                    @foreach($featuredRental as $item)
                        @php $img = $item->images->first()?->path; @endphp

                        <article class="explore-card">
                            <a href="{{ route('instruments.show', $item) }}" class="explore-card__media">
                                @if($img)
                                    <img src="{{ asset('storage/'.$img) }}" alt="{{ $item->name }}">
                                @else
                                    <div class="explore-card__placeholder">No Image</div>
                                @endif
                            </a>

                            <div class="explore-card__body">
                                <div class="explore-card__meta">
                                    <span>{{ $item->category?->name ?? 'Instrument' }}</span>
                                    <span class="dot">•</span>
                                    <span>{{ ucfirst($item->status) }}</span>
                                </div>

                                <h3 class="explore-card__title">
                                    <a href="{{ route('instruments.show', $item) }}">{{ $item->name }}</a>
                                </h3>

                                @if($item->brand || $item->model)
                                    <div class="explore-card__sub">
                                        {{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) }}
                                    </div>
                                @endif

                                <div class="explore-card__price">
                                    ${{ number_format($item->rental_price_per_day, 2) }}/day
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="explore-empty">
                    <div class="explore-empty__icon">🎹</div>
                    <h3>No featured rentals yet</h3>
                    <p>Rental-ready instruments will appear here as they become available.</p>
                </div>
            @endif
        </section>

    </div>
</section>
@endsection