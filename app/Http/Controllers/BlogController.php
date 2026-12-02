<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogCommentRequest;
use App\Models\Blog;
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

        $posts = Blog::query()
            ->withCount('comments')
            ->search($search)
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('blog.index', compact('posts', 'search'));
    }

    /**
     * Display a single blog post with its comments.
     */
    public function show(int $id): View
    {
        $post = Blog::with('comments')->findOrFail($id);

        return view('blog.show', compact('post'));
    }

    /**
     * Persist a new reader comment on a blog article.
     */
    public function storeComment(StoreBlogCommentRequest $request, int $id): RedirectResponse
    {
        $post = Blog::findOrFail($id);
        $post->comments()->create($request->validated());

        return redirect()
            ->route('blog.show', $post->id)
            ->with('comment_success', 'Thank you! Your comment has been posted.');
    }
}
