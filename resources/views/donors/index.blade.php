@extends('layouts.home')

@section('title', 'Blood Donors Directory — BloodBank')

@section('main')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Donor Directory</h1>
            <p class="text-muted small mb-0">
                আপনার দান করা রক্ত বাঁচাতে পারে একজন অসহায় মুমূর্ষু রোগীর জীবন (বয়স ১৭-৬০ বছর, সুস্থ ও স্বাভাবিক প্রেশার)।
            </p>
        </div>
        @auth
            <a href="{{ route('admin.profiles.create') }}" class="btn btn-danger btn-sm fw-semibold align-self-start align-self-md-center">
                <i class="fa-solid fa-plus me-1"></i>Add Donor Profile
            </a>
        @else
            <a href="{{ route('register') }}" class="btn btn-outline-danger btn-sm fw-semibold align-self-start align-self-md-center">
                <i class="fa-solid fa-user-plus me-1"></i>Register as Donor
            </a>
        @endauth
    </div>

    {{-- Search & Filters --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <form action="{{ route('donors.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label small fw-semibold mb-1">Location, Name, Phone or Blood Group</label>
                    <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="e.g. Sylhet, Dhaka, A+, O-">
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label for="blood_group" class="form-label small fw-semibold mb-1">Blood Group</label>
                    <select id="blood_group" name="blood_group" class="form-select">
                        <option value="">All Groups</option>
                        @foreach(\App\Enums\BloodGroup::options() as $code => $label)
                            <option value="{{ $code }}" {{ ($filters['blood_group'] ?? '') === $code ? 'selected' : '' }}>
                                {{ $label }} ({{ $bloodCounts[$code] ?? 0 }} avail.)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label for="status" class="form-label small fw-semibold mb-1">Availability</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Any Status</option>
                        <option value="available" {{ ($filters['status'] ?? '') === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ ($filters['status'] ?? '') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-1">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="eligible" name="eligible" {{ !empty($filters['eligible']) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="eligible" title="90+ days since last donation">
                            90d+
                        </label>
                    </div>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-danger flex-grow-1 fw-semibold">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>Search
                    </button>
                    @if(!empty($filters['search']) || !empty($filters['blood_group']) || !empty($filters['status']) || !empty($filters['eligible']))
                        <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary" title="Reset Filters">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Quick Blood Group Filter Chips --}}
    <div class="bb-chip-scroll mb-4">
        <a href="{{ route('donors.index') }}" class="btn btn-sm {{ empty($filters['blood_group']) ? 'btn-dark' : 'btn-outline-secondary' }}">
            All
        </a>
        @foreach(\App\Enums\BloodGroup::options() as $code => $label)
            <a href="{{ route('donors.index', array_merge(request()->except('page'), ['blood_group' => $code])) }}"
               class="btn btn-sm {{ ($filters['blood_group'] ?? '') === $code ? 'btn-danger' : 'btn-outline-danger' }}">
                {{ $label }} <span class="badge text-bg-light ms-1">{{ $bloodCounts[$code] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    {{-- Donors Grid --}}
    @if($donors->count() > 0)
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 mb-4">
            @foreach($donors as $donor)
                @include('partials.donor_card', ['donor' => $donor])
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $donors->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center p-5">
            <div class="text-danger mb-2"><i class="fa-solid fa-droplet-slash fa-2x"></i></div>
            <h4 class="fw-bold">No Donors Found</h4>
            <p class="text-muted mb-3">Try clearing your filters or searching for a broader city/area name.</p>
            <div>
                <a href="{{ route('donors.index') }}" class="btn btn-outline-danger fw-semibold">Show All Donors</a>
            </div>
        </div>
    @endif
@endsection
