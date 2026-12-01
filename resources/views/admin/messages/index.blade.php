@extends('layouts.app')

@section('content')
    <h3 class="page-title">Contact &amp; Blood Request Messages</h3>

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_list')</div>

        <div class="panel-body">
            @if(count($messages) > 0)
            <table class="table table-bordered table-striped datatable" style="width:100%;">
                <thead>
                    <tr>
                        <th data-priority="2">Status</th>
                        <th data-priority="1">Name</th>
                        <th>Phone</th>
                        <th>Blood Group</th>
                        <th>Subject</th>
                        <th>Received</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td>
                                <span class="label {{ $message->is_read ? 'label-default' : 'label-danger' }}">
                                    {{ $message->is_read ? 'Read' : 'New' }}
                                </span>
                            </td>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->phone ?: '—' }}</td>
                            <td>
                                @if($message->blood_group)
                                    <span class="label label-danger">{{ \App\Support\BloodGroup::format($message->blood_group) }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ optional($message->created_at)->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="bb-actions-cell">
                                    <a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-xs btn-primary">@lang('quickadmin.qa_view')</a>
                                    @can('message_delete')
                                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('{{ trans('quickadmin.qa_are_you_sure') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger">@lang('quickadmin.qa_delete')</button>
                                        </form>
                                    @endcan
                                </div>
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
