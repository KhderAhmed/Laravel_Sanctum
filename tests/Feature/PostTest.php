<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_posts(): void
    {
        $this->getJson('/api/v1/posts')->assertUnauthorized();
    }

    public function test_index_is_paginated(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(7)->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/v1/posts')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_index_can_search(): void
    {
        $user = User::factory()->create();
        Post::factory()->for($user)->create(['title' => 'Laravel tips']);
        Post::factory()->for($user)->create(['title' => 'Cooking basics']);
        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/v1/posts?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_user_can_create_post(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

        $this->postJson('/api/v1/posts', ['title' => 'Hello', 'body' => 'World'])
            ->assertCreated()
            ->assertJsonPath('data.title', 'Hello');

        $this->assertDatabaseHas('posts', ['title' => 'Hello', 'user_id' => $user->id]);
    }

    public function test_create_post_validates_input(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson('/api/v1/posts', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_show_returns_404_for_missing_post(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson('/api/v1/posts/9999')
            ->assertNotFound()
            ->assertJson(['message' => 'Resource not found.']);
    }

    public function test_owner_can_update_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->putJson("/api/v1/posts/{$post->id}", ['title' => 'New title', 'body' => 'New body'])
            ->assertOk()
            ->assertJsonPath('data.title', 'New title');
    }

    public function test_user_cannot_update_someone_elses_post(): void
    {
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->putJson("/api/v1/posts/{$post->id}", ['title' => 'Hacked', 'body' => 'Hacked'])
            ->assertForbidden();
    }

    public function test_user_cannot_delete_someone_elses_post(): void
    {
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->deleteJson("/api/v1/posts/{$post->id}")->assertForbidden();

        $this->assertNotSoftDeleted($post);
    }

    public function test_owner_can_soft_delete_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->deleteJson("/api/v1/posts/{$post->id}")->assertOk();

        $this->assertSoftDeleted($post);
    }

    public function test_read_only_token_cannot_write(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['posts:read']);

        $this->getJson('/api/v1/posts')->assertOk();
        $this->postJson('/api/v1/posts', ['title' => 'x', 'body' => 'y'])->assertForbidden();
    }
}
