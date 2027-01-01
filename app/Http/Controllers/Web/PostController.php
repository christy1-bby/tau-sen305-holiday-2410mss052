<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /** Single post page with its comments (drafts are visible to the author only). */
    public function show(Post $post): View
    {
        $isOwner = auth()->check() && auth()->id() === $post->user_id;
        $isLive = $post->status === 'published'
            && $post->published_at !== null
            && $post->published_at->lte(now());

        abort_unless($isOwner || $isLive, 404);

        $post->load([
            'user',
            'category',
            'comments' => fn ($q) => $q->with('user')->oldest(),
        ]);

        return view('posts.show', compact('post'));
    }

    /** The logged-in user's own posts. */
    public function mine(Request $request): View
    {
        $posts = $request->user()
            ->posts()
            ->with('category')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('posts.mine', compact('posts'));
    }

    public function create(): View
    {
        return view('posts.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $post = $request->user()->posts()->create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Post::generateUniqueSlug($data['title']),
            'body' => $data['body'],
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('posts.show', $post->slug)
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $data = $request->validated();

        if ($data['title'] !== $post->title) {
            $data['slug'] = Post::generateUniqueSlug($data['title']);
        }
        if ($data['status'] === 'published' && $post->published_at === null) {
            $data['published_at'] = now();
        }
        if ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        $post->update($data);

        return redirect()->route('posts.show', $post->slug)
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()->route('posts.mine')->with('success', 'Post deleted.');
    }
}
