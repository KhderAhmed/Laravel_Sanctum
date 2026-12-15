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

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function notificationFor(User $owner): void
    {
        $post = Post::factory()->for($owner)->create();
        $comment = Comment::factory()->for($post)->create();

        // sendNow = skip the queue, write the database row immediately
        Notification::sendNow($owner, new NewComment($comment));
    }

    public function test_user_can_list_notifications(): void
    {
        $owner = User::factory()->create();
        $this->notificationFor($owner);
        Sanctum::actingAs($owner, ['*']);

        $this->getJson('/api/v1/notifications')
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('data.0.type', 'NewComment')
            ->assertJsonStructure(['data' => [['id', 'type', 'data', 'read_at']]]);
    }

    public function test_user_can_mark_one_notification_as_read(): void
    {
        $owner = User::factory()->create();
        $this->notificationFor($owner);
        $id = $owner->notifications()->first()->id;
        Sanctum::actingAs($owner, ['*']);

        $this->postJson("/api/v1/notifications/{$id}/read")->assertOk();

        $this->assertSame(0, $owner->unreadNotifications()->count());
    }

    public function test_user_can_mark_all_as_read(): void
    {
        $owner = User::factory()->create();
        $this->notificationFor($owner);
        $this->notificationFor($owner);
        Sanctum::actingAs($owner, ['*']);

        $this->postJson('/api/v1/notifications/read-all')->assertOk();

        $this->assertSame(0, $owner->unreadNotifications()->count());
    }

    public function test_cannot_read_someone_elses_notification(): void
    {
        $owner = User::factory()->create();
        $this->notificationFor($owner);
        $id = $owner->notifications()->first()->id;
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson("/api/v1/notifications/{$id}/read")->assertNotFound();
    }
}
