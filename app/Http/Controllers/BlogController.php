<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Http\Requests\StoreBlogCommentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * List blog articles with search and pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $blog = Blog::query()
            ->withCount('comments')
            ->search($search)
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('blog', compact('blog', 'search'));
    }

    /**
     * Display a single blog post with its comments.
     */
    public function show(int $id): View
    {
        $blog = Blog::with('comments')->findOrFail($id);

        return view('post', compact('blog'));
    }

    /**
     * Persist a new reader comment on a blog article.
     */
    public function storeComment(StoreBlogCommentRequest $request, int $id): RedirectResponse
    {
        $blog = Blog::findOrFail($id);
        $blog->comments()->create($request->validated());

        return redirect()
            ->route('blog.show', $blog->id)
            ->with('comment_success', 'Thank you! Your comment has been posted.');
    }
}
