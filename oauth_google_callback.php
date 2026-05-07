<?php
declare(strict_types=1);
// Callback endpoint for Google OAuth2 Authorization Code flow
session_start();

require_once __DIR__ . '/includes/oauth_config.php';
require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/includes/login_model.inc.php';

header('Content-Type: text/html; charset=utf-8');

// Basic validation
if (!isset($_GET['code']) || !isset($_GET['state'])) {
    http_response_code(400);
    echo 'Missing code or state';
    exit;
}

if (empty($_SESSION['oauth2state']) || $_GET['state'] !== $_SESSION['oauth2state']) {
    unset($_SESSION['oauth2state']);
    http_response_code(400);
    echo 'Invalid state parameter';
    exit;
}

$code = $_GET['code'];

// Exchange code for tokens
$post = http_build_query([
    'code' => $code,
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code',
]);

$ch = curl_init(GOOGLE_TOKEN_ENDPOINT);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
$tokenResponse = curl_exec($ch);
$curlErr = curl_error($ch);
curl_close($ch);

if ($tokenResponse === false) {
    http_response_code(500);
    echo 'Token request failed: ' . htmlspecialchars($curlErr);
    exit;
}

$tokenData = json_decode($tokenResponse, true);
if (!is_array($tokenData) || empty($tokenData['id_token'])) {
    http_response_code(500);
    echo 'Failed to obtain id_token';
    exit;
}

$idToken = $tokenData['id_token'];

// Validate id_token using Google's tokeninfo endpoint (suitable for server-side validation)
$infoUrl = GOOGLE_TOKENINFO_ENDPOINT . '?id_token=' . urlencode($idToken);
$info = file_get_contents($infoUrl);
if ($info === false) {
    http_response_code(500);
    echo 'Failed to validate id_token';
    exit;
}

$claims = json_decode($info, true);
if (!is_array($claims) || empty($claims['sub'])) {
    http_response_code(500);
    echo 'Invalid id_token claims';
    exit;
}

// Basic claim checks
if (($claims['aud'] ?? '') !== GOOGLE_CLIENT_ID) {
    http_response_code(400);
    echo 'Invalid audience';
    exit;
}

$now = time();
if (isset($claims['exp']) && ((int)$claims['exp'] < $now)) {
    http_response_code(400);
    echo 'id_token expired';
    exit;
}

$googleSub = $claims['sub'];
$email = $claims['email'] ?? null;
$name = $claims['name'] ?? null;

try {
    // Lookup by google_sub first
    $stmt = $pdo->prepare('SELECT * FROM users WHERE google_sub = :sub LIMIT 1');
    $stmt->execute([':sub' => $googleSub]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user && $email) {
        // Fallback: find by email
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if ($user) {
        // Update google_sub if missing
        if (empty($user['google_sub'])) {
            $update = $pdo->prepare('UPDATE users SET google_sub = :sub WHERE user_id = :id');
            $update->execute([':sub' => $googleSub, ':id' => $user['user_id']]);
        }
        $userId = (int)$user['user_id'];
        $username = $user['username'];
    } else {
        // Create a new user
        $baseUsername = $name ?: ($email ? explode('@', $email)[0] : 'user');
        $username = $baseUsername;
        $i = 1;
        $check = $pdo->prepare('SELECT user_id FROM users WHERE username = :u LIMIT 1');
        while (true) {
            $check->execute([':u' => $username]);
            if (!$check->fetch()) break;
            $username = $baseUsername . $i;
            $i++;
        }

        $randomPassword = bin2hex(random_bytes(16));
        $passwordHash = password_hash($randomPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $insert = $pdo->prepare(
            'INSERT INTO users (username, email, password_hash, google_sub) VALUES (:username, :email, :password_hash, :google_sub)'
        );
        $insert->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':google_sub' => $googleSub,
        ]);
        $userId = (int)$pdo->lastInsertId();
    }

    // Regenerate session and set session values (sanitized)
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_username'] = htmlspecialchars($username);
    if ($email) $_SESSION['user_email'] = htmlspecialchars($email);
    $_SESSION['logged_in'] = true;

    // Load presets for this user
    get_user_preset($pdo, $userId);

    // Clean up oauth state
    unset($_SESSION['oauth2state']);

    header('Location: /index.php?login=success');
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Server error: ' . htmlspecialchars($e->getMessage());
    exit;
}
