@extends('layouts.store', ['title' => 'Rent '.$instrument->name])

@section('content')
<div class="rv-container" style="padding:24px 0;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:12px;flex-wrap:wrap;">
    <div>
      <h1 style="font-size:24px;font-weight:700;">Rent Instrument</h1>
      <p style="color:var(--muted);margin-top:4px;">Choose rental dates, quantity, and payment method.</p>
    </div>
    <a class="rv-link" href="{{ route('instruments.show', $instrument) }}">← Back</a>
  </div>

  @if ($errors->any())
    <div class="rv-alert rv-alert--error">
      <ul style="margin-left:18px;">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if(session('error'))
    <div class="rv-alert rv-alert--error">{{ session('error') }}</div>
  @endif

  <div class="rv-rentalCheckout">
    {{-- LEFT --}}
    <div class="rv-card">
      <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
        @php $img = optional($instrument->images->first())->path; @endphp

        <div class="rv-itemImg" style="width:110px;height:110px;">
          @if($img)
            <img src="{{ asset('storage/'.$img) }}" alt="{{ $instrument->name }}">
          @else
            <div class="rv-itemNoImg">No Image</div>
          @endif
        </div>

        <div style="flex:1;min-width:240px;">
          <div style="font-weight:800;font-size:20px;">{{ $instrument->name }}</div>
          <div style="color:var(--muted);margin-top:6px;">
            {{ $instrument->brand }} {{ $instrument->model }}
          </div>
          <div style="color:var(--muted);margin-top:4px;">
            {{ $instrument->category?->name }} • ${{ number_format($instrument->rental_price_per_day, 2) }}/day
          </div>
          <div style="margin-top:8px;">
            <span class="rv-pill">Available Stock: {{ $instrument->quantity }}</span>
          </div>
        </div>
      </div>

      <form method="POST" action="{{ route('customer.rentals.store') }}" style="margin-top:20px;" id="rentalForm">
        @csrf

        <input type="hidden" name="instrument_id" value="{{ $instrument->id }}">

        <div class="rv-grid2">
          <div>
            <label class="rv-label">Start Date</label>
            <input
              class="rv-input"
              type="date"
              name="start_date"
              id="start_date"
              value="{{ old('start_date') }}"
              required
            >
          </div>

          <div>
            <label class="rv-label">End Date</label>
            <input
              class="rv-input"
              type="date"
              name="end_date"
              id="end_date"
              value="{{ old('end_date') }}"
              required
            >
          </div>
        </div>

        <div class="rv-grid2" style="margin-top:14px;">
          <div>
            <label class="rv-label">Quantity</label>
            <input
              class="rv-input"
              type="number"
              name="qty"
              id="qty"
              min="1"
              max="{{ $instrument->quantity }}"
              value="{{ old('qty', $qty ?? 1) }}"
              required
            >
          </div>

          <div>
            <label class="rv-label">Payment Method</label>
            <select class="rv-input" name="payment_method" id="payment_method" required>
              <option value="">Select payment method</option>
              <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
              <option value="kpay" @selected(old('payment_method') === 'kpay')>KBZPay</option>
              <option value="wavepay" @selected(old('payment_method') === 'wavepay')>WavePay</option>
              <option value="card" @selected(old('payment_method') === 'card')>Card</option>
              <option value="other" @selected(old('payment_method') === 'other')>Other</option>
            </select>
          </div>
        </div>

        <div style="margin-top:14px;">
          <label class="rv-label">Payment Note / Reference</label>
          <input
            class="rv-input"
            type="text"
            name="payment_reference"
            value="{{ old('payment_reference') }}"
            placeholder="Optional transaction reference or note"
          >
        </div>

        <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
          <button class="btn-primary" type="submit">Confirm Rental</button>
          <a href="{{ route('instruments.show', $instrument) }}" class="btn-outline">Cancel</a>
        </div>
      </form>
    </div>

    {{-- RIGHT --}}
    <div class="rv-card">
      <h3 class="rv-cardTitle">Rental Summary</h3>

      <div class="rv-summaryList">
        <div class="rv-summaryRow">
          <span>Price / day</span>
          <strong id="summary_price_per_day">${{ number_format($instrument->rental_price_per_day, 2) }}</strong>
        </div>

        <div class="rv-summaryRow">
          <span>Quantity</span>
          <strong id="summary_qty">{{ old('qty', $qty ?? 1) }}</strong>
        </div>

        <div class="rv-summaryRow">
          <span>Total Days</span>
          <strong id="summary_days">0</strong>
        </div>

        <div class="rv-summaryRow">
          <span>Subtotal</span>
          <strong id="summary_subtotal">$0.00</strong>
        </div>

        <div class="rv-summaryRow rv-summaryRow--total">
          <span>Total</span>
          <strong id="summary_total">$0.00</strong>
        </div>
      </div>

      <div class="rv-rentalInfoBox" style="margin-top:16px;">
        <h4 style="margin-bottom:8px;">Payment Note</h4>
        <ul style="margin-left:18px;color:var(--muted);line-height:1.7;">
          <li>KBZ Pay: +959781911815 (Imaginary Music)</li>
          <li>Wave Pay: +959781911815 (Imaginary Music)</li>
          <li>Visa Card: 1838472828332 (Imaginary Music)</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const qtyInput = document.getElementById('qty');

    const summaryQty = document.getElementById('summary_qty');
    const summaryDays = document.getElementById('summary_days');
    const summarySubtotal = document.getElementById('summary_subtotal');
    const summaryTotal = document.getElementById('summary_total');

    const pricePerDay = {{ (float) $instrument->rental_price_per_day }};

    function calculateSummary() {
        const qty = parseInt(qtyInput.value || 1, 10);
        summaryQty.textContent = qty;

        let days = 0;

        if (startDate.value && endDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);

            if (!isNaN(start.getTime()) && !isNaN(end.getTime()) && end >= start) {
                const diff = end.getTime() - start.getTime();
                days = Math.floor(diff / (1000 * 60 * 60 * 24)) + 1;
            }
        }

        const total = qty * days * pricePerDay;

        summaryDays.textContent = days;
        summarySubtotal.textContent = '$' + total.toFixed(2);
        summaryTotal.textContent = '$' + total.toFixed(2);
    }

    startDate.addEventListener('change', calculateSummary);
    endDate.addEventListener('change', calculateSummary);
    qtyInput.addEventListener('input', calculateSummary);

    calculateSummary();
});
</script>
@endsection