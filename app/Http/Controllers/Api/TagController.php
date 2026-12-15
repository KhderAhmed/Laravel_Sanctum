<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Tags', 'Tags used to organise posts.')]
class TagController extends Controller
{
    /** GET /tags: most used tags first. */
    #[Endpoint('List tags', 'The 50 most used tags with their post counts.')]
    public function index(): JsonResponse
    {
        $tags = Tag::query()
            ->withCount('posts')
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->limit(50)
            ->get()
            ->map(fn (Tag $tag) => ['name' => $tag->name, 'posts_count' => $tag->posts_count]);

        return response()->json(['data' => $tags]);
    }
}
