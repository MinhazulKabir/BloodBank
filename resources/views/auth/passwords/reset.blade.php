@extends('layouts.auth')

@section('title', 'Set New Password — ' . config('app.name', 'BloodBank'))

@section('content')
    <div class="bb-auth-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <h1 class="h4 fw-bold mb-1">@lang('quickadmin.qa_reset_password')</h1>
            <p class="small text-secondary mb-0">Choose a new password for your account</p>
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

        <form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="form-label small fw-semibold">@lang('quickadmin.qa_email')</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div>
                <label for="password" class="form-label small fw-semibold">@lang('quickadmin.qa_password')</label>
                <input id="password" type="password" name="password" class="form-control" required>
            </div>

            <div>
                <label for="password_confirmation" class="form-label small fw-semibold">@lang('quickadmin.qa_confirm_password')</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-danger fw-semibold py-2">
                @lang('quickadmin.qa_reset_password')
            </button>
        </form>
    </div>
@endsection
