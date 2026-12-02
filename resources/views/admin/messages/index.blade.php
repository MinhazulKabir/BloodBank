@extends('layouts.app')

@section('title', 'Contact Messages — BloodBank')
@section('breadcrumb', 'Messages')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0">Contact &amp; Blood Request Messages</h1>
        <div class="btn-group btn-group-sm align-self-start" role="group">
            <a href="{{ route('admin.messages.index') }}" class="btn {{ !$onlyUnread ? 'btn-dark' : 'btn-outline-secondary' }}">All</a>
            <a href="{{ route('admin.messages.index', ['unread' => 1]) }}" class="btn {{ $onlyUnread ? 'btn-dark' : 'btn-outline-secondary' }}">Unread Only</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @if($messages->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Sender</th>
                            <th>Blood Group</th>
                            <th>Subject</th>
                            <th>Received</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                            <tr class="{{ $message->is_read ? '' : 'table-warning bg-opacity-25' }}">
                                <td>
                                    <span class="badge {{ $message->is_read ? 'text-bg-secondary' : 'text-bg-danger' }}">
                                        {{ $message->is_read ? 'Read' : 'New' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $message->name }}</div>
                                    <div class="small text-muted">{{ $message->phone ?: ($message->email ?: '—') }}</div>
                                </td>
                                <td>
                                    @if($message->blood_group)
                                        <span class="badge text-bg-danger">{{ $message->formatted_blood_group }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>{{ $message->subject }}</td>
                                <td class="small text-muted">{{ optional($message->created_at)->format('d M Y, H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-4 text-center text-muted">No messages found.</div>
            @endif
        </div>
        @if($messages->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
