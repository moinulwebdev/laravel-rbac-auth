@extends('layouts.guest')

@section('title', 'Login')

@section('auth-content')

    <div class="text-center mb-4">
        <h3>Sign In</h3>
        <p>
            Don't have an account yet?
            <a href="{{ route('register') }}">Sign up here</a>
        </p>
    </div>

    <div class="d-grid mb-3">
        <a class="btn btn-white text-dark text-decoration-none shadow-sm" href="{{ route('social.redirect', ['provider' => 'google']) }}">
            <img src="{{ asset('google.png') }}" width="16" class="me-2">
            Sign in with Google
        </a>
    </div>

    <div class="login-separater text-center mb-3">
        <span>OR SIGN IN WITH EMAIL</span>
        <hr>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Enter your email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <div class="input-group">
                <input type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Enter password">

                <span class="input-group-text toggle-password" style="cursor:pointer;">
                    <i class="bx bx-hide"></i>
                </span>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="remember">
                <label class="form-check-label">Remember</label>
            </div>

            <a href="{{ route('password.request') }}">Forgot?</a>
        </div>

        <div class="d-grid">
            <button class="btn btn-login w-100">Sign in</button>
        </div>

    </form>

@endsection