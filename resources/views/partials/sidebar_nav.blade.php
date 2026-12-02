@if(empty($hideBrand))
    <a href="{{ route('admin.home') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5 mb-4 px-2">
        <img src="{{ asset('assets/img/blood-clipart-blood-clipart.png') }}" alt="BloodBank" width="32" height="32" class="rounded-circle bg-white p-1">
        <span>Blood<span class="text-danger">Bank</span></span>
    </a>
@endif

<ul class="nav flex-column bb-sidebar-nav gap-1 flex-grow-1">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">
            <i class="fa-solid fa-gauge-high fa-fw"></i>
            <span>Dashboard</span>
        </a>
    </li>

    @can('viewAny', \App\Models\Profile::class)
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}" href="{{ route('admin.profiles.index') }}">
                <i class="fa-solid fa-droplet fa-fw"></i>
                <span>{{ Auth::user()?->isAdmin() ? 'Donor Profiles' : 'My Donor Profile' }}</span>
            </a>
        </li>
    @endcan

    @can('admin')
        <li class="nav-item mt-3 mb-1 px-2 text-uppercase small text-secondary fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.06em;">
            Administration
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">
                <i class="fa-regular fa-newspaper fa-fw"></i>
                <span>Blog Articles</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                <i class="fa-regular fa-envelope fa-fw"></i>
                <span class="flex-grow-1">Messages</span>
                @if(($unreadMessagesCount ?? 0) > 0)
                    <span class="badge rounded-pill text-bg-danger">{{ $unreadMessagesCount }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="fa-solid fa-users fa-fw"></i>
                <span>Users</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">
                <i class="fa-solid fa-user-shield fa-fw"></i>
                <span>Roles</span>
            </a>
        </li>
    @endcan

    <li class="nav-item mt-3 mb-1 px-2 text-uppercase small text-secondary fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.06em;">
        Account
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('auth.change_password*') ? 'active' : '' }}" href="{{ route('auth.change_password') }}">
            <i class="fa-solid fa-key fa-fw"></i>
            <span>Change Password</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">
            <i class="fa-solid fa-arrow-up-right-from-square fa-fw"></i>
            <span>View Public Site</span>
        </a>
    </li>
</ul>

<div class="pt-3 mt-3 border-top border-secondary border-opacity-25">
    <form action="{{ route('auth.logout') }}" method="POST" class="d-grid">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
        </button>
    </form>
</div>
