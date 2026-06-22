@extends('layouts.store', ['title' => 'My Orders'])

@section('content')
<div class="rv-container" style="padding:24px 0;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h1 style="font-size:24px;font-weight:700;">My Orders</h1>
    <a class="btn-primary" href="{{ route('instruments.index') }}">Shop More</a>
  </div>

  @if(session('success'))
    <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
  @endif

  @if($orders->count() === 0)
    <div class="rv-empty">
      <h3>No orders yet</h3>
      <p>When you checkout, your orders will appear here.</p>
    </div>
  @else
    <div class="rv-card">
      <table class="rv-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Status</th>
            <th class="text-right">Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($orders as $o)
            <tr>
              <td>#{{ $o->id }}</td>
              <td>{{ $o->created_at->format('d M Y') }}</td>
              <td>
                <span class="rv-pill rv-pill--{{ $o->status }}">{{ str_replace('_',' ', ucfirst($o->status)) }}</span>
              </td>
              <td class="text-right">${{ number_format($o->total, 2) }}</td>
              <td class="text-right">
                <a class="rv-link" href="{{ route('customer.orders.show', $o) }}">View</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div style="margin-top:14px;">
        {{ $orders->links() }}
      </div>
    </div>
  @endif
</div>
@endsection