@extends('layouts.app')

@section('content')
    <h3 class="page-title">@lang('quickadmin.blog.title')</h3>
    @can('blog_create')
        <p>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-success">@lang('quickadmin.qa_add_new')</a>
        </p>
    @endcan

    @can('blog_delete')
        <ul class="list-inline">
            <li><a href="{{ route('admin.blogs.index') }}" style="{{ request('show_deleted') == 1 ? '' : 'font-weight: 700' }}">@lang('quickadmin.qa_all')</a></li> |
            <li><a href="{{ route('admin.blogs.index', ['show_deleted' => 1]) }}" style="{{ request('show_deleted') == 1 ? 'font-weight: 700' : '' }}">@lang('quickadmin.qa_trash')</a></li>
        </ul>
    @endcan

    <div class="panel panel-default">
        <div class="panel-heading">@lang('quickadmin.qa_list')</div>

        <div class="panel-body">
            @if(count($blogs) > 0)
            <table class="table table-bordered table-striped datatable @can('blog_delete') @if (request('show_deleted') != 1) dt-select @endif @endcan" style="width:100%;">
                <thead>
                    <tr>
                        @can('blog_delete')
                            @if (request('show_deleted') != 1)
                                <th data-priority="1" style="text-align:center;"><input type="checkbox" id="select-all"></th>
                            @endif
                        @endcan
                        <th>@lang('quickadmin.blog.fields.blog-picture')</th>
                        <th data-priority="1">@lang('quickadmin.blog.fields.head-line')</th>
                        <th>@lang('quickadmin.blog.fields.post')</th>
                        <th data-priority="1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($blogs as $blog)
                        <tr data-entry-id="{{ $blog->id }}">
                            @can('blog_delete')
                                @if (request('show_deleted') != 1)
                                    <td></td>
                                @endif
                            @endcan
                            <td>
                                @if($blog->thumb_url)
                                    <a href="{{ $blog->picture_url }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $blog->thumb_url }}" alt="{{ $blog->head_line }}" style="width:45px;height:45px;object-fit:cover;border-radius:4px;">
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $blog->head_line }}</td>
                            <td>{{ $blog->excerpt }}</td>
                            <td>
                                @if(request('show_deleted') == 1)
                                    @include('restoreTemplate', ['row' => $blog, 'gateKey' => 'blog_', 'routeKey' => 'admin.blogs'])
                                @else
                                    @include('actionsTemplate', ['row' => $blog, 'gateKey' => 'blog_', 'routeKey' => 'admin.blogs'])
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="text-muted text-center" style="margin: 12px 0;">@lang('quickadmin.qa_no_entries_in_table')</p>
            @endif
        </div>
    </div>
@stop

@section('javascript')
    <script>
        @can('blog_delete')
            @if (request('show_deleted') != 1)
                window.route_mass_crud_entries_destroy = '{{ route('admin.blogs.mass_destroy') }}';
            @endif
        @endcan
    </script>
@endsection
