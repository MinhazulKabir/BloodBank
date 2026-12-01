@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.qa_change_password')</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @else
        <form method="POST" action="{{ route('auth.change_password.update') }}">
            @csrf
            @method('PATCH')

            <div class="panel panel-default">
                <div class="panel-heading">@lang('quickadmin.qa_edit')</div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="current_password" class="control-label">@lang('quickadmin.qa_current_password')*</label>
                        <input id="current_password" type="password" name="current_password" class="form-control" required>
                        @if($errors->has('current_password'))
                            <p class="help-block text-danger">{{ $errors->first('current_password') }}</p>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="control-label">@lang('quickadmin.qa_new_password')*</label>
                        <input id="new_password" type="password" name="new_password" class="form-control" required>
                        @if($errors->has('new_password'))
                            <p class="help-block text-danger">{{ $errors->first('new_password') }}</p>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="new_password_confirmation" class="control-label">@lang('quickadmin.qa_password_confirm')*</label>
                        <input id="new_password_confirmation" type="password" name="new_password_confirmation" class="form-control" required>
                        @if($errors->has('new_password_confirmation'))
                            <p class="help-block text-danger">{{ $errors->first('new_password_confirmation') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-danger">@lang('quickadmin.qa_save')</button>
        </form>
    @endif
@stop
