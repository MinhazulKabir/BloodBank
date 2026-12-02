@extends('layouts.app')

@section('title', 'Edit Role — BloodBank')
@section('breadcrumb', 'Roles / Edit')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Edit Role</h1>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to List
        </a>
    </div>

    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-4">
                <label for="title" class="form-label fw-semibold">Role Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $role->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger fw-semibold px-4">
                <i class="fa-solid fa-floppy-disk me-1"></i>Update Role
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
