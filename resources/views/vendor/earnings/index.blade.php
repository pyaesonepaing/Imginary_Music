@extends('layouts.vendor', ['title' => 'Earnings', 'pageTitle' => 'Earnings'])

@section('content')
<div class="dashboard-grid" style="margin-bottom:20px;">
    <div class="admin-card">
        <h3>Gross Sales</h3>
        <p style="font-size:28px; font-weight:800;">${{ number_format($gross, 2) }}</p>
    </div>

    <div class="admin-card">
        <h3>Platform Fee</h3>
        <p style="font-size:28px; font-weight:800;">${{ number_format($platformFee, 2) }}</p>
    </div>

    <div class="admin-card">
        <h3>Net Earnings</h3>
        <p style="font-size:28px; font-weight:800;">${{ number_format($net, 2) }}</p>
    </div>
</div>

<div class="admin-card">
    <h3 class="section-title">Sales Items</h3>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Instrument</th>
                    <th>Qty</th>
                    <th>Line Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>#{{ $item->order_id }}</td>
                        <td>{{ $item->instrument?->name ?? '-' }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>${{ number_format($item->line_total, 2) }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No earnings data yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:18px;">
        {{ $items->links() }}
    </div>
</div>
@endsection