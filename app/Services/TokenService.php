<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class TokenService
{
    public const ACCESS_ABILITIES = ['posts:read', 'posts:write'];

    public const REFRESH_ABILITY = 'issue-access-token';

    /**
     * Issue a short-lived access token + a long-lived refresh token for one device.
     * Any previous pair of the same device is revoked (no token pile-up).
     */
    public function issuePair(User $user, string $device = 'api-token'): array
    {
        $user->tokens()->whereIn('name', [$device, $device.':refresh'])->delete();

        $minutes = config('api.access_token_minutes');
        $days = config('api.refresh_token_days');

        $access = $user->createToken($device, self::ACCESS_ABILITIES, now()->addMinutes($minutes));
        $refresh = $user->createToken($device.':refresh', [self::REFRESH_ABILITY], now()->addDays($days));

        return [
            'token' => $access->plainTextToken,
            'token_type' => 'Bearer',
            'expires_in' => $minutes * 60,
            'refresh_token' => $refresh->plainTextToken,
            'refresh_expires_in_days' => $days,
        ];
    }

    /**
     * "phone:refresh" and "phone" both belong to the device "phone".
     * Strip the ":refresh" suffix only (from the end), not from the first occurrence.
     */
    public static function deviceName(string $tokenName): string
    {
        return Str::endsWith($tokenName, ':refresh')
            ? Str::beforeLast($tokenName, ':refresh')
            : $tokenName;
    }
}
