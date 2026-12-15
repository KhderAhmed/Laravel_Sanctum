<?php

namespace Tests\Feature;

use App\Jobs\GenerateThumbnail;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! extension_loaded('gd')) {
            $this->markTestSkipped('The PHP GD extension is not enabled.');
        }

        Storage::fake('public');
    }

    public function test_owner_can_upload_an_image_and_a_thumbnail_job_is_queued(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->post("/api/v1/posts/{$post->id}/image", [
            'image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonStructure(['data' => ['image_url']]);

        Storage::disk('public')->assertExists($post->fresh()->image_path);
        Queue::assertPushed(GenerateThumbnail::class);
    }

    public function test_job_creates_a_smaller_thumbnail(): void
    {
        $post = Post::factory()->create();
        Storage::disk('public')->putFileAs('posts', UploadedFile::fake()->image('a.jpg', 800, 600), 'a.jpg');
        $post->update(['image_path' => 'posts/a.jpg']);

        (new GenerateThumbnail($post))->handle();

        $thumb = $post->fresh()->thumbnail_path;
        $this->assertNotNull($thumb);
        Storage::disk('public')->assertExists($thumb);
        $this->assertSame(400, getimagesize(Storage::disk('public')->path($thumb))[0]);
    }

    public function test_non_image_files_are_rejected(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Sanctum::actingAs($user, ['*']);

        $this->post("/api/v1/posts/{$post->id}/image", [
            'image' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertUnprocessable();
    }

    public function test_stranger_cannot_upload_to_someone_elses_post(): void
    {
        $post = Post::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->post("/api/v1/posts/{$post->id}/image", [
            'image' => UploadedFile::fake()->image('x.jpg'),
        ], ['Accept' => 'application/json'])->assertForbidden();
    }

    public function test_owner_can_remove_the_image(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Storage::disk('public')->put('posts/a.jpg', 'data');
        $post->update(['image_path' => 'posts/a.jpg']);
        Sanctum::actingAs($user, ['*']);

        $this->deleteJson("/api/v1/posts/{$post->id}/image")->assertOk();

        Storage::disk('public')->assertMissing('posts/a.jpg');
        $this->assertNull($post->fresh()->image_path);
    }
}
