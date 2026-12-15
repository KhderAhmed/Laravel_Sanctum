# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_AUTH_KEY}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Get a token from `POST /api/v1/login`, then send it as `Authorization: Bearer <token>`. Tokens expire after 60 minutes: use `POST /api/v1/token/refresh` with your refresh token.
