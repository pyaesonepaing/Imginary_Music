@extends('layouts.admin')

@php
    $pageTitle = 'Category Details';
@endphp

@section('content')
    <div class="card">
        <div class="details-box">
            <p><strong>ID:</strong> {{ $category->id }}</p>
            <p><strong>Name:</strong> {{ $category->name }}</p>
            <p><strong>Created At:</strong> {{ $category->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>Updated At:</strong> {{ $category->updated_at->format('Y-m-d H:i:s') }}</p>
        </div>

        <div class="form-actions" style="margin-top: 20px;">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
@endsection