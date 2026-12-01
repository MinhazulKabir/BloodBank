<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BloodBank — Blood Bank Management System')</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/bloodbank.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark bb-navbar py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('article.home') }}">
                <img src="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}" alt="BloodBank" width="32" height="32" class="rounded-circle bg-white p-1">
                <span>Blood<span class="text-danger">Bank</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('article.home') ? 'active' : '' }}" href="{{ route('article.home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('donar.*', 'donors.*') ? 'active' : '' }}" href="{{ route('donar.index') }}">Donors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('page.manuel', 'page.manual') ? 'active' : '' }}" href="{{ route('page.manuel') }}">Manual</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('page.about') ? 'active' : '' }}" href="{{ route('page.about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('page.contact*') ? 'active' : '' }}" href="{{ route('page.contact') }}">Contact Us</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 pt-2 pt-lg-0 border-top border-secondary border-opacity-25 border-lg-0">
                    @auth
                        <span class="text-white-50 small me-lg-1 text-truncate" style="max-width: 220px;">
                            <i class="fa-regular fa-circle-user me-1"></i>{{ Auth::user()->email }}
                        </span>
                        <a href="{{ route('admin.home') }}" class="btn btn-primary btn-sm fw-semibold">
                            <i class="fa-solid fa-gauge-high me-1"></i>Dashboard
                        </a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="d-grid d-lg-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm fw-semibold">
                                <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-semibold">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-danger btn-sm fw-semibold">
                            <i class="fa-solid fa-hand-holding-droplet me-1"></i>Become a Donor
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="flex-grow-1 py-4">
    <div class="container">
        @yield('main')
    </div>
</main>

<footer class="bb-footer pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('article.home') }}">Home</a></li>
                    <li><a href="{{ route('donar.index') }}">Find Blood Donors</a></li>
                    <li><a href="{{ route('blog.index') }}">Awareness Blog</a></li>
                    <li><a href="{{ route('page.manuel') }}">User Manual</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="text-white fw-bold mb-3">Blood Groups</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('donar.index', ['blood_group' => 'Aplus', 'status' => 'available']) }}">A+ / A- Donors</a></li>
                    <li><a href="{{ route('donar.index', ['blood_group' => 'Bplus', 'status' => 'available']) }}">B+ / B- Donors</a></li>
                    <li><a href="{{ route('donar.index', ['blood_group' => 'Oplus', 'status' => 'available']) }}">O+ / O- Donors</a></li>
                    <li><a href="{{ route('donar.index', ['blood_group' => 'ABplus', 'status' => 'available']) }}">AB+ / AB- Donors</a></li>
                </ul>
            </div>
            <div class="col-12 col-md-6">
                <h6 class="text-white fw-bold mb-3">About BloodBank</h6>
                <p class="small mb-3">
                    একটি স্বেচ্ছাসেবী রক্তদান ও ডোনার ডিরেক্টরি প্ল্যাটফর্ম — জরুরি মুহূর্তে নিকটস্থ রক্তদাতা খুঁজে পেতে এবং রক্তদান সম্পর্কে সচেতনতা ছড়িয়ে দিতে তৈরি।
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="bb-social-btn" href="https://github.com/MinhazulKabir" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                    <a class="bb-social-btn" href="https://bd.linkedin.com/in/minhazulkabir" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a class="bb-social-btn" href="https://www.facebook.com/MinhazulKabir" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a class="bb-social-btn" href="https://twitter.com/mminhazulkabir" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a class="bb-social-btn" href="https://www.instagram.com/minhazulkabir/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>

        <hr class="border-secondary border-opacity-25 my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-secondary text-center text-sm-start">
            <span>Minhazul Kabir &middot; <a href="mailto:kabir110409@acc.edu.bd">kabir110409@acc.edu.bd</a></span>
            <span>&copy; {{ date('Y') }} BloodBank Management System</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
