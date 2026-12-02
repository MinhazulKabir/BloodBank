@extends('layouts.app')

@section('title', $blog->head_line . ' — BloodBank')
@section('breadcrumb', 'Blog Articles / View')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0">{{ $blog->head_line }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-danger btn-sm fw-semibold">
                <i class="fa-regular fa-pen-to-square me-1"></i>Edit
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary btn-sm">Back to List</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            @if($blog->picture_url)
                <div class="mb-3">
                    <img src="{{ $blog->picture_url }}" alt="{{ $blog->head_line }}" class="img-fluid rounded-3" style="max-height: 360px; object-fit: cover;">
                </div>
            @endif

            <div class="bb-prose">{!! $blog->safe_post_html !!}</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-bold mb-0">Reader Comments ({{ $blog->comments->count() }})</h2>
        </div>
        <div class="card-body">
            @forelse($blog->comments as $comment)
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between small">
                        <strong>{{ $comment->author_name }}</strong>
                        <span class="text-muted">{{ optional($comment->created_at)->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0 small text-secondary">{{ $comment->comment }}</p>
                </div>
            @empty
                <p class="text-muted small mb-0">No comments yet.</p>
            @endforelse
        </div>
    </div>
@endsection
