@extends('layouts.app')

@section('title', 'Roles — BloodBank')
@section('breadcrumb', 'Roles')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0">Roles</h1>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-danger btn-sm fw-semibold align-self-start">
            <i class="fa-solid fa-plus me-1"></i>Add Role
        </a>
    </div>

    <div class="mb-3">
        <button type="button" id="js-mass-destroy" data-url="{{ route('admin.roles.mass_destroy') }}" data-confirm="Delete selected custom roles?" class="btn btn-sm btn-danger d-none">
            <i class="fa-regular fa-trash-can me-1"></i>Delete Selected (<span class="js-selected-count">0</span>)
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @if($roles->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 38px;"><input type="checkbox" id="select-all" class="form-check-input"></th>
                            <th>Title</th>
                            <th>Users</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>
                                    @if(!$role->isSystemRole())
                                        <input type="checkbox" class="form-check-input js-row-select" value="{{ $role->id }}">
                                    @endif
                                </td>
                                <td class="fw-semibold">
                                    {{ $role->title }}
                                    @if($role->isSystemRole())
                                        <span class="badge text-bg-light border text-muted ms-1">Built-in</span>
                                    @endif
                                </td>
                                <td><span class="badge text-bg-light border text-dark">{{ $role->users_count ?? 0 }}</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex">
                                        @include('admin.partials.table_actions', [
                                            'row' => $role,
                                            'routeKey' => 'admin.roles',
                                            'usePolicy' => false,
                                            'canDeleteOverride' => !$role->isSystemRole(),
                                        ])
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-4 text-center text-muted">No roles found.</div>
            @endif
        </div>
    </div>
@endsection
