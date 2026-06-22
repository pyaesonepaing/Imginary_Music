@extends('layouts.admin', ['title' => 'Return Details', 'pageTitle' => 'Return #'.$returnRecord->id])

@section('content')
<div class="order-top-grid">

    {{-- Customer --}}
    <div class="admin-card">
        <h3 class="section-title">Customer Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Name</span>
                <span class="info-value">
                    {{ $returnRecord->user?->first_name }} {{ $returnRecord->user?->last_name }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $returnRecord->user?->email ?? '-' }}</span>
            </div>
        </div>
    </div>

    {{-- Return Info --}}
    <div class="admin-card">
        <h3 class="section-title">Return Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge return-status return-{{ $returnRecord->status }}">
                        {{ ucfirst(str_replace('_',' ', $returnRecord->status)) }}
                    </span>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Condition</span>
                <span class="info-value">
                    {{ $returnRecord->condition ? str_replace('_',' ', ucfirst($returnRecord->condition)) : '-' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Requested</span>
                <span class="info-value">
                    {{ optional($returnRecord->requested_at)->format('d M Y H:i') ?: '-' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Received</span>
                <span class="info-value">
                    {{ optional($returnRecord->received_at)->format('d M Y H:i') ?: '-' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Inspected</span>
                <span class="info-value">
                    {{ optional($returnRecord->inspected_at)->format('d M Y H:i') ?: '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Update --}}
    <div class="admin-card">
        <h3 class="section-title">Update Return</h3>

        <form method="POST" action="{{ route('admin.returns.status', $returnRecord) }}">
            @csrf
            @method('PATCH')

            <div class="admin-form-group">
                <label>Status</label>
                <select name="status" class="admin-input">
                    @foreach(['requested','approved','in_transit','received','inspected','completed','rejected'] as $s)
                        <option value="{{ $s }}" @selected($returnRecord->status == $s)>
                            {{ ucfirst(str_replace('_',' ', $s)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group">
                <label>Condition</label>
                <select name="condition" class="admin-input">
                    <option value="">Select condition</option>
                    @foreach(['new','good','used','damaged','missing_parts'] as $c)
                        <option value="{{ $c }}" @selected($returnRecord->condition == $c)>
                            {{ ucfirst(str_replace('_',' ', $c)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="admin-form-group">
                <label>Notes</label>
                <textarea name="notes" class="admin-input" rows="3">{{ $returnRecord->notes }}</textarea>
            </div>

            <button class="admin-btn primary">Save Changes</button>
        </form>
    </div>

</div>

{{-- Notes --}}
<div class="admin-card" style="margin-top:20px;">
    <h3 class="section-title">Notes</h3>

    <div class="reason-box">
        {{ $returnRecord->notes ?: 'No notes provided.' }}
    </div>
</div>

{{-- Reference --}}
<div class="admin-card" style="margin-top:20px;">
    <h3 class="section-title">Returnable Reference</h3>

    <div class="info-list">
        <div class="info-row">
            <span class="info-label">Type</span>
            <span class="info-value">
                <span class="type-badge">
                    {{ class_basename($returnRecord->returnable_type) }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Reference ID</span>
            <span class="info-value">#{{ $returnRecord->returnable_id }}</span>
        </div>
    </div>
</div>
@endsection