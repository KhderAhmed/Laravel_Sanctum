<?php

return [
    // Folder that gets zipped by GET /api/v1/images/download
    'path' => env('IMAGES_PATH', public_path('images')),
];
