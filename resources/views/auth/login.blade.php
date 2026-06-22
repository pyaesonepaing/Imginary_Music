@extends('layouts.store', ['title' => 'Log In'])

@section('content')
<div class="rv-container auth-wrap">
  <div class="auth-card">

    <div class="auth-left">
      <h1>Welcome</h1>
      <p>Log in to rent instruments, buy gear, save favorites, and track orders.</p>

      <div class="auth-bullets">
        <div class="item">
          <b>Favorites</b>
          <span class="auth-small">Save instruments you love and come back later.</span>
        </div>
        <div class="item">
          <b>Rent &amp; Buy</b>
          <span class="auth-small">Checkout quickly and securely.</span>
        </div>
        <div class="item">
          <b>Loyalty Points</b>
          <span class="auth-small">Earn points every time you rent or buy.</span>
        </div>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-title">Log In</div>

      @if ($errors->any())
        <div class="auth-error">
          <ul style="margin-left:16px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form class="form" method="POST" action="{{ route('login') }}">
        @csrf

        <div>
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>

        <div>
          <label>Password</label>
          <input type="password" name="password" required autocomplete="current-password">
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
          <label style="display:flex;align-items:center;gap:8px;margin:0;font-weight:600;color:#111">
            <input type="checkbox" name="remember">
            Remember me
          </label>

          @if (Route::has('password.request'))
            <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
          @endif
        </div>

        <div class="auth-actions">
          <button class="auth-btn" type="submit">Log In</button>
          <a class="auth-link" href="{{ route('register') }}">Create account</a>
        </div>
      </form>

      <p class="auth-small" style="margin-top:12px">
        By continuing, you agree to our Terms &amp; Privacy Policy.
      </p>
    </div>

  </div>
</div>
@endsection
