<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Tokens', 'Active devices and token refresh.')]
class TokenController extends Controller
{
    public function __construct(private TokenService $tokens)
    {
    }

    /** GET /tokens: active sessions/devices of the current user. */
    #[Endpoint('List active tokens', 'Shows the access and refresh tokens of the user, one pair per device.')]
    public function index(Request $request): JsonResponse
    {
        $current = $request->user()->currentAccessToken();

        $tokens = $request->user()->tokens()->latest()->get()->map(fn (PersonalAccessToken $token) => [
            'id' => $token->id,
            'name' => $token->name,
            'type' => str_ends_with($token->name, ':refresh') ? 'refresh' : 'access',
            'abilities' => $token->abilities,
            'last_used_at' => $token->last_used_at?->toISOString(),
            'expires_at' => $token->expires_at?->toISOString(),
            'created_at' => $token->created_at?->toISOString(),
            'is_current' => $current instanceof PersonalAccessToken && $current->id === $token->id,
        ]);

        return response()->json(['data' => $tokens]);
    }

    /** DELETE /tokens/{id}: revoke one token (only your own, otherwise 404). */
    #[Endpoint('Revoke a token', 'Revokes one of your own tokens. Other users tokens return 404.')]
    public function destroy(Request $request, int $id): JsonResponse
    {
        $request->user()->tokens()->whereKey($id)->firstOrFail()->delete();

        return response()->json(['message' => 'Token revoked.']);
    }

    /**
     * POST /token/refresh: send the REFRESH token as Bearer.
     * Rotation: the old pair is revoked and a brand new pair is returned.
     */
    #[Endpoint('Refresh tokens', 'Send the REFRESH token as Bearer. The old pair is revoked and a new pair is returned (rotation).')]
    public function refresh(Request $request): JsonResponse
    {
        $current = $request->user()->currentAccessToken();
        $device = TokenService::deviceName($current->name);

        return response()->json([
            'message' => 'Token refreshed.',
            'data' => $this->tokens->issuePair($request->user(), $device),
        ]);
    }
}
