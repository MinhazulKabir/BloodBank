@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.users.title')</h3>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="panel panel-default">
            <div class="panel-heading">@lang('quickadmin.qa_create')</div>
            <div class="panel-body">
                @include('admin.users._form')
            </div>
        </div>

        <button type="submit" class="btn btn-danger">@lang('quickadmin.qa_save')</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
    </form>
@stop
