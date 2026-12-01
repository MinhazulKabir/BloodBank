@extends('layouts.auth')

@section('title', 'Reset Password — ' . config('app.name', 'BloodBank'))

@section('content')
    <div class="bb-auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <h1 class="h4 fw-bold mb-1">Reset Password</h1>
            <p class="small text-secondary mb-0">Enter your email address to receive a password reset link</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 px-3 small">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('auth.password.email') }}" class="d-grid gap-3">
            @csrf

            <div>
                <label for="email" class="form-label small fw-semibold">@lang('quickadmin.qa_email')</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Your Email Address" required>
            </div>

            <button type="submit" class="btn btn-danger fw-semibold py-2">
                Send Password Reset Link
            </button>
        </form>

        <div class="text-center mt-4 small">
            <a href="{{ route('login') }}" class="text-secondary text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>
@endsection
