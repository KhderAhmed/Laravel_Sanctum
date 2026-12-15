<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Posts', 'Create, read, update and delete posts. Supports search, tag filter and pagination.')]
class PostController extends Controller
{
    /** GET /posts?search=&tag=&per_page=&page= */
    #[Endpoint('List posts', 'Paginated and cached per user. Filter with search and tag, page size with per_page (maximum 50).')]
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'tag' => ['sometimes', 'nullable', 'string', 'max:30'],
            'per_page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $perPage = min((int) $request->query('per_page', 5), 50);
        $userId = $request->user()->id;

        // Cached per user + query string. Any change to posts/comments/likes
        // bumps the version, which makes old keys unreachable.
        $key = sprintf('posts:index:v%d:u%d:%s', Post::cacheVersion(), $userId, md5((string) $request->getQueryString()));

        $posts = Cache::remember($key, now()->addMinutes(10), fn () => Post::query()
            ->with(['user:id,name', 'tags:id,name'])
            ->withCount(['likes', 'comments'])
            ->withExists(['likes as liked_by_me' => fn ($q) => $q->where('post_likes.user_id', $userId)])
            ->search($request->query('search'))
            ->withTag($request->query('tag'))
            ->latest()
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString());

        return PostResource::collection($posts);
    }

    #[Endpoint('Create a post', 'Tags are lowercased; at most 5 per post.')]
    public function store(StorePostRequest $request): JsonResponse
    {
        $data = $request->validated();

        $post = $request->user()->posts()->create(Arr::except($data, ['tags']));
        $this->syncTags($post, $data['tags'] ?? null);

        return PostResource::make($post->loadForApi($request->user()->id))
            ->response()
            ->setStatusCode(201);
    }

    // Route Model Binding: missing id => automatic 404
    #[Endpoint('Show a post', 'Includes author, tags, likes_count, comments_count and liked_by_me.')]
    public function show(Request $request, Post $post): PostResource
    {
        return PostResource::make($post->loadForApi($request->user()->id));
    }

    #[Endpoint('Update a post', 'Allowed for the owner, editors and admins. Sending tags replaces the existing tags.')]
    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        Gate::authorize('update', $post); // owner / editor / admin

        $data = $request->validated();

        $post->update(Arr::except($data, ['tags']));
        $this->syncTags($post, $data['tags'] ?? null);

        return PostResource::make($post->loadForApi($request->user()->id));
    }

    #[Endpoint('Delete a post', 'Soft delete. Allowed for the owner and admins.')]
    public function destroy(Post $post): JsonResponse
    {
        Gate::authorize('delete', $post); // owner / admin

        $post->delete(); // soft delete

        return response()->json(['message' => 'Post deleted successfully.']);
    }

    /** Replaces the post's tags. null = leave tags untouched. */
    private function syncTags(Post $post, ?array $tags): void
    {
        if ($tags === null) {
            return;
        }

        $ids = collect($tags)
            ->map(fn ($name) => mb_strtolower(trim($name)))
            ->filter()
            ->unique()
            ->map(fn (string $name) => Tag::firstOrCreate(['name' => $name])->id);

        $post->tags()->sync($ids);
        Post::bumpCacheVersion();
    }
}
