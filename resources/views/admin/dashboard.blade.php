@extends('layouts.app')

@section('title', 'Dashboard — BloodBank')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Welcome, {{ $user->name }}</h1>
            <p class="text-muted small mb-0">
                Signed in as <strong>{{ $user->email }}</strong> &middot; {{ $user->role->title ?? 'User' }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.profiles.create') }}" class="btn btn-danger btn-sm fw-semibold">
                <i class="fa-solid fa-plus me-1"></i>Add Donor Profile
            </a>
            @can('admin')
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-outline-dark btn-sm fw-semibold">
                    <i class="fa-solid fa-pen-nib me-1"></i>New Blog Post
                </a>
            @endcan
        </div>
    </div>

    {{-- KPI Cards --}}
    @if($user->isAdmin())
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-danger-subtle text-danger"><i class="fa-solid fa-droplet"></i></div>
                    <div>
                        <div class="fs-4 fw-bold text-danger">{{ $stats['availableProfiles'] ?? 0 }}</div>
                        <div class="small text-muted">Available Donors</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-primary-subtle text-primary"><i class="fa-solid fa-address-card"></i></div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $stats['totalProfiles'] ?? 0 }}</div>
                        <div class="small text-muted">Total Profiles</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-success-subtle text-success"><i class="fa-regular fa-newspaper"></i></div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $stats['totalBlogs'] ?? 0 }}</div>
                        <div class="small text-muted">Blog Articles</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-warning-subtle text-warning"><i class="fa-regular fa-envelope"></i></div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $stats['unreadMessages'] ?? 0 }}</div>
                        <div class="small text-muted">Unread Messages</div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-primary-subtle text-primary"><i class="fa-solid fa-address-card"></i></div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $stats['myProfilesCount'] ?? 0 }}</div>
                        <div class="small text-muted">My Donor Profiles</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-success-subtle text-success"><i class="fa-solid fa-check-circle"></i></div>
                    <div>
                        <div class="fs-4 fw-bold text-success">{{ $stats['myAvailableCount'] ?? 0 }}</div>
                        <div class="small text-muted">Marked Available</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="bb-stat-card d-flex align-items-center gap-3">
                    <div class="bb-stat-icon bg-danger-subtle text-danger"><i class="fa-regular fa-newspaper"></i></div>
                    <div>
                        <div class="fs-4 fw-bold">{{ $stats['totalBlogs'] ?? 0 }}</div>
                        <div class="small text-muted">Published Articles</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Blood Group Availability --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">Available Blood Group Inventory</h2>
            <a href="{{ route('donors.index', ['status' => 'available']) }}" class="small text-danger text-decoration-none fw-semibold">
                View Public Directory <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="card-body">
            <div class="row row-cols-2 row-cols-sm-4 row-cols-lg-8 g-2">
                @foreach(\App\Enums\BloodGroup::options() as $code => $label)
                    <div class="col">
                        <div class="border rounded-3 text-center p-2 bg-light">
                            <div class="fw-bold text-danger fs-5">{{ $label }}</div>
                            <div class="fw-semibold">{{ $bloodCounts[$code] ?? 0 }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">available</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent / My Donor Profiles --}}
    @php($list = $user->isAdmin() ? ($recentProfiles ?? collect()) : ($myProfiles ?? collect()))
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">{{ $user->isAdmin() ? 'Recent Donor Profiles' : 'My Donor Profiles' }}</h2>
            <a href="{{ route('admin.profiles.index') }}" class="small text-decoration-none fw-semibold">Manage All</a>
        </div>
        <div class="table-responsive">
            @if($list->isNotEmpty())
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Donor</th>
                            <th>Blood Group</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($list as $profile)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $profile->name }}</div>
                                    <div class="small text-muted">{{ $profile->phone_number }}</div>
                                </td>
                                <td><span class="badge text-bg-danger">{{ $profile->formatted_blood_group }}</span></td>
                                <td><span class="badge {{ $profile->status->badgeClass() }}">{{ $profile->status->label() }}</span></td>
                                <td class="small">{{ $profile->location }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.profiles.edit', $profile->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-4 text-center text-muted small">
                    No donor profiles yet. <a href="{{ route('admin.profiles.create') }}">Create one now</a>.
                </div>
            @endif
        </div>
    </div>
@endsection
