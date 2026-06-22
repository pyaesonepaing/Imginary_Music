@extends('layouts.store', ['title' => $vendorProfile->shop_name ?? 'Vendor Shop'])

@section('content')
<div class="rv-container page-wrap">

    <section class="vendor-shop-hero">
        <div class="vendor-shop-hero__left">
            <div class="vendor-shop-hero__avatar">
                @if(optional($vendorProfile->user)->profile_image)
                    <img src="{{ asset('storage/' . $vendorProfile->user->profile_image) }}" alt="{{ $vendorProfile->shop_name }}">
                @else
                    {{ strtoupper(substr($vendorProfile->shop_name ?? 'S', 0, 1)) }}
                @endif
            </div>

            <div class="vendor-shop-hero__content">
                <span class="page-badge">Vendor Shop</span>
                <h1>{{ $vendorProfile->shop_name ?? 'Vendor Shop' }}</h1>

                <p class="vendor-shop-hero__meta">
                    {{ $vendorProfile->region ?? 'Myanmar' }}
                    @if($vendorProfile->phone)
                        <span class="dot">•</span> {{ $vendorProfile->phone }}
                    @endif
                </p>

                @if($vendorProfile->description)
                    <p class="vendor-shop-hero__desc">
                        {{ $vendorProfile->description }}
                    </p>
                @endif
            </div>
        </div>

        <div class="vendor-shop-hero__stats">
            <div class="vendor-shop-stat">
                <strong>{{ $instruments->total() }}</strong>
                <span>Items Found</span>
            </div>
        </div>
    </section>

    <section class="vendor-shop-layout">
        {{-- FILTERS --}}
        <aside class="vendor-shop-filters">
            <div class="page-card vendor-filter-card">
                <div class="vendor-filter-card__head">
                    <h3>Filter Instruments</h3>
                    <p>Narrow down this shop’s listings.</p>
                </div>

                <form method="GET" action="{{ route('shops.show', $vendorProfile) }}" class="vendor-filter-form">
                    <div class="field">
                        <label>Search</label>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            class="rv-input"
                            placeholder="Search instruments..."
                        >
                    </div>

                    <div class="field">
                        <label>Category</label>
                        <select name="category_id" class="rv-input">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                                @foreach($cat->children as $child)
                                    <option value="{{ $child->id }}" @selected(request('category_id') == $child->id)>
                                        — {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Type</label>
                        <select name="type" class="rv-input">
                            <option value="">All Types</option>
                            <option value="sale" @selected(request('type') == 'sale')>For Sale</option>
                            <option value="rent" @selected(request('type') == 'rent')>For Rent</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Price Range</label>
                        <div class="row">
                            <input
                                type="number"
                                step="0.01"
                                name="min_price"
                                value="{{ request('min_price') }}"
                                class="rv-input"
                                placeholder="Min"
                            >
                            <input
                                type="number"
                                step="0.01"
                                name="max_price"
                                value="{{ request('max_price') }}"
                                class="rv-input"
                                placeholder="Max"
                            >
                        </div>
                    </div>

                    <div class="vendor-filter-actions">
                        <button type="submit" class="btn-main">Apply Filters</button>
                        <a href="{{ route('shops.show', $vendorProfile) }}" class="btn-ghost vendor-filter-reset">Reset</a>
                    </div>
                </form>
            </div>
        </aside>

        {{-- PRODUCTS --}}
        <div class="vendor-shop-results">
            <div class="section-head vendor-shop-results__head">
                <h2>Available Instruments</h2>
                <span class="muted">{{ $instruments->total() }} result{{ $instruments->total() > 1 ? 's' : '' }}</span>
            </div>

            @if($instruments->count())
                <div class="product-grid">
                    @foreach($instruments as $i)
                        @php $img = $i->images->first()?->path; @endphp

                        <a class="product-card vendor-product-card" href="{{ route('instruments.show', $i) }}">
                            <div class="product-card__img">
                                @if($img)
                                    <img src="{{ asset('storage/'.$img) }}" alt="{{ $i->name }}">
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
                    @endforeach
                </div>

                <div class="vendor-shop-pagination">
                    {{ $instruments->links() }}
                </div>
            @else
                <div class="vendor-shop-empty">
                    <div class="vendor-shop-empty__icon">🎸</div>
                    <h3>No instruments found</h3>
                    <p>Try changing your filters or search terms for this shop.</p>
                    <a href="{{ route('shops.show', $vendorProfile) }}" class="btn-main">Clear Filters</a>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection