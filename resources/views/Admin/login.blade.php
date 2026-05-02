<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login — ZenTeams</title>
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

  <div class="brand-header">
    <div class="brand-logo" style="width: auto; height: auto; border-radius: 0; background: none; box-shadow: none; margin: 0 auto 14px;">
      <img src="{{ asset('images/zenteams.png') }}" alt="ZenTeams Logo" style="width: 60px; height: 60px;">
    </div>
    <h1 class="brand-title">ZenTeams</h1>
    <p class="powered-by" style="color: #6366f1; font-weight: 600; font-size: 14px; margin-top: 8px;">Powered by ZENSOL</p>
    <p style="color: #dc2626; font-weight: 600; font-size: 16px; margin-top: 12px;">Admin Portal</p>
  </div>

  <div class="card">
    <h2>Admin Login</h2>

    {{-- Flash Messages --}}
    @if (session('success'))
      <div class="alert alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16" class="me-1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16" class="me-1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
        </svg>
        {{ session('error') }}
      </div>
    @endif

    @if (session('status'))
      <div class="alert alert-success">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" novalidate>
      @csrf
      
      {{-- Email Field --}}
      <div class="form-group @error('email') has-error @enderror">
        <label for="email">Email Address</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          value="" 
          placeholder="Enter admin email" 
          autocomplete="email" 
          required 
          maxlength="255"
          title="Please enter a valid email address"
          class="@error('email') is-invalid @enderror"
        />
        @error('email')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Password Field --}}
      <div class="form-group @error('password') has-error @enderror">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder="Enter admin password" 
            autocomplete="current-password" 
            required 
            minlength="8"
            title="Password must be at least 8 characters"
            class="@error('password') is-invalid @enderror"
          />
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

    {{-- No Register link for Admin --}}
    <p class="switch-link" style="margin-top: 20px; font-size: 12px; color: #666;">
      Authorized Personnel Only
    </p>
  </div>

  <p class="page-footer">&copy; 2026 ZenTeams. All rights reserved.</p>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
