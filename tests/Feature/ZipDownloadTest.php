<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ZipDownloadTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();

        if (! class_exists(\ZipArchive::class)) {
            $this->markTestSkipped('ext-zip is not installed.');
        }

        $this->dir = sys_get_temp_dir().'/zip-test-'.uniqid();
        File::ensureDirectoryExists($this->dir);
        config(['images.path' => $this->dir]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);
        parent::tearDown();
    }

    public function test_download_requires_authentication(): void
    {
        $this->getJson('/api/v1/images/download')->assertUnauthorized();
    }

    public function test_returns_404_when_folder_is_empty(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/images/download')
            ->assertNotFound()
            ->assertJson(['message' => 'No images to download.']);
    }

    public function test_downloads_zip_when_images_exist(): void
    {
        File::put($this->dir.'/a.txt', 'one');
        File::put($this->dir.'/b.txt', 'two');
        Sanctum::actingAs(User::factory()->create());

        $this->get('/api/v1/images/download')
            ->assertOk()
            ->assertDownload('images.zip');
    }
}
