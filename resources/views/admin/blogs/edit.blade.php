@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.blog.title')</h3>

    <form method="POST" action="{{ route('admin.blogs.update', $blog->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="panel panel-default">
            <div class="panel-heading">@lang('quickadmin.qa_edit')</div>
            <div class="panel-body">
                @include('admin.blogs._form', ['blog' => $blog])
            </div>
        </div>

        <button type="submit" class="btn btn-danger">@lang('quickadmin.qa_update')</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
    </form>
@stop

@section('javascript')
    @parent
    @include('partials.rich_editor')
@stop
