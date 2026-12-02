@extends('layouts.app')

@section('title', $profile->name . ' — Donor Profile')
@section('breadcrumb', 'Donor Profiles / View')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">{{ $profile->name }}</h1>
        <div class="d-flex gap-2">
            @can('update', $profile)
                <a href="{{ route('admin.profiles.edit', $profile->id) }}" class="btn btn-danger btn-sm fw-semibold">
                    <i class="fa-regular fa-pen-to-square me-1"></i>Edit
                </a>
            @endcan
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <th style="width: 220px;">Profile Picture</th>
                        <td>
                            @if($profile->thumb_url)
                                <a href="{{ $profile->picture_url }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ $profile->thumb_url }}" alt="{{ $profile->name }}" class="img-thumbnail" style="max-height: 110px;">
                                </a>
                            @else
                                <span class="text-muted">No picture uploaded</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{ $profile->name }}</td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td>{{ $profile->phone_number }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $profile->email ?: '—' }}</td>
                    </tr>
                    <tr>
                        <th>Facebook Profile</th>
                        <td>
                            @if($profile->safe_facebook_url)
                                <a href="{{ $profile->safe_facebook_url }}" target="_blank" rel="noopener noreferrer">{{ $profile->safe_facebook_url }}</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Blood Group</th>
                        <td><span class="badge text-bg-danger">{{ $profile->formatted_blood_group }}</span></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="badge {{ $profile->status->badgeClass() }}">{{ $profile->status->label() }}</span></td>
                    </tr>
                    <tr>
                        <th>Last Donation</th>
                        <td>{{ $profile->last_donation ?: '—' }}</td>
                    </tr>
                    <tr>
                        <th>Location</th>
                        <td>{{ $profile->location }}</td>
                    </tr>
                    <tr>
                        <th>Details Information</th>
                        <td class="bb-prose">{!! $profile->safe_details_html ?: '<span class="text-muted">—</span>' !!}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
