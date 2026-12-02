@extends('layouts.app')

@section('title', 'Blog Articles — BloodBank')
@section('breadcrumb', 'Blog Articles')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0">Blog Articles</h1>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-danger btn-sm fw-semibold align-self-start">
            <i class="fa-solid fa-plus me-1"></i>New Article
        </a>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('admin.blogs.index') }}" class="btn {{ !$showDeleted ? 'btn-dark' : 'btn-outline-secondary' }}">Published</a>
            <a href="{{ route('admin.blogs.index', ['show_deleted' => 1]) }}" class="btn {{ $showDeleted ? 'btn-dark' : 'btn-outline-secondary' }}">Trash</a>
        </div>

        <form action="{{ route('admin.blogs.index') }}" method="GET" class="d-flex gap-2">
            @if($showDeleted)
                <input type="hidden" name="show_deleted" value="1">
            @endif
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search headline or content...">
            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">Search</button>
            @if($search !== '')
                <a href="{{ route('admin.blogs.index', $showDeleted ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if(!$showDeleted)
        <div class="mb-3">
            <button type="button" id="js-mass-destroy" data-url="{{ route('admin.blogs.mass_destroy') }}" data-confirm="Move selected blog articles to trash?" class="btn btn-sm btn-danger d-none">
                <i class="fa-regular fa-trash-can me-1"></i>Delete Selected (<span class="js-selected-count">0</span>)
            </button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @if($blogs->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            @if(!$showDeleted)
                                <th style="width: 38px;"><input type="checkbox" id="select-all" class="form-check-input"></th>
                            @endif
                            <th>Cover</th>
                            <th>Headline</th>
                            <th>Excerpt</th>
                            @if(!$showDeleted)
                                <th>Comments</th>
                            @endif
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                            <tr>
                                @if(!$showDeleted)
                                    <td><input type="checkbox" class="form-check-input js-row-select" value="{{ $blog->id }}"></td>
                                @endif
                                <td>
                                    @if($blog->thumb_url)
                                        <a href="{{ $blog->picture_url }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ $blog->thumb_url }}" alt="{{ $blog->head_line }}" class="rounded" style="width: 48px; height: 48px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $blog->head_line }}</td>
                                <td class="small text-muted">{{ $blog->excerpt }}</td>
                                @if(!$showDeleted)
                                    <td><span class="badge text-bg-light border text-dark">{{ $blog->comments_count ?? 0 }}</span></td>
                                @endif
                                <td class="text-end">
                                    <div class="d-inline-flex">
                                        @if($showDeleted)
                                            @include('admin.partials.restore_actions', ['row' => $blog, 'routeKey' => 'admin.blogs', 'usePolicy' => false])
                                        @else
                                            @include('admin.partials.table_actions', ['row' => $blog, 'routeKey' => 'admin.blogs', 'usePolicy' => false])
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-4 text-center text-muted">No blog articles found.</div>
            @endif
        </div>
        @if($blogs->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
@endsection
