@extends('layouts.store', ['title' => 'Checkout'])

@section('content')
@php
    $subtotal = 0;
    $shipping = 5;

    foreach ($cart as $item) {
        $subtotal += ($item['price'] * $item['qty']);
    }

    $availablePoints = optional(auth()->user()->loyaltyAccount)->balance_points ?? 0;
    $maxDiscountFromPoints = floor($availablePoints / 1.5);
    $total = $subtotal + $shipping;
@endphp

<div class="rv-container page-wrap">
    <div class="page-hero small">
        <div class="page-hero__content">
            <span class="page-badge">Checkout</span>
            <h1>Complete Your Order</h1>
            <p>Enter your delivery and payment information to place your order.</p>
        </div>
    </div>

    @if(session('error'))
        <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="rv-alert rv-alert--error">
            <ul style="padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('customer.checkout.store') }}" class="checkout-layout">
        @csrf

        <div class="checkout-main">
            {{-- SHIPPING INFO --}}
            <div class="checkout-card">
                <div class="checkout-card__head">
                    <h2>Shipping Information</h2>
                </div>

                <div class="checkout-grid">
                    <div class="checkout-field">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="rv-input"
                               value="{{ old('full_name', trim((auth()->user()->first_name ?? '') . ' ' . (auth()->user()->last_name ?? ''))) }}">
                    </div>

                    <div class="checkout-field">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="rv-input"
                               value="{{ old('phone', auth()->user()->phone ?? '') }}">
                    </div>

                    <div class="checkout-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="rv-input"
                               value="{{ old('email', auth()->user()->email ?? '') }}">
                    </div>

                    <div class="checkout-field">
                        <label for="region">Region / State</label>
                        <input type="text" id="region" name="region" class="rv-input"
                               value="{{ old('region', auth()->user()->region ?? '') }}">
                    </div>

                    <div class="checkout-field checkout-field--full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="4" class="rv-input">{{ old('address') }}</textarea>
                    </div>

                    <div class="checkout-field checkout-field--full">
                        <label for="order_notes">Order Notes</label>
                        <textarea id="order_notes" name="order_notes" rows="3" class="rv-input" placeholder="Optional notes for delivery or order handling">{{ old('order_notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- PAYMENT METHOD --}}
            <div class="checkout-card">
                <div class="checkout-card__head">
                    <h2>Payment Method</h2>
                </div>

                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}>
                        <div>
                            <strong>Cash on Delivery</strong>
                            <p>Pay when your order arrives.</p>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="kpay" {{ old('payment_method') === 'kpay' ? 'checked' : '' }}>
                        <div>
                            <strong>KBZPay</strong>
                            <p>Transfer to organization KBZPay account and enter reference below.</p>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="wavepay" {{ old('payment_method') === 'wavepay' ? 'checked' : '' }}>
                        <div>
                            <strong>WavePay</strong>
                            <p>Transfer to organization WavePay account and enter reference below.</p>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }}>
                        <div>
                            <strong>Bank Transfer</strong>
                            <p>Use the company bank details and provide your transaction reference.</p>
                        </div>
                    </label>
                </div>

                <div class="checkout-payment-box">
                    <h4>Organization Payment Details</h4>
                    <p><strong>KBZPay:</strong> 09 123 456 789</p>
                    <p><strong>WavePay:</strong> 09 987 654 321</p>
                    <p><strong>Bank:</strong> KBZ Bank</p>
                    <p><strong>Account Name:</strong> Imaginary Music</p>
                </div>

                <div class="checkout-grid" style="margin-top:16px;">
                    <div class="checkout-field checkout-field--full">
                        <label for="payment_reference">Transaction Reference</label>
                        <input type="text" id="payment_reference" name="payment_reference" class="rv-input"
                               value="{{ old('payment_reference') }}"
                               placeholder="Required for KBZPay / WavePay / Bank Transfer">
                    </div>
                </div>
            </div>

            {{-- DISCOUNTS --}}
            <div class="checkout-card">
                <div class="checkout-card__head">
                    <h2>Coupon & Loyalty</h2>
                </div>

                <div class="checkout-grid">
                    <div class="checkout-field">
                        <label for="coupon_code">Coupon Code</label>
                        <input type="text" id="coupon_code" name="coupon_code" class="rv-input"
                               value="{{ old('coupon_code') }}" placeholder="Enter coupon code">
                    </div>

                    <div class="checkout-field">
                        <label for="points_to_use">Use Loyalty Points</label>
                        <input type="number" id="points_to_use" name="points_to_use" class="rv-input"
                               value="{{ old('points_to_use', 0) }}" min="0" max="{{ floor($availablePoints) }}">
                        <small class="checkout-help">
                            Available: {{ number_format($availablePoints, 2) }} points
                            · Approx max discount: ${{ number_format($maxDiscountFromPoints, 2) }}
                        </small>
                    </div>
                </div>
            </div>

            {{-- ORDER ITEMS --}}
            <div class="checkout-card">
                <div class="checkout-card__head">
                    <h2>Order Items</h2>
                </div>

                <div class="checkout-items">
                    @foreach($cart as $id => $item)
                        @php $line = $item['price'] * $item['qty']; @endphp

                        <div class="checkout-item">
                            <div class="checkout-item__left">
                                @if(!empty($item['image']))
                                    <div class="checkout-item__image">
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}">
                                    </div>
                                @else
                                    <div class="checkout-item__image checkout-item__image--empty">
                                        No Image
                                    </div>
                                @endif

                                <div class="checkout-item__info">
                                    <h3>{{ $item['name'] }}</h3>

                                    @if(!empty($item['brand']) || !empty($item['model']))
                                        <p class="checkout-item__meta">
                                            {{ $item['brand'] ?? '' }} {{ $item['model'] ?? '' }}
                                        </p>
                                    @endif

                                    <p class="checkout-item__qty">
                                        ${{ number_format($item['price'], 2) }} × {{ $item['qty'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="checkout-item__right">
                                ${{ number_format($line, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- SUMMARY --}}
        <aside class="checkout-summary">
            <div class="checkout-summary__card">
                <h3>Order Summary</h3>

                <div class="checkout-summary__row">
                    <span>Items</span>
                    <span>{{ $item['qty']; }}</span>
                </div>

                <div class="checkout-summary__row">
                    <span>Subtotal</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="checkout-summary__row">
                    <span>Shipping</span>
                    <span>${{ number_format($shipping, 2) }}</span>
                </div>

                <div class="checkout-summary__total">
                    <span>Total</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>

                <button type="submit" class="btn-primary checkout-confirm-btn">
                    Confirm Order
                </button>

                <a href="{{ route('cart.index') }}" class="checkout-back-link">
                    Back to Cart
                </a>
            </div>
        </aside>
    </form>
</div>
@endsection