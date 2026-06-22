@extends('layouts.admin', ['title' => 'Contact Message Details', 'pageTitle' => 'Message #'.$contactMessage->id])

@section('content')
<div class="order-top-grid">
    <div class="admin-card">
        <h3 class="section-title">Sender Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Name</span>
                <span class="info-value">{{ $contactMessage->name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $contactMessage->email }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">User Account</span>
                <span class="info-value">
                    @if($contactMessage->user)
                        {{ $contactMessage->user->first_name }} {{ $contactMessage->user->last_name }}
                    @else
                        Guest
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Message Info</h3>

        <div class="info-list">
            <div class="info-row">
                <span class="info-label">Subject</span>
                <span class="info-value">{{ $contactMessage->subject ?: 'No Subject' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge contact-status contact-{{ $contactMessage->status }}">
                        {{ ucfirst($contactMessage->status) }}
                    </span>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Created At</span>
                <span class="info-value">{{ $contactMessage->created_at->format('d M Y H:i') }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Replied At</span>
                <span class="info-value">{{ optional($contactMessage->replied_at)->format('d M Y H:i') ?: '-' }}</span>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <h3 class="section-title">Update Status</h3>

        <form method="POST" action="{{ route('admin.contact.status', $contactMessage) }}">
            @csrf
            @method('PATCH')

            <div class="admin-form-group">
                <label for="status">Message Status</label>
                <select name="status" id="status" class="admin-input">
                    @foreach(['new','replied','closed'] as $status)
                        <option value="{{ $status }}" @selected($contactMessage->status == $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="admin-btn primary">Save Changes</button>
        </form>
    </div>
</div>

<div class="admin-card" style="margin-top:20px;">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Message Content</h3>
            <p class="admin-section-subtitle">Full message sent by the customer.</p>
        </div>
    </div>

    <div class="reason-box">
        {{ $contactMessage->message }}
    </div>
</div>
@endsection