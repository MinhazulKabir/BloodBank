@extends('layouts.app')

@section('title', 'Users — BloodBank')
@section('breadcrumb', 'Users')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0">Users</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-danger btn-sm fw-semibold align-self-start">
            <i class="fa-solid fa-plus me-1"></i>Add User
        </a>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <button type="button" id="js-mass-destroy" data-url="{{ route('admin.users.mass_destroy') }}" data-confirm="Delete selected users?" class="btn btn-sm btn-danger d-none">
                <i class="fa-regular fa-trash-can me-1"></i>Delete Selected (<span class="js-selected-count">0</span>)
            </button>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search name or email...">
            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">Search</button>
            @if($search !== '')
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @if($users->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 38px;"><input type="checkbox" id="select-all" class="form-check-input"></th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    @if((int) Auth::id() !== (int) $user->id)
                                        <input type="checkbox" class="form-check-input js-row-select" value="{{ $user->id }}">
                                    @endif
                                </td>
                                <td class="fw-semibold">
                                    {{ $user->name }}
                                    @if((int) Auth::id() === (int) $user->id)
                                        <span class="badge text-bg-light border text-dark ms-1">You</span>
                                    @endif
                                </td>
                                <td class="small">{{ $user->email }}</td>
                                <td><span class="badge text-bg-secondary">{{ $user->role->title ?? '—' }}</span></td>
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
                <div class="p-4 text-center text-muted">No users found.</div>
            @endif
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
