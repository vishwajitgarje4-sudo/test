<?php
echo "<h3>Verify Google OAuth Credentials</h3>";

// Load config
require_once 'google-config.php';

echo "Current Configuration:<br>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Setting</th><th>Value</th><th>Status</th></tr>";

// Check Client ID
$client_id_match = preg_match('/^[0-9]+-[a-z0-9]+\.apps\.googleusercontent\.com$/', $google_client_id);
echo "<tr><td>Client ID</td><td>" . substr($google_client_id, 0, 30) . "...</td><td>" . 
     ($client_id_match ? "✓ Valid format" : "✗ Invalid format") . "</td></tr>";

// Check Client Secret
$secret_length = strlen($google_client_secret);
echo "<tr><td>Client Secret</td><td>" . substr($google_client_secret, 0, 10) . "...</td><td>" . 
     ($secret_length > 20 ? "✓ Length OK ($secret_length chars)" : "✗ Too short") . "</td></tr>";

// Check Redirect URI
$redirect_ok = filter_var($google_redirect_uri, FILTER_VALIDATE_URL);
echo "<tr><td>Redirect URI</td><td>$google_redirect_uri</td><td>" . 
     ($redirect_ok ? "✓ Valid URL" : "✗ Invalid URL") . "</td></tr>";

echo "</table>";

echo "<hr><h4>Test Links:</h4>";
echo "<a href='google-login.php' style='background:#4285f4;color:white;padding:10px;text-decoration:none;'>Test Google Login</a><br><br>";
echo "<a href='index.php' style='background:#666;color:white;padding:10px;text-decoration:none;'>Back to Registration</a>";
?>