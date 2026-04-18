@extends('layouts.guest')

@section('title', 'Verify Email')

@section('auth-content')

    <div class="text-center mb-4">
        <img src="{{ asset('password.jpg') }}" class="rounded" width="90" alt="Icon">
    </div>

    <h4 class="mt-4 font-weight-bold">Must verify?</h4>
    <div class="mb-4 text-sm text-black">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm btn-login rounded-sm p-2">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf

        <div class="w-100 my-2">
            <button type="submit" class="btn btn-login w-100">
                Resend Verification Email
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <div class="w-100 my-2">
            <button type="submit" class="btn btn-login w-100">
                Log Out
            </button>
        </div>
    </form>

@endsection