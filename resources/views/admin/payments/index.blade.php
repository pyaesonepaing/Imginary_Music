@extends('layouts.admin', ['title' => 'Payments', 'pageTitle' => 'Payments'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Payments</h2>
            <p class="admin-section-subtitle">Monitor payment records for orders and rentals.</p>
        </div>

        <div class="admin-toolbar">
            <input type="text" id="paymentSearch" class="admin-input search-input" placeholder="Search payments...">
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="paymentsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Reference ID</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Reference</th>
                    <th style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>
                            <span class="order-id">#{{ $payment->id }}</span>
                        </td>
                        <td>
                            <span class="type-badge">
                                {{ class_basename($payment->payable_type) }}
                            </span>
                        </td>
                        <td>#{{ $payment->payable_id }}</td>
                        <td>{{ ucfirst($payment->method) }}</td>
                        <td>
                            <span class="status-badge payment-status payment-{{ $payment->status }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td>
                            <strong>${{ number_format($payment->amount, 2) }}</strong>
                        </td>
                        <td>{{ $payment->reference ?: '-' }}</td>
                        <td>
                            <a href="{{ route('admin.payments.show', $payment) }}" class="admin-btn secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">No payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $payments->links('components.admin-pagination') }}
    </div>
</div>
@endsection