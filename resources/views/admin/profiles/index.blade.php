@extends('layouts.app')

@section('title', 'Donor Profiles — BloodBank')
@section('breadcrumb', 'Donor Profiles')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0">{{ Auth::user()->isAdmin() ? 'Donor Profiles' : 'My Donor Profiles' }}</h1>
        @can('create', \App\Models\Profile::class)
            <a href="{{ route('admin.profiles.create') }}" class="btn btn-danger btn-sm fw-semibold align-self-start">
                <i class="fa-solid fa-plus me-1"></i>Add Donor Profile
            </a>
        @endcan
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('admin.profiles.index') }}" class="btn {{ !$showDeleted ? 'btn-dark' : 'btn-outline-secondary' }}">Active</a>
            <a href="{{ route('admin.profiles.index', ['show_deleted' => 1]) }}" class="btn {{ $showDeleted ? 'btn-dark' : 'btn-outline-secondary' }}">Trash</a>
        </div>

        <form action="{{ route('admin.profiles.index') }}" method="GET" class="d-flex gap-2">
            @if($showDeleted)
                <input type="hidden" name="show_deleted" value="1">
            @endif
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search name, phone, area, blood...">
            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">Search</button>
            @if($search !== '')
                <a href="{{ route('admin.profiles.index', $showDeleted ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if(!$showDeleted)
        <div class="mb-3">
            <button type="button" id="js-mass-destroy" data-url="{{ route('admin.profiles.mass_destroy') }}" data-confirm="Move selected donor profiles to trash?" class="btn btn-sm btn-danger d-none">
                <i class="fa-regular fa-trash-can me-1"></i>Delete Selected (<span class="js-selected-count">0</span>)
            </button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @if($profiles->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            @if(!$showDeleted)
                                <th style="width: 38px;"><input type="checkbox" id="select-all" class="form-check-input"></th>
                            @endif
                            <th>Photo</th>
                            <th>Donor</th>
                            <th>Blood</th>
                            <th>Status</th>
                            <th>Last Donation</th>
                            <th>Location</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($profiles as $profile)
                            <tr>
                                @if(!$showDeleted)
                                    <td><input type="checkbox" class="form-check-input js-row-select" value="{{ $profile->id }}"></td>
                                @endif
                                <td>
                                    @if($profile->thumb_url)
                                        <a href="{{ $profile->picture_url }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ $profile->thumb_url }}" alt="{{ $profile->name }}" class="rounded" style="width: 44px; height: 44px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="badge text-bg-light border text-danger fw-bold">{{ $profile->formatted_blood_group }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $profile->name }}</div>
                                    <div class="small text-muted">{{ $profile->phone_number }}</div>
                                </td>
                                <td><span class="badge text-bg-danger">{{ $profile->formatted_blood_group }}</span></td>
                                <td><span class="badge {{ $profile->status->badgeClass() }}">{{ $profile->status->label() }}</span></td>
                                <td class="small">{{ $profile->last_donation ?: '—' }}</td>
                                <td class="small">{{ $profile->location }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex">
                                        @if($showDeleted)
                                            @include('admin.partials.restore_actions', ['row' => $profile, 'routeKey' => 'admin.profiles', 'usePolicy' => true])
                                        @else
                                            @include('admin.partials.table_actions', ['row' => $profile, 'routeKey' => 'admin.profiles', 'usePolicy' => true])
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-4 text-center text-muted">No donor profiles found.</div>
            @endif
        </div>
        @if($profiles->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{ $profiles->links() }}
            </div>
        @endif
    </div>
@endsection
