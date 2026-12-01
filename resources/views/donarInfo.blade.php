@extends('layouts.home')

@section('title', $donar->name . ' (' . $donar->formatted_blood_group . ') — BloodBank')

@section('main')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('article.home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('donar.index') }}" class="text-decoration-none">Donors</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $donar->name }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm overflow-hidden mb-4">
                <div class="card-header bg-dark text-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h1 class="h5 mb-0 fw-bold">রক্তদাতার ব্যক্তিগত তথ্য (Donor Profile)</h1>
                    <span class="badge fs-6 {{ $donar->is_available ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $donar->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div class="row g-4 align-items-center mb-4">
                        <div class="col-12 col-sm-4 col-md-3 text-center">
                            @if($donar->picture_url)
                                <img src="{{ $donar->picture_url }}" alt="{{ $donar->name }}" class="img-thumbnail rounded-3 shadow-sm" style="width: 100%; max-width: 220px; aspect-ratio: 1/1; object-fit: cover;">
                            @else
                                <div class="rounded-3 bg-danger-subtle text-danger d-inline-flex flex-column align-items-center justify-content-center shadow-sm" style="width: 180px; height: 180px;">
                                    <i class="fa-solid fa-droplet fa-3x mb-2"></i>
                                    <span class="h4 fw-bold mb-0">{{ $donar->formatted_blood_group }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="col-12 col-sm-8 col-md-9">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <h2 class="h3 fw-bold mb-0">{{ $donar->name }}</h2>
                                <span class="badge text-bg-danger fs-6">{{ $donar->formatted_blood_group }}</span>
                            </div>

                            <p class="text-muted mb-3">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $donar->location }}
                                @if($donar->is_eligible_to_donate)
                                    <span class="badge text-bg-light text-success border border-success-subtle ms-2">
                                        <i class="fa-solid fa-check me-1"></i>90+ Days Recovery Met
                                    </span>
                                @else
                                    <span class="badge text-bg-light text-warning border border-warning-subtle ms-2">
                                        <i class="fa-regular fa-clock me-1"></i>Recent Donation (&lt; 90 Days)
                                    </span>
                                @endif
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $donar->phone_number) }}" class="btn btn-danger fw-semibold">
                                    <i class="fa-solid fa-phone me-1"></i> Call {{ $donar->phone_number }}
                                </a>
                                @if($donar->email)
                                    <a href="mailto:{{ $donar->email }}" class="btn btn-outline-secondary fw-semibold">
                                        <i class="fa-regular fa-envelope me-1"></i> Email
                                    </a>
                                @endif
                                @if($donar->safe_facebook_url)
                                    <a href="{{ $donar->safe_facebook_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary fw-semibold">
                                        <i class="fa-brands fa-facebook me-1"></i> Facebook
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-4">
                            <tbody>
                                <tr>
                                    <th style="width: 34%;">Name</th>
                                    <td class="break-word">{{ $donar->name }}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td><a href="tel:{{ preg_replace('/[^0-9+]/', '', $donar->phone_number) }}" class="text-decoration-none fw-semibold">{{ $donar->phone_number }}</a></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td class="break-word">{{ $donar->email ?: 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Facebook Profile</th>
                                    <td class="break-word">
                                        @if($donar->safe_facebook_url)
                                            <a href="{{ $donar->safe_facebook_url }}" target="_blank" rel="noopener noreferrer">{{ $donar->safe_facebook_url }}</a>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Blood Group</th>
                                    <td><span class="badge text-bg-danger">{{ $donar->formatted_blood_group }}</span></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>{{ ucfirst($donar->status) }}</td>
                                </tr>
                                <tr>
                                    <th>Last Donation</th>
                                    <td>{{ $donar->last_donation ?: 'Not recorded' }}</td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td class="break-word">{{ $donar->location }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($donar->safe_details_html !== '')
                        <div class="p-3 bg-light rounded-3 bb-prose">
                            <h3 class="h6 fw-bold text-uppercase text-muted mb-2">About Donor</h3>
                            {!! $donar->safe_details_html !!}
                        </div>
                    @endif
                </div>
            </div>

            <a href="{{ route('donar.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Donors
            </a>
        </div>
    </div>
@endsection
