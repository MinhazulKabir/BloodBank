@extends('layouts.app')

@section('title', $message->subject . ' — Message Details')
@section('breadcrumb', 'Messages / View')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0">{{ $message->subject }}</h1>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to Inbox
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <table class="table table-bordered align-middle mb-3">
                <tbody>
                    <tr>
                        <th style="width: 220px;">Sender Name</th>
                        <td>{{ $message->name }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>
                            @if($message->phone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}" class="text-decoration-none fw-semibold">{{ $message->phone }}</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>
                            @if($message->email)
                                <a href="mailto:{{ $message->email }}" class="text-decoration-none">{{ $message->email }}</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Needed Blood Group</th>
                        <td>
                            @if($message->blood_group)
                                <span class="badge text-bg-danger">{{ $message->formatted_blood_group }}</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Received</th>
                        <td>{{ optional($message->created_at)->format('d M Y, h:i A') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="p-3 bg-light rounded-3">
                <div class="small fw-bold text-uppercase text-muted mb-1">Message</div>
                <p class="mb-0 break-word" style="white-space: pre-line;">{{ $message->message }}</p>
            </div>
        </div>
    </div>
@endsection
