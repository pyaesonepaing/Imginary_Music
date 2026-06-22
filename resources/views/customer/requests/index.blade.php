@extends('layouts.store', ['title' => 'My Requests'])

@section('content')
<div class="rv-container page-wrap">
    <section class="page-hero small">
        <div class="page-hero__content">
            <span class="page-badge">My Requests</span>
            <h1>Refunds & Returns</h1>
            <p>Track all your submitted refund and return requests in one place.</p>
        </div>
    </section>

    @if(session('success'))
        <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
    @endif

    <div class="requests-list-wrap">
        @forelse($requests as $requestItem)
            <div class="request-card">
                <div class="request-card__left">
                    <div class="request-card__icon request-card__icon--{{ $requestItem['type'] }}">
                        @if($requestItem['type'] === 'refund')
                            ↩
                        @else
                            ⤴
                        @endif
                    </div>

                    <div class="request-card__content">
                        <div class="request-card__top">
                            <div>
                                <h3 class="request-card__title">{{ $requestItem['title'] }} #{{ $requestItem['id'] }}</h3>
                                <p class="request-card__meta">
                                    {{ $requestItem['reference'] }}
                                    <span class="dot">•</span>
                                    {{ $requestItem['date']->format('d M Y') }}
                                </p>
                            </div>

                            <div class="request-card__status">
                                <span class="request-status request-status--{{ $requestItem['status'] }}">
                                    {{ ucfirst(str_replace('_', ' ', $requestItem['status'])) }}
                                </span>
                            </div>
                        </div>

                        @if($requestItem['note'])
                            <p class="request-card__note">
                                {{ \Illuminate\Support\Str::limit($requestItem['note'], 120) }}
                            </p>
                        @endif

                        <div class="request-card__bottom">
                            <div class="request-card__details">
                                <span class="request-type-pill request-type-pill--{{ $requestItem['type'] }}">
                                    {{ ucfirst($requestItem['type']) }}
                                </span>

                                @if(!is_null($requestItem['amount']))
                                    <span class="request-amount">
                                        ${{ number_format($requestItem['amount'], 2) }}
                                    </span>
                                @endif
                            </div>

                            <a href="{{ $requestItem['view_url'] }}" class="rv-btn rv-btn--soft">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="requests-empty">
                <div class="requests-empty__icon">📋</div>
                <h3>No requests yet</h3>
                <p>Your refund and return requests will appear here once you submit them.</p>
                <a href="{{ route('customer.orders.index') }}" class="btn-main">Go to My Orders</a>
            </div>
        @endforelse
    </div>
</div>
@endsection