<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — Recruitment & Employee Portal</title>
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
    <h2>Login</h2>

    @if ($errors->any())
      <div class="alert alert-error">
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-error">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
      @csrf
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required />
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

      <button type="submit" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2" stroke="currentColor" width="18" height="18">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25
               2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15
               M12 9l3 3m0 0l-3 3m3-3H3.75"/>
        </svg>
        Login
      </button>
    </form>

    <p class="switch-link">
      Don't have an account? <a href="{{ route('register') }}">Create account</a>
    </p>
  </div>

  <p class="page-footer">&copy; 2026 Government of Pakistan. All rights reserved.</p>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>