# Introduction

Token-based REST API built with Laravel 12 and Sanctum: authentication with refresh tokens, roles, posts with comments, likes, tags and images, real-time notifications (Reverb), email verification and password reset.

<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>

    Base URL: `/api/v1`. All requests and responses use JSON (send `Accept: application/json`).

    ## Authentication

    1. `POST /register` or `POST /login` returns an **access token** (valid for 60 minutes) and a **refresh token** (valid for 30 days).
    2. Send the access token on every protected request: `Authorization: Bearer <token>`.
    3. When the access token expires, call `POST /token/refresh` with the **refresh token** as Bearer. The old pair is revoked and a new pair is returned.
    4. `POST /logout` revokes the current device, `POST /logout-all` revokes every device.

    Access tokens carry the abilities `posts:read` and `posts:write`. The refresh token can only be used on `/token/refresh`.

    ## Roles

    | Role | Can do |
    |---|---|
    | `user` | Manage their own posts and comments |
    | `editor` | Also edit any post (cannot delete others' posts) |
    | `admin` | Everything, plus the `/admin` endpoints |

    ## Rate limits

    Login, register and password reset: 5 requests per minute (per email and IP). Other endpoints: 60 requests per minute. Exceeding a limit returns `429`.

    ## Errors

    | Status | Meaning |
    |---|---|
    | 401 | Missing, invalid or expired token |
    | 403 | Not allowed (policy, role or token ability) |
    | 404 | Resource not found |
    | 422 | Validation failed (`errors` lists the fields) |
    | 429 | Too many requests |

    ## Pagination

    List endpoints are paginated. Use `page` and `per_page` (maximum 50).

    ## Real-time notifications

    Notifications are also pushed over WebSockets (Laravel Reverb) on the private channel `App.Models.User.{id}`. Channel authorization: `POST /api/broadcasting/auth` with the Bearer token.

    <aside>Code examples are shown in the dark area to the right (or inline on mobile). Use the tabs at the top to switch language.</aside>

