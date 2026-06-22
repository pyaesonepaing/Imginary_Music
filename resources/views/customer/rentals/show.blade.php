@extends('layouts.store', ['title' => 'Rental #'.$rental->id])

@section('content')
@php
    $startDate = \Carbon\Carbon::parse($rental->start_date);
    $endDate = \Carbon\Carbon::parse($rental->end_date);
    $today = now()->startOfDay();
    $isOverdue = $rental->status === 'active' && $today->gt($endDate->copy()->startOfDay());
@endphp

<div class="rv-container page-wrap">
    <div class="rv-pageHead" style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
        <div>
            <h1>Rental #{{ $rental->id }}</h1>
            <p class="muted">
                {{ $startDate->format('d M Y') }} → {{ $endDate->format('d M Y') }}
            </p>
        </div>

        <a class="rv-linkBtn" href="{{ route('customer.rentals.index') }}">← Back to Rentals</a>
    </div>

    @if(session('success'))
        <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
    @endif

    @if($isOverdue)
        <div class="rv-alert rv-alert--error">
            This rental is overdue. Please request a return as soon as possible.
        </div>
    @endif

    <div class="rv-card" style="margin-bottom:18px;">
        <div class="rv-orderMeta" style="grid-template-columns:repeat(4,minmax(0,1fr));">
            <div>
                <div class="rv-metaLabel">Status</div>
                <div>
                    <span class="rv-pill">{{ ucfirst($rental->status) }}</span>
                </div>
            </div>

            <div>
                <div class="rv-metaLabel">Total</div>
                <div style="font-weight:800;">${{ number_format($rental->total, 2) }}</div>
            </div>

            <div>
                <div class="rv-metaLabel">Start Date</div>
                <div>{{ $startDate->format('d M Y') }}</div>
            </div>

            <div>
                <div class="rv-metaLabel">End Date</div>
                <div>{{ $endDate->format('d M Y') }}</div>
            </div>
        </div>

        @if($rental->status === 'active')
            <div style="margin-top:18px; display:flex; gap:12px; flex-wrap:wrap;">
                <form method="POST" action="{{ route('customer.rentals.returns.store', $rental) }}">
                    @csrf
                    <button type="submit" class="btn-primary">Request Return</button>
                </form>
            </div>
        @elseif($rental->status === 'returned')
            <div style="margin-top:18px;">
                <span class="rv-pill rv-pill--completed">This rental has been returned.</span>
            </div>
        @endif
    </div>

    <div class="rv-card">
        <h3 style="font-weight:800; margin-bottom:14px;">Rental Items</h3>

        <div class="rv-items">
            @foreach($rental->items as $it)
                @php
                    $inst = $it->instrument;
                    $img = optional($inst?->images?->first())->path;
                @endphp

                <div class="rv-itemRow">
                    <div class="rv-itemImg">
                        @if($img)
                            <img src="{{ asset('storage/'.$img) }}" alt="{{ $inst?->name }}">
                        @else
                            <div class="rv-itemNoImg">No Image</div>
                        @endif
                    </div>

                    <div class="rv-itemInfo">
                        <div class="rv-itemName">
                            {{ $inst?->name ?? 'Instrument removed' }}
                        </div>

                        <div class="rv-itemMeta">
                            ${{ number_format($it->daily_price, 2) }}/day • Days: {{ $it->days }}
                        </div>
                    </div>

                    <div class="rv-itemPrice">
                        ${{ number_format($it->line_total, 2) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection