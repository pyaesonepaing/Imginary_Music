@extends('layouts.admin', ['title' => 'Edit Coupon', 'pageTitle' => 'Edit Coupon'])

@section('content')
<div class="admin-card">
    <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label>Coupon Code</label>
                <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="admin-input">
                @error('code') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Discount Type</label>
                <select name="discount_type" class="admin-input">
                    <option value="percentage" @selected(old('discount_type', $coupon->discount_type) == 'percentage')>Percentage</option>
                    <option value="fixed" @selected(old('discount_type', $coupon->discount_type) == 'fixed')>Fixed</option>
                </select>
                @error('discount_type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Discount Value</label>
                <input type="number" step="0.01" name="discount_value" value="{{ old('discount_value', $coupon->discount_value) }}" class="admin-input">
                @error('discount_value') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Minimum Order Amount</label>
                <input type="number" step="0.01" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" class="admin-input">
                @error('min_order_amount') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Valid From</label>
                <input type="date" name="valid_from" value="{{ old('valid_from', optional($coupon->valid_from)->format('Y-m-d')) }}" class="admin-input">
                @error('valid_from') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Valid Until</label>
                <input type="date" name="valid_until" value="{{ old('valid_until', optional($coupon->valid_until)->format('Y-m-d')) }}" class="admin-input">
                @error('valid_until') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Max Usage</label>
                <input type="number" name="max_usage" value="{{ old('max_usage', $coupon->max_usage) }}" class="admin-input">
                @error('max_usage') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group checkbox-group">
                <label class="checkbox-inline">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active))>
                    Active
                </label>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 20px;">
            <button type="submit" class="admin-btn primary">Update Coupon</button>
            <a href="{{ route('admin.coupons.index') }}" class="admin-btn secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection