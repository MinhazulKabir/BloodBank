<div class="row">
    <div class="col-xs-12 form-group">
        @if (!empty($blog) && $blog->thumb_url)
            <div style="margin-bottom: 8px;">
                <a href="{{ $blog->picture_url }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $blog->thumb_url }}" alt="{{ $blog->head_line }}" class="img-thumbnail" style="max-height: 90px;">
                </a>
            </div>
        @endif
        <label for="blog_picture" class="control-label">@lang('quickadmin.blog.fields.blog-picture')</label>
        <input type="file" id="blog_picture" name="blog_picture" class="form-control" accept="image/*" style="margin-top: 4px;">
        <p class="help-block">Optional cover image (max 2MB)</p>
        @if($errors->has('blog_picture'))
            <p class="help-block text-danger">{{ $errors->first('blog_picture') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 form-group">
        <label for="head_line" class="control-label">@lang('quickadmin.blog.fields.head-line')*</label>
        <input type="text" id="head_line" name="head_line" value="{{ old('head_line', $blog->head_line ?? '') }}" class="form-control" required>
        @if($errors->has('head_line'))
            <p class="help-block text-danger">{{ $errors->first('head_line') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 form-group">
        <label for="post" class="control-label">@lang('quickadmin.blog.fields.post')*</label>
        <textarea id="post" name="post" class="form-control editor" required>{{ old('post', $blog->post ?? '') }}</textarea>
        @if($errors->has('post'))
            <p class="help-block text-danger">{{ $errors->first('post') }}</p>
        @endif
    </div>
</div>
