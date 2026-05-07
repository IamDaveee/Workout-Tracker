<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/includes/oauth_config.php';

// Generate and store a random state to protect against CSRF
$state = bin2hex(random_bytes(16));
$_SESSION['oauth2state'] = $state;

$params = http_build_query([
    'client_id' => GOOGLE_CLIENT_ID,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope' => GOOGLE_OAUTH_SCOPE,
    'state' => $state,
    'prompt' => 'select_account',
]);

$authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . $params;

header('Location: ' . $authUrl);
exit;
