@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.roles.title')</h3>

    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <div class="panel panel-default">
            <div class="panel-heading">@lang('quickadmin.qa_edit')</div>
            <div class="panel-body">
                <div class="form-group">
                    <label for="title" class="control-label">@lang('quickadmin.roles.fields.title')*</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $role->title) }}" class="form-control" required>
                    @if($errors->has('title'))
                        <p class="help-block text-danger">{{ $errors->first('title') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-danger">@lang('quickadmin.qa_update')</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
    </form>
@stop
