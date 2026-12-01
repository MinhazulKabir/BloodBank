@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.users.title')</h3>
    @can('user_create')
        <p>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success">@lang('quickadmin.qa_add_new')</a>
        </p>
    @endcan

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_list')</div>

        <div class="panel-body">
            @if(count($users) > 0)
            <table class="table table-bordered table-striped datatable @can('user_delete') dt-select @endcan" style="width:100%;">
                <thead>
                    <tr>
                        @can('user_delete')
                            <th data-priority="1" style="text-align:center;"><input type="checkbox" id="select-all"></th>
                        @endcan
                        <th data-priority="1">@lang('quickadmin.users.fields.name')</th>
                        <th>@lang('quickadmin.users.fields.email')</th>
                        <th data-priority="2">@lang('quickadmin.users.fields.role')</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr data-entry-id="{{ $user->id }}">
                            @can('user_delete')
                                <td></td>
                            @endcan
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role->title ?? '' }}</td>
                            <td>
                                @include('actionsTemplate', ['row' => $user, 'gateKey' => 'user_', 'routeKey' => 'admin.users'])
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="text-muted text-center" style="margin: 12px 0;">@lang('quickadmin.qa_no_entries_in_table')</p>
            @endif
        </div>
    </div>
@stop

@section('javascript')
    <script>
        @can('user_delete')
            window.route_mass_crud_entries_destroy = '{{ route('admin.users.mass_destroy') }}';
        @endcan
    </script>
@endsection
