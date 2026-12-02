@extends('layouts.app')

@section('title', $user->name . ' — User Details')
@section('breadcrumb', 'Users / View')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">{{ $user->name }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-danger btn-sm fw-semibold">
                <i class="fa-regular fa-pen-to-square me-1"></i>Edit
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <th style="width: 220px;">Name</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>{{ $user->role->title ?? '—' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
