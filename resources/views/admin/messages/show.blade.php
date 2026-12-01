@extends('layouts.app')

@section('content')
    <h3 class="page-title">Message Details</h3>

    <div class="panel panel-default">
        <div class="panel-heading">{{ $message->subject }}</div>

        <div class="panel-body table-responsive">
            <table class="table table-bordered table-striped">
                <tr>
                    <th style="width: 28%;">Name</th>
                    <td>{{ $message->name }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $message->phone ?: '—' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $message->email ?: '—' }}</td>
                </tr>
                <tr>
                    <th>Blood Group</th>
                    <td>{{ $message->blood_group ? \App\Support\BloodGroup::format($message->blood_group) : '—' }}</td>
                </tr>
                <tr>
                    <th>Subject</th>
                    <td>{{ $message->subject }}</td>
                </tr>
                <tr>
                    <th>Message</th>
                    <td>{{ $message->message }}</td>
                </tr>
                <tr>
                    <th>Received</th>
                    <td>{{ optional($message->created_at)->format('d M Y, h:i A') }}</td>
                </tr>
            </table>

            <a href="{{ route('admin.messages.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
        </div>
    </div>
@stop
