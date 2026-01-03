<?php
// Google OAuth Configuration
$google_client_id = '572141899938-e8avhrrl1oppr4d3j59sg5217066tdgh.apps.googleusercontent.com';
$google_client_secret = 'YGGC5Vc-SURS3dAuAD5S5yrvVEXIJ6qjHGs';
$google_redirect_uri = 'http://localhost/test_system/google-callback.php';

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "user_registration";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// REMOVE THIS LINE: session_start(); // Already in config.php
?>