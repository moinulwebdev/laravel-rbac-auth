@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('auth-content')

    <div class="text-center mb-4">
        <img src="{{ asset('password.jpg') }}" class="rounded" width="90" alt="Icon">
    </div>

    <h4 class="mt-4 font-weight-bold">Forgot Password?</h4>
    <p class="mb-4 text-sm text-black">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
    </p>

    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label class="form-label">Email address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="example@user.com"
                autofocus
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-login w-100">
                Send Password Reset Link
            </button>

            <a href="{{ route('login') }}" class="btn btn-login w-100 text-decoration-none">
                <i class="bx bx-arrow-back me-1"></i> Back to Login
            </a>
        </div>
    </form>

@endsection