<?php

use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Extracting\Strategies;

use function Knuckles\Scribe\Config\configureStrategy;

// Only the most common configs are shown. See https://scribe.knuckles.wtf/laravel/reference/config for all.

return [
    // The HTML <title> for the generated documentation.
    'title' => config('app.name').' API Documentation',

    // A short description of your API. Will be included in the docs webpage, Postman collection and OpenAPI spec.
    'description' => 'Token-based REST API built with Laravel 12 and Sanctum: authentication with refresh tokens, roles, posts with comments, likes, tags and images, real-time notifications (Reverb), email verification and password reset.',

    // Text to place in the "Introduction" section, right after the `description`. Markdown and HTML are supported.
    'intro_text' => <<<'INTRO'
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
        INTRO,

    // The base URL displayed in the docs.
    'base_url' => config('app.url'),

    // Routes to include in the docs
    'routes' => [
        [
            'match' => [
                // Only the versioned API (this leaves out /api/broadcasting/auth, which is used by Echo, not by API clients).
                'prefixes' => ['api/v1/*'],

                'domains' => ['*'],
            ],

            'include' => [],

            'exclude' => [],
        ],
    ],

    // The type of documentation output to generate.
    'type' => 'laravel',

    'theme' => 'default',

    'static' => [
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        // Whether to automatically create a docs route for you to view your generated docs.
        'add_routes' => true,

        // URL path to use for the docs endpoint.
        'docs_url' => '/docs',

        'assets_directory' => null,

        // Middleware to attach to the docs endpoint.
        'middleware' => [],
    ],

    'external' => [
        'html_attributes' => [],
    ],

    'try_it_out' => [
        // Add a Try It Out button to your endpoints so consumers can test endpoints right from their browser.
        'enabled' => true,

        'base_url' => null,

        // Token authentication, no CSRF cookie needed.
        'use_csrf' => false,

        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    // Authentication configuration for Sanctum Bearer Token
    'auth' => [
        'enabled' => true,

        // Endpoints are authenticated by default. Public ones are marked with #[Unauthenticated].
        'default' => true,

        'in' => AuthIn::BEARER->value,

        'name' => 'Authorization',

        // Token used by Scribe to make the example response calls (GET endpoints only).
        // Create a long-lived read-only token and put it in .env as SCRIBE_AUTH_KEY.
        'use_value' => env('SCRIBE_AUTH_KEY'),

        // For Bearer auth Scribe already prepends "Bearer ", so the placeholder is just the token.
        'placeholder' => '{YOUR_AUTH_KEY}',

        'extra_info' => 'Get a token from `POST /api/v1/login`, then send it as `Authorization: Bearer <token>`. Tokens expire after 60 minutes: use `POST /api/v1/token/refresh` with your refresh token.',
    ],

    // Example requests for each endpoint will be shown in each of these languages.
    'example_languages' => [
        'bash',
        'javascript',
    ],

    // Generate a Postman collection (v2.1.0) in addition to HTML docs.
    'postman' => [
        'enabled' => true,

        'overrides' => [],
    ],

    // Generate an OpenAPI spec in addition to docs webpage.
    'openapi' => [
        'enabled' => true,

        'version' => '3.0.3',

        'overrides' => [],

        'generators' => [],
    ],

    'groups' => [
        // Endpoints which don't have a group will be placed in this default group.
        'default' => 'Endpoints',

        // Order of the groups in the sidebar.
        'order' => [
            'Authentication',
            'Tokens',
            'Posts',
            'Comments',
            'Likes',
            'Tags',
            'Notifications',
            'Downloads',
            'Admin',
        ],
    ],

    // Custom logo path.
    'logo' => false,

    // Customize the "Last updated" value displayed in the docs.
    'last_updated' => 'Last updated: {date:F j, Y}',

    'examples' => [
        'faker_seed' => 1234,
        'models_source' => ['factoryCreate', 'factoryMake', 'databaseFirst'],
    ],

    // The strategies Scribe will use to extract information about your routes at each stage.
    'strategies' => [
        'metadata' => [
            ...Defaults::METADATA_STRATEGIES,
        ],
        'headers' => [
            ...Defaults::HEADERS_STRATEGIES,
            Strategies\StaticData::withSettings(data: [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]),
        ],
        'urlParameters' => [
            ...Defaults::URL_PARAMETERS_STRATEGIES,
        ],
        'queryParameters' => [
            ...Defaults::QUERY_PARAMETERS_STRATEGIES,
        ],
        'bodyParameters' => [
            ...Defaults::BODY_PARAMETERS_STRATEGIES,
        ],
        'responses' => configureStrategy(
            Defaults::RESPONSES_STRATEGIES,
            Strategies\Responses\ResponseCalls::withSettings(
                only: ['GET *'],
                // These two would return a file / need a signed URL, so no live call for them.
                except: ['GET api/v1/images/download', 'GET api/v1/email/verify/*'],
                config: [
                    'app.debug' => false,
                ]
            )
        ),
        'responseFields' => [
            ...Defaults::RESPONSE_FIELDS_STRATEGIES,
        ],
    ],

    // Response calls run inside a transaction that is rolled back, so your data is not changed.
    'database_connections_to_transact' => [config('database.default')],

    'fractal' => [
        'serializer' => null,
    ],
];
