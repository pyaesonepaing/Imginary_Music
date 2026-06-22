@extends('layouts.admin', ['title' => 'Users', 'pageTitle' => 'Users'])

@section('content')
<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">User List</h2>
        <p class="admin-page-subtitle">All registered users on the platform.</p>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Users</h3>
            <p class="admin-section-subtitle">Browse customer, vendor, and admin accounts.</p>
        </div>
    </div>

    @if($users->count())
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Region</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    @if($user->profile_image)
                                        <img src="{{ asset('storage/'.$user->profile_image) }}"
                                             alt="{{ $user->first_name }}"
                                             style="width:40px;height:40px;border-radius:999px;object-fit:cover;">
                                    @else
                                        <div style="width:40px;height:40px;border-radius:999px;background:#111;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;">
                                            {{ strtoupper(substr($user->first_name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div style="font-weight:800;color:#111827;">
                                            {{ $user->first_name }} {{ $user->last_name }}
                                        </div>
                                        <div style="font-size:13px;color:#6b7280;">
                                            {{ $user->username ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>{{ $user->region ?? '-' }}</td>
                            <td>
                                @php
                                    $role = $user->roles->first()?->name ?? 'user';
                                @endphp
                                <span class="rv-pill">{{ ucfirst($role) }}</span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin-pagination-wrap">
            {{ $users->links('components.admin-pagination') }}
        </div>
    @else
        <div class="admin-empty-state">
            <div class="admin-empty-icon">👤</div>
            <h3>No users found</h3>
            <p>No registered users are available yet.</p>
        </div>
    @endif
</div>
@endsection