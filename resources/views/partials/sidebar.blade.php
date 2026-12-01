<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('article.home') }}">
                    <i class="fa fa-globe"></i>
                    <span class="title">View Site</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
                <a href="{{ route('admin.home') }}">
                    <i class="fa fa-dashboard"></i>
                    <span class="title">@lang('quickadmin.qa_dashboard')</span>
                </a>
            </li>

            @can('user_management_access')
                <li class="treeview {{ request()->routeIs('admin.roles.*', 'admin.users.*') ? 'active menu-open' : '' }}">
                    <a href="#">
                        <i class="fa fa-users"></i>
                        <span>@lang('quickadmin.user-management.title')</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        @can('role_access')
                            <li class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.roles.index') }}">
                                    <i class="fa fa-briefcase"></i>
                                    <span>@lang('quickadmin.roles.title')</span>
                                </a>
                            </li>
                        @endcan
                        @can('user_access')
                            <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.users.index') }}">
                                    <i class="fa fa-user"></i>
                                    <span>@lang('quickadmin.users.title')</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('profile_access')
                <li class="{{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.profiles.index') }}">
                        <i class="fa fa-tint"></i>
                        <span>{{ Auth::user()?->isAdmin() ? trans('quickadmin.profile.title') : 'My Donor Profile' }}</span>
                    </a>
                </li>
            @endcan

            @can('blog_access')
                <li class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blogs.index') }}">
                        <i class="fa fa-newspaper-o"></i>
                        <span>@lang('quickadmin.blog.title')</span>
                    </a>
                </li>
            @endcan

            @can('message_access')
                <li class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.messages.index') }}">
                        <i class="fa fa-envelope-o"></i>
                        <span>Messages</span>
                    </a>
                </li>
            @endcan

            <li class="{{ request()->routeIs('auth.change_password*') ? 'active' : '' }}">
                <a href="{{ route('auth.change_password') }}">
                    <i class="fa fa-key"></i>
                    <span class="title">@lang('quickadmin.qa_change_password')</span>
                </a>
            </li>

            <li>
                <a href="#logout" onclick="event.preventDefault(); document.getElementById('logout').submit();">
                    <i class="fa fa-sign-out"></i>
                    <span class="title">@lang('quickadmin.qa_logout')</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
