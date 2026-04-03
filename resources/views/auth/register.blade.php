<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Register — Recruitment & Employee Portal</title>
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">
  <script src="{{ asset('js/main.js') }}"></script>
</head>
<body>

  <div class="brand-header">
    <div class="brand-logo">RE</div>
    <h1 class="brand-title">Recruitment &amp; Employee<br>Portal</h1>
    <p class="brand-subtitle">Government Management System</p>
  </div>

  <div class="card">
    <h2>Create Account</h2>

    @if ($errors->any())
      <div class="alert alert-error">
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-error">
        {{ session('error') }}
      </div>
    @endif

    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="name" required />
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required />
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+92 300 1234567" autocomplete="tel" required />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password" placeholder="Create a password" autocomplete="new-password" required />
          <button type="button" class="toggle-password" aria-label="Toggle password visibility">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke-width="1.8" stroke="currentColor" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M2.25 12C3.75 7.5 7.5 4.5 12 4.5s8.25 3 9.75 7.5
                   c-1.5 4.5-5.25 7.5-9.75 7.5S3.75 16.5 2.25 12z"/>
              <circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <div class="password-wrapper">
          <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" autocomplete="new-password" required />
          <button type="button" class="toggle-password" aria-label="Toggle confirm password visibility">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke-width="1.8" stroke="currentColor" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M2.25 12C3.75 7.5 7.5 4.5 12 4.5s8.25 3 9.75 7.5
                   c-1.5 4.5-5.25 7.5-9.75 7.5S3.75 16.5 2.25 12z"/>
              <circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2" stroke="currentColor" width="18" height="18">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0
               11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375
               0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512
               -.645-6.374-1.766z"/>
        </svg>
        Register
      </button>
    </form>

    <p class="switch-link">
      Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
  </div>

  <p class="page-footer">&copy; 2026 Government of Pakistan. All rights reserved.</p>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>