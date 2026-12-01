@extends('layouts.app')

@section('content')
    <h3 class="page-title">{{ Auth::user()->isAdmin() ? trans('quickadmin.profile.title') : 'My Donor Profile' }}</h3>
    @can('profile_create')
        <p>
            <a href="{{ route('admin.profiles.create') }}" class="btn btn-success">@lang('quickadmin.qa_add_new')</a>
        </p>
    @endcan

    @can('profile_delete')
        <ul class="list-inline">
            <li><a href="{{ route('admin.profiles.index') }}" style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">@lang('quickadmin.qa_all')</a></li> |
            <li><a href="{{ route('admin.profiles.index', ['show_deleted' => 1]) }}" style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">@lang('quickadmin.qa_trash')</a></li>
        </ul>
    @endcan

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_list')</div>

        <div class="panel-body">
            @if(count($profiles) > 0)
            <table class="table table-bordered table-striped datatable @can('profile_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan" style="width:100%;">
                <thead>
                    <tr>
                        @can('profile_delete')
                            @if (request('show_deleted') != 1)
                                <th data-priority="1" style="text-align:center;"><input type="checkbox" id="select-all"></th>
                            @endif
                        @endcan
                        <th>@lang('quickadmin.profile.fields.profile-picture')</th>
                        <th data-priority="1">@lang('quickadmin.profile.fields.name')</th>
                        <th>@lang('quickadmin.profile.fields.phone-number')</th>
                        <th data-priority="2">@lang('quickadmin.profile.fields.blood-group')</th>
                        <th>@lang('quickadmin.profile.fields.status')</th>
                        <th>@lang('quickadmin.profile.fields.last-donation')</th>
                        <th>@lang('quickadmin.profile.fields.location')</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profiles as $profile)
                        <tr data-entry-id="{{ $profile->id }}">
                            @can('profile_delete')
                                @if (request('show_deleted') != 1)
                                    <td></td>
                                @endif
                            @endcan
                            <td>
                                @if($profile->thumb_url)
                                    <a href="{{ $profile->picture_url }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $profile->thumb_url }}" alt="{{ $profile->name }}" style="width:45px;height:45px;object-fit:cover;border-radius:4px;">
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $profile->name }}</td>
                            <td>{{ $profile->phone_number }}</td>
                            <td><span class="label label-danger">{{ $profile->formatted_blood_group }}</span></td>
                            <td>
                                <span class="label {{ $profile->is_available ? 'label-success' : 'label-default' }}">
                                    {{ ucfirst($profile->status) }}
                                </span>
                            </td>
                            <td>{{ $profile->last_donation ?: '—' }}</td>
                            <td>{{ $profile->location }}</td>
                            <td>
                                @if(request('show_deleted') == 1)
                                    @include('restoreTemplate', ['row' => $profile, 'gateKey' => 'profile_', 'routeKey' => 'admin.profiles'])
                                @else
                                    @include('actionsTemplate', ['row' => $profile, 'gateKey' => 'profile_', 'routeKey' => 'admin.profiles'])
                                @endif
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
        @can('profile_delete')
            @if (request('show_deleted') != 1)
                window.route_mass_crud_entries_destroy = '{{ route('admin.profiles.mass_destroy') }}';
            @endif
        @endcan
    </script>
@endsection
