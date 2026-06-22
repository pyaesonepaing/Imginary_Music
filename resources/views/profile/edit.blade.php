@extends('layouts.store', ['title' => 'My Profile'])

@section('content')
<div class="rv-container" style="padding:26px 0;">

  <div class="rv-pageHead">
    <h1>My Profile</h1>
    <p class="muted">Manage your personal information and security settings.</p>
  </div>

  @if(session('success'))
    <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
  @endif

  <div class="rv-profileLayout">

    {{-- LEFT CARD (Avatar + Loyalty) --}}
    <div class="rv-card rv-profileSide">
      <div class="rv-avatarWrap">
        @if($user->profile_image)
          <img class="rv-avatarImg" src="{{ asset('storage/'.$user->profile_image) }}" alt="Profile">
        @else
          <div class="rv-avatarPlaceholder">
            {{ strtoupper(substr($user->first_name ?? 'U',0,1)) }}
          </div>
        @endif
          
        <div class="rv-avatarInfo">
          <div class="rv-avatarName">{{ $user->first_name }} {{ $user->last_name }}</div>
          <div class="muted">{{ $user->username }}</div>
        </div>
      </div>

      <div class="rv-loyaltyMini">
        <div class="rv-loyaltyMini__label">Loyalty Points</div>
        <div class="rv-loyaltyMini__value">
          ⭐ {{ $user->loyaltyAccount->balance_points ?? 0 }}
        </div>
        <a class="rv-linkBtn" href="{{ route('customer.loyalty.index') }}">View details</a>
      </div>
    </div>

    {{-- RIGHT (Forms) --}}
    <div class="rv-profileMain">

      {{-- Profile form --}}
      <div class="rv-card">
        <h3 class="rv-cardTitle">Profile Information</h3>

        @if ($errors->any())
          <div class="rv-alert rv-alert--error">
            <ul style="margin-left:18px;">
              @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PATCH')

          <div class="rv-formRow2">
            <div>
              <label>First name</label>
              <input name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
            </div>
            <div>
              <label>Last name</label>
              <input name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
            </div>
          </div>

          <div class="rv-formRow2">
            <div>
              <label>Username</label>
              <input name="username" value="{{ old('username', $user->username) }}" required>
            </div>
            <div>
              <label>Date of Birth</label>
              <input
                  type="date"
                  name="date_of_birth"
                  value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}"
              >
            </div>
          </div>

          <div class="rv-formRow2">
            <div>
              <label>Email</label>
              <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div>
              <label>Phone</label>
              <input name="phone" value="{{ old('phone', $user->phone) }}">
            </div>
          </div>

          <div class="rv-formRow2">
            <div>
              <label>Region</label>
              <input name="region" value="{{ old('region', $user->region) }}">
            </div>
            <div>
              <label>Profile Image</label>
              <input type="file" name="profile_image" accept="image/*">
            </div>
          </div>

          <div>
            <label>Address</label>
            <input name="address" value="{{ old('address', $user->address) }}">
          </div>

          <div class="rv-formActions">
            <button class="btn-primary" type="submit">Save changes</button>
          </div>
        </form>
      </div>

      {{-- Password form --}}
      <div class="rv-card" style="margin-top:16px;">
        <h3 class="rv-cardTitle">Change Password</h3>

        <form method="POST" action="{{ route('profile.password') }}">
          @csrf
          @method('PATCH')

          <div class="rv-formRow2">
            <div>
              <label>Current password</label>
              <input type="password" name="current_password" required>
              @error('current_password')
                <div class="rv-errorText">{{ $message }}</div>
              @enderror
            </div>
            <div></div>
          </div>

          <div class="rv-formRow2">
            <div>
              <label>New password</label>
              <input type="password" name="password" required>
              <div class="rv-errorText" style="color:#6b7280;">
                Password must be at least 8 characters and include uppercase, lowercase, number, and special character.
              </div>
            </div>
            <div>
              <label>Confirm new password</label>
              <input type="password" name="password_confirmation" required>
            </div>
          </div>

          <div class="rv-formActions">
            <button class="btn-primary" type="submit">Update password</button>
          </div>
        </form>
      </div>

    </div>
  </div>

</div>
@endsection