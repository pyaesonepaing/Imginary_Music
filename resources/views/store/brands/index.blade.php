@extends('layouts.store', ['title' => 'Brands'])

@section('content')
<section class="rv-section page-wrap">
    <div class="rv-container">

        <section class="brands-hero">
            <div class="brands-hero__content">
                <span class="page-badge">Brands</span>
                <h1>Browse instruments by your favorite brands</h1>
                <p>
                    Explore trusted names in music and discover instruments from brands
                    loved by beginners, performers, and professionals.
                </p>

                <div class="brands-hero__actions">
                    <a href="{{ route('instruments.index') }}" class="btn-main">Browse All Instruments</a>
                </div>
            </div>

            <div class="brands-hero__side">
                <div class="brands-hero-card">
                    <strong>Top Names</strong>
                    <span>Find well-known instrument makers and explore their latest listings.</span>
                </div>
                <div class="brands-hero-card">
                    <strong>Easy Discovery</strong>
                    <span>Jump straight into the instruments you want by shopping through brand collections.</span>
                </div>
            </div>
        </section>

        @if($brands->count())
            <section class="page-section">
                <div class="section-head">
                    <h2>Popular Brands</h2>
                    <a href="{{ route('instruments.index') }}">View All Instruments</a>
                </div>

                <div class="brands-grid">
                    @foreach($brands as $brand)
                        <a href="{{ route('instruments.index', ['brand' => $brand]) }}" class="brand-card-modern">
                            <div class="brand-card-modern__avatar">
                                {{ strtoupper(substr($brand, 0, 1)) }}
                            </div>

                            <div class="brand-card-modern__body">
                                <div class="brand-card-modern__name">{{ $brand }}</div>
                                <div class="brand-card-modern__sub">Explore instruments</div>
                            </div>

                            <div class="brand-card-modern__arrow">→</div>
                        </a>
                    @endforeach
                </div>
            </section>
        @else
            <div class="brands-empty">
                <div class="brands-empty__icon">🏷️</div>
                <h3>No brands available</h3>
                <p>Brands will appear here when instruments are added to the marketplace.</p>
                <a href="{{ route('instruments.index') }}" class="btn-main">Browse Instruments</a>
            </div>
        @endif

    </div>
</section>
@endsection