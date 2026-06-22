@extends('layouts.admin', ['title' => 'Returns', 'pageTitle' => 'Returns'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Returns</h2>
            <p class="admin-section-subtitle">Manage product returns and track their lifecycle.</p>
        </div>

        <div class="admin-toolbar">
            <input type="text" id="returnSearch" class="admin-input search-input" placeholder="Search returns...">
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="returnsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Reference</th>
                    <th>Status</th>
                    <th>Condition</th>
                    <th>Requested</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $return)
                    <tr>
                        <td><span class="order-id">#{{ $return->id }}</span></td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr($return->user?->first_name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="customer-name">
                                        {{ $return->user?->first_name }} {{ $return->user?->last_name }}
                                    </div>
                                    <div class="customer-email">
                                        {{ $return->user?->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="type-badge">
                                {{ class_basename($return->returnable_type) }}
                            </span>
                        </td>

                        <td>#{{ $return->returnable_id }}</td>

                        <td>
                            <span class="status-badge return-status return-{{ $return->status }}">
                                {{ ucfirst(str_replace('_',' ', $return->status)) }}
                            </span>
                        </td>

                        <td>
                            @if($return->condition)
                                <span class="condition-badge condition-{{ $return->condition }}">
                                    {{ str_replace('_',' ', ucfirst($return->condition)) }}
                                </span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ optional($return->requested_at)->format('d M Y') ?: '-' }}
                        </td>

                        <td>
                            <a href="{{ route('admin.returns.show', $return) }}" class="admin-btn secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">No returns found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $returns->links('components.admin-pagination') }}
    </div>
</div>
@endsection