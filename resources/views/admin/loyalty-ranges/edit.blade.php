@extends('layouts.admin', ['title' => 'Edit Loyalty Range', 'pageTitle' => 'Edit Loyalty Range'])

@section('content')
<div class="admin-card">
    <form method="POST" action="{{ route('admin.loyalty_ranges.update', $range) }}">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">
            <div class="admin-form-group">
                <label>Action Type</label>
                <select name="action_type" class="admin-input">
                    <option value="purchase" @selected(old('action_type', $range->action_type) == 'purchase')>Purchase</option>
                    <option value="rental" @selected(old('action_type', $range->action_type) == 'rental')>Rental</option>
                </select>
                @error('action_type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Minimum Amount</label>
                <input type="number" step="0.01" name="min_amount" value="{{ old('min_amount', $range->min_amount) }}" class="admin-input">
                @error('min_amount') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Maximum Amount</label>
                <input type="number" step="0.01" name="max_amount" value="{{ old('max_amount', $range->max_amount) }}" class="admin-input">
                @error('max_amount') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group">
                <label>Points Awarded</label>
                <input type="number" step="0.01" name="points_awarded" value="{{ old('points_awarded', $range->points_awarded) }}" class="admin-input">
                @error('points_awarded') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="admin-form-group checkbox-group">
                <label class="checkbox-inline">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $range->is_active))>
                    Active
                </label>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 20px;">
            <button type="submit" class="admin-btn primary">Update Range</button>
            <a href="{{ route('admin.loyalty_ranges.index') }}" class="admin-btn secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection