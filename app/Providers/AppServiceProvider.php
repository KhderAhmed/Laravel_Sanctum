<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // General API limit: per user when authenticated, per IP otherwise
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)
            ->by($request->user()?->id ?: $request->ip()));

        // Login / register / password reset: 5 attempts per minute per email + IP
        RateLimiter::for('auth', fn (Request $request) => Limit::perMinute(5)
            ->by(Str::lower((string) $request->input('email')).'|'.$request->ip()));

        // Admin area
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());

        // Password-reset email points to the frontend app, not to an API route
        ResetPassword::createUrlUsing(fn ($user, string $token) => config('api.frontend_url')
            .'/reset-password?token='.$token.'&email='.urlencode($user->getEmailForPasswordReset()));

        // API docs (optional): composer require dedoc/scramble, then open /docs/api
        if (class_exists(\Dedoc\Scramble\Scramble::class)) {
            $addBearer = fn ($openApi) => $openApi->secure(\Dedoc\Scramble\Support\Generator\SecurityScheme::http('bearer'));

            if (method_exists(\Dedoc\Scramble\Scramble::class, 'configure')) {
                \Dedoc\Scramble\Scramble::configure()->withDocumentTransformers($addBearer);
            } else {
                \Dedoc\Scramble\Scramble::afterOpenApiGenerated($addBearer);
            }
        }
    }
}
