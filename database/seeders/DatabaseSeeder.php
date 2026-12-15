<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** All demo accounts use the password: "password" */
    public function run(): void
    {
        $admin = User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'role' => Role::Admin]);
        User::factory()->create(['name' => 'Editor', 'email' => 'editor@example.com', 'role' => Role::Editor]);
        $user = User::factory()->create(['name' => 'Khder', 'email' => 'test@example.com']);

        $tags = collect(['laravel', 'php', 'api', 'sanctum'])
            ->map(fn (string $name) => Tag::firstOrCreate(['name' => $name]));

        Post::factory()->count(12)->for($user)->create()->each(function (Post $post) use ($tags, $admin) {
            $post->tags()->attach($tags->random(2)->pluck('id'));
            Comment::factory()->count(2)->for($post)->create();
            $post->likes()->attach($admin->id);
        });

        Post::factory()->count(5)->create();
    }
}
