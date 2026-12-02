<div class="row g-3">
    <div class="col-12">
        @if (!empty($blog) && $blog->thumb_url)
            <div class="mb-2">
                <a href="{{ $blog->picture_url }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $blog->thumb_url }}" alt="{{ $blog->head_line }}" class="img-thumbnail" style="max-height: 96px;">
                </a>
            </div>
        @endif
        <label for="blog_picture" class="form-label fw-semibold">Cover Image</label>
        <input type="file" id="blog_picture" name="blog_picture" class="form-control @error('blog_picture') is-invalid @enderror" accept="image/*">
        <div class="form-text">Optional cover image (max 2MB; automatically resized and thumbnailed).</div>
        @error('blog_picture')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="head_line" class="form-label fw-semibold">Headline *</label>
        <input type="text" id="head_line" name="head_line" value="{{ old('head_line', $blog->head_line ?? '') }}" class="form-control @error('head_line') is-invalid @enderror" placeholder="Enter article headline" required>
        @error('head_line')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="post" class="form-label fw-semibold">Article Content *</label>
        <textarea id="post" name="post" class="form-control editor" placeholder="Write the awareness article..." required>{{ old('post', $blog->post ?? '') }}</textarea>
        @error('post')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
