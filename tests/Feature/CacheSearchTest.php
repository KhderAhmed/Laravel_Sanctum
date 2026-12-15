<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CacheSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_list_is_cached_until_the_version_changes(): void
    {
        $user = User::factory()->create();
        Post::factory()->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/v1/posts')->assertJsonCount(1, 'data');

        // Insert WITHOUT model events: the cache is not invalidated, so the old list is served
        Post::withoutEvents(fn () => Post::factory()->for($user)->create());
        $this->getJson('/api/v1/posts')->assertJsonCount(1, 'data');

        Post::bumpCacheVersion();
        $this->getJson('/api/v1/posts')->assertJsonCount(2, 'data');
    }

    public function test_creating_a_post_invalidates_the_cache(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson('/api/v1/posts')->assertJsonCount(0, 'data');
        $this->postJson('/api/v1/posts', ['title' => 'New', 'body' => 'Body'])->assertCreated();

        $this->getJson('/api/v1/posts')->assertJsonCount(1, 'data');
    }

    public function test_liking_a_post_invalidates_the_cache(): void
    {
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson('/api/v1/posts')->assertJsonPath('data.0.likes_count', 0);
        $this->postJson("/api/v1/posts/{$post->id}/like")->assertOk();

        $this->getJson('/api/v1/posts')
            ->assertJsonPath('data.0.likes_count', 1)
            ->assertJsonPath('data.0.liked_by_me', true);
    }

    public function test_search_matches_title_and_body(): void
    {
        $user = User::factory()->create();
        Post::factory()->for($user)->create(['title' => 'Alpha guide', 'body' => 'nothing here']);
        Post::factory()->for($user)->create(['title' => 'Beta', 'body' => 'about alpha things']);
        Post::factory()->for($user)->create(['title' => 'Gamma', 'body' => 'unrelated']);
        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/v1/posts?search=alpha')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_invalid_query_params_are_rejected(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson('/api/v1/posts?per_page=abc')->assertUnprocessable();
    }
}
