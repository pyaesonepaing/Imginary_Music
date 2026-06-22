@extends('layouts.store', ['title' => 'My Cart'])

@section('content')
<div class="rv-container page-wrap">
    <div class="page-hero small">
        <div class="page-hero__content">
            <span class="page-badge">Shopping Cart</span>
            <h1>My Cart</h1>
            <p>Review your selected instruments before continuing to checkout.</p>
        </div>
    </div>

    @php $total = 0; @endphp

    @if(count($cart))
        <div class="cart-layout">
            <div class="cart-list" id="cartList">
                @foreach($cart as $id => $item)
                    @php
                        $line = $item['price'] * $item['qty'];
                        $total += $line;
                    @endphp

                    <div class="cart-card js-cart-item"
                         data-id="{{ $id }}"
                         data-price="{{ $item['price'] }}"
                         data-qty="{{ $item['qty'] }}">
                        <div class="cart-card__left">
                            <div class="cart-card__image">
                                @if(!empty($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}">
                                @else
                                    <div class="cart-card__placeholder">No Image</div>
                                @endif
                            </div>

                            <div class="cart-card__info">
                                <h3 class="cart-card__title">{{ $item['name'] }}</h3>

                                @if(!empty($item['brand']) || !empty($item['model']))
                                    <div class="cart-card__meta">
                                        {{ $item['brand'] ?? '' }} {{ $item['model'] ?? '' }}
                                    </div>
                                @endif

                                <div class="cart-card__price">
                                    ${{ number_format($item['price'], 2) }} each
                                </div>

                                <div class="cart-qty-box" style="margin-top:12px;">
                                    <button type="button" class="cart-qty-btn js-decrease">−</button>
                                    <span class="cart-qty-value js-qty">{{ $item['qty'] }}</span>
                                    <button type="button" class="cart-qty-btn js-increase">+</button>
                                </div>
                            </div>
                        </div>

                        <div class="cart-card__right">
                            <div class="cart-card__lineTotal js-line-total">
                                ${{ number_format($line, 2) }}
                            </div>

                            <form method="POST" action="{{ route('cart.remove', $id) }}">
                                @csrf
                                <button type="submit" class="cart-remove-btn">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="cart-summary">
                <div class="cart-summary__card">
                    <h3>Order Summary</h3>

                    <div class="cart-summary__row">
                        <span>Items</span>
                        <span id="summaryItems">{{ collect($cart)->sum('qty') }}</span>
                    </div>

                    <div class="cart-summary__row">
                        <span>Subtotal</span>
                        <span id="summarySubtotal">${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="cart-summary__row">
                        <span>Shipping</span>
                        <span>Calculated at checkout</span>
                    </div>

                    <div class="cart-summary__total">
                        <span>Total</span>
                        <span id="summaryTotal">${{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('customer.checkout.index') }}" class="btn-primary cart-checkout-btn">
                        Proceed to Checkout
                    </a>

                    <a href="{{ route('instruments.index') }}" class="cart-continue-link">
                        Continue Shopping
                    </a>
                </div>
            </aside>
        </div>
    @else
        <div class="cart-empty">
            <div class="cart-empty__icon">🛒</div>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven’t added any instruments yet.</p>
            <a href="{{ route('instruments.index') }}" class="btn-primary">
                Browse Instruments
            </a>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cartItems = document.querySelectorAll('.js-cart-item');
    const summaryItems = document.getElementById('summaryItems');
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryTotal = document.getElementById('summaryTotal');

    function recalculateCart() {
        let totalQty = 0;
        let totalAmount = 0;

        cartItems.forEach(item => {
            const price = parseFloat(item.dataset.price || 0);
            const qty = parseInt(item.dataset.qty || 1, 10);
            const line = price * qty;

            item.querySelector('.js-qty').textContent = qty;
            item.querySelector('.js-line-total').textContent = '$' + line.toFixed(2);

            totalQty += qty;
            totalAmount += line;
        });

        summaryItems.textContent = totalQty;
        summarySubtotal.textContent = '$' + totalAmount.toFixed(2);
        summaryTotal.textContent = '$' + totalAmount.toFixed(2);
    }

    function updateCartSession(id, qty) {
        fetch(`/cart/update/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                qty: qty
            })
        });
    }

    cartItems.forEach(item => {
        const decreaseBtn = item.querySelector('.js-decrease');
        const increaseBtn = item.querySelector('.js-increase');

        decreaseBtn?.addEventListener('click', function () {
            let qty = parseInt(item.dataset.qty || 1, 10);

            if (qty > 1) {
                qty--;
                item.dataset.qty = qty;

                recalculateCart();
                updateCartSession(item.dataset.id, qty);
            }
        });

        increaseBtn?.addEventListener('click', function () {
            let qty = parseInt(item.dataset.qty || 1, 10);

            qty++;
            item.dataset.qty = qty;

            recalculateCart();
            updateCartSession(item.dataset.id, qty);
        });
    });

    recalculateCart();
});
</script>
@endsection