<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function verificationUrl(User $user, ?string $hash = null): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => $hash ?? sha1($user->email),
        ]);
    }

    public function test_register_sends_a_verification_email(): void
    {
        Notification::fake();

        $this->postJson('/api/v1/register', [
            'name' => 'khder',
            'email' => 'new@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertCreated()->assertJsonPath('data.user.email_verified', false);

        Notification::assertSentTo(User::where('email', 'new@test.com')->first(), VerifyEmail::class);
    }

    public function test_user_can_verify_email_with_signed_link(): void
    {
        $user = User::factory()->unverified()->create();

        $this->getJson($this->verificationUrl($user))->assertOk();

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_wrong_hash_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $this->getJson($this->verificationUrl($user, 'wrong-hash'))->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_unsigned_link_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $this->getJson("/api/v1/email/verify/{$user->id}/".sha1($user->email))->assertForbidden();
    }

    public function test_user_can_resend_verification_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        Sanctum::actingAs($user, ['*']);

        $this->postJson('/api/v1/email/resend')->assertStatus(202);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_resend_does_nothing_when_already_verified(): void
    {
        Notification::fake();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson('/api/v1/email/resend')->assertOk();

        Notification::assertNothingSent();
    }

    public function test_unverified_users_are_blocked_when_verification_is_required(): void
    {
        config(['api.require_verified_email' => true]);
        Sanctum::actingAs(User::factory()->unverified()->create(), ['*']);

        $this->postJson('/api/v1/posts', ['title' => 'T', 'body' => 'B'])->assertForbidden();
    }

    public function test_verified_users_are_allowed_when_verification_is_required(): void
    {
        config(['api.require_verified_email' => true]);
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson('/api/v1/posts', ['title' => 'T', 'body' => 'B'])->assertCreated();
    }
}
