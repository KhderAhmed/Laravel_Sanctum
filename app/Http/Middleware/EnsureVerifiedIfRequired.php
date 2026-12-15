<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Blocks unverified users only when REQUIRE_VERIFIED_EMAIL=true. */
class EnsureVerifiedIfRequired
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (config('api.require_verified_email')
            && $user instanceof MustVerifyEmail
            && ! $user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Your email address is not verified.'], 403);
        }

        return $next($request);
    }
}
