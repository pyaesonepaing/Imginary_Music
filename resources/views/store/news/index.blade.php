@extends('layouts.store', ['title' => 'News'])

@section('content')
<section class="rv-section page-wrap">
    <div class="rv-container">

        <section class="news-hero">
            <div class="news-hero__content">
                <span class="page-badge">News & Updates</span>
                <h1>Fresh arrivals, platform updates, and music marketplace highlights</h1>
                <p>
                    Discover newly added instruments, featured gear, and the latest updates across
                    Imaginary Music.
                </p>

                <div class="news-hero__actions">
                    <a href="{{ route('instruments.index') }}" class="btn-main">Browse Instruments</a>
                    <a href="{{ route('instruments.index', ['type' => 'rent']) }}" class="btn-ghost">Explore Rentals</a>
                </div>
            </div>

            <div class="news-hero__side">
                <div class="news-hero-card">
                    <span class="news-hero-card__tag">Latest Update</span>
                    <h3>New instruments are arriving every week</h3>
                    <p>Check fresh arrivals, trending listings, and updated rental options across the marketplace.</p>
                </div>

                <div class="news-hero-card">
                    <span class="news-hero-card__tag">Marketplace</span>
                    <h3>More vendors, more choices</h3>
                    <p>We’re expanding shop selections so you can discover more styles, brands, and sounds.</p>
                </div>
            </div>
        </section>

        <section class="page-section">
            <div class="section-head">
                <h2>Latest Instruments</h2>
                <a href="{{ route('instruments.index') }}">View All</a>
            </div>

            @if($latestInstruments->count())
                <div class="news-grid">
                    @foreach($latestInstruments as $item)
                        @php $img = $item->images->first()?->path; @endphp

                        <article class="news-card">
                            <a href="{{ route('instruments.show', $item) }}" class="news-card__media">
                                @if($img)
                                    <img src="{{ asset('storage/'.$img) }}" alt="{{ $item->name }}">
                                @else
                                    <div class="news-card__placeholder">No Image</div>
                                @endif
                            </a>

                            <div class="news-card__body">
                                <div class="news-card__meta">
                                    <span>{{ $item->category?->name ?? 'Instrument' }}</span>
                                    <span class="dot">•</span>
                                    <span>{{ ucfirst($item->status) }}</span>
                                </div>

                                <h3 class="news-card__title">
                                    <a href="{{ route('instruments.show', $item) }}">{{ $item->name }}</a>
                                </h3>

                                @if($item->brand || $item->model)
                                    <div class="news-card__sub">
                                        {{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) }}
                                    </div>
                                @endif

                                <div class="news-card__price">
                                    @if($item->is_for_sale && $item->sale_price)
                                        ${{ number_format($item->sale_price, 2) }}
                                    @elseif($item->is_for_rent && $item->rental_price_per_day)
                                        ${{ number_format($item->rental_price_per_day, 2) }}/day
                                    @else
                                        Contact for price
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="news-empty">
                    <div class="news-empty__icon">📰</div>
                    <h3>No updates yet</h3>
                    <p>Fresh products and marketplace updates will appear here soon.</p>
                </div>
            @endif
        </section>
    </div>
</section>
@endsection