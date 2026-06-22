@extends('layouts.admin', ['title' => 'Vendor Application', 'pageTitle' => 'Vendor Application #'.$vendorProfile->id])

@section('content')
<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Vendor Application #{{ $vendorProfile->id }}</h2>
    </div>

    <a href="{{ route('admin.vendor-applications.index') }}" class="admin-btn secondary">
        Back to Applications
    </a>
</div>

<div class="vendor-app-detail-grid">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3 class="section-title">Applicant Information</h3>
            </div>
        </div>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Full Name</span>
                <span class="info-value">
                    {{ $vendorProfile->user?->first_name }} {{ $vendorProfile->user?->last_name }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $vendorProfile->user?->email ?? '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Phone</span>
                <span class="info-value">{{ $vendorProfile->phone ?: '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Account Created</span>
                <span class="info-value">
                    {{ $vendorProfile->user?->created_at?->format('d M Y') ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3 class="section-title">Shop Information</h3>
            </div>
        </div>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Shop Name</span>
                <span class="info-value">{{ $vendorProfile->shop_name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Address</span>
                <span class="info-value">{{ $vendorProfile->address ?: '-' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge status-{{ $vendorProfile->status }}">
                        {{ ucfirst($vendorProfile->status) }}
                    </span>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Submitted At</span>
                <span class="info-value">{{ $vendorProfile->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>
</div>

@if($vendorProfile->status === 'pending')
    <div class="admin-card" style="margin-top:20px;">
        <div class="admin-card-header">
            <div>
                <h3 class="section-title">Application Decision</h3>
                <p class="admin-section-subtitle">Approve or reject this vendor request.</p>
            </div>
        </div>

        <div class="vendor-app-actions">
            <form method="POST" action="{{ route('admin.vendor-applications.approve', $vendorProfile) }}">
                @csrf
                @method('PATCH')
                <button class="admin-btn primary" type="submit">Approve Application</button>
            </form>

            <form method="POST" action="{{ route('admin.vendor-applications.reject', $vendorProfile) }}">
                @csrf
                @method('PATCH')
                <button class="admin-btn danger" type="submit">Reject Application</button>
            </form>
        </div>
    </div>
@else
    <div class="admin-card" style="margin-top:20px;">
        <div class="vendor-app-result">
            <div class="vendor-app-result__icon">
                {{ $vendorProfile->status === 'approved' ? '✓' : '!' }}
            </div>
            <div>
                <div class="vendor-app-result__title">
                    Application {{ ucfirst($vendorProfile->status) }}
                </div>
                <div class="vendor-app-result__text">
                    This vendor application has already been processed.
                </div>
            </div>
        </div>
    </div>
@endif
@endsection