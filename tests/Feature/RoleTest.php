<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(Role $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    public function test_admin_can_update_any_post(): void
    {
        $post = Post::factory()->create();
        $this->actingAsRole(Role::Admin);

        $this->putJson("/api/v1/posts/{$post->id}", ['title' => 'By admin', 'body' => 'x'])->assertOk();
    }

    public function test_admin_can_delete_any_post(): void
    {
        $post = Post::factory()->create();
        $this->actingAsRole(Role::Admin);

        $this->deleteJson("/api/v1/posts/{$post->id}")->assertOk();
        $this->assertSoftDeleted($post);
    }

    public function test_editor_can_update_but_not_delete_others_posts(): void
    {
        $post = Post::factory()->create();
        $this->actingAsRole(Role::Editor);

        $this->putJson("/api/v1/posts/{$post->id}", ['title' => 'By editor', 'body' => 'x'])->assertOk();
        $this->deleteJson("/api/v1/posts/{$post->id}")->assertForbidden();
    }

    public function test_admin_can_list_users(): void
    {
        User::factory()->count(2)->create();
        $this->actingAsRole(Role::Admin);

        $this->getJson('/api/v1/admin/users')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'email', 'role']]]);
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $this->actingAsRole(Role::User);

        $this->getJson('/api/v1/admin/users')->assertForbidden();
    }

    public function test_admin_can_change_a_users_role(): void
    {
        $target = User::factory()->create();
        $this->actingAsRole(Role::Admin);

        $this->patchJson("/api/v1/admin/users/{$target->id}/role", ['role' => 'editor'])
            ->assertOk()
            ->assertJsonPath('data.role', 'editor');

        $this->assertSame(Role::Editor, $target->fresh()->role);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = $this->actingAsRole(Role::Admin);

        $this->patchJson("/api/v1/admin/users/{$admin->id}/role", ['role' => 'user'])
            ->assertUnprocessable();
    }

    public function test_invalid_role_is_rejected(): void
    {
        $target = User::factory()->create();
        $this->actingAsRole(Role::Admin);

        $this->patchJson("/api/v1/admin/users/{$target->id}/role", ['role' => 'superman'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('role');
    }

    public function test_register_cannot_set_role(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => 'hacker',
            'email' => 'hacker@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertCreated();

        $this->assertSame(Role::User, User::where('email', 'hacker@test.com')->first()->role);
    }
}
