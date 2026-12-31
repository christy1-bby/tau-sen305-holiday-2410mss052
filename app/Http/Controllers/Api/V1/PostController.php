<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePostRequest;
use App\Http\Requests\Api\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * GET /api/v1/posts (public)
     * Optional: ?category=<slug> &search=<term> &page=2 &per_page=10
     */
    public function index(Request $request)
    {
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $posts = Post::query()
            ->published()
            ->inCategory($request->string('category')->trim()->toString())
            ->search($request->string('search')->trim()->toString())
            ->with(['user:id,name', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    /** GET /api/v1/posts/{id} (public, published posts only) */
    public function show(int $id)
    {
        $post = Post::published()
            ->with(['user:id,name', 'category', 'comments.user:id,name'])
            ->withCount('comments')
            ->findOrFail($id);

        return new PostResource($post);
    }

    /** POST /api/v1/posts (JWT protected) */
    public function store(StorePostRequest $request): JsonResponse
    {
        $data = $request->validated();
        $status = $data['status'] ?? 'draft';

        $post = Post::create([
            'user_id' => auth('api')->id(),
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Post::generateUniqueSlug($data['title']),
            'body' => $data['body'],
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
        ]);

        $post->load(['user:id,name', 'category'])->loadCount('comments');

        return (new PostResource($post))->response()->setStatusCode(201);
    }

    /** PUT or PATCH /api/v1/posts/{id} (JWT protected, owner only) */
    public function update(UpdatePostRequest $request, int $id)
    {
        $post = Post::findOrFail($id);
        $this->authorize('update', $post); // 403 if it is not your post

        $data = $request->validated();

        if (isset($data['title']) && $data['title'] !== $post->title) {
            $data['slug'] = Post::generateUniqueSlug($data['title']);
        }

        if (isset($data['status'])) {
            if ($data['status'] === 'published' && $post->published_at === null) {
                $data['published_at'] = now();
            }
            if ($data['status'] === 'draft') {
                $data['published_at'] = null;
            }
        }

        $post->update($data);
        $post->load(['user:id,name', 'category'])->loadCount('comments');

        return new PostResource($post);
    }

    /** DELETE /api/v1/posts/{id} (JWT protected, owner only) */
    public function destroy(int $id): JsonResponse
    {
        $post = Post::findOrFail($id);
        $this->authorize('delete', $post); // 403 if it is not your post

        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }
}
