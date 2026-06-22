@extends('layouts.admin', ['title' => 'Vendors', 'pageTitle' => 'Vendors'])

@section('content')
<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Vendor List</h2>
        <p class="admin-page-subtitle">All approved vendor accounts and their shop information.</p>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Vendors</h3>
            <p class="admin-section-subtitle">Manage approved sellers on the marketplace.</p>
        </div>
    </div>

    @if($vendors->count())
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Vendor</th>
                        <th>Shop Name</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendors as $vendor)
                        <tr>
                            <td>#{{ $vendor->id }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    @if($vendor->profile_image)
                                        <img src="{{ asset('storage/'.$vendor->profile_image) }}"
                                             alt="{{ $vendor->first_name }}"
                                             style="width:40px;height:40px;border-radius:999px;object-fit:cover;">
                                    @else
                                        <div style="width:40px;height:40px;border-radius:999px;background:#111;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;">
                                            {{ strtoupper(substr($vendor->first_name ?? 'V', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div style="font-weight:800;color:#111827;">
                                            {{ $vendor->first_name }} {{ $vendor->last_name }}
                                        </div>
                                        <div style="font-size:13px;color:#6b7280;">
                                            {{ $vendor->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $vendor->vendorProfile->shop_name ?? '-' }}</td>
                            <td>{{ $vendor->vendorProfile->phone ?? $vendor->phone ?? '-' }}</td>
                            <td>{{ $vendor->vendorProfile->address ?? '-' }}</td>
                            <td>
                                <span class="rv-pill">
                                    {{ ucfirst($vendor->vendorProfile->status ?? 'approved') }}
                                </span>
                            </td>
                            <td>{{ $vendor->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin-pagination-wrap">
            {{ $vendors->links('components.admin-pagination') }}
        </div>
    @else
        <div class="admin-empty-state">
            <div class="admin-empty-icon">🏪</div>
            <h3>No vendors found</h3>
            <p>No vendor accounts are available yet.</p>
        </div>
    @endif
</div>
@endsection