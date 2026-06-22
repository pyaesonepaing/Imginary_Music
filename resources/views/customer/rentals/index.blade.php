@extends('layouts.store', ['title' => 'My Rentals'])

@section('content')
<div class="rv-container" style="padding:24px 0;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h1 style="font-size:24px;font-weight:700;">My Rentals</h1>
    <a class="btn-primary" href="{{ route('instruments.index') }}">Rent More</a>
  </div>

  @if(session('success'))
    <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
  @endif

  @if($rentals->count() === 0)
    <div class="rv-empty">
      <h3>No rentals yet</h3>
      <p>Rentals you create will appear here.</p>
    </div>
  @else
    <div class="rv-card">
      <table class="rv-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
            <th class="text-right">Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($rentals as $r)
            <tr>
              <td>#{{ $r->id }}</td>
              <td>{{ \Carbon\Carbon::parse($r->start_date)->format('d M Y') }}</td>
              <td>{{ \Carbon\Carbon::parse($r->end_date)->format('d M Y') }}</td>
              <td><span class="rv-pill">{{ ucfirst($r->status) }}</span></td>
              <td class="text-right">${{ number_format($r->total,2) }}</td>
              <td class="text-right">
                <a class="rv-link" href="{{ route('customer.rentals.show', $r) }}">View</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div style="margin-top:14px;">
        {{ $rentals->links() }}
      </div>
    </div>
  @endif
</div>
@endsection