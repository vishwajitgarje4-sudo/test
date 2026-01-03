<?php
include 'google-config.php';

// Build the Google OAuth URL
$auth_url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
    'client_id' => $google_client_id,
    'redirect_uri' => $google_redirect_uri, // Use variable from config
    'response_type' => 'code',
    'scope' => 'email profile',
    'access_type' => 'offline',
    'prompt' => 'consent'
]);

// Debug: Uncomment to see the URL
// echo "Redirect URL: " . $auth_url;
// exit();

// Redirect to Google
header("Location: " . $auth_url);
exit();
?>