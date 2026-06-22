@extends('layouts.store', ['title' => 'Refund Request'])

@section('content')
<div class="rv-container" style="padding:24px 0;">
    <h1 style="font-size:26px;font-weight:800;margin-bottom:16px;">Refund Request #{{ $refundRequest->id }}</h1>

    <div class="rv-card">
        <p><b>Status:</b> {{ $refundRequest->status }}</p>
        <p><b>Amount:</b> ${{ number_format($refundRequest->amount, 2) }}</p>
        <p><b>Reason:</b> {{ $refundRequest->reason ?: '-' }}</p>

        @if($refundRequest->order_id)
            <p><b>Order:</b> #{{ $refundRequest->order_id }}</p>
        @endif

        @if($refundRequest->rental_id)
            <p><b>Rental:</b> #{{ $refundRequest->rental_id }}</p>
        @endif
    </div>
</div>
@endsection