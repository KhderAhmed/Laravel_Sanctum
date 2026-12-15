<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewComment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Comments', 'Comments on posts. The post owner is notified in real time.')]
class CommentController extends Controller
{
    /** GET /posts/{post}/comments */
    #[Endpoint('List comments of a post', 'Newest first, 10 per page.')]
    public function index(Post $post): AnonymousResourceCollection
    {
        return CommentResource::collection(
            $post->comments()->with('user:id,name')->latest()->orderByDesc('id')->paginate(10)
        );
    }

    /** POST /posts/{post}/comments */
    #[Endpoint('Add a comment', 'The post owner receives a notification (database and real time), except for their own comments.')]
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        // Notify the post owner (database + real-time), but not about their own comments
        if ($post->user_id && $post->user_id !== $request->user()->id) {
            $post->user?->notify(new NewComment($comment));
        }

        return CommentResource::make($comment->load('user:id,name'))
            ->response()
            ->setStatusCode(201);
    }

    /** DELETE /comments/{comment} */
    #[Endpoint('Delete a comment', 'Allowed for the author, the owner of the post and admins.')]
    public function destroy(Comment $comment): JsonResponse
    {
        Gate::authorize('delete', $comment); // author / post owner / admin

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully.']);
    }
}
