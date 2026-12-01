<?php

namespace App\Http\Controllers\Admin;

use App\Blog;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogsRequest;
use App\Http\Requests\Admin\UpdateBlogsRequest;
use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BlogsController extends Controller
{
    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function index(): View
    {
        abort_unless(Gate::allows('blog_access'), 403);

        if (request('show_deleted') == 1) {
            abort_unless(Gate::allows('blog_delete'), 403);
            $blogs = Blog::onlyTrashed()->latest('id')->get();
        } else {
            $blogs = Blog::withCount('comments')->latest('id')->get();
        }

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create(): View
    {
        abort_unless(Gate::allows('blog_create'), 403);

        return view('admin.blogs.create');
    }

    public function store(StoreBlogsRequest $request): RedirectResponse
    {
        abort_unless(Gate::allows('blog_create'), 403);

        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['post'] = HtmlSanitizer::sanitize($data['post']);

        if ($request->hasFile('blog_picture')) {
            $data['blog_picture'] = $this->images->store($request->file('blog_picture'), 1200, 900);
        }

        Blog::create($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post published successfully.');
    }

    public function edit(int $id): View
    {
        abort_unless(Gate::allows('blog_edit'), 403);
        $blog = Blog::findOrFail($id);

        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(UpdateBlogsRequest $request, int $id): RedirectResponse
    {
        abort_unless(Gate::allows('blog_edit'), 403);
        $blog = Blog::findOrFail($id);

        $data = $request->validated();
        $data['post'] = HtmlSanitizer::sanitize($data['post']);

        if ($request->hasFile('blog_picture')) {
            $oldPicture = $blog->blog_picture;
            $data['blog_picture'] = $this->images->store($request->file('blog_picture'), 1200, 900);
            $this->images->delete($oldPicture);
        }

        $blog->update($data);

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post updated successfully.');
    }

    public function show(int $id): View
    {
        abort_unless(Gate::allows('blog_view'), 403);
        $blog = Blog::with('comments')->findOrFail($id);

        return view('admin.blogs.show', compact('blog'));
    }

    public function destroy(int $id): RedirectResponse
    {
        abort_unless(Gate::allows('blog_delete'), 403);
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post moved to trash.');
    }

    public function massDestroy(Request $request): Response
    {
        abort_unless(Gate::allows('blog_delete'), 403);

        $ids = (array) $request->input('ids', []);
        if (! empty($ids)) {
            $entries = Blog::whereIn('id', $ids)->get();
            foreach ($entries as $entry) {
                $entry->delete();
            }
        }

        return response()->noContent();
    }

    public function restore(int $id): RedirectResponse
    {
        abort_unless(Gate::allows('blog_delete'), 403);
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post restored.');
    }

    public function perma_del(int $id): RedirectResponse
    {
        abort_unless(Gate::allows('blog_delete'), 403);
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $this->images->delete($blog->blog_picture);
        $blog->forceDelete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post permanently deleted.');
    }
}
