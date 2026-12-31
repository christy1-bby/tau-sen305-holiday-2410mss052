<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    /** POST /api/v1/posts/{id}/comments (JWT protected) */
    public function store(StoreCommentRequest $request, int $id): JsonResponse
    {
        $post = Post::published()->findOrFail($id);

        $comment = $post->comments()->create([
            'user_id' => auth('api')->id(),
            'body' => $request->validated('body'),
        ]);

        $comment->load('user:id,name');

        return (new CommentResource($comment))->response()->setStatusCode(201);
    }

    /** DELETE /api/v1/comments/{id} (JWT protected, owner only) */
    public function destroy(int $id): JsonResponse
    {
        $comment = Comment::findOrFail($id);
        $this->authorize('delete', $comment); // 403 if it is not your comment

        $comment->delete();

        return response()->json(['message' => 'Comment deleted.']);
    }
}
