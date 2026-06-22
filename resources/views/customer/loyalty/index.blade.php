@extends('layouts.store', ['title' => 'My Loyalty Points'])

@section('content')
<div class="rv-container" style="padding:30px 0;">

  <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;">
    ⭐ My Loyalty Points
  </h1>

  {{-- Balance Card --}}
  <div class="rv-loyaltyCard">
    <div>
      <div class="rv-loyaltyLabel">Current Balance</div>
      <div class="rv-loyaltyBalance">
        {{ $account->balance_points ?? 0 }} Points
      </div>
    </div>

    <div class="rv-loyaltyInfo">
      Earn points when you buy or rent instruments.
      Redeem them for discounts in future purchases.
    </div>
  </div>

  {{-- Transactions --}}
  <div class="rv-card" style="margin-top:30px;">
    <h3 style="font-weight:700;margin-bottom:15px;">Points History</h3>

    @if(!$account || $account->transactions->count() === 0)
        <p>No loyalty transactions yet.</p>
    @else
        <table class="rv-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Source</th>
                    <th class="text-right">Points</th>
                </tr>
            </thead>
            <tbody>
                @foreach($account->transactions as $t)
                    <tr>
                        <td>{{ $t->created_at->format('d M Y') }}</td>
                        <td>{{ ucfirst($t->source_type) }} #{{ $t->source_id }}</td>
                        <td class="text-right">
                            +{{ $t->points_earned }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
  </div>

</div>
@endsection