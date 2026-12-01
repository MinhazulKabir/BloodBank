@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.profile.title')</h3>

    <form method="POST" action="{{ route('admin.profiles.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="panel panel-default">
            <div class="panel-heading">@lang('quickadmin.qa_create')</div>
            <div class="panel-body">
                @include('admin.profiles._form')
            </div>
        </div>

        <button type="submit" class="btn btn-danger">@lang('quickadmin.qa_save')</button>
        <a href="{{ route('admin.profiles.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
    </form>
@stop

@section('javascript')
    @parent
    @include('partials.rich_editor')
    <script src="{{ asset('adminlte/plugins/datetimepicker/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/datetimepicker/bootstrap-datetimepicker.min.js') }}"></script>
    <script>
        $(function () {
            $('.date').datetimepicker({
                format: "{{ config('app.date_format_moment') }}",
                locale: "{{ App::getLocale() }}"
            });
        });
    </script>
@stop
