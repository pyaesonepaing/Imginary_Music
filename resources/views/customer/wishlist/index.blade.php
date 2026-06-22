@extends('layouts.store', ['title' => 'My Wishlist'])

@section('content')
<div class="rv-container page-wrap">

    <div class="page-hero small wishlist-hero">
        <div class="page-hero__content">
            <span class="page-badge">Favorites</span>
            <h1>My Wishlist</h1>
            <p>Save instruments you love and come back to them anytime.</p>
        </div>

        <div class="wishlist-hero__action">
            <a class="btn-main" href="{{ route('instruments.index') }}">Browse Gear</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
    @endif

    @if($items->count() === 0)
        <div class="wishlist-empty">
            <div class="wishlist-empty__icon">♡</div>
            <h3>No favorites yet</h3>
            <p>Tap the heart icon on any instrument to save it here.</p>
            <a class="btn-main" href="{{ route('instruments.index') }}">Explore Instruments</a>
        </div>
    @else
        <div class="wishlist-grid">
            @foreach($items as $i)
                @php $img = optional($i->images->first())->path; @endphp

                <div class="wishlist-card">
                    <a class="wishlist-card__img" href="{{ route('instruments.show', $i) }}">
                        @if($img)
                            <img src="{{ asset('storage/'.$img) }}" alt="{{ $i->name }}">
                        @else
                            <div class="wishlist-card__noimg">No Image</div>
                        @endif
                    </a>

                    <div class="wishlist-card__body">
                        <div class="wishlist-card__top">
                            <div class="wishlist-card__meta">
                                <span>{{ $i->category?->name ?? 'Uncategorized' }}</span>
                                <span class="dot">•</span>
                                <span>{{ ucfirst($i->status) }}</span>
                            </div>
                        </div>

                        <a class="wishlist-card__name" href="{{ route('instruments.show', $i) }}">
                            {{ $i->name }}
                        </a>

                        @if($i->brand || $i->model)
                            <div class="wishlist-card__sub">
                                {{ trim(($i->brand ?? '') . ' ' . ($i->model ?? '')) }}
                            </div>
                        @endif

                        <div class="wishlist-card__price">
                            @if($i->is_for_sale && $i->sale_price)
                                ${{ number_format($i->sale_price, 2) }}
                            @elseif($i->is_for_rent && $i->rental_price_per_day)
                                Rent: ${{ number_format($i->rental_price_per_day, 2) }}/day
                            @else
                                Contact for price
                            @endif
                        </div>

                        <div class="wishlist-card__actions">
                            <a class="rv-btn rv-btn--soft" href="{{ route('instruments.show', $i) }}">
                                View Details
                            </a>

                            <form method="POST" action="{{ route('customer.wishlist.destroy', $i) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="rv-btn rv-btn--danger"
                                    type="submit"
                                    onclick="return confirm('Remove from wishlist?')"
                                >
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="wishlist-pagination">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection