<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GenerateThumbnail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // If the post is hard-deleted before the job runs, drop the job silently
    public bool $deleteWhenMissingModels = true;

    public function __construct(public Post $post)
    {
    }

    public function handle(): void
    {
        $disk = Storage::disk('public');
        $path = $this->post->image_path;

        if (! $path || ! $disk->exists($path)) {
            return;
        }

        if (! extension_loaded('gd')) {
            Log::warning('GenerateThumbnail skipped: the PHP GD extension is not enabled.');

            return;
        }

        $source = $disk->path($path);
        $info = @getimagesize($source);

        if (! $info) {
            return;
        }

        [$width, $height, $type] = $info;

        $image = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($source),
            IMAGETYPE_PNG => imagecreatefrompng($source),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($source) : false,
            default => false,
        };

        if (! $image) {
            return;
        }

        $thumbWidth = min(400, $width);
        $thumbHeight = max(1, (int) round($height * $thumbWidth / $width));

        $canvas = imagecreatetruecolor($thumbWidth, $thumbHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255)); // white bg for transparent PNGs
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $width, $height);

        $relative = 'posts/thumbs/'.pathinfo($path, PATHINFO_FILENAME).'.jpg';
        $disk->makeDirectory('posts/thumbs');
        imagejpeg($canvas, $disk->path($relative), 80);

        $this->post->update(['thumbnail_path' => $relative]);
    }
}
