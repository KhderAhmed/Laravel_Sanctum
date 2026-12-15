<?php

return [
    // Access token lifetime (short) + refresh token lifetime (long)
    'access_token_minutes' => (int) env('ACCESS_TOKEN_MINUTES', 60),
    'refresh_token_days' => (int) env('REFRESH_TOKEN_DAYS', 30),

    // When true, unverified users cannot create/update/delete content
    'require_verified_email' => (bool) env('REQUIRE_VERIFIED_EMAIL', false),

    // Used in the password-reset email link
    'frontend_url' => rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/'),
];
