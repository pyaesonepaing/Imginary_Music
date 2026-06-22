@extends('layouts.vendor', ['title' => 'Profile Settings'])

@section('content')
<div class="admin-card">

    <div class="admin-card-header">
        <div>
            <h3 class="section-title">Profile Settings</h3>
            <p class="admin-section-subtitle">Update your account and shop information.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="admin-alert error">
            <ul style="margin-left:18px;">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('vendor.pf.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">

            <div class="admin-form-group" style="grid-column: span 2;">
                <label>Profile Image</label>
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:12px;">
                    @if($user->profile_image)
                        <img src="{{ asset('storage/'.$user->profile_image) }}" alt="Profile"
                             style="width:70px; height:70px; object-fit:cover; border-radius:999px; border:1px solid #e5e7eb;">
                    @else
                        <div style="width:70px; height:70px; border-radius:999px; background:#111; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:900;">
                            {{ strtoupper(substr($vendor->shop_name ?? $user->first_name ?? 'V', 0, 1)) }}
                        </div>
                    @endif

                    <input type="file" name="profile_image" class="admin-input" accept="image/*">
                </div>
            </div>

            <div class="admin-form-group">
                <label>First Name</label>
                <input type="text" name="first_name" class="admin-input"
                       value="{{ old('first_name', $user->first_name) }}" required>
            </div>

            <div class="admin-form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" class="admin-input"
                       value="{{ old('last_name', $user->last_name) }}" required>
            </div>

            <div class="admin-form-group">
                <label>Username</label>
                <input type="text" name="username" class="admin-input"
                       value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="admin-form-group">
                <label>Email</label>
                <input type="email" name="email" class="admin-input"
                       value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="admin-form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="admin-input"
                       value="{{ old('phone', $user->phone) }}">
            </div>

            <div class="admin-form-group">
                <label>Region</label>
                <input type="text" name="region" class="admin-input"
                       value="{{ old('region', $user->region) }}">
            </div>

            <div class="admin-form-group" style="grid-column: span 2;">
                <label>Address</label>
                <textarea name="address" class="admin-input" rows="3">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="admin-form-group">
                <label>Shop Name</label>
                <input type="text" name="shop_name" class="admin-input"
                       value="{{ old('shop_name', $vendor->shop_name) }}" required>
            </div>

        </div>

        <div style="margin-top:20px;">
            <button type="submit" class="admin-btn primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection