@extends('layouts.admin', ['title' => 'Refund Requests', 'pageTitle' => 'Refund Requests'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Refund Requests</h2>
            <p class="admin-section-subtitle">Review and manage refund requests for orders and rentals.</p>
        </div>

        <div class="admin-toolbar">
            <input type="text" id="refundSearch" class="admin-input search-input" placeholder="Search refund requests...">
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="refundsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Reference</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($refundRequests as $refund)
                    <tr>
                        <td>
                            <span class="order-id">#{{ $refund->id }}</span>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr($refund->user?->first_name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="customer-name">
                                        {{ $refund->user?->first_name }} {{ $refund->user?->last_name }}
                                    </div>
                                    <div class="customer-email">
                                        {{ $refund->user?->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($refund->order_id)
                                <span class="type-badge">Order</span>
                            @elseif($refund->rental_id)
                                <span class="type-badge">Rental</span>
                            @else
                                <span class="type-badge">Unknown</span>
                            @endif
                        </td>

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
                            <span class="status-badge refund-status refund-{{ $refund->status }}">
                                {{ ucfirst($refund->status) }}
                            </span>
                        </td>

                        <td>
                            <strong>${{ number_format($refund->amount, 2) }}</strong>
                        </td>

                        <td>{{ $refund->created_at->format('d M Y') }}</td>

                        <td>
                            <a href="{{ route('admin.refunds.show', $refund) }}" class="admin-btn secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">No refund requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $refundRequests->links('components.admin-pagination') }}
    </div>
</div>
@endsection