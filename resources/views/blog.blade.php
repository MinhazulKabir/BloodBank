@extends('layouts.home')

@section('title', 'Blog & Blood Donation Stories — BloodBank')

@section('main')
    <div class="row align-items-center g-3 mb-4">
        <div class="col-12 col-lg-7">
            <h1 class="h3 fw-bold mb-1">Recent Posts of <span class="text-danger">Blog</span></h1>
            <p class="text-muted small mb-0">
                রক্তদান বিষয়ক সচেতনতামূলক প্রবন্ধ, স্বাস্থ্য নির্দেশিকা এবং মানবিক গল্প পড়ুন।
            </p>
        </div>
        <div class="col-12 col-lg-5">
            <form action="{{ route('blog.index') }}" method="GET" class="input-group">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search articles by title or keyword...">
                <button class="btn btn-danger fw-semibold" type="submit">
                    <i class="fa-solid fa-magnifying-glass me-1"></i>Search
                </button>
                @if($search !== '')
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary" title="Clear search">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    @if($blog->count() > 0)
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-4">
            @foreach($blog as $blogging)
                @include('partials.blog_card', ['post' => $blogging])
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $blog->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center p-5">
            <div class="text-danger mb-2"><i class="fa-regular fa-newspaper fa-2x"></i></div>
            <h4 class="fw-bold">No Blog Posts Found</h4>
            <p class="text-muted mb-3">No articles matched your search query.</p>
            <div>
                <a href="{{ route('blog.index') }}" class="btn btn-outline-danger fw-semibold">View All Articles</a>
            </div>
        </div>
    @endif
@endsection
