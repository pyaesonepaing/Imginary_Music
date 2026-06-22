@extends('layouts.admin', ['title' => 'Rental Details', 'pageTitle' => 'Rental #'.$rental->id])

@section('content')
<div class="order-top-grid">
    <div class="admin-card">
        <h3 class="section-title">Customer Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Name</span>
                <span class="info-value">{{ $rental->user?->first_name }} {{ $rental->user?->last_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $rental->user?->email ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone</span>
                <span class="info-value">{{ $rental->user?->phone ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Rental Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge rental-status rental-{{ $rental->status }}">
                        {{ ucfirst($rental->status) }}
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Start Date</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">End Date</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</span>
            </div>
            <div class="info-row total-row">
                <span class="info-label">Total</span>
                <span class="info-value">${{ number_format($rental->total, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Update Status</h3>

        <form method="POST" action="{{ route('admin.rentals.status', $rental) }}">
            @csrf
            @method('PATCH')

            <div class="admin-form-group">
                <label for="status">Rental Status</label>
                <select name="status" id="status" class="admin-input">
                    @foreach(['pending','approved','active','returned','cancelled'] as $s)
                        <option value="{{ $s }}" @selected($rental->status == $s)>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="admin-btn primary">Save Changes</button>
        </form>
    </div>
</div>

<div class="admin-card" style="margin-top:20px;">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Rental Items</h3>
            <p class="admin-section-subtitle">All instruments included in this rental.</p>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Instrument</th>
                    <th>Qty</th>
                    <th>Price / Day</th>
                    <th>Days</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rental->items as $item)
                    <tr>
                        <td>{{ $item->instrument?->name ?? '-' }}</td>
                        <td>{{ $item->qty ?? 1 }}</td>
                        <td>${{ number_format($item->price_per_day ?? $item->daily_price ?? 0, 2) }}</td>
                        <td>{{ $item->days }}</td>
                        <td><strong>${{ number_format($item->line_total, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">No rental items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($rental->payment)
<div class="admin-card" style="margin-top:20px;">
    <h3 class="section-title">Payment Information</h3>

    <div class="info-list">
        <div class="info-row">
            <span class="info-label">Method</span>
            <span class="info-value">{{ ucfirst($rental->payment->method) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Status</span>
            <span class="info-value">
                <span class="status-badge payment-status payment-{{ $rental->payment->status }}">
                    {{ ucfirst($rental->payment->status) }}
                </span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Amount</span>
            <span class="info-value">${{ number_format($rental->payment->amount, 2) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Reference</span>
            <span class="info-value">{{ $rental->payment->reference ?? '-' }}</span>
        </div>
    </div>
</div>
@endif
@endsection