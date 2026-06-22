@extends('layouts.store', ['title' => 'Request Refund'])

@section('content')
<div class="rv-container page-wrap">
    <div class="page-hero small">
        <div class="page-hero__content">
            <span class="page-badge">Refund Request</span>
            <h1>Request Refund for Order #{{ $order->id }}</h1>
            <p>Submit your refund request and our team will review it.</p>
        </div>
    </div>

    <div class="page-card">
        @if(session('error'))
            <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('customer.refunds.store', $order) }}">
            @csrf

            <div class="page-grid2">
                <div>
                    <label>Order Total</label>
                    <input type="text" value="${{ number_format($order->total, 2) }}" disabled>
                </div>

                <div>
                    <label>Refund Amount</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required>
                </div>
            </div>

            <div style="margin-top:14px;">
                <label>Reason</label>
                <textarea name="reason" rows="5" placeholder="Explain why you want a refund...">{{ old('reason') }}</textarea>
            </div>

            <div style="margin-top:18px;">
                <button class="btn-primary">Submit Refund Request</button>
            </div>
        </form>
    </div>
</div>
@endsection