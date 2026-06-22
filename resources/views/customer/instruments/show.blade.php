@extends('layouts.store', ['title' => $instrument->name])

@section('content')
<div class="rv-container instrument-detail">

    <div class="detail-grid">

        {{-- LEFT: Images --}}
        <div class="detail-images">
            @php $first = $instrument->images->first(); @endphp

            <div class="main-image">
                @if($first)
                    <img src="{{ asset('storage/'.$first->path) }}" alt="">
                @else
                    <div class="no-image">No Image</div>
                @endif
            </div>

            <div class="thumbs">
                @foreach($instrument->images as $img)
                    <img src="{{ asset('storage/'.$img->path) }}" alt="">
                @endforeach
            </div>
        </div>

        {{-- RIGHT: Info --}}
        <div class="detail-info">

            <h1 class="detail-title">{{ $instrument->name }}</h1>

            <div class="detail-meta deatil-cat">
                <span>{{ $instrument->brand }} {{ $instrument->model }}</span>
                <span class="dot">•</span>
                <span>{{ $instrument->category->name }}</span>
            </div>

            @if($instrument->colors)
                <div class="detail-meta detail-color">
                    <p><strong>Color: </strong> {{ $instrument->colors }}</p>
                </div>
            @endif

            <div class="detail-meta">
                <span>Stock: {{ $instrument->quantity }}</span>
            </div>

            @if($instrument->quantity < 1)
                <div class="status-badge status-sold">Out of Stock</div>
            @endif

            <div class="status-badge status-{{ $instrument->status }}">
                {{ ucfirst($instrument->status) }}
            </div>

            <div class="price-box">
                @if($instrument->is_for_sale)
                    <div class="sale-price">
                        ${{ number_format($instrument->sale_price,2) }}
                    </div>
                @endif

                @if($instrument->is_for_rent)
                    <div class="rent-price">
                        Rent: ${{ number_format($instrument->rental_price_per_day,2) }} / day
                    </div>
                @endif

                @if($instrument->vendor)
                    <div class="description-box">
                        <h3>Seller</h3>
                        <p>
                            Sold by
                            <a href="{{ route('shops.show', $instrument->vendor) }}" class="rv-linkBtn">
                                {{ $instrument->vendor->shop_name ?? 'Vendor Shop' }}
                            </a>
                        </p>
                    </div>
                @endif
            </div>

            <div class="action-buttons">

                {{-- Wishlist --}}
                <form method="POST" action="{{ route('customer.wishlist.store', $instrument) }}">
                    @csrf
                    <button class="btn-outline">♡ Wishlist</button>
                </form>

                {{-- Buy --}}
                @if($instrument->is_for_sale && $instrument->quantity > 0)
                    <form method="POST" action="{{ route('cart.add', $instrument) }}" class="cart-inline-form">
                        @csrf

                        <div class="rent-qty-box">
                            <label for="cart_qty"><strong>Qty</strong></label>
                            <input
                                type="number"
                                id="cart_qty"
                                name="qty"
                                min="1"
                                max="{{ $instrument->quantity }}"
                                value="1"
                                class="rent-qty-input"
                                required
                            >
                        </div>

                        <button class="btn-primary btn_cart" type="submit">Add to Cart</button>
                    </form>
                    @endif

                {{-- Rent --}}
                @if($instrument->is_for_rent && $instrument->quantity > 0)
                    <form method="GET" action="{{ route('customer.rentals.create', $instrument) }}" class="rent-inline-form">
                        <div class="rent-qty-box">
                            <label for="rent_qty"><strong>Qty</strong></label>
                            <input
                                type="number"
                                id="rent_qty"
                                name="qty"
                                min="1"
                                max="{{ $instrument->quantity }}"
                                value="1"
                                class="rent-qty-input"
                                required
                            >
                        </div>

                        <button type="submit" class="btn-secondary">
                            Rent Now
                        </button>
                    </form>
                @endif

            </div>

            <div class="description-box">
                <h3>Description</h3>
                <p>{{ $instrument->description }}</p>
            </div>

        </div>
    </div>
</div>
@endsection