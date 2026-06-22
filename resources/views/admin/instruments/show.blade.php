@extends('layouts.admin')

@php
    $pageTitle = 'Instrument Details';
@endphp

@section('content')
    <div class="card">
        <div class="details-layout">
            <div class="details-images">
                @if($instrument->images->count())
                    <div class="preview-grid">
                        @foreach($instrument->images as $image)
                            <div class="preview-card">
                                <img src="{{ asset('storage/' . $image->path) }}" alt="instrument">
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No images available.</p>
                @endif
            </div>

            <div class="details-info">
                <p><strong>Name:</strong> {{ $instrument->name }}</p>
                <p><strong>Category:</strong> {{ $instrument->category->name ?? '-' }}</p>
                <p><strong>Brand:</strong> {{ $instrument->brand ?? '-' }}</p>
                <p><strong>Model:</strong> {{ $instrument->model ?? '-' }}</p>
                <p><strong>Colors:</strong> {{ $instrument->colors ?? '-' }}</p>
                <p><strong>Quantity:</strong> {{ $instrument->quantity }}</p>
                <p><strong>Description:</strong> {{ $instrument->description ?? '-' }}</p>
                <p><strong>Sale Price:</strong> {{ $instrument->sale_price ? '$' . number_format($instrument->sale_price, 2) : '-' }}</p>
                <p><strong>Rental Price / Day:</strong> {{ $instrument->rental_price_per_day ? '$' . number_format($instrument->rental_price_per_day, 2) : '-' }}</p>
                <p><strong>For Sale:</strong> {{ $instrument->is_for_sale ? 'Yes' : 'No' }}</p>
                <p><strong>For Rent:</strong> {{ $instrument->is_for_rent ? 'Yes' : 'No' }}</p>
                <p><strong>Status:</strong> {{ ucfirst($instrument->status) }}</p>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.instruments.edit', $instrument) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.instruments.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
@endsection