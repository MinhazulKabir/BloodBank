@extends('layouts.app')

@section('title', 'Create Donor Profile — BloodBank')
@section('breadcrumb', 'Donor Profiles / Create')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">Add Donor Profile</h1>
        <a href="{{ route('admin.profiles.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to List
        </a>
    </div>

    <form method="POST" action="{{ route('admin.profiles.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-4">
                @include('admin.profiles._form')
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger fw-semibold px-4">
                <i class="fa-solid fa-floppy-disk me-1"></i>Save Profile
            </button>
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
    @include('admin.partials.rich_editor')
@endpush
