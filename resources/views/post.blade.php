@extends('layouts.home')

@section('title', $blog->head_line . ' — BloodBank Blog')

@section('main')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('article.home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-decoration-none">Blog</a></li>
                    <li class="breadcrumb-item active text-truncate" style="max-width: 240px;" aria-current="page">{{ $blog->head_line }}</li>
                </ol>
            </nav>

            <article class="card border-0 shadow-sm overflow-hidden mb-4">
                @if($blog->picture_url)
                    <img src="{{ $blog->picture_url }}" alt="{{ $blog->head_line }}" class="w-100" style="max-height: 440px; object-fit: cover;">
                @endif

                <div class="card-body p-3 p-md-5">
                    <div class="text-muted small mb-2">
                        <i class="fa-regular fa-calendar me-1"></i> Posted on {{ optional($blog->created_at)->format('d M Y, h:i A') }}
                    </div>
                    <h1 class="h2 fw-bold mb-4">{{ $blog->head_line }}</h1>

                    <div class="bb-prose fs-6 lh-lg">
                        {!! $blog->safe_post_html !!}
                    </div>
                </div>
            </article>

            {{-- Reader Comments Section --}}
            <section class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 fw-bold mb-3">
                        <i class="fa-regular fa-comments text-danger me-2"></i>Comments ({{ $blog->comments->count() }})
                    </h2>

                    @if(session('comment_success'))
                        <div class="alert alert-success">{{ session('comment_success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('blog.comments.store', $blog->id) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-2">
                            <div class="col-12 col-md-4">
                                <input type="text" name="author_name" value="{{ old('author_name', Auth::user()->name ?? '') }}" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="input-group">
                                    <input type="text" name="comment" value="{{ old('comment') }}" class="form-control" placeholder="Write a helpful comment..." required>
                                    <button type="submit" class="btn btn-danger fw-semibold">Post</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @forelse($blog->comments as $comment)
                        <div class="border-top pt-3 mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="small">{{ $comment->author_name }}</strong>
                                <span class="text-muted small">{{ optional($comment->created_at)->diffForHumans() }}</span>
                            </div>
                            <p class="mb-0 text-secondary small break-word">{{ $comment->comment }}</p>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No comments yet. Be the first to share your thoughts!</p>
                    @endforelse
                </div>
            </section>

            <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Blog
            </a>
        </div>
    </div>
@endsection
