<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiExtrasTest extends TestCase
{
    use RefreshDatabase;

    public function test_patch_allows_partial_update(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create(['title' => 'Old', 'body' => 'Keep me']);
        Sanctum::actingAs($user, ['*']);

        $this->patchJson("/api/v1/posts/{$post->id}", ['title' => 'New'])
            ->assertOk()
            ->assertJsonPath('data.title', 'New')
            ->assertJsonPath('data.body', 'Keep me');
    }

    public function test_per_page_is_capped_at_50(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(60)->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/v1/posts?per_page=1000')
            ->assertOk()
            ->assertJsonCount(50, 'data');
    }

    public function test_soft_deleted_posts_are_hidden_from_list(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        $post->delete();
        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/v1/posts')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_expired_token_is_rejected(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('old', ['*'], now()->subMinute())->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_me_does_not_expose_password(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonMissingPath('data.password');
    }

    public function test_login_with_same_device_name_does_not_pile_up_tokens(): void
    {
        $user = User::factory()->create(['email' => 'a@b.com']);

        foreach (range(1, 3) as $i) {
            $this->postJson('/api/v1/login', [
                'email' => 'a@b.com',
                'password' => 'password',
                'device_name' => 'phone',
            ])->assertOk();
        }

        // one device = one pair (access + refresh), re-login replaces it
        $this->assertSame(2, $user->tokens()->count());
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        foreach (range(1, 5) as $i) {
            $this->postJson('/api/v1/login', ['email' => 'x@y.com', 'password' => 'bad'])
                ->assertUnauthorized();
        }

        $this->postJson('/api/v1/login', ['email' => 'x@y.com', 'password' => 'bad'])
            ->assertStatus(429);
    }

    public function test_unknown_api_route_returns_json_404(): void
    {
        $this->getJson('/api/v1/does-not-exist')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }
}
