<?php
declare(strict_types=1);

// Google OAuth2 client configuration — load from environment for safety.
// Set the environment variables `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET`.
// Optionally set `GOOGLE_REDIRECT_URI` (defaults to http://localhost/oauth_google_callback.php).

$envClientId = getenv('GOOGLE_CLIENT_ID') ?: null;
$envClientSecret = getenv('GOOGLE_CLIENT_SECRET') ?: null;
$envRedirect = getenv('GOOGLE_REDIRECT_URI') ?: 'http://localhost/oauth_google_callback.php';

if (!$envClientId || !$envClientSecret) {
	// Warn loudly in development logs; avoid throwing to prevent fatal on include.
	trigger_error('Google OAuth environment variables not set: GOOGLE_CLIENT_ID or GOOGLE_CLIENT_SECRET', E_USER_WARNING);
}

define('GOOGLE_CLIENT_ID', $envClientId ?: 'YOUR_GOOGLE_CLIENT_ID');
define('GOOGLE_CLIENT_SECRET', $envClientSecret ?: 'YOUR_GOOGLE_CLIENT_SECRET');
define('GOOGLE_REDIRECT_URI', $envRedirect);

define('GOOGLE_OAUTH_SCOPE', 'openid email profile');
define('GOOGLE_TOKEN_ENDPOINT', 'https://oauth2.googleapis.com/token');
define('GOOGLE_TOKENINFO_ENDPOINT', 'https://oauth2.googleapis.com/tokeninfo');

// NOTE: On production, ensure redirect URI uses https and set secure cookie flags.
