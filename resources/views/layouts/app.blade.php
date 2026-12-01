<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div id="wrapper">
    @include('partials.topbar')
    @include('partials.sidebar')

    <div class="content-wrapper">
        <section class="content">
            @if(isset($siteTitle))
                <h3 class="page-title">{{ $siteTitle }}</h3>
            @endif

            <div class="row">
                <div class="col-md-12">
                    @if (Session::has('message'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <p style="margin:0;">{{ Session::get('message') }}</p>
                        </div>
                    @endif
                    @if ($errors->count() > 0)
                        <div class="alert alert-danger">
                            <ul class="list-unstyled" style="margin:0;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </section>
    </div>
</div>

<form action="{{ route('auth.logout') }}" method="POST" style="display:none;" id="logout">
    @csrf
    <button type="submit">Logout</button>
</form>

@include('partials.javascripts')
</body>
</html>
