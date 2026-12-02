@extends('layouts.app')

@section('title', $role->title . ' — Role Details')
@section('breadcrumb', 'Roles / View')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">{{ $role->title }}</h1>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-bold mb-0">Assigned Users ({{ $users->count() }})</h2>
        </div>
        <div class="table-responsive">
            @if($users->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td class="small">{{ $user->email }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex">
                                        @include('admin.partials.table_actions', [
                                            'row' => $user,
                                            'routeKey' => 'admin.users',
                                            'usePolicy' => false,
                                            'canDeleteOverride' => (int) Auth::id() !== (int) $user->id,
                                        ])
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-4 text-center text-muted small">No users assigned to this role.</div>
            @endif
        </div>
    </div>
@endsection
