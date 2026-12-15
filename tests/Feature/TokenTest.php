<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class TokenTest extends TestCase
{
    use RefreshDatabase;

    private function login(User $user, string $device = 'phone'): array
    {
        return $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => $device,
        ])->assertOk()->json('data');
    }

    public function test_login_returns_access_and_refresh_tokens(): void
    {
        $data = $this->login(User::factory()->create());

        $this->assertNotEmpty($data['token']);
        $this->assertNotEmpty($data['refresh_token']);
        $this->assertSame(3600, $data['expires_in']);
    }

    public function test_user_can_list_active_tokens(): void
    {
        $user = User::factory()->create();
        $data = $this->login($user);

        $this->withToken($data['token'])->getJson('/api/v1/tokens')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'type', 'abilities', 'expires_at', 'is_current']]]);
    }

    public function test_user_can_revoke_another_device(): void
    {
        $user = User::factory()->create();
        $phone = $this->login($user, 'phone');
        $this->login($user, 'laptop');
        $laptopId = $user->tokens()->where('name', 'laptop')->value('id');

        $this->withToken($phone['token'])->deleteJson("/api/v1/tokens/{$laptopId}")->assertOk();

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $laptopId]);
    }

    public function test_cannot_revoke_another_users_token(): void
    {
        $user = User::factory()->create();
        $data = $this->login($user);
        $strangerToken = User::factory()->create()->createToken('x')->accessToken;

        $this->withToken($data['token'])->deleteJson("/api/v1/tokens/{$strangerToken->id}")->assertNotFound();
    }

    public function test_refresh_token_rotates_the_pair(): void
    {
        $user = User::factory()->create();
        $data = $this->login($user);

        $this->withToken($data['refresh_token'])->postJson('/api/v1/token/refresh')
            ->assertOk()
            ->assertJsonStructure(['data' => ['token', 'refresh_token', 'expires_in']]);

        $this->assertNull(PersonalAccessToken::findToken($data['refresh_token'])); // old one is gone
        $this->assertNull(PersonalAccessToken::findToken($data['token']));
        $this->assertSame(2, $user->tokens()->count());
    }

    public function test_access_token_cannot_be_used_to_refresh(): void
    {
        $data = $this->login(User::factory()->create());

        $this->withToken($data['token'])->postJson('/api/v1/token/refresh')->assertForbidden();
    }

    public function test_refresh_token_cannot_access_posts(): void
    {
        $data = $this->login(User::factory()->create());

        $this->withToken($data['refresh_token'])->getJson('/api/v1/posts')->assertForbidden();
    }

    public function test_logout_revokes_both_tokens_of_the_device(): void
    {
        $user = User::factory()->create();
        $data = $this->login($user);

        $this->withToken($data['token'])->postJson('/api/v1/logout')->assertOk();

        $this->assertSame(0, $user->tokens()->count());
    }



    public function test_refresh_rotates_token_when_device_name_contains_refresh(): void
    {
        $user = User::factory()->create();
        $device = 'phone:refresh';

        $loginResponse = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => $device,
        ])->assertOk();

        $oldRefresh = $loginResponse->json('data.refresh_token');
        $oldAccess = $loginResponse->json('data.token');

        $oldRefreshId = $user->tokens()
            ->where('name', $device.':refresh')
            ->firstOrFail()
            ->id;

        $refreshResponse = $this->withToken($oldRefresh)
            ->postJson('/api/v1/token/refresh');

        $refreshResponse->assertOk();

        // الرمز القديم يجب أن يُحذف
        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $oldRefreshId,
        ]);

        // الرمز الجديد يجب أن يعمل
        $newAccess = $refreshResponse->json('data.token');
        $this->withToken($newAccess)
            ->getJson('/api/v1/me')
            ->assertOk();
    }
}
