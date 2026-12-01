@extends('layouts.auth')

@section('title', 'Register as Donor — ' . config('app.name', 'BloodBank'))

@section('content')
    <div class="bb-auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <a href="{{ route('article.home') }}" class="d-inline-block mb-2">
                <img src="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}" alt="BloodBank" width="68" height="68" class="rounded-circle bg-white p-2 shadow-sm">
            </a>
            <h1 class="h4 fw-bold mb-1">Become a Blood Donor</h1>
            <p class="small text-secondary mb-0">Create an account to publish and update your donor profile</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('auth.register') }}" class="d-grid gap-3">
            @csrf

            <div>
                <label for="name" class="form-label small fw-semibold">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Your Full Name" required autofocus>
            </div>

            <div>
                <label for="email" class="form-label small fw-semibold">@lang('quickadmin.qa_email')</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@example.com" required>
            </div>

            <div>
                <label for="password" class="form-label small fw-semibold">@lang('quickadmin.qa_password')</label>
                <input id="password" type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
            </div>

            <div>
                <label for="password_confirmation" class="form-label small fw-semibold">@lang('quickadmin.qa_confirm_password')</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            </div>

            <button type="submit" class="btn btn-danger fw-semibold py-2">
                <i class="fa-solid fa-user-plus me-1"></i> @lang('quickadmin.qa_register')
            </button>
        </form>

        <hr class="border-secondary border-opacity-25 my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <a href="{{ route('article.home') }}" class="text-secondary text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i>Back to Home
            </a>
            <a href="{{ route('login') }}" class="text-white fw-semibold text-decoration-none">
                Already have an account? Login
            </a>
        </div>
    </div>
@endsection
