@extends('layouts.store', ['title' => 'Sign Up'])

@section('content')
<div class="rv-container auth-wrap">

  <div class="auth-card auth-card--modern">

    {{-- LEFT SIDE --}}
    <div class="auth-left">
      <h1>Create your account ✨</h1>
      <p>Join our marketplace to rent instruments, buy gear, and earn loyalty points.</p>

      <div class="auth-bullets">
        <div class="item">
          <b>Rent for events</b>
          <span>Pick dates and rent instruments easily.</span>
        </div>
        <div class="item">
          <b>Buy trusted gear</b>
          <span>Shop instruments and accessories from vendors.</span>
        </div>
        <div class="item">
          <b>Earn rewards</b>
          <span>Collect points and redeem discounts later.</span>
        </div>
      </div>
    </div>

    {{-- RIGHT SIDE --}}
    <div class="auth-right">

      <div class="auth-title">Sign Up</div>

      {{-- Alerts --}}
      <x-alert />

      <form class="form auth-form" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <div class="row2">
          <div>
            <label>First name</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" required>
          </div>
          <div>
            <label>Last name</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" required>
          </div>
        </div>

        <div>
          <label>Username</label>
          <input type="text" name="username" value="{{ old('username') }}" required>
        </div>

        <div>
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="row2">
          <div>
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
          </div>
          <div>
            <label>Region</label>
            <input type="text" name="region" value="{{ old('region') }}">
          </div>
        </div>

        <div>
          <label>Address</label>
          <input type="text" name="address" value="{{ old('address') }}">
        </div>

        <div class="row2">
          <div>
            <label>Date of birth</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
          </div>
          <div>
            <label>Profile image</label>
            <input type="file" name="profile_image" accept="image/*">
          </div>
        </div>

        <div class="row2">
          <div>
            <label>Password</label>
            <input type="password" name="password" required>
          </div>
          <div>
            <label>Confirm</label>
            <input type="password" name="password_confirmation" required>
          </div>
        </div>

        <div class="auth-actions">
          <button class="auth-btn" type="submit">Create account</button>
          <a class="auth-link" href="{{ route('login') }}">Already have an account?</a>
        </div>
      </form>

      <p class="auth-small">
        By creating an account, you agree to our Terms & Privacy Policy.
      </p>

    </div>

  </div>
</div>
@endsection