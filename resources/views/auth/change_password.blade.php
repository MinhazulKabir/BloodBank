@extends('layouts.app')

@section('title', 'Change Password — BloodBank')
@section('breadcrumb', 'Account / Change Password')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 fw-bold mb-0">Change Password</h1>
                <a href="{{ route('admin.home') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success shadow-sm">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('auth.change_password.update') }}" class="row g-3">
                        @csrf
                        @method('PATCH')

                        <div class="col-12">
                            <label for="current_password" class="form-label fw-semibold">Current Password *</label>
                            <input id="current_password" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="new_password" class="form-label fw-semibold">New Password *</label>
                            <input id="new_password" type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="Minimum 6 characters" required>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="new_password_confirmation" class="form-label fw-semibold">Confirm New Password *</label>
                            <input id="new_password_confirmation" type="password" name="new_password_confirmation" class="form-control" required>
                        </div>

                        <div class="col-12 d-flex justify-content-end pt-2">
                            <button type="submit" class="btn btn-danger fw-semibold px-4">
                                <i class="fa-solid fa-floppy-disk me-1"></i>Save New Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
