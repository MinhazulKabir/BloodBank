<div class="col">
    <article class="bb-card">
        <a href="{{ route('blog.show', $post->id) }}" class="text-decoration-none">
            <div class="bb-blog-media">
                @if($post->picture_url)
                    <img src="{{ $post->picture_url }}" alt="{{ $post->head_line }}" loading="lazy">
                @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50 flex-column">
                        <i class="fa-solid fa-heart-pulse fa-2x mb-2 text-danger"></i>
                        <span class="small text-uppercase fw-semibold tracking-wide">BloodBank Journal</span>
                    </div>
                @endif
            </div>
        </a>

        <div class="card-body p-3 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center justify-content-between text-muted small mb-2">
                <span><i class="fa-regular fa-clock me-1"></i> {{ optional($post->created_at)->format('d M Y') }}</span>
                @if(isset($post->comments_count))
                    <span><i class="fa-regular fa-comments me-1"></i> {{ $post->comments_count }}</span>
                @endif
            </div>
            <h5 class="fw-bold mb-2">
                <a href="{{ route('blog.show', $post->id) }}" class="text-dark text-decoration-none stretched-link">
                    {{ $post->head_line }}
                </a>
            </h5>
            <p class="text-muted small mb-0 flex-grow-1">{{ $post->excerpt }}</p>
        </div>
    </article>
</div>
