<header class="main-header">
    <a href="{{ route('admin.home') }}" class="logo" style="font-size: 16px;">
        <span class="logo-mini"><b>BB</b></span>
        <span class="logo-lg">@lang('quickadmin.quickadmin_title')</span>
    </a>

    <nav class="navbar navbar-static-top">
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li>
                    <a href="{{ route('article.home') }}" title="View Public Site">
                        <i class="fa fa-external-link"></i>
                        <span class="hidden-xs"> View Site</span>
                    </a>
                </li>
                @auth
                    <li class="hidden-xs">
                        <a href="{{ route('auth.change_password') }}">
                            <i class="fa fa-user-circle"></i> {{ Auth::user()->name }}
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</header>
