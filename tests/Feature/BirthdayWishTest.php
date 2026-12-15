<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\BirthdayWish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BirthdayWishTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_send_wish(): void
    {
        $this->postJson('/api/v1/notifications/birthday-wish')->assertUnauthorized();
    }

    public function test_authenticated_user_receives_wish(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/notifications/birthday-wish')->assertStatus(202);

        Notification::assertSentTo($user, BirthdayWish::class);
    }
}
