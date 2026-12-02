<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'BloodBank') . ' — Dashboard')</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bloodbank.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bb-dashboard-shell">

<div class="d-flex min-vh-100">
    {{-- Desktop Sidebar --}}
    <aside class="bb-sidebar d-none d-lg-flex flex-column p-3">
        @include('partials.sidebar_nav')
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start bb-sidebar text-white" tabindex="-1" id="dashboardSidebar" aria-labelledby="dashboardSidebarLabel">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title fw-bold d-flex align-items-center gap-2" id="dashboardSidebarLabel">
                <img src="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}" alt="BloodBank" width="28" height="28" class="rounded-circle bg-white p-1">
                <span>Blood<span class="text-danger">Bank</span></span>
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            @include('partials.sidebar_nav', ['hideBrand' => true])
        </div>
    </div>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
        {{-- Top Navbar --}}
        <header class="bg-white border-bottom sticky-top px-3 px-md-4 py-2 d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#dashboardSidebar" aria-controls="dashboardSidebar" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="fw-semibold text-muted small d-none d-sm-inline">
                    @yield('breadcrumb', 'Workspace')
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-globe me-1"></i><span class="d-none d-sm-inline">Public Site</span>
                </a>
                <div class="dropdown">
                    <button class="btn btn-light btn-sm border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-regular fa-circle-user text-danger"></i>
                        <span class="text-truncate" style="max-width: 140px;">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="dropdown-header small text-muted">{{ Auth::user()->email }}</li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('auth.change_password') }}">
                                <i class="fa-solid fa-key me-2 text-muted"></i>Change Password
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('auth.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-grow-1 p-3 p-md-4">
            @if (session('message'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@stack('scripts')
</body>
</html>
