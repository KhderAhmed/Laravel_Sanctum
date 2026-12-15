<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /** Admins can do everything. */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /** Owner or editor. */
    public function update(User $user, Post $post): bool
    {
        return $post->user_id === $user->id || $user->role === Role::Editor;
    }

    /** Owner only (editors cannot delete). */
    public function delete(User $user, Post $post): bool
    {
        return $post->user_id === $user->id;
    }
}
