<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'khder',
            'email' => 'user1@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], $overrides);
    }

    public function test_user_can_register(): void
    {
        $this->postJson('/api/v1/register', $this->payload())
            ->assertCreated()
            ->assertJsonStructure(['message', 'data' => ['token', 'token_type', 'user' => ['id', 'name', 'email']]]);

        $this->assertDatabaseHas('users', ['email' => 'user1@gmail.com']);
    }

    public function test_register_fails_when_password_confirmation_is_wrong(): void
    {
        $this->postJson('/api/v1/register', $this->payload(['password_confirmation' => 'different']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');
    }

    public function test_register_fails_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'user1@gmail.com']);

        $this->postJson('/api/v1/register', $this->payload())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_user_can_login(): void
    {
        User::factory()->create(['email' => 'a@b.com']); // password: "password"

        $this->postJson('/api/v1/login', ['email' => 'a@b.com', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'a@b.com']);

        $this->postJson('/api/v1/login', ['email' => 'a@b.com', 'password' => 'wrong-password'])
            ->assertUnauthorized();
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_me_returns_current_user(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_logout_all_revokes_every_token(): void
    {
        $user = User::factory()->create();
        $user->createToken('phone');
        $token = $user->createToken('laptop')->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/logout-all')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
