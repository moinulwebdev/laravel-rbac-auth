@extends('layouts.guest')

@section('title', 'Register')

@section('auth-content')

    <div class="text-center mb-4">
        <h3>Sign Up</h3>
        <p>
            Already have an account?
            <a href="{{ route('login') }}">Sign in here</a>
        </p>
    </div>

    <div class="d-grid mb-3">
        <a class="btn btn-white text-dark text-decoration-none shadow-sm" href="{{ route('social.redirect', ['provider' => 'google']) }}">
            <img src="{{ asset('google.png') }}" width="16" class="me-2">
            Sign in with Google
        </a>
    </div>

    <div class="login-separater text-center mb-4"> <span>OR SIGN UP WITH EMAIL</span>
        <hr>
    </div>

    <div class="form-body">
        <form method="POST" action="{{ route('register') }}" class="row g-3">
            @csrf

            <div class="col-12">
                <label class="form-label">Name</label>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="Enter your name" autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="Enter your email"
                    autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password"
                        class="form-control border-end-0 @error('password') is-invalid @enderror"
                        placeholder="Enter password" autocomplete="new-password">
                    <span class="input-group-text bg-transparent toggle-password">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
                @error('password')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation"
                        class="form-control border-end-0" placeholder="Confirm password"
                        autocomplete="new-password">
                    <span class="input-group-text bg-transparent toggle-password">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
                @error('password_confirmation')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button class="btn btn-login w-100">Create Account</button>
            </div>

        </form>
    </div>

@endsection