@extends('layouts.admin', ['title' => 'Payment Details', 'pageTitle' => 'Payment #'.$payment->id])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Payment Information</h3>
            <p class="admin-section-subtitle">Review and verify this payment.</p>
        </div>
    </div>

    <div class="info-list">
        <div class="info-row">
            <span class="info-label">Payment ID</span>
            <span class="info-value">#{{ $payment->id }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Type</span>
            <span class="info-value">{{ class_basename($payment->payable_type) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Reference ID</span>
            <span class="info-value">#{{ $payment->payable_id }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Method</span>
            <span class="info-value">{{ ucfirst($payment->method) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">{{ ucfirst($payment->status) }}</span>
        </div>

        <div class="info-row total-row">
            <span class="info-label">Amount</span>
            <span class="info-value">${{ number_format($payment->amount, 2) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Reference</span>
            <span class="info-value">{{ $payment->reference ?: '-' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Created At</span>
            <span class="info-value">{{ $payment->created_at->format('d M Y H:i') }}</span>
        </div>
    </div>
</div>

<div class="admin-card" style="margin-top:20px;">
    <h3 class="section-title">Verify Payment</h3>

    <form method="POST" action="{{ route('admin.payments.status', $payment) }}">
        @csrf
        @method('PATCH')

        <div class="admin-form-group">
            <label for="status">Payment Status</label>
            <select name="status" id="status" class="admin-input">
                @foreach(['pending','paid','failed','refunded'] as $status)
                    <option value="{{ $status }}" @selected($payment->status === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="admin-btn primary">Save Verification</button>
    </form>
</div>
@endsection