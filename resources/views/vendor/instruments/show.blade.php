@extends('layouts.vendor', ['title' => 'Instrument Details', 'pageTitle' => 'Instrument Details'])

@section('content')
<div class="admin-card">
    <div class="details-layout">
        <div class="details-images">
            <div class="preview-grid">
                @forelse($instrument->images as $image)
                    <div class="preview-card">
                        <img src="{{ asset('storage/' . $image->path) }}" alt="instrument image">
                    </div>
                @empty
                    <p>No images uploaded.</p>
                @endforelse
            </div>
        </div>

        <div class="details-info">
            <p><strong>Name:</strong> {{ $instrument->name }}</p>
            <p><strong>Category:</strong> {{ $instrument->category?->name ?? '-' }}</p>
            <p><strong>Brand:</strong> {{ $instrument->brand ?? '-' }}</p>
            <p><strong>Model:</strong> {{ $instrument->model ?? '-' }}</p>
            <p><strong>Colors:</strong>{{ $instrument->colors ?? '-' }}</p>
            <p><strong>Description:</strong> {{ $instrument->description ?? '-' }}</p>
            <p><strong>Quantity:</strong> {{ $instrument->quantity }}</p>
            <p><strong>Sale Price:</strong> {{ $instrument->sale_price ? '$' . number_format($instrument->sale_price, 2) : '-' }}</p>
            <p><strong>For Sale:</strong> {{ $instrument->is_for_sale ? 'Yes' : 'No' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($instrument->status) }}</p>
        </div>
    </div>

    <div class="form-actions" style="margin-top:20px;">
        <a href="{{ route('vendor.instruments.edit', $instrument) }}" class="admin-btn primary">Edit</a>
        <a href="{{ route('vendor.instruments.index') }}" class="admin-btn secondary">Back</a>
    </div>
</div>
@endsection