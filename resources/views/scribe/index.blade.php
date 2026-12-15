<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Laravel API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('/vendor/scribe/css/theme-default.style.css') }}" media="screen">
    <link rel="stylesheet" href="{{ asset('/vendor/scribe/css/theme-default.print.css') }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
        body .content .bash-example code {
            display: none;
        }

        body .content .javascript-example code {
            display: none;
        }
    </style>

    <script>
        var tryItOutBaseUrl = "http://localhost";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset('/vendor/scribe/js/tryitout-5.11.0.js') }}"></script>

    <script src="{{ asset('/vendor/scribe/js/theme-default-5.11.0.js') }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

    <a href="#" id="nav-button">
        <span>
            MENU
            <img src="{{ asset('/vendor/scribe/images/navbar.png') }}" alt="navbar-image" />
        </span>
    </a>
    <div class="tocify-wrapper">

        <div class="lang-selector">
            <button type="button" class="lang-button" data-language-name="bash">bash</button>
            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
        </div>

        <div class="search">
            <input type="text" class="search" id="input-search" placeholder="Search">
        </div>

        <div id="toc">
            <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
            </ul>
            <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
            </ul>
            <ul id="tocify-header-authentication" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentication">
                    <a href="#authentication">Authentication</a>
                </li>
                <ul id="tocify-subheader-authentication" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-register">
                        <a href="#authentication-POSTapi-v1-register">Register</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-login">
                        <a href="#authentication-POSTapi-v1-login">Log in</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-forgot-password">
                        <a href="#authentication-POSTapi-v1-forgot-password">Request a password reset link</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-reset-password">
                        <a href="#authentication-POSTapi-v1-reset-password">Reset the password</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-GETapi-v1-email-verify--id---hash-">
                        <a href="#authentication-GETapi-v1-email-verify--id---hash-">Verify email</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-GETapi-v1-me">
                        <a href="#authentication-GETapi-v1-me">Current user</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-logout">
                        <a href="#authentication-POSTapi-v1-logout">Log out</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-logout-all">
                        <a href="#authentication-POSTapi-v1-logout-all">Log out everywhere</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-v1-email-resend">
                        <a href="#authentication-POSTapi-v1-email-resend">Resend verification email</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-tokens" class="tocify-header">
                <li class="tocify-item level-1" data-unique="tokens">
                    <a href="#tokens">Tokens</a>
                </li>
                <ul id="tocify-subheader-tokens" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="tokens-GETapi-v1-tokens">
                        <a href="#tokens-GETapi-v1-tokens">List active tokens</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="tokens-DELETEapi-v1-tokens--id-">
                        <a href="#tokens-DELETEapi-v1-tokens--id-">Revoke a token</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="tokens-POSTapi-v1-token-refresh">
                        <a href="#tokens-POSTapi-v1-token-refresh">Refresh tokens</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-posts" class="tocify-header">
                <li class="tocify-item level-1" data-unique="posts">
                    <a href="#posts">Posts</a>
                </li>
                <ul id="tocify-subheader-posts" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="posts-GETapi-v1-posts">
                        <a href="#posts-GETapi-v1-posts">List posts</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="posts-GETapi-v1-posts--id-">
                        <a href="#posts-GETapi-v1-posts--id-">Show a post</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="posts-POSTapi-v1-posts">
                        <a href="#posts-POSTapi-v1-posts">Create a post</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="posts-PUTapi-v1-posts--id-">
                        <a href="#posts-PUTapi-v1-posts--id-">Update a post</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="posts-DELETEapi-v1-posts--id-">
                        <a href="#posts-DELETEapi-v1-posts--id-">Delete a post</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="posts-POSTapi-v1-posts--post_id--image">
                        <a href="#posts-POSTapi-v1-posts--post_id--image">Upload or replace the cover image</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="posts-DELETEapi-v1-posts--post_id--image">
                        <a href="#posts-DELETEapi-v1-posts--post_id--image">Remove the cover image</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-comments" class="tocify-header">
                <li class="tocify-item level-1" data-unique="comments">
                    <a href="#comments">Comments</a>
                </li>
                <ul id="tocify-subheader-comments" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="comments-GETapi-v1-posts--post_id--comments">
                        <a href="#comments-GETapi-v1-posts--post_id--comments">List comments of a post</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="comments-POSTapi-v1-posts--post_id--comments">
                        <a href="#comments-POSTapi-v1-posts--post_id--comments">Add a comment</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="comments-DELETEapi-v1-comments--id-">
                        <a href="#comments-DELETEapi-v1-comments--id-">Delete a comment</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-likes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="likes">
                    <a href="#likes">Likes</a>
                </li>
                <ul id="tocify-subheader-likes" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="likes-POSTapi-v1-posts--post_id--like">
                        <a href="#likes-POSTapi-v1-posts--post_id--like">Like a post</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="likes-DELETEapi-v1-posts--post_id--like">
                        <a href="#likes-DELETEapi-v1-posts--post_id--like">Remove the like</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-tags" class="tocify-header">
                <li class="tocify-item level-1" data-unique="tags">
                    <a href="#tags">Tags</a>
                </li>
                <ul id="tocify-subheader-tags" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="tags-GETapi-v1-tags">
                        <a href="#tags-GETapi-v1-tags">List tags</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-notifications" class="tocify-header">
                <li class="tocify-item level-1" data-unique="notifications">
                    <a href="#notifications">Notifications</a>
                </li>
                <ul id="tocify-subheader-notifications" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="notifications-GETapi-v1-notifications">
                        <a href="#notifications-GETapi-v1-notifications">List notifications</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="notifications-POSTapi-v1-notifications-read-all">
                        <a href="#notifications-POSTapi-v1-notifications-read-all">Mark all notifications as read</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="notifications-POSTapi-v1-notifications--id--read">
                        <a href="#notifications-POSTapi-v1-notifications--id--read">Mark a notification as read</a>
                    </li>
                    <li class="tocify-item level-2"
                        data-unique="notifications-POSTapi-v1-notifications-birthday-wish">
                        <a href="#notifications-POSTapi-v1-notifications-birthday-wish">Send a birthday email</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-downloads" class="tocify-header">
                <li class="tocify-item level-1" data-unique="downloads">
                    <a href="#downloads">Downloads</a>
                </li>
                <ul id="tocify-subheader-downloads" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="downloads-GETapi-v1-images-download">
                        <a href="#downloads-GETapi-v1-images-download">Download all images as a zip</a>
                    </li>
                </ul>
            </ul>
            <ul id="tocify-header-admin" class="tocify-header">
                <li class="tocify-item level-1" data-unique="admin">
                    <a href="#admin">Admin</a>
                </li>
                <ul id="tocify-subheader-admin" class="tocify-subheader">
                    <li class="tocify-item level-2" data-unique="admin-GETapi-v1-admin-users">
                        <a href="#admin-GETapi-v1-admin-users">List users</a>
                    </li>
                    <li class="tocify-item level-2" data-unique="admin-PATCHapi-v1-admin-users--user_id--role">
                        <a href="#admin-PATCHapi-v1-admin-users--user_id--role">Change a user role</a>
                    </li>
                </ul>
            </ul>
        </div>

        <ul class="toc-footer" id="toc-footer">
            <li style="padding-bottom: 5px;"><a href="{{ route('scribe.postman') }}">View Postman collection</a></li>
            <li style="padding-bottom: 5px;"><a href="{{ route('scribe.openapi') }}">View OpenAPI spec</a></li>
            <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
        </ul>

        <ul class="toc-footer" id="last-updated">
            <li>Last updated: November 28, 2026</li>
        </ul>
    </div>

    <div class="page-wrapper">
        <div class="dark-box"></div>
        <div class="content">
            <h1 id="introduction">Introduction</h1>
            <p>Token-based REST API built with Laravel 12 and Sanctum: authentication with refresh tokens, roles, posts
                with comments, likes, tags and images, real-time notifications (Reverb), email verification and password
                reset.</p>
            <aside>
                <strong>Base URL</strong>: <code>http://localhost</code>
            </aside>
            <pre><code>Base URL: `/api/v1`. All requests and responses use JSON (send `Accept: application/json`).

## Authentication

1. `POST /register` or `POST /login` returns an **access token** (valid for 60 minutes) and a **refresh token** (valid for 30 days).
2. Send the access token on every protected request: `Authorization: Bearer &lt;token&gt;`.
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

&lt;aside&gt;Code examples are shown in the dark area to the right (or inline on mobile). Use the tabs at the top to switch language.&lt;/aside&gt;</code></pre>

            <h1 id="authenticating-requests">Authenticating requests</h1>
            <p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value
                <strong><code>"Bearer {YOUR_AUTH_KEY}"</code></strong>.</p>
            <p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the
                documentation below.</p>
            <p>Get a token from <code>POST /api/v1/login</code>, then send it as <code>Authorization: Bearer
                    &lt;token&gt;</code>. Tokens expire after 60 minutes: use <code>POST /api/v1/token/refresh</code>
                with your refresh token.</p>

            <h1 id="authentication">Authentication</h1>

            <p>Register, log in and manage the current session.</p>

            <h2 id="authentication-POSTapi-v1-register">Register</h2>

            <p>
            </p>

            <p>Creates an account, sends a verification email and returns an access and refresh token pair. The role is
                always user.</p>

            <span id="example-requests-POSTapi-v1-register">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/register" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"vmqeopfuudtdsufvyvddq\",
    \"email\": \"kunde.eloisa@example.com\",
    \"password\": \"consequatur\",
    \"device_name\": \"mqeopfuudtdsufvyvddqa\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/register"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "vmqeopfuudtdsufvyvddq",
    "email": "kunde.eloisa@example.com",
    "password": "consequatur",
    "device_name": "mqeopfuudtdsufvyvddqa"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-register">
            </span>
            <span id="execution-results-POSTapi-v1-register" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-register"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-register"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-register" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-register">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-register" data-method="POST" data-path="api/v1/register" data-authed="0"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-register', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-register" onclick="tryItOut('POSTapi-v1-register');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-register" onclick="cancelTryOut('POSTapi-v1-register');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-register" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/register</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-register" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="POSTapi-v1-register"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="name" data-endpoint="POSTapi-v1-register"
                        value="vmqeopfuudtdsufvyvddq" data-component="body">
                    <br>
                    <p>Must not be greater than 255 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="email" data-endpoint="POSTapi-v1-register"
                        value="kunde.eloisa@example.com" data-component="body">
                    <br>
                    <p>Must be a valid email address. Must not be greater than 255 characters. Example:
                        <code>kunde.eloisa@example.com</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="password" data-endpoint="POSTapi-v1-register"
                        value="consequatur" data-component="body">
                    <br>
                    <p>Example: <code>consequatur</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>device_name</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="device_name"
                        data-endpoint="POSTapi-v1-register" value="mqeopfuudtdsufvyvddqa" data-component="body">
                    <br>
                    <p>Must not be greater than 100 characters. Example: <code>mqeopfuudtdsufvyvddqa</code></p>
                </div>
            </form>

            <h2 id="authentication-POSTapi-v1-login">Log in</h2>

            <p>
            </p>

            <p>Returns a short-lived access token and a long-lived refresh token. Send an optional device_name to keep
                one token pair per device.</p>

            <span id="example-requests-POSTapi-v1-login">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"qkunze@example.com\",
    \"password\": \"O[2UZ5ij-e\\/dl4m{o,\",
    \"device_name\": \"dqamniihfqcoynlazghdt\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "qkunze@example.com",
    "password": "O[2UZ5ij-e\/dl4m{o,",
    "device_name": "dqamniihfqcoynlazghdt"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-login">
            </span>
            <span id="execution-results-POSTapi-v1-login" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-login"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-login" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-login" data-method="POST" data-path="api/v1/login" data-authed="0"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-login', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-login" onclick="tryItOut('POSTapi-v1-login');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-login" onclick="cancelTryOut('POSTapi-v1-login');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-login" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/login</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type" data-endpoint="POSTapi-v1-login"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="POSTapi-v1-login"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="email" data-endpoint="POSTapi-v1-login"
                        value="qkunze@example.com" data-component="body">
                    <br>
                    <p>Must be a valid email address. Example: <code>qkunze@example.com</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="password" data-endpoint="POSTapi-v1-login"
                        value="O[2UZ5ij-e/dl4m{o," data-component="body">
                    <br>
                    <p>Example: <code>O[2UZ5ij-e/dl4m{o,</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>device_name</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="device_name" data-endpoint="POSTapi-v1-login"
                        value="dqamniihfqcoynlazghdt" data-component="body">
                    <br>
                    <p>Must not be greater than 100 characters. Example: <code>dqamniihfqcoynlazghdt</code></p>
                </div>
            </form>

            <h2 id="authentication-POSTapi-v1-forgot-password">Request a password reset link</h2>

            <p>
            </p>

            <p>Always answers 200, whether or not the email exists.</p>

            <span id="example-requests-POSTapi-v1-forgot-password">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/forgot-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"qkunze@example.com\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/forgot-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "qkunze@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-forgot-password">
            </span>
            <span id="execution-results-POSTapi-v1-forgot-password" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-forgot-password"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-forgot-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-forgot-password" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-forgot-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-forgot-password" data-method="POST" data-path="api/v1/forgot-password"
                data-authed="0" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-forgot-password', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-forgot-password"
                        onclick="tryItOut('POSTapi-v1-forgot-password');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-forgot-password"
                        onclick="cancelTryOut('POSTapi-v1-forgot-password');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-forgot-password" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/forgot-password</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-forgot-password" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-forgot-password" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="email"
                        data-endpoint="POSTapi-v1-forgot-password" value="qkunze@example.com" data-component="body">
                    <br>
                    <p>Must be a valid email address. Example: <code>qkunze@example.com</code></p>
                </div>
            </form>

            <h2 id="authentication-POSTapi-v1-reset-password">Reset the password</h2>

            <p>
            </p>

            <p>Sets a new password using the emailed token and revokes all tokens of the user.</p>

            <span id="example-requests-POSTapi-v1-reset-password">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"token\": \"consequatur\",
    \"email\": \"carolyne.luettgen@example.org\",
    \"password\": \"consequatur\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "token": "consequatur",
    "email": "carolyne.luettgen@example.org",
    "password": "consequatur"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-reset-password">
            </span>
            <span id="execution-results-POSTapi-v1-reset-password" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-reset-password"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-reset-password" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-reset-password" data-method="POST" data-path="api/v1/reset-password"
                data-authed="0" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-reset-password', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-reset-password" onclick="tryItOut('POSTapi-v1-reset-password');">Try
                        it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-reset-password"
                        onclick="cancelTryOut('POSTapi-v1-reset-password');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-reset-password" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/reset-password</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-reset-password" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-reset-password" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="token"
                        data-endpoint="POSTapi-v1-reset-password" value="consequatur" data-component="body">
                    <br>
                    <p>Example: <code>consequatur</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="email"
                        data-endpoint="POSTapi-v1-reset-password" value="carolyne.luettgen@example.org"
                        data-component="body">
                    <br>
                    <p>Must be a valid email address. Example: <code>carolyne.luettgen@example.org</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="password"
                        data-endpoint="POSTapi-v1-reset-password" value="consequatur" data-component="body">
                    <br>
                    <p>Example: <code>consequatur</code></p>
                </div>
            </form>

            <h2 id="authentication-GETapi-v1-email-verify--id---hash-">Verify email</h2>

            <p>
            </p>

            <p>Opened from the link in the verification email (signed URL, no token needed).</p>

            <span id="example-requests-GETapi-v1-email-verify--id---hash-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/email/verify/consequatur/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/email/verify/consequatur/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-email-verify--id---hash-">
            </span>
            <span id="execution-results-GETapi-v1-email-verify--id---hash-" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-GETapi-v1-email-verify--id---hash-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-email-verify--id---hash-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-email-verify--id---hash-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-email-verify--id---hash-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-email-verify--id---hash-" data-method="GET"
                data-path="api/v1/email/verify/{id}/{hash}" data-authed="0" data-hasfiles="0" data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-email-verify--id---hash-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-email-verify--id---hash-"
                        onclick="tryItOut('GETapi-v1-email-verify--id---hash-');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-email-verify--id---hash-"
                        onclick="cancelTryOut('GETapi-v1-email-verify--id---hash-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-email-verify--id---hash-" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/email/verify/{id}/{hash}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-email-verify--id---hash-" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="GETapi-v1-email-verify--id---hash-" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="id"
                        data-endpoint="GETapi-v1-email-verify--id---hash-" value="consequatur" data-component="url">
                    <br>
                    <p>The ID of the verify. Example: <code>consequatur</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>hash</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="hash"
                        data-endpoint="GETapi-v1-email-verify--id---hash-" value="consequatur" data-component="url">
                    <br>
                    <p>Example: <code>consequatur</code></p>
                </div>
            </form>

            <h2 id="authentication-GETapi-v1-me">Current user</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Returns the authenticated user, including role and email verification status.</p>

            <span id="example-requests-GETapi-v1-me">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/me" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/me"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-me">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 3,
        &quot;name&quot;: &quot;Khder&quot;,
        &quot;email&quot;: &quot;test@example.com&quot;,
        &quot;role&quot;: &quot;user&quot;,
        &quot;email_verified&quot;: true,
        &quot;created_at&quot;: &quot;2026-11-28T18:35:05.000000Z&quot;
    }
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-me" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-me"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-me" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-me" data-method="GET" data-path="api/v1/me" data-authed="1" data-hasfiles="0"
                data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-me', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-me" onclick="tryItOut('GETapi-v1-me');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-me" onclick="cancelTryOut('GETapi-v1-me');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-me" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/me</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-me" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type" data-endpoint="GETapi-v1-me"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="GETapi-v1-me"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="authentication-POSTapi-v1-logout">Log out</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Revokes the access and refresh tokens of the current device.</p>

            <span id="example-requests-POSTapi-v1-logout">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/logout" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/logout"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-logout">
            </span>
            <span id="execution-results-POSTapi-v1-logout" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-logout"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-logout" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-logout" data-method="POST" data-path="api/v1/logout" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-logout', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-logout" onclick="tryItOut('POSTapi-v1-logout');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-logout" onclick="cancelTryOut('POSTapi-v1-logout');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-logout" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/logout</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-logout" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-logout" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="POSTapi-v1-logout"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="authentication-POSTapi-v1-logout-all">Log out everywhere</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Revokes every token of the user (all devices).</p>

            <span id="example-requests-POSTapi-v1-logout-all">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/logout-all" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/logout-all"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-logout-all">
            </span>
            <span id="execution-results-POSTapi-v1-logout-all" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-logout-all"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-logout-all"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-logout-all" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-logout-all">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-logout-all" data-method="POST" data-path="api/v1/logout-all" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-logout-all', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-logout-all" onclick="tryItOut('POSTapi-v1-logout-all');">Try it out
                        ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-logout-all" onclick="cancelTryOut('POSTapi-v1-logout-all');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-logout-all" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/logout-all</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-logout-all" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-logout-all" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="POSTapi-v1-logout-all"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="authentication-POSTapi-v1-email-resend">Resend verification email</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Sends a new verification email to the authenticated user.</p>

            <span id="example-requests-POSTapi-v1-email-resend">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/email/resend" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/email/resend"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-email-resend">
            </span>
            <span id="execution-results-POSTapi-v1-email-resend" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-email-resend"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-email-resend"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-email-resend" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-email-resend">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-email-resend" data-method="POST" data-path="api/v1/email/resend"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-email-resend', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-email-resend" onclick="tryItOut('POSTapi-v1-email-resend');">Try it
                        out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-email-resend"
                        onclick="cancelTryOut('POSTapi-v1-email-resend');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-email-resend" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/email/resend</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-email-resend" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-email-resend" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-email-resend" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h1 id="tokens">Tokens</h1>

            <p>Active devices and token refresh.</p>

            <h2 id="tokens-GETapi-v1-tokens">List active tokens</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Shows the access and refresh tokens of the user, one pair per device.</p>

            <span id="example-requests-GETapi-v1-tokens">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/tokens" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/tokens"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-tokens">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;scribe&quot;,
            &quot;type&quot;: &quot;access&quot;,
            &quot;abilities&quot;: [
                &quot;posts:read&quot;
            ],
            &quot;last_used_at&quot;: null,
            &quot;expires_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-28T18:35:20.000000Z&quot;,
            &quot;is_current&quot;: true
        }
    ]
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-tokens" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-tokens"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-tokens"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-tokens" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-tokens">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-tokens" data-method="GET" data-path="api/v1/tokens" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-tokens', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-tokens" onclick="tryItOut('GETapi-v1-tokens');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-tokens" onclick="cancelTryOut('GETapi-v1-tokens');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-tokens" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/tokens</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-tokens" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type" data-endpoint="GETapi-v1-tokens"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="GETapi-v1-tokens"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="tokens-DELETEapi-v1-tokens--id-">Revoke a token</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Revokes one of your own tokens. Other users tokens return 404.</p>

            <span id="example-requests-DELETEapi-v1-tokens--id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/v1/tokens/consequatur" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/tokens/consequatur"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-DELETEapi-v1-tokens--id-">
            </span>
            <span id="execution-results-DELETEapi-v1-tokens--id-" hidden>
                <blockquote>Received response<span id="execution-response-status-DELETEapi-v1-tokens--id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-DELETEapi-v1-tokens--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-DELETEapi-v1-tokens--id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-DELETEapi-v1-tokens--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-DELETEapi-v1-tokens--id-" data-method="DELETE" data-path="api/v1/tokens/{id}"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-tokens--id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-DELETEapi-v1-tokens--id-" onclick="tryItOut('DELETEapi-v1-tokens--id-');">Try
                        it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-DELETEapi-v1-tokens--id-"
                        onclick="cancelTryOut('DELETEapi-v1-tokens--id-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-DELETEapi-v1-tokens--id-" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-red">DELETE</small>
                    <b><code>api/v1/tokens/{id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="DELETEapi-v1-tokens--id-" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="DELETEapi-v1-tokens--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="DELETEapi-v1-tokens--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="id"
                        data-endpoint="DELETEapi-v1-tokens--id-" value="consequatur" data-component="url">
                    <br>
                    <p>The ID of the token. Example: <code>consequatur</code></p>
                </div>
            </form>

            <h2 id="tokens-POSTapi-v1-token-refresh">Refresh tokens</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Send the REFRESH token as Bearer. The old pair is revoked and a new pair is returned (rotation).</p>

            <span id="example-requests-POSTapi-v1-token-refresh">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/token/refresh" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/token/refresh"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-token-refresh">
            </span>
            <span id="execution-results-POSTapi-v1-token-refresh" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-token-refresh"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-token-refresh"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-token-refresh" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-token-refresh">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-token-refresh" data-method="POST" data-path="api/v1/token/refresh"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-token-refresh', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-token-refresh" onclick="tryItOut('POSTapi-v1-token-refresh');">Try
                        it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-token-refresh"
                        onclick="cancelTryOut('POSTapi-v1-token-refresh');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-token-refresh" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/token/refresh</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-token-refresh" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-token-refresh" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-token-refresh" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h1 id="posts">Posts</h1>

            <p>Create, read, update and delete posts. Supports search, tag filter and pagination.</p>

            <h2 id="posts-GETapi-v1-posts">List posts</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Paginated and cached per user. Filter with search and tag, page size with per_page (maximum 50).</p>

            <span id="example-requests-GETapi-v1-posts">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/posts" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"search\": \"vmqeopfuudtdsufvyvddq\",
    \"tag\": \"amniihfqcoynlazghdtqt\",
    \"per_page\": 56
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "search": "vmqeopfuudtdsufvyvddq",
    "tag": "amniihfqcoynlazghdtqt",
    "per_page": 56
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-posts">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 17,
            &quot;title&quot;: &quot;Nemo officia ex eius voluptas.&quot;,
            &quot;body&quot;: &quot;Provident perspiciatis itaque est repellendus qui laboriosam cupiditate. Similique quia rerum error dolorum est ea velit nesciunt. In sed enim iste aperiam fugiat. Dicta modi aperiam doloribus reprehenderit nam explicabo voluptates.\n\nDeserunt animi voluptatum unde quidem ea ut soluta. Consequatur optio nemo inventore occaecati veniam voluptatem distinctio. Quo sunt optio porro rerum delectus quo.&quot;,
            &quot;image_url&quot;: null,
            &quot;thumbnail_url&quot;: null,
            &quot;tags&quot;: [],
            &quot;likes_count&quot;: 0,
            &quot;comments_count&quot;: 0,
            &quot;liked_by_me&quot;: false,
            &quot;author&quot;: {
                &quot;id&quot;: 32,
                &quot;name&quot;: &quot;Darius Sauer&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;
        },
        {
            &quot;id&quot;: 16,
            &quot;title&quot;: &quot;Debitis laboriosam consectetur vero.&quot;,
            &quot;body&quot;: &quot;Aut corrupti quibusdam omnis consequatur est est voluptatibus. Incidunt perferendis fugit aut voluptatibus vero. Esse neque sunt quis. Est repellendus aut facilis voluptas doloribus ipsa.\n\nAssumenda deserunt nam sed nesciunt. Non a rerum incidunt voluptas veritatis occaecati cumque est.&quot;,
            &quot;image_url&quot;: null,
            &quot;thumbnail_url&quot;: null,
            &quot;tags&quot;: [],
            &quot;likes_count&quot;: 0,
            &quot;comments_count&quot;: 0,
            &quot;liked_by_me&quot;: false,
            &quot;author&quot;: {
                &quot;id&quot;: 31,
                &quot;name&quot;: &quot;Mr. Ottis Roob DVM&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;
        },
        {
            &quot;id&quot;: 15,
            &quot;title&quot;: &quot;Qui assumenda recusandae praesentium.&quot;,
            &quot;body&quot;: &quot;Est ratione dolor molestias in earum aspernatur fugit. Quia et dolorem rem perferendis modi.\n\nDolor est dolor sed nihil. Consectetur suscipit et velit nobis odio recusandae aspernatur possimus. Et ut ut reprehenderit. Quia magnam beatae corrupti voluptatum possimus.&quot;,
            &quot;image_url&quot;: null,
            &quot;thumbnail_url&quot;: null,
            &quot;tags&quot;: [],
            &quot;likes_count&quot;: 0,
            &quot;comments_count&quot;: 0,
            &quot;liked_by_me&quot;: false,
            &quot;author&quot;: {
                &quot;id&quot;: 30,
                &quot;name&quot;: &quot;Prof. Charlie Schulist&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;
        },
        {
            &quot;id&quot;: 14,
            &quot;title&quot;: &quot;Molestiae eius omnis rerum unde.&quot;,
            &quot;body&quot;: &quot;Dolores ut autem consequatur neque inventore. Consequatur ducimus possimus magni. Voluptate ipsum pariatur in sint.\n\nNecessitatibus quia et voluptatem voluptatem eos est eum. Et qui molestiae et vero quasi dolor vero. Nesciunt nihil ipsum mollitia suscipit est voluptas.&quot;,
            &quot;image_url&quot;: null,
            &quot;thumbnail_url&quot;: null,
            &quot;tags&quot;: [],
            &quot;likes_count&quot;: 0,
            &quot;comments_count&quot;: 0,
            &quot;liked_by_me&quot;: false,
            &quot;author&quot;: {
                &quot;id&quot;: 29,
                &quot;name&quot;: &quot;Doris Lemke&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;
        },
        {
            &quot;id&quot;: 13,
            &quot;title&quot;: &quot;Adipisci qui iste sequi.&quot;,
            &quot;body&quot;: &quot;Eum quibusdam occaecati voluptatem enim. Officiis aliquid eligendi porro consequuntur. Ab enim fugit tenetur voluptas reiciendis nihil. Facilis dolore omnis voluptatem reprehenderit.\n\nTempore explicabo dignissimos neque et non possimus culpa. In repudiandae quas adipisci occaecati.&quot;,
            &quot;image_url&quot;: null,
            &quot;thumbnail_url&quot;: null,
            &quot;tags&quot;: [],
            &quot;likes_count&quot;: 0,
            &quot;comments_count&quot;: 0,
            &quot;liked_by_me&quot;: false,
            &quot;author&quot;: {
                &quot;id&quot;: 28,
                &quot;name&quot;: &quot;Prof. Ronny Blanda&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-28T18:35:06.000000Z&quot;
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;http://localhost/api/v1/posts?page=1&quot;,
        &quot;last&quot;: &quot;http://localhost/api/v1/posts?page=4&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: &quot;http://localhost/api/v1/posts?page=2&quot;
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 4,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/posts?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/posts?page=2&quot;,
                &quot;label&quot;: &quot;2&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/posts?page=3&quot;,
                &quot;label&quot;: &quot;3&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/posts?page=4&quot;,
                &quot;label&quot;: &quot;4&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/posts?page=2&quot;,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;http://localhost/api/v1/posts&quot;,
        &quot;per_page&quot;: 5,
        &quot;to&quot;: 5,
        &quot;total&quot;: 17
    }
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-posts" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-posts"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-posts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-posts" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-posts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-posts" data-method="GET" data-path="api/v1/posts" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-posts', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-posts" onclick="tryItOut('GETapi-v1-posts');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-posts" onclick="cancelTryOut('GETapi-v1-posts');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-posts" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/posts</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-posts" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-posts" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="GETapi-v1-posts"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="search" data-endpoint="GETapi-v1-posts"
                        value="vmqeopfuudtdsufvyvddq" data-component="body">
                    <br>
                    <p>Must not be greater than 100 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="tag" data-endpoint="GETapi-v1-posts"
                        value="amniihfqcoynlazghdtqt" data-component="body">
                    <br>
                    <p>Must not be greater than 30 characters. Example: <code>amniihfqcoynlazghdtqt</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="per_page"
                        data-endpoint="GETapi-v1-posts" value="56" data-component="body">
                    <br>
                    <p>Must be at least 1. Example: <code>56</code></p>
                </div>
            </form>

            <h2 id="posts-GETapi-v1-posts--id-">Show a post</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Includes author, tags, likes_count, comments_count and liked_by_me.</p>

            <span id="example-requests-GETapi-v1-posts--id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/posts/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-posts--id-">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Nisi aperiam placeat aspernatur voluptas et.&quot;,
        &quot;body&quot;: &quot;Eum exercitationem quia suscipit. Quibusdam dolorem esse minus. Nobis non optio modi fuga accusantium. Aut facilis et quasi voluptate voluptatum ab voluptas tempora.\n\nVoluptatem quas cumque facilis minima fugit eligendi. Saepe rerum aliquid iusto blanditiis et et. Voluptatem consequatur quo dicta et. Doloremque voluptas quo ut quia modi.&quot;,
        &quot;image_url&quot;: null,
        &quot;thumbnail_url&quot;: null,
        &quot;tags&quot;: [
            &quot;laravel&quot;,
            &quot;sanctum&quot;
        ],
        &quot;likes_count&quot;: 1,
        &quot;comments_count&quot;: 2,
        &quot;liked_by_me&quot;: false,
        &quot;author&quot;: {
            &quot;id&quot;: 3,
            &quot;name&quot;: &quot;Khder&quot;
        },
        &quot;created_at&quot;: &quot;2026-11-28T18:35:05.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-28T18:35:05.000000Z&quot;
    }
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-posts--id-" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-posts--id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-posts--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-posts--id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-posts--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-posts--id-" data-method="GET" data-path="api/v1/posts/{id}" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-posts--id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-posts--id-" onclick="tryItOut('GETapi-v1-posts--id-');">Try it out
                        ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-posts--id-" onclick="cancelTryOut('GETapi-v1-posts--id-');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-posts--id-" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/posts/{id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-posts--id-" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-posts--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="GETapi-v1-posts--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="id"
                        data-endpoint="GETapi-v1-posts--id-" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
            </form>

            <h2 id="posts-POSTapi-v1-posts">Create a post</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Tags are lowercased; at most 5 per post.</p>

            <span id="example-requests-POSTapi-v1-posts">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/posts" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"vmqeopfuudtdsufvyvddq\",
    \"body\": \"consequatur\",
    \"tags\": [
        \"mqeopfuudtdsufvyvddqa\"
    ]
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "vmqeopfuudtdsufvyvddq",
    "body": "consequatur",
    "tags": [
        "mqeopfuudtdsufvyvddqa"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-posts">
            </span>
            <span id="execution-results-POSTapi-v1-posts" hidden>
                <blockquote>Received response<span id="execution-response-status-POSTapi-v1-posts"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-posts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-posts" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-posts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-posts" data-method="POST" data-path="api/v1/posts" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-posts', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-posts" onclick="tryItOut('POSTapi-v1-posts');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-posts" onclick="cancelTryOut('POSTapi-v1-posts');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-posts" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/posts</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-posts" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-posts" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="POSTapi-v1-posts"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="title" data-endpoint="POSTapi-v1-posts"
                        value="vmqeopfuudtdsufvyvddq" data-component="body">
                    <br>
                    <p>Must not be greater than 255 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>body</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="body" data-endpoint="POSTapi-v1-posts"
                        value="consequatur" data-component="body">
                    <br>
                    <p>Example: <code>consequatur</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
                    <small>string[]</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="tags[0]" data-endpoint="POSTapi-v1-posts"
                        data-component="body">
                    <input type="text" style="display: none" name="tags[1]" data-endpoint="POSTapi-v1-posts"
                        data-component="body">
                    <br>
                    <p>Must not be greater than 30 characters.</p>
                </div>
            </form>

            <h2 id="posts-PUTapi-v1-posts--id-">Update a post</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Allowed for the owner, editors and admins. Sending tags replaces the existing tags.</p>

            <span id="example-requests-PUTapi-v1-posts--id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/v1/posts/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"vmqeopfuudtdsufvyvddq\",
    \"body\": \"consequatur\",
    \"tags\": [
        \"mqeopfuudtdsufvyvddqa\"
    ]
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "vmqeopfuudtdsufvyvddq",
    "body": "consequatur",
    "tags": [
        "mqeopfuudtdsufvyvddqa"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-PUTapi-v1-posts--id-">
            </span>
            <span id="execution-results-PUTapi-v1-posts--id-" hidden>
                <blockquote>Received response<span id="execution-response-status-PUTapi-v1-posts--id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-PUTapi-v1-posts--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-PUTapi-v1-posts--id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-PUTapi-v1-posts--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-PUTapi-v1-posts--id-" data-method="PUT" data-path="api/v1/posts/{id}" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-posts--id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-PUTapi-v1-posts--id-" onclick="tryItOut('PUTapi-v1-posts--id-');">Try it out
                        ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-PUTapi-v1-posts--id-" onclick="cancelTryOut('PUTapi-v1-posts--id-');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-PUTapi-v1-posts--id-" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-darkblue">PUT</small>
                    <b><code>api/v1/posts/{id}</code></b>
                </p>
                <p>
                    <small class="badge badge-purple">PATCH</small>
                    <b><code>api/v1/posts/{id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="PUTapi-v1-posts--id-" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="PUTapi-v1-posts--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="PUTapi-v1-posts--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="id"
                        data-endpoint="PUTapi-v1-posts--id-" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="title"
                        data-endpoint="PUTapi-v1-posts--id-" value="vmqeopfuudtdsufvyvddq" data-component="body">
                    <br>
                    <p>Must not be greater than 255 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>body</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="body"
                        data-endpoint="PUTapi-v1-posts--id-" value="consequatur" data-component="body">
                    <br>
                    <p>Example: <code>consequatur</code></p>
                </div>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
                    <small>string[]</small>&nbsp;
                    <i>optional</i> &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="tags[0]"
                        data-endpoint="PUTapi-v1-posts--id-" data-component="body">
                    <input type="text" style="display: none" name="tags[1]"
                        data-endpoint="PUTapi-v1-posts--id-" data-component="body">
                    <br>
                    <p>Must not be greater than 30 characters.</p>
                </div>
            </form>

            <h2 id="posts-DELETEapi-v1-posts--id-">Delete a post</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Soft delete. Allowed for the owner and admins.</p>

            <span id="example-requests-DELETEapi-v1-posts--id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/v1/posts/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-DELETEapi-v1-posts--id-">
            </span>
            <span id="execution-results-DELETEapi-v1-posts--id-" hidden>
                <blockquote>Received response<span id="execution-response-status-DELETEapi-v1-posts--id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-DELETEapi-v1-posts--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-DELETEapi-v1-posts--id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-DELETEapi-v1-posts--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-DELETEapi-v1-posts--id-" data-method="DELETE" data-path="api/v1/posts/{id}"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-posts--id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-DELETEapi-v1-posts--id-" onclick="tryItOut('DELETEapi-v1-posts--id-');">Try
                        it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-DELETEapi-v1-posts--id-"
                        onclick="cancelTryOut('DELETEapi-v1-posts--id-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-DELETEapi-v1-posts--id-" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-red">DELETE</small>
                    <b><code>api/v1/posts/{id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="DELETEapi-v1-posts--id-" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="DELETEapi-v1-posts--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="DELETEapi-v1-posts--id-" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="id"
                        data-endpoint="DELETEapi-v1-posts--id-" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
            </form>

            <h2 id="posts-POSTapi-v1-posts--post_id--image">Upload or replace the cover image</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>multipart/form-data, field image (jpg, png or webp, max 2 MB). The thumbnail is generated in the
                background.</p>

            <span id="example-requests-POSTapi-v1-posts--post_id--image">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/posts/1/image" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "image=@C:\Users\ASUSD\AppData\Local\Temp\php9FFC.tmp" </code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1/image"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-posts--post_id--image">
            </span>
            <span id="execution-results-POSTapi-v1-posts--post_id--image" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-posts--post_id--image"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-posts--post_id--image"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-posts--post_id--image" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-posts--post_id--image">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-posts--post_id--image" data-method="POST"
                data-path="api/v1/posts/{post_id}/image" data-authed="1" data-hasfiles="1" data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-posts--post_id--image', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-posts--post_id--image"
                        onclick="tryItOut('POSTapi-v1-posts--post_id--image');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-posts--post_id--image"
                        onclick="cancelTryOut('POSTapi-v1-posts--post_id--image');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-posts--post_id--image" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/posts/{post_id}/image</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-posts--post_id--image" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-posts--post_id--image" value="multipart/form-data"
                        data-component="header">
                    <br>
                    <p>Example: <code>multipart/form-data</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-posts--post_id--image" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>post_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="post_id"
                        data-endpoint="POSTapi-v1-posts--post_id--image" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>image</code></b>&nbsp;&nbsp;
                    <small>file</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="file" style="display: none" name="image"
                        data-endpoint="POSTapi-v1-posts--post_id--image" value="" data-component="body">
                    <br>
                    <p>Must be a file. Must be an image. Must not be greater than 2048 kilobytes. Example:
                        <code>C:\Users\ASUSD\AppData\Local\Temp\php9FFC.tmp</code></p>
                </div>
            </form>

            <h2 id="posts-DELETEapi-v1-posts--post_id--image">Remove the cover image</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Deletes the image and its thumbnail.</p>

            <span id="example-requests-DELETEapi-v1-posts--post_id--image">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/v1/posts/1/image" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1/image"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-DELETEapi-v1-posts--post_id--image">
            </span>
            <span id="execution-results-DELETEapi-v1-posts--post_id--image" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-DELETEapi-v1-posts--post_id--image"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-DELETEapi-v1-posts--post_id--image"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-DELETEapi-v1-posts--post_id--image" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-DELETEapi-v1-posts--post_id--image">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-DELETEapi-v1-posts--post_id--image" data-method="DELETE"
                data-path="api/v1/posts/{post_id}/image" data-authed="1" data-hasfiles="0" data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-posts--post_id--image', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-DELETEapi-v1-posts--post_id--image"
                        onclick="tryItOut('DELETEapi-v1-posts--post_id--image');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-DELETEapi-v1-posts--post_id--image"
                        onclick="cancelTryOut('DELETEapi-v1-posts--post_id--image');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-DELETEapi-v1-posts--post_id--image"
                        data-initial-text="Send Request 💥" data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-red">DELETE</small>
                    <b><code>api/v1/posts/{post_id}/image</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="DELETEapi-v1-posts--post_id--image" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="DELETEapi-v1-posts--post_id--image" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="DELETEapi-v1-posts--post_id--image" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>post_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="post_id"
                        data-endpoint="DELETEapi-v1-posts--post_id--image" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
            </form>

            <h1 id="comments">Comments</h1>

            <p>Comments on posts. The post owner is notified in real time.</p>

            <h2 id="comments-GETapi-v1-posts--post_id--comments">List comments of a post</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Newest first, 10 per page.</p>

            <span id="example-requests-GETapi-v1-posts--post_id--comments">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/posts/1/comments" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1/comments"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-posts--post_id--comments">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 2,
            &quot;post_id&quot;: 1,
            &quot;body&quot;: &quot;Labore consequatur optio nemo qui et fuga dolores quam cupiditate beatae aut ea.&quot;,
            &quot;author&quot;: {
                &quot;id&quot;: 5,
                &quot;name&quot;: &quot;Dan Kerluke&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:05.000000Z&quot;
        },
        {
            &quot;id&quot;: 1,
            &quot;post_id&quot;: 1,
            &quot;body&quot;: &quot;Autem odio inventore ut consequatur doloribus molestiae qui modi officiis perferendis omnis atque fugiat.&quot;,
            &quot;author&quot;: {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Aylin Schneider&quot;
            },
            &quot;created_at&quot;: &quot;2026-11-28T18:35:05.000000Z&quot;
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;http://localhost/api/v1/posts/1/comments?page=1&quot;,
        &quot;last&quot;: &quot;http://localhost/api/v1/posts/1/comments?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/posts/1/comments?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;http://localhost/api/v1/posts/1/comments&quot;,
        &quot;per_page&quot;: 10,
        &quot;to&quot;: 2,
        &quot;total&quot;: 2
    }
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-posts--post_id--comments" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-GETapi-v1-posts--post_id--comments"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-posts--post_id--comments"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-posts--post_id--comments" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-posts--post_id--comments">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-posts--post_id--comments" data-method="GET"
                data-path="api/v1/posts/{post_id}/comments" data-authed="1" data-hasfiles="0"
                data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-posts--post_id--comments', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-posts--post_id--comments"
                        onclick="tryItOut('GETapi-v1-posts--post_id--comments');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-posts--post_id--comments"
                        onclick="cancelTryOut('GETapi-v1-posts--post_id--comments');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-posts--post_id--comments"
                        data-initial-text="Send Request 💥" data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/posts/{post_id}/comments</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-posts--post_id--comments" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-posts--post_id--comments" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="GETapi-v1-posts--post_id--comments" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>post_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="post_id"
                        data-endpoint="GETapi-v1-posts--post_id--comments" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
            </form>

            <h2 id="comments-POSTapi-v1-posts--post_id--comments">Add a comment</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>The post owner receives a notification (database and real time), except for their own comments.</p>

            <span id="example-requests-POSTapi-v1-posts--post_id--comments">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/posts/1/comments" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"body\": \"vmqeopfuudtdsufvyvddq\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1/comments"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "body": "vmqeopfuudtdsufvyvddq"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-posts--post_id--comments">
            </span>
            <span id="execution-results-POSTapi-v1-posts--post_id--comments" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-posts--post_id--comments"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-posts--post_id--comments"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-posts--post_id--comments" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-posts--post_id--comments">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-posts--post_id--comments" data-method="POST"
                data-path="api/v1/posts/{post_id}/comments" data-authed="1" data-hasfiles="0"
                data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-posts--post_id--comments', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-posts--post_id--comments"
                        onclick="tryItOut('POSTapi-v1-posts--post_id--comments');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-posts--post_id--comments"
                        onclick="cancelTryOut('POSTapi-v1-posts--post_id--comments');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-posts--post_id--comments"
                        data-initial-text="Send Request 💥" data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/posts/{post_id}/comments</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-posts--post_id--comments" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-posts--post_id--comments" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-posts--post_id--comments" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>post_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="post_id"
                        data-endpoint="POSTapi-v1-posts--post_id--comments" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>body</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="body"
                        data-endpoint="POSTapi-v1-posts--post_id--comments" value="vmqeopfuudtdsufvyvddq"
                        data-component="body">
                    <br>
                    <p>Must not be greater than 1000 characters. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
                </div>
            </form>

            <h2 id="comments-DELETEapi-v1-comments--id-">Delete a comment</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Allowed for the author, the owner of the post and admins.</p>

            <span id="example-requests-DELETEapi-v1-comments--id-">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/v1/comments/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/comments/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-DELETEapi-v1-comments--id-">
            </span>
            <span id="execution-results-DELETEapi-v1-comments--id-" hidden>
                <blockquote>Received response<span id="execution-response-status-DELETEapi-v1-comments--id-"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-DELETEapi-v1-comments--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-DELETEapi-v1-comments--id-" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-DELETEapi-v1-comments--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-DELETEapi-v1-comments--id-" data-method="DELETE" data-path="api/v1/comments/{id}"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-comments--id-', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-DELETEapi-v1-comments--id-"
                        onclick="tryItOut('DELETEapi-v1-comments--id-');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-DELETEapi-v1-comments--id-"
                        onclick="cancelTryOut('DELETEapi-v1-comments--id-');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-DELETEapi-v1-comments--id-" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-red">DELETE</small>
                    <b><code>api/v1/comments/{id}</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="DELETEapi-v1-comments--id-" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="DELETEapi-v1-comments--id-" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="DELETEapi-v1-comments--id-" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="id"
                        data-endpoint="DELETEapi-v1-comments--id-" value="1" data-component="url">
                    <br>
                    <p>The ID of the comment. Example: <code>1</code></p>
                </div>
            </form>

            <h1 id="likes">Likes</h1>

            <p>Like or unlike a post.</p>

            <h2 id="likes-POSTapi-v1-posts--post_id--like">Like a post</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Idempotent: liking twice keeps a single like.</p>

            <span id="example-requests-POSTapi-v1-posts--post_id--like">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/posts/1/like" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1/like"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-posts--post_id--like">
            </span>
            <span id="execution-results-POSTapi-v1-posts--post_id--like" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-posts--post_id--like"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-posts--post_id--like"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-posts--post_id--like" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-posts--post_id--like">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-posts--post_id--like" data-method="POST"
                data-path="api/v1/posts/{post_id}/like" data-authed="1" data-hasfiles="0" data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-posts--post_id--like', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-posts--post_id--like"
                        onclick="tryItOut('POSTapi-v1-posts--post_id--like');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-posts--post_id--like"
                        onclick="cancelTryOut('POSTapi-v1-posts--post_id--like');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-posts--post_id--like" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/posts/{post_id}/like</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-posts--post_id--like" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-posts--post_id--like" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-posts--post_id--like" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>post_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="post_id"
                        data-endpoint="POSTapi-v1-posts--post_id--like" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
            </form>

            <h2 id="likes-DELETEapi-v1-posts--post_id--like">Remove the like</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Removes your like from the post.</p>

            <span id="example-requests-DELETEapi-v1-posts--post_id--like">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/v1/posts/1/like" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/posts/1/like"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-DELETEapi-v1-posts--post_id--like">
            </span>
            <span id="execution-results-DELETEapi-v1-posts--post_id--like" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-DELETEapi-v1-posts--post_id--like"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-DELETEapi-v1-posts--post_id--like"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-DELETEapi-v1-posts--post_id--like" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-DELETEapi-v1-posts--post_id--like">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-DELETEapi-v1-posts--post_id--like" data-method="DELETE"
                data-path="api/v1/posts/{post_id}/like" data-authed="1" data-hasfiles="0" data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-posts--post_id--like', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-DELETEapi-v1-posts--post_id--like"
                        onclick="tryItOut('DELETEapi-v1-posts--post_id--like');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-DELETEapi-v1-posts--post_id--like"
                        onclick="cancelTryOut('DELETEapi-v1-posts--post_id--like');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-DELETEapi-v1-posts--post_id--like" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-red">DELETE</small>
                    <b><code>api/v1/posts/{post_id}/like</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="DELETEapi-v1-posts--post_id--like" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="DELETEapi-v1-posts--post_id--like" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="DELETEapi-v1-posts--post_id--like" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>post_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="post_id"
                        data-endpoint="DELETEapi-v1-posts--post_id--like" value="1" data-component="url">
                    <br>
                    <p>The ID of the post. Example: <code>1</code></p>
                </div>
            </form>

            <h1 id="tags">Tags</h1>

            <p>Tags used to organise posts.</p>

            <h2 id="tags-GETapi-v1-tags">List tags</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>The 50 most used tags with their post counts.</p>

            <span id="example-requests-GETapi-v1-tags">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/tags" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/tags"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-tags">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;name&quot;: &quot;php&quot;,
            &quot;posts_count&quot;: 8
        },
        {
            &quot;name&quot;: &quot;sanctum&quot;,
            &quot;posts_count&quot;: 8
        },
        {
            &quot;name&quot;: &quot;api&quot;,
            &quot;posts_count&quot;: 4
        },
        {
            &quot;name&quot;: &quot;laravel&quot;,
            &quot;posts_count&quot;: 4
        }
    ]
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-tags" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-tags"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-tags"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-tags" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-tags">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-tags" data-method="GET" data-path="api/v1/tags" data-authed="1"
                data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-tags', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-tags" onclick="tryItOut('GETapi-v1-tags');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-tags" onclick="cancelTryOut('GETapi-v1-tags');" hidden>Cancel
                        🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-tags" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/tags</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-tags" value="Bearer {YOUR_AUTH_KEY}" data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-tags" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept" data-endpoint="GETapi-v1-tags"
                        value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h1 id="notifications">Notifications</h1>

            <p>Database notifications, also pushed in real time through Reverb.</p>

            <h2 id="notifications-GETapi-v1-notifications">List notifications</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Paginated, with unread_count at the top level.</p>

            <span id="example-requests-GETapi-v1-notifications">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/notifications" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/notifications"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-notifications">
                <blockquote>
                    <p>Example response (200):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;http://localhost/api/v1/notifications?page=1&quot;,
        &quot;last&quot;: &quot;http://localhost/api/v1/notifications?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: null,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost/api/v1/notifications?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;http://localhost/api/v1/notifications&quot;,
        &quot;per_page&quot;: 15,
        &quot;to&quot;: null,
        &quot;total&quot;: 0
    },
    &quot;unread_count&quot;: 0
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-notifications" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-notifications"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-notifications"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-notifications" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-notifications">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-notifications" data-method="GET" data-path="api/v1/notifications"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-notifications', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-notifications" onclick="tryItOut('GETapi-v1-notifications');">Try
                        it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-notifications"
                        onclick="cancelTryOut('GETapi-v1-notifications');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-notifications" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/notifications</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-notifications" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-notifications" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="GETapi-v1-notifications" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="notifications-POSTapi-v1-notifications-read-all">Mark all notifications as read</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Marks every unread notification of the user.</p>

            <span id="example-requests-POSTapi-v1-notifications-read-all">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/notifications/read-all" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/notifications/read-all"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-notifications-read-all">
            </span>
            <span id="execution-results-POSTapi-v1-notifications-read-all" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-notifications-read-all"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-notifications-read-all"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-notifications-read-all" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-notifications-read-all">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-notifications-read-all" data-method="POST"
                data-path="api/v1/notifications/read-all" data-authed="1" data-hasfiles="0" data-isarraybody="0"
                autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-notifications-read-all', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-notifications-read-all"
                        onclick="tryItOut('POSTapi-v1-notifications-read-all');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-notifications-read-all"
                        onclick="cancelTryOut('POSTapi-v1-notifications-read-all');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-notifications-read-all" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/notifications/read-all</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-notifications-read-all" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-notifications-read-all" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-notifications-read-all" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="notifications-POSTapi-v1-notifications--id--read">Mark a notification as read</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Only your own notifications.</p>

            <span id="example-requests-POSTapi-v1-notifications--id--read">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/notifications/consequatur/read" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/notifications/consequatur/read"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-notifications--id--read">
            </span>
            <span id="execution-results-POSTapi-v1-notifications--id--read" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-notifications--id--read"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-notifications--id--read"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-notifications--id--read" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-notifications--id--read">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-notifications--id--read" data-method="POST"
                data-path="api/v1/notifications/{id}/read" data-authed="1" data-hasfiles="0"
                data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-notifications--id--read', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-notifications--id--read"
                        onclick="tryItOut('POSTapi-v1-notifications--id--read');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-notifications--id--read"
                        onclick="cancelTryOut('POSTapi-v1-notifications--id--read');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-notifications--id--read"
                        data-initial-text="Send Request 💥" data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/notifications/{id}/read</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-notifications--id--read" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-notifications--id--read" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-notifications--id--read" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="id"
                        data-endpoint="POSTapi-v1-notifications--id--read" value="consequatur"
                        data-component="url">
                    <br>
                    <p>The ID of the notification. Example: <code>consequatur</code></p>
                </div>
            </form>

            <h2 id="notifications-POSTapi-v1-notifications-birthday-wish">Send a birthday email</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Queues a demo email to the authenticated user. Limited to 3 per hour.</p>

            <span id="example-requests-POSTapi-v1-notifications-birthday-wish">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/notifications/birthday-wish" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/notifications/birthday-wish"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-POSTapi-v1-notifications-birthday-wish">
            </span>
            <span id="execution-results-POSTapi-v1-notifications-birthday-wish" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-POSTapi-v1-notifications-birthday-wish"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-POSTapi-v1-notifications-birthday-wish"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-POSTapi-v1-notifications-birthday-wish" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-POSTapi-v1-notifications-birthday-wish">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-POSTapi-v1-notifications-birthday-wish" data-method="POST"
                data-path="api/v1/notifications/birthday-wish" data-authed="1" data-hasfiles="0"
                data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-notifications-birthday-wish', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-POSTapi-v1-notifications-birthday-wish"
                        onclick="tryItOut('POSTapi-v1-notifications-birthday-wish');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-POSTapi-v1-notifications-birthday-wish"
                        onclick="cancelTryOut('POSTapi-v1-notifications-birthday-wish');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-POSTapi-v1-notifications-birthday-wish"
                        data-initial-text="Send Request 💥" data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-black">POST</small>
                    <b><code>api/v1/notifications/birthday-wish</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="POSTapi-v1-notifications-birthday-wish" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="POSTapi-v1-notifications-birthday-wish" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="POSTapi-v1-notifications-birthday-wish" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h1 id="downloads">Downloads</h1>

            <p>File downloads.</p>

            <h2 id="downloads-GETapi-v1-images-download">Download all images as a zip</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Returns images.zip, or 404 if the images folder is empty.</p>

            <span id="example-requests-GETapi-v1-images-download">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/images/download" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/images/download"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-images-download">
            </span>
            <span id="execution-results-GETapi-v1-images-download" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-images-download"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-images-download"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-images-download" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-images-download">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-images-download" data-method="GET" data-path="api/v1/images/download"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-images-download', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-images-download"
                        onclick="tryItOut('GETapi-v1-images-download');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-images-download"
                        onclick="cancelTryOut('GETapi-v1-images-download');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-images-download" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/images/download</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-images-download" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-images-download" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="GETapi-v1-images-download" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h1 id="admin">Admin</h1>

            <p>Requires the admin role.</p>

            <h2 id="admin-GETapi-v1-admin-users">List users</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Admin only. Includes the role of each user.</p>

            <span id="example-requests-GETapi-v1-admin-users">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/admin/users" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/admin/users"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-GETapi-v1-admin-users">
                <blockquote>
                    <p>Example response (403):</p>
                </blockquote>
                <details class="annotation">
                    <summary style="cursor: pointer;">
                        <small
                            onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show
                            headers</small>
                    </summary>
                    <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
access-control-allow-origin: *
 </code></pre>
                </details>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            </span>
            <span id="execution-results-GETapi-v1-admin-users" hidden>
                <blockquote>Received response<span id="execution-response-status-GETapi-v1-admin-users"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-GETapi-v1-admin-users"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-GETapi-v1-admin-users" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-GETapi-v1-admin-users">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-GETapi-v1-admin-users" data-method="GET" data-path="api/v1/admin/users"
                data-authed="1" data-hasfiles="0" data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-users', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-GETapi-v1-admin-users" onclick="tryItOut('GETapi-v1-admin-users');">Try it
                        out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-GETapi-v1-admin-users" onclick="cancelTryOut('GETapi-v1-admin-users');"
                        hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-GETapi-v1-admin-users" data-initial-text="Send Request 💥"
                        data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-green">GET</small>
                    <b><code>api/v1/admin/users</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="GETapi-v1-admin-users" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="GETapi-v1-admin-users" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="GETapi-v1-admin-users" value="application/json" data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
            </form>

            <h2 id="admin-PATCHapi-v1-admin-users--user_id--role">Change a user role</h2>

            <p>
                <small class="badge badge-darkred">requires authentication</small>
            </p>

            <p>Admin only. You cannot change your own role.</p>

            <span id="example-requests-PATCHapi-v1-admin-users--user_id--role">
                <blockquote>Example request:</blockquote>


                <div class="bash-example">
                    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost/api/v1/admin/users/1/role" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"role\": \"editor\"
}"
</code></pre>
                </div>


                <div class="javascript-example">
                    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/admin/users/1/role"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "role": "editor"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre>
                </div>

            </span>

            <span id="example-responses-PATCHapi-v1-admin-users--user_id--role">
            </span>
            <span id="execution-results-PATCHapi-v1-admin-users--user_id--role" hidden>
                <blockquote>Received response<span
                        id="execution-response-status-PATCHapi-v1-admin-users--user_id--role"></span>:
                </blockquote>
                <pre class="json"><code id="execution-response-content-PATCHapi-v1-admin-users--user_id--role"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
            </span>
            <span id="execution-error-PATCHapi-v1-admin-users--user_id--role" hidden>
                <blockquote>Request failed with error:</blockquote>
                <pre><code id="execution-error-message-PATCHapi-v1-admin-users--user_id--role">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </span>
            <form id="form-PATCHapi-v1-admin-users--user_id--role" data-method="PATCH"
                data-path="api/v1/admin/users/{user_id}/role" data-authed="1" data-hasfiles="0"
                data-isarraybody="0" autocomplete="off"
                onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v1-admin-users--user_id--role', this);">
                <h3>
                    Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                        style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-tryout-PATCHapi-v1-admin-users--user_id--role"
                        onclick="tryItOut('PATCHapi-v1-admin-users--user_id--role');">Try it out ⚡
                    </button>
                    <button type="button"
                        style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-canceltryout-PATCHapi-v1-admin-users--user_id--role"
                        onclick="cancelTryOut('PATCHapi-v1-admin-users--user_id--role');" hidden>Cancel 🛑
                    </button>&nbsp;&nbsp;
                    <button type="submit"
                        style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                        id="btn-executetryout-PATCHapi-v1-admin-users--user_id--role"
                        data-initial-text="Send Request 💥" data-loading-text="⏱ Sending..." hidden>Send Request 💥
                    </button>
                </h3>
                <p>
                    <small class="badge badge-purple">PATCH</small>
                    <b><code>api/v1/admin/users/{user_id}/role</code></b>
                </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Authorization" class="auth-value"
                        data-endpoint="PATCHapi-v1-admin-users--user_id--role" value="Bearer {YOUR_AUTH_KEY}"
                        data-component="header">
                    <br>
                    <p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Content-Type"
                        data-endpoint="PATCHapi-v1-admin-users--user_id--role" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="Accept"
                        data-endpoint="PATCHapi-v1-admin-users--user_id--role" value="application/json"
                        data-component="header">
                    <br>
                    <p>Example: <code>application/json</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                <div style="padding-left: 28px; clear: unset;">
                    <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
                    <small>integer</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="number" style="display: none" step="any" name="user_id"
                        data-endpoint="PATCHapi-v1-admin-users--user_id--role" value="1"
                        data-component="url">
                    <br>
                    <p>The ID of the user. Example: <code>1</code></p>
                </div>
                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
                <div style=" padding-left: 28px;  clear: unset;">
                    <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
                    <small>string</small>&nbsp;
                    &nbsp;
                    &nbsp;
                    <input type="text" style="display: none" name="role"
                        data-endpoint="PATCHapi-v1-admin-users--user_id--role" value="editor"
                        data-component="body">
                    <br>
                    <p>Example: <code>editor</code></p>
                    Must be one of:
                    <ul style="list-style-type: square;">
                        <li><code>admin</code></li>
                        <li><code>editor</code></li>
                        <li><code>user</code></li>
                    </ul>
                </div>
            </form>




        </div>
        <div class="dark-box">
            <div class="lang-selector">
                <button type="button" class="lang-button" data-language-name="bash">bash</button>
                <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
            </div>
        </div>
    </div>
</body>

</html>
