@extends('layouts.store', ['title' => 'Request Return'])

@section('content')
<div class="rv-container" style="padding:24px 0;">
    <h1 style="font-size:26px;font-weight:800;margin-bottom:16px;">Request Return</h1>

    <div class="rv-card">
        <form method="POST" action="{{ route('customer.returns.store') }}">
            @csrf

            <div class="rv-formRow2">
                <div>
                    <label>Return Type</label>
                    <select name="returnable_type" class="rv-input" required>
                        <option value="">Choose</option>
                        <option value="order">Order</option>
                        <option value="rental">Rental</option>
                    </select>
                </div>

                <div>
                    <label>Reference ID</label>
                    <input type="number" name="returnable_id" class="rv-input" required placeholder="Order or Rental ID">
                </div>
            </div>

            <div style="margin-top:12px;">
                <label>Notes</label>
                <textarea name="notes" class="rv-input" rows="4"></textarea>
            </div>

            <div style="margin-top:16px;">
                <button class="btn-primary">Submit Return Request</button>
            </div>
        </form>
    </div>
</div>
@endsection