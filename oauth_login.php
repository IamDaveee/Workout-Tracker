<?php
declare(strict_types=1);

// Deprecated endpoint: this app no longer uses the client-side Appwrite SDK.
// Use /oauth_google_start.php and /oauth_google_callback.php instead.

header('Content-Type: application/json');
echo json_encode([
    'success' => false,
    'error' => 'Deprecated endpoint. Use /oauth_google_start.php and /oauth_google_callback.php instead.',
]);
exit;