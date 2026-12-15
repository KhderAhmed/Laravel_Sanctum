<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Likes', 'Like or unlike a post.')]
class LikeController extends Controller
{
    /** POST /posts/{post}/like (idempotent) */
    #[Endpoint('Like a post', 'Idempotent: liking twice keeps a single like.')]
    public function store(Request $request, Post $post): JsonResponse
    {
        $post->likes()->syncWithoutDetaching([$request->user()->id]);
        Post::bumpCacheVersion();

        return response()->json([
            'message' => 'Post liked.',
            'data' => ['likes_count' => $post->likes()->count()],
        ]);
    }

    /** DELETE /posts/{post}/like */
    #[Endpoint('Remove the like', 'Removes your like from the post.')]
    public function destroy(Request $request, Post $post): JsonResponse
    {
        $post->likes()->detach($request->user()->id);
        Post::bumpCacheVersion();

        return response()->json([
            'message' => 'Like removed.',
            'data' => ['likes_count' => $post->likes()->count()],
        ]);
    }
}
