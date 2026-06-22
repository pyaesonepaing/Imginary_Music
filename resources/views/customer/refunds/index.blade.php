@extends('layouts.store', ['title' => 'My Refund Requests'])

@section('content')
<div class="rv-container page-wrap">
    <div class="rv-pageHead" style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
        <div>
            <h1>My Refund Requests</h1>
            <p class="muted">Track the refund requests you have submitted.</p>
        </div>

        <a href="{{ route('customer.orders.index') }}" class="btn-primary">Go to My Orders</a>
    </div>

    @if(session('success'))
        <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
    @endif

    <div class="rv-card">
        @if($refundRequests->count())
            <table class="rv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($refundRequests as $refund)
                        <tr>
                            <td>#{{ $refund->id }}</td>
                            <td>{{ $refund->order_id ? 'Order' : 'Rental' }}</td>
                            <td>
                                @if($refund->order_id)
                                    Order #{{ $refund->order_id }}
                                @elseif($refund->rental_id)
                                    Rental #{{ $refund->rental_id }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="rv-pill">
                                    {{ ucfirst($refund->status) }}
                                </span>
                            </td>
                            <td>${{ number_format($refund->amount, 2) }}</td>
                            <td>{{ $refund->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('customer.refunds.show', $refund) }}" class="rv-link">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:16px;">
                {{ $refundRequests->links() }}
            </div>
        @else
            <div class="rv-empty">
                <h3>No refund requests yet</h3>
                <p>You can request a refund from your order details page.</p>
                <a href="{{ route('customer.orders.index') }}" class="btn-primary">View My Orders</a>
            </div>
        @endif
    </div>
</div>
@endsection