<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

#[Group('Downloads', 'File downloads.')]
class ZipController extends Controller
{
    /** GET /images/download: zips every file in the images folder and streams it. */
    #[Endpoint('Download all images as a zip', 'Returns images.zip, or 404 if the images folder is empty.')]
    public function download(): BinaryFileResponse|JsonResponse
    {
        $directory = config('images.path');

        if (! File::isDirectory($directory) || empty($files = File::files($directory))) {
            return response()->json(['message' => 'No images to download.'], 404);
        }

        // Unique temp file outside /public: no collisions between users, never publicly exposed
        File::ensureDirectoryExists(storage_path('app/tmp'));
        $zipPath = storage_path('app/tmp/'.Str::uuid().'.zip');

        $zip = new ZipArchive;

        // open() returns true OR an int error code, so strict comparison is required
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return response()->json(['message' => 'Could not create the zip file.'], 500);
        }

        foreach ($files as $file) {
            $zip->addFile($file->getPathname(), $file->getFilename());
        }

        $zip->close();

        return response()->download($zipPath, 'images.zip')->deleteFileAfterSend(true);
    }
}
