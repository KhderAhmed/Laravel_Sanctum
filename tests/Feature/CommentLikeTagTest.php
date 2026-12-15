<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewComment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CommentLikeTagTest extends TestCase
{
    use RefreshDatabase;

    /* ---------------- comments ---------------- */

    public function test_user_can_comment_on_a_post(): void
    {
        $post = Post::factory()->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

        $this->postJson("/api/v1/posts/{$post->id}/comments", ['body' => 'Nice post'])
            ->assertCreated()
            ->assertJsonPath('data.body', 'Nice post')
            ->assertJsonPath('data.author.id', $user->id);
    }

    public function test_comment_requires_a_body(): void
    {
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson("/api/v1/posts/{$post->id}/comments", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('body');
    }

    public function test_comments_are_listed_with_pagination(): void
    {
        $post = Post::factory()->create();
        Comment::factory()->count(12)->for($post)->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson("/api/v1/posts/{$post->id}/comments")
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_author_can_delete_own_comment(): void
    {
        $comment = Comment::factory()->create();
        Sanctum::actingAs($comment->user, ['*']);

        $this->deleteJson("/api/v1/comments/{$comment->id}")->assertOk();
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_post_owner_can_delete_comments_on_their_post(): void
    {
        $comment = Comment::factory()->create();
        Sanctum::actingAs($comment->post->user, ['*']);

        $this->deleteJson("/api/v1/comments/{$comment->id}")->assertOk();
    }

    public function test_stranger_cannot_delete_a_comment(): void
    {
        $comment = Comment::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->deleteJson("/api/v1/comments/{$comment->id}")->assertForbidden();
    }

    public function test_post_owner_is_notified_about_a_new_comment(): void
    {
        Notification::fake();
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson("/api/v1/posts/{$post->id}/comments", ['body' => 'Hi'])->assertCreated();

        Notification::assertSentTo($post->user, NewComment::class);
    }

    public function test_no_notification_when_commenting_on_own_post(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $post = Post::factory()->for($owner)->create();
        Sanctum::actingAs($owner, ['*']);

        $this->postJson("/api/v1/posts/{$post->id}/comments", ['body' => 'Note to self'])->assertCreated();

        Notification::assertNothingSent();
    }

    /* ---------------- likes ---------------- */

    public function test_like_is_idempotent_and_can_be_removed(): void
    {
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson("/api/v1/posts/{$post->id}/like")->assertOk()->assertJsonPath('data.likes_count', 1);
        $this->postJson("/api/v1/posts/{$post->id}/like")->assertOk()->assertJsonPath('data.likes_count', 1);

        $this->getJson("/api/v1/posts/{$post->id}")
            ->assertJsonPath('data.likes_count', 1)
            ->assertJsonPath('data.liked_by_me', true);

        $this->deleteJson("/api/v1/posts/{$post->id}/like")->assertOk()->assertJsonPath('data.likes_count', 0);
    }

    /* ---------------- tags ---------------- */

    public function test_post_can_be_created_with_tags(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $response = $this->postJson('/api/v1/posts', [
            'title' => 'Tagged',
            'body' => 'Body',
            'tags' => ['Laravel', ' PHP '],
        ])->assertCreated();

        $this->assertEqualsCanonicalizing(['laravel', 'php'], $response->json('data.tags'));
    }

    public function test_updating_tags_replaces_them(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

        $id = $this->postJson('/api/v1/posts', ['title' => 'T', 'body' => 'B', 'tags' => ['old']])->json('data.id');

        $this->patchJson("/api/v1/posts/{$id}", ['tags' => ['new']])
            ->assertOk()
            ->assertJsonPath('data.tags', ['new']);
    }

    public function test_posts_can_be_filtered_by_tag(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson('/api/v1/posts', ['title' => 'A', 'body' => 'x', 'tags' => ['laravel']]);
        $this->postJson('/api/v1/posts', ['title' => 'B', 'body' => 'x', 'tags' => ['cooking']]);

        $this->getJson('/api/v1/posts?tag=laravel')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_tags_endpoint_lists_tags_with_counts(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);
        $this->postJson('/api/v1/posts', ['title' => 'A', 'body' => 'x', 'tags' => ['laravel']]);

        $this->getJson('/api/v1/tags')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'laravel')
            ->assertJsonPath('data.0.posts_count', 1);
    }

    public function test_more_than_five_tags_are_rejected(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson('/api/v1/posts', ['title' => 'A', 'body' => 'x', 'tags' => ['1', '2', '3', '4', '5', '6']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('tags');
    }
}
