@extends('layouts.store', ['title' => 'Order #'.$order->id])

@section('content')
<div class="rv-container" style="padding:24px 0;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <div>
      <h1 style="font-size:24px;font-weight:700;">Order #{{ $order->id }}</h1>
      <div style="color:var(--muted);margin-top:4px;">
        Placed on {{ $order->created_at->format('d M Y, h:i A') }}
      </div>
    </div>
    <a class="rv-link" href="{{ route('customer.orders.index') }}">← Back to Orders</a>
  </div>

  <div class="rv-card" style="margin-bottom:16px;">
    <div class="rv-orderMeta">
      <div>
        <div class="rv-metaLabel">Status</div>
        <div><span class="rv-pill rv-pill--{{ $order->status }}">{{ str_replace('_',' ', ucfirst($order->status)) }}</span></div>
      </div>
      <div>
        <div class="rv-metaLabel">Subtotal</div>
        <div>${{ number_format($order->subtotal, 2) }}</div>
      </div>
      <div>
        <div class="rv-metaLabel">Shipping</div>
        <div>${{ number_format($order->shipping_fee, 2) }}</div>
      </div>
      <div>
        <div class="rv-metaLabel">Total</div>
        <div style="font-weight:700;">${{ number_format($order->total, 2) }}</div>
      </div>
      @if(in_array($order->status, ['paid','packed','shipped','completed']))
          <a href="{{ route('customer.refunds.create', $order) }}" class="btn-outline">
              Request Refund
          </a>
      @endif
    </div>
  </div>

  <div class="rv-card">
    <h3 style="font-weight:700;margin-bottom:10px;">Items</h3>

    <div class="rv-items">
      @foreach($order->items as $it)
        @php
          $inst = $it->instrument;
          $img = optional($inst?->images?->first())->path;
        @endphp

        <div class="rv-itemRow">
          <div class="rv-itemImg">
            @if($img)
              <img src="{{ asset('storage/'.$img) }}" alt="">
            @else
              <div class="rv-itemNoImg">No Image</div>
            @endif
          </div>

          <div class="rv-itemInfo">
            <div class="rv-itemName">{{ $inst?->name ?? 'Instrument removed' }}</div>
            <div class="rv-itemMeta">
              Qty: {{ $it->qty }} • Unit: ${{ number_format($it->unit_price, 2) }}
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