@extends('layouts.admin', ['title' => 'Contact Messages', 'pageTitle' => 'Contact Messages'])

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-section-title">All Contact Messages</h2>
            <p class="admin-section-subtitle">Review customer inquiries and manage responses.</p>
        </div>

        <div class="admin-toolbar">
            <input type="text" id="contactSearch" class="admin-input search-input" placeholder="Search messages...">
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="contactTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sender</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Replied At</th>
                    <th>Date</th>
                    <th style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                    <tr>
                        <td><span class="order-id">#{{ $message->id }}</span></td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr($message->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="customer-name">{{ $message->name }}</div>
                                    <div class="customer-email">{{ $message->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td>
                            {{ $message->subject ?: 'No Subject' }}
                        </td>

                        <td>
                            <span class="status-badge contact-status contact-{{ $message->status }}">
                                {{ ucfirst($message->status) }}
                            </span>
                        </td>

                        <td>
                            {{ optional($message->replied_at)->format('d M Y H:i') ?: '-' }}
                        </td>

                        <td>{{ $message->created_at->format('d M Y') }}</td>

                        <td>
                            <a href="{{ route('admin.contact.show', $message) }}" class="admin-btn secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No contact messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination-wrap">
        {{ $messages->links('components.admin-pagination') }}
    </div>
    
</div>
@endsection