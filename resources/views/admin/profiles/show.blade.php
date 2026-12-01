@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.profile.title')</h3>

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_view')</div>

        <div class="panel-body table-responsive">
            <div class="row">
                <div class="col-md-8">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>@lang('quickadmin.profile.fields.profile-picture')</th>
                            <td>
                                @if($profile->thumb_url)
                                    <a href="{{ $profile->picture_url }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $profile->thumb_url }}" alt="{{ $profile->name }}" class="img-thumbnail" style="max-height:100px;">
                                    </a>
                                @else
                                    <span class="text-muted">No picture uploaded</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.name')</th>
                            <td>{{ $profile->name }}</td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.phone-number')</th>
                            <td>{{ $profile->phone_number }}</td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.email')</th>
                            <td>{{ $profile->email ?: '—' }}</td>
                        </tr>
                        <tr>
                            <th>Facebook Profile</th>
                            <td>
                                @if($profile->safe_facebook_url)
                                    <a href="{{ $profile->safe_facebook_url }}" target="_blank" rel="noopener noreferrer">{{ $profile->safe_facebook_url }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.blood-group')</th>
                            <td><span class="label label-danger">{{ $profile->formatted_blood_group }}</span></td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.status')</th>
                            <td>{{ ucfirst($profile->status) }}</td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.last-donation')</th>
                            <td>{{ $profile->last_donation ?: '—' }}</td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.location')</th>
                            <td>{{ $profile->location }}</td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.profile.fields.details-information')</th>
                            <td>{!! $profile->safe_details_html !!}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <a href="{{ route('admin.profiles.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
            @can('profile_edit', $profile)
                <a href="{{ route('admin.profiles.edit', $profile->id) }}" class="btn btn-info">@lang('quickadmin.qa_edit')</a>
            @endcan
        </div>
    </div>
@stop
