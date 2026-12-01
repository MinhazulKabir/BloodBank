@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.blog.title')</h3>

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_view')</div>

        <div class="panel-body table-responsive">
            <div class="row">
                <div class="col-md-8">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>@lang('quickadmin.blog.fields.blog-picture')</th>
                            <td>
                                @if($blog->thumb_url)
                                    <a href="{{ $blog->picture_url }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $blog->thumb_url }}" alt="{{ $blog->head_line }}" class="img-thumbnail" style="max-height:100px;">
                                    </a>
                                @else
                                    <span class="text-muted">No cover image</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.blog.fields.head-line')</th>
                            <td>{{ $blog->head_line }}</td>
                        </tr>
                        <tr>
                            <th>@lang('quickadmin.blog.fields.post')</th>
                            <td>{!! $blog->safe_post_html !!}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <a href="{{ route('admin.blogs.index') }}" class="btn btn-default">@lang('quickadmin.qa_back_to_list')</a>
            @can('blog_edit')
                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-info">@lang('quickadmin.qa_edit')</a>
            @endcan
        </div>
    </div>
@stop
