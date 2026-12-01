@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.qa_dashboard')</h3>

    @if($user->isAdmin())
        <div class="row">
            <div class="col-xs-6 col-sm-3">
                <div class="bb-stat-card">
                    <div class="bb-stat-num text-danger">{{ $stats['availableProfiles'] ?? 0 }}</div>
                    <div class="bb-stat-label">Available Donors</div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-3">
                <div class="bb-stat-card">
                    <div class="bb-stat-num">{{ $stats['totalProfiles'] ?? 0 }}</div>
                    <div class="bb-stat-label">Total Donor Profiles</div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-3">
                <div class="bb-stat-card">
                    <div class="bb-stat-num">{{ $stats['totalBlogs'] ?? 0 }}</div>
                    <div class="bb-stat-label">Blog Articles</div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-3">
                <div class="bb-stat-card">
                    <div class="bb-stat-num">{{ $stats['unreadMessages'] ?? 0 }}</div>
                    <div class="bb-stat-label">Unread Messages</div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-xs-6 col-sm-4">
                <div class="bb-stat-card">
                    <div class="bb-stat-num">{{ $stats['myProfilesCount'] ?? 0 }}</div>
                    <div class="bb-stat-label">My Donor Profiles</div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="bb-stat-card">
                    <div class="bb-stat-num text-success">{{ $stats['myAvailableCount'] ?? 0 }}</div>
                    <div class="bb-stat-label">Marked Available</div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-4">
                <div class="bb-stat-card">
                    <div class="bb-stat-num">{{ $stats['totalBlogs'] ?? 0 }}</div>
                    <div class="bb-stat-label">Published Articles</div>
                </div>
            </div>
        </div>
    @endif

    <div class="panel panel-default">
        <div class="panel-heading">Welcome, {{ $user->name }} ({{ $user->role->title ?? 'User' }})</div>
        <div class="panel-body">
            <p>You are logged in as <strong>{{ $user->email }}</strong>.</p>
            <div class="bb-actions-cell" style="margin-bottom: 16px;">
                <a href="{{ route('admin.profiles.index') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-tint"></i> {{ $user->isAdmin() ? 'Manage Donor Profiles' : 'My Donor Profile' }}
                </a>
                <a href="{{ route('admin.profiles.create') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Add Donor Profile
                </a>
                @can('blog_access')
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-info btn-sm">
                        <i class="fa fa-newspaper-o"></i> Manage Blog
                    </a>
                @endcan
                @can('message_access')
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-warning btn-sm">
                        <i class="fa fa-envelope"></i> Contact Messages ({{ $stats['unreadMessages'] ?? 0 }})
                    </a>
                @endcan
                <a href="{{ route('article.home') }}" class="btn btn-default btn-sm">
                    <i class="fa fa-globe"></i> Public Site
                </a>
            </div>

            <h4 style="margin-top: 10px;">Available Blood Group Inventory</h4>
            <div class="row">
                @foreach(\App\Support\BloodGroup::options() as $code => $label)
                    <div class="col-xs-6 col-sm-3 col-md-1" style="min-width: 110px; margin-bottom: 10px;">
                        <div class="well well-sm text-center" style="margin-bottom:0;">
                            <strong class="text-danger" style="font-size:16px;">{{ $label }}</strong><br>
                            <span>{{ $bloodCounts[$code] ?? 0 }}</span> <small class="text-muted">avail.</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
