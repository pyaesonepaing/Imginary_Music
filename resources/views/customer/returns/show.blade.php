@extends('layouts.store', ['title' => 'Return Request'])

@section('content')
<div class="rv-container" style="padding:24px 0;">
    <h1 style="font-size:26px;font-weight:800;margin-bottom:16px;">Return #{{ $returnRecord->id }}</h1>

    <div class="rv-card">
        <p><b>Type:</b> {{ class_basename($returnRecord->returnable_type) }}</p>
        <p><b>Reference:</b> #{{ $returnRecord->returnable_id }}</p>
        <p><b>Status:</b> {{ $returnRecord->status }}</p>
        <p><b>Condition:</b> {{ $returnRecord->condition ?: '-' }}</p>
        <p><b>Requested At:</b> {{ optional($returnRecord->requested_at)->format('d M Y H:i') ?: '-' }}</p>
        <p><b>Received At:</b> {{ optional($returnRecord->received_at)->format('d M Y H:i') ?: '-' }}</p>
        <p><b>Inspected At:</b> {{ optional($returnRecord->inspected_at)->format('d M Y H:i') ?: '-' }}</p>
        <p><b>Notes:</b> {{ $returnRecord->notes ?: '-' }}</p>
    </div>
</div>
@endsection