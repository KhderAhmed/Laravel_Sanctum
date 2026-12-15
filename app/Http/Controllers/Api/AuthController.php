<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\TokenService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Unauthenticated;

#[Group('Authentication', 'Register, log in and manage the current session.')]
class AuthController extends Controller
{
    public function __construct(private TokenService $tokens)
    {
    }

    #[Endpoint('Register', 'Creates an account, sends a verification email and returns an access and refresh token pair. The role is always user.')]
    #[Unauthenticated]
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        event(new Registered($user)); // sends the verification email

        return $this->tokenResponse($user, $request->input('device_name'), 'User registered successfully', 201);
    }

    #[Endpoint('Log in', 'Returns a short-lived access token and a long-lived refresh token. Send an optional device_name to keep one token pair per device.')]
    #[Unauthenticated]
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        // Same message for "unknown email" and "wrong password" (no user enumeration)
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        return $this->tokenResponse($user, $request->input('device_name'), 'Logged in successfully');
    }

    #[Endpoint('Current user', 'Returns the authenticated user, including role and email verification status.')]
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /** Revokes the access + refresh token pair of the current device. */
    #[Endpoint('Log out', 'Revokes the access and refresh tokens of the current device.')]
    public function logout(Request $request): JsonResponse
    {
        $current = $request->user()->currentAccessToken();

        if ($current instanceof PersonalAccessToken) {
            $device = TokenService::deviceName($current->name);
            $request->user()->tokens()->whereIn('name', [$device, $device.':refresh'])->delete();
        }

        return response()->json(['message' => 'Logged out successfully.']);
    }

    /** Revokes every token of the user (all devices). */
    #[Endpoint('Log out everywhere', 'Revokes every token of the user (all devices).')]
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logged out from all devices.']);
    }

    private function tokenResponse(User $user, ?string $deviceName, string $message, int $status = 200): JsonResponse
    {
        $data = $this->tokens->issuePair($user, $deviceName ?: 'api-token')
            + ['user' => (new UserResource($user))->resolve()];

        return response()->json(['message' => $message, 'data' => $data], $status);
    }
}
