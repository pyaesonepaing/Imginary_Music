@extends('layouts.store', ['title' => 'My Returns'])

@section('content')
<div class="rv-container" style="padding:24px 0;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h1 style="font-size:26px;font-weight:800;">My Returns</h1>
        <a href="{{ route('customer.returns.create') }}" class="btn-primary">Request Return</a>
    </div>

    @if(session('success'))
        <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
    @endif

    <div class="rv-card">
        <table class="rv-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Reference</th>
                    <th>Status</th>
                    <th>Condition</th>
                    <th>Requested</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $return)
                    <tr>
                        <td>#{{ $return->id }}</td>
                        <td>{{ class_basename($return->returnable_type) }}</td>
                        <td>#{{ $return->returnable_id }}</td>
                        <td>{{ $return->status }}</td>
                        <td>{{ $return->condition ?: '-' }}</td>
                        <td>{{ optional($return->requested_at)->format('d M Y') ?: '-' }}</td>
                        <td>
                            <a href="{{ route('customer.returns.show', $return) }}" class="rv-link">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No returns yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">
            {{ $returns->links() }}
        </div>
    </div>
</div>
@endsection