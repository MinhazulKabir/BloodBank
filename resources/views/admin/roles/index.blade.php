@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.roles.title')</h3>
    @can('role_create')
        <p>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-success">@lang('quickadmin.qa_add_new')</a>
        </p>
    @endcan

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_list')</div>

        <div class="panel-body">
            @if(count($roles) > 0)
            <table class="table table-bordered table-striped datatable @can('role_delete') dt-select @endcan" style="width:100%;">
                <thead>
                    <tr>
                        @can('role_delete')
                            <th data-priority="1" style="text-align:center;"><input type="checkbox" id="select-all"></th>
                        @endcan
                        <th data-priority="1">@lang('quickadmin.roles.fields.title')</th>
                        <th>Users</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr data-entry-id="{{ $role->id }}">
                            @can('role_delete')
                                <td></td>
                            @endcan
                            <td>{{ $role->title }}</td>
                            <td>{{ $role->users_count ?? 0 }}</td>
                            <td>
                                @include('actionsTemplate', ['row' => $role, 'gateKey' => 'role_', 'routeKey' => 'admin.roles'])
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
        @can('role_delete')
            window.route_mass_crud_entries_destroy = '{{ route('admin.roles.mass_destroy') }}';
        @endcan
    </script>
@endsection
