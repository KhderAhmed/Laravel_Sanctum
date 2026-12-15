<?php

use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\EmailVerificationController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\MailController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PostImageController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\TokenController;
use App\Http\Controllers\Api\ZipController;
use Illuminate\Support\Facades\Route;

// Final URLs look like: /api/v1/...
Route::prefix('v1')->group(function () {

    // Public: strict rate limit (brute-force protection)
    Route::middleware('throttle:auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('forgot-password', [PasswordResetController::class, 'forgot']);
        Route::post('reset-password', [PasswordResetController::class, 'reset']);
    });

    // Signed link from the verification email (no token needed)
    Route::get('email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Protected: Sanctum token + general rate limit
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        $read = 'abilities:posts:read';
        $write = ['abilities:posts:write', 'verified.if_required'];

        // --- Account & tokens ---
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('logout-all', [AuthController::class, 'logoutAll']);
        Route::post('email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1');

        Route::get('tokens', [TokenController::class, 'index']);
        Route::delete('tokens/{id}', [TokenController::class, 'destroy']);
        // Only a REFRESH token (ability issue-access-token) can call this
        Route::post('token/refresh', [TokenController::class, 'refresh'])->middleware('ability:issue-access-token');

        // --- Admin only ---
        Route::middleware('can:manage-users')->prefix('admin')->group(function () {
            Route::get('users', [AdminUserController::class, 'index']);
            Route::patch('users/{user}/role', [AdminUserController::class, 'updateRole']);
        });

        // --- Posts / comments / tags: read ---
        Route::apiResource('posts', PostController::class)->only(['index', 'show'])->middleware($read);
        Route::apiResource('posts.comments', CommentController::class)->shallow()->only(['index'])->middleware($read);
        Route::get('tags', [TagController::class, 'index'])->middleware($read);

        // --- Posts / comments / likes / images: write ---
        Route::apiResource('posts', PostController::class)->except(['index', 'show'])->middleware($write);
        Route::apiResource('posts.comments', CommentController::class)->shallow()->only(['store', 'destroy'])->middleware($write);
        Route::post('posts/{post}/like', [LikeController::class, 'store'])->middleware($write);
        Route::delete('posts/{post}/like', [LikeController::class, 'destroy'])->middleware($write);
        Route::post('posts/{post}/image', [PostImageController::class, 'store'])->middleware($write);
        Route::delete('posts/{post}/image', [PostImageController::class, 'destroy'])->middleware($write);

        // --- Notifications (database + real-time) ---
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        // Emails: max 3 per hour per user (anti-spam)
        Route::post('notifications/birthday-wish', [MailController::class, 'birthdayWish'])->middleware('throttle:3,60');

        // --- Zip download: heavy operation, tighter limit ---
        Route::get('images/download', [ZipController::class, 'download'])->middleware('throttle:10,1');
    });
});
