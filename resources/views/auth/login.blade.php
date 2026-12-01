@extends('layouts.auth')

@section('title', 'Login — ' . config('app.name', 'BloodBank'))

@section('content')
    <div class="bb-auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <a href="{{ route('article.home') }}" class="d-inline-block mb-2">
                <img src="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}" alt="BloodBank" width="72" height="72" class="rounded-circle bg-white p-2 shadow-sm">
            </a>
            <h1 class="h4 fw-bold mb-1">{{ ucfirst(config('app.name')) }} @lang('quickadmin.qa_login')</h1>
            <p class="small text-secondary mb-0">Sign in to manage your donor profile or dashboard</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small">
                <strong>@lang('quickadmin.qa_whoops')</strong> @lang('quickadmin.qa_there_were_problems_with_input'):
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('auth.login') }}" class="d-grid gap-3">
            @csrf

            <div>
                <label for="email" class="form-label small fw-semibold">@lang('quickadmin.qa_email')</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Your Email Address" required autofocus>
            </div>

            <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label small fw-semibold mb-0">@lang('quickadmin.qa_password')</label>
                    <a href="{{ route('auth.password.reset') }}" class="small text-info text-decoration-none">@lang('quickadmin.qa_forgot_password')</a>
                </div>
                <input id="password" type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small" for="remember">
                    @lang('quickadmin.qa_remember_me')
                </label>
            </div>

            <button type="submit" class="btn btn-danger fw-semibold py-2">
                <i class="fa-solid fa-right-to-bracket me-1"></i> @lang('quickadmin.qa_login')
            </button>
        </form>

        <hr class="border-secondary border-opacity-25 my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <a href="{{ route('article.home') }}" class="text-secondary text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i>Back to Home
            </a>
            <a href="{{ route('register') }}" class="text-white fw-semibold text-decoration-none">
                Create Donor Account <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
@endsection
