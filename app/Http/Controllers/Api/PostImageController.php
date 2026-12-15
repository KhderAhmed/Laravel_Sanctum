<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadPostImageRequest;
use App\Http\Resources\PostResource;
use App\Jobs\GenerateThumbnail;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Posts')]
class PostImageController extends Controller
{
    /** POST /posts/{post}/image (multipart/form-data, field "image") */
    #[Endpoint('Upload or replace the cover image', 'multipart/form-data, field image (jpg, png or webp, max 2 MB). The thumbnail is generated in the background.')]
    public function store(UploadPostImageRequest $request, Post $post): PostResource
    {
        Gate::authorize('update', $post);

        $this->deleteFiles($post);

        $path = $request->file('image')->store('posts', 'public');
        $post->update(['image_path' => $path, 'thumbnail_path' => null]);

        // The thumbnail is generated in the background by the queue worker
        GenerateThumbnail::dispatch($post);

        return PostResource::make($post->refresh()->loadForApi($request->user()->id));
    }

    /** DELETE /posts/{post}/image */
    #[Endpoint('Remove the cover image', 'Deletes the image and its thumbnail.')]
    public function destroy(Request $request, Post $post): JsonResponse
    {
        Gate::authorize('update', $post);

        $this->deleteFiles($post);
        $post->update(['image_path' => null, 'thumbnail_path' => null]);

        return response()->json(['message' => 'Image removed.']);
    }

    private function deleteFiles(Post $post): void
    {
        $files = array_filter([$post->image_path, $post->thumbnail_path]);

        if ($files) {
            Storage::disk('public')->delete($files);
        }
    }
}
