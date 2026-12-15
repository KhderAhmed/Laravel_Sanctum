<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_is_sent_to_existing_email(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'a@b.com']);

        $this->postJson('/api/v1/forgot-password', ['email' => 'a@b.com'])->assertOk();

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_unknown_email_gets_the_same_answer_and_no_email(): void
    {
        Notification::fake();

        $this->postJson('/api/v1/forgot-password', ['email' => 'nobody@b.com'])
            ->assertOk()
            ->assertJsonPath('message', 'If that email exists, a reset link has been sent.');

        Notification::assertNothingSent();
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'a@b.com']);
        $user->createToken('old-device');
        $token = Password::createToken($user);

        $this->postJson('/api/v1/reset-password', [
            'token' => $token,
            'email' => 'a@b.com',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
        $this->assertSame(0, $user->tokens()->count()); // all sessions revoked
    }

    public function test_invalid_token_is_rejected(): void
    {
        User::factory()->create(['email' => 'a@b.com']);

        $this->postJson('/api/v1/reset-password', [
            'token' => 'not-a-real-token',
            'email' => 'a@b.com',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertUnprocessable();
    }

    public function test_new_password_must_be_confirmed(): void
    {
        $user = User::factory()->create(['email' => 'a@b.com']);

        $this->postJson('/api/v1/reset-password', [
            'token' => Password::createToken($user),
            'email' => 'a@b.com',
            'password' => 'new-password-123',
            'password_confirmation' => 'different',
        ])->assertUnprocessable()->assertJsonValidationErrors('password');
    }
}
