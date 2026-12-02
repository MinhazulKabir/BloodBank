<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MassDestroyRequest;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use App\Models\Blog;
use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function index(Request $request): View
    {
        $showDeleted = $request->boolean('show_deleted');
        $search = trim((string) $request->input('search', ''));

        $query = $showDeleted
            ? Blog::onlyTrashed()
            : Blog::query()->withCount('comments');

        if ($search !== '') {
            $query->search($search);
        }

        $blogs = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'showDeleted', 'search'));
    }

    public function create(): View
    {
        return view('admin.blogs.create');
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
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

    public function show(int $id): View
    {
        $blog = Blog::with('comments')->findOrFail($id);

        return view('admin.blogs.show', compact('blog'));
    }

    public function edit(int $id): View
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(UpdateBlogRequest $request, int $id): RedirectResponse
    {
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

    public function destroy(int $id): RedirectResponse
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post moved to trash.');
    }

    public function massDestroy(MassDestroyRequest $request): Response|RedirectResponse
    {
        Blog::whereIn('id', $request->validated('ids'))->get()->each->delete();

        return $request->expectsJson()
            ? response()->noContent()
            : redirect()->route('admin.blogs.index')->with('message', 'Selected blog posts moved to trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        if (Blog::where('head_line', $blog->head_line)->exists()) {
            return redirect()
                ->route('admin.blogs.index', ['show_deleted' => 1])
                ->withErrors(['Another active blog post already uses this headline.']);
        }

        $blog->restore();

        return redirect()
            ->route('admin.blogs.index')
            ->with('message', 'Blog post restored.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $this->images->delete($blog->blog_picture);
        $blog->forceDelete();

        return redirect()
            ->route('admin.blogs.index', ['show_deleted' => 1])
            ->with('message', 'Blog post permanently deleted.');
    }
}
