<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Register — ZenTeams</title>
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<<<<<<< HEAD
        <!-- Name -->
        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input id="name" class="block mt-1 w-full"
                type="text" name="name" value="{{ old('name') }}" required />
            <x-input-error :messages="$errors->get('name')" />
=======
  <div class="brand-header">
    <div class="brand-logo" style="width: auto; height: auto; border-radius: 0; background: none; box-shadow: none; margin: 0 auto 14px;">
      <img src="{{ asset('images/zenteams.png') }}" alt="ZenTeams Logo" style="width: 60px; height: 60px;">
    </div>
    <h1 class="brand-title">ZenTeams</h1>
    <p class="powered-by" style="color: #6366f1; font-weight: 600; font-size: 14px; margin-top: 8px;">Powered by ZENSOL</p>
  </div>

  <div class="card">
    <h2>Create Account</h2>

    {{-- Flash Messages --}}
    @if (session('error'))
      <div class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16" class="me-1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
        </svg>
        {{ session('error') }}
      </div>
    @endif

    @if (session('success'))
      <div class="alert alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16" class="me-1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}" novalidate>
      @csrf
      
      {{-- Full Name --}}
      <div class="form-group @error('name') has-error @enderror">
        <label for="full_name">Full Name</label>
        <input 
          type="text" 
          id="full_name" 
          name="name" 
          value="{{ old('name') }}" 
          placeholder="Enter your full name" 
          autocomplete="name" 
          required 
          minlength="2"
          maxlength="50"
          pattern="^[\p{L}\s\-'.]+$"
          title="Name can only contain letters, spaces, hyphens, and apostrophes (2-50 characters)"
          class="@error('name') is-invalid @enderror"
        />
        @error('name')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Email --}}
      <div class="form-group @error('email') has-error @enderror">
        <label for="email">Email Address</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          value="{{ old('email') }}" 
          placeholder="Enter your email" 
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

      {{-- Phone --}}
      <div class="form-group @error('phone') has-error @enderror">
        <label for="phone">Phone Number</label>
        <input 
          type="tel" 
          id="phone" 
          name="phone" 
          value="{{ old('phone') }}" 
          placeholder="03001234567" 
          autocomplete="tel" 
          required 
          minlength="11"
          maxlength="11"
          pattern="^[0-9]{11}$"
          title="Phone number must be exactly 11 digits (e.g., 03001234567)"
          class="@error('phone') is-invalid @enderror"
        />
        @error('phone')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      {{-- Password --}}
      <div class="form-group @error('password') has-error @enderror">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder="Create a password (min 8 characters)" 
            autocomplete="new-password" 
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
>>>>>>> 11993c56ad809d9d4621c9058b97caf056a08947
        </div>
        @error('password')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

<<<<<<< HEAD
        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full"
                type="email" name="email" value="{{ old('email') }}" required />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" value="Phone" />
            <x-text-input id="phone" class="block mt-1 w-full"
                type="text" name="phone" value="{{ old('phone') }}" required />
            <x-input-error :messages="$errors->get('phone')" />
=======
      {{-- Confirm Password --}}
      <div class="form-group @error('password_confirmation') has-error @enderror">
        <label for="password_confirmation">Confirm Password</label>
        <div class="password-wrapper">
          <input 
            type="password" 
            id="password_confirmation" 
            name="password_confirmation" 
            placeholder="Confirm your password" 
            autocomplete="new-password" 
            required 
            class="@error('password_confirmation') is-invalid @enderror"
          />
          <button type="button" class="toggle-password" aria-label="Toggle confirm password visibility">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke-width="1.8" stroke="currentColor" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M2.25 12C3.75 7.5 7.5 4.5 12 4.5s8.25 3 9.75 7.5
                   c-1.5 4.5-5.25 7.5-9.75 7.5S3.75 16.5 2.25 12z"/>
              <circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
>>>>>>> 11993c56ad809d9d4621c9058b97caf056a08947
        </div>
        @error('password_confirmation')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

<<<<<<< HEAD
        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirm Password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                type="password" name="password_confirmation" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('login') }}" class="text-sm underline">
                Already registered?
            </a>

            <x-primary-button class="ms-4">
                Register
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
=======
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

  <p class="page-footer">&copy; 2026 ZenTeams. All rights reserved.</p>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
>>>>>>> 11993c56ad809d9d4621c9058b97caf056a08947
