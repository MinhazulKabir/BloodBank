@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.blog.title')</h3>

    <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="panel panel-default">
            <div class="panel-heading">@lang('quickadmin.qa_create')</div>
            <div class="panel-body">
                @include('admin.blogs._form')
            </div>
        </div>

        <button type="submit" class="btn btn-danger">@lang('quickadmin.qa_save')</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
    </form>
@stop

@section('javascript')
    @parent
    @include('partials.rich_editor')
@stop
