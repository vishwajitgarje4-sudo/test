<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php'; // Use main config for database

echo "<pre>"; // Temporary for debugging

if (isset($_GET['code'])) {
    echo "✓ Authorization code received\n";
    
    // Your Google OAuth credentials
    $client_id = '572141899938-e8avhrrl1oppr4d3j59sg5217066tdgh.apps.googleusercontent.com';
    $client_secret = 'YGGC5Vc-SURS3dAuAD5S5yrvVEXIJ6qjHGs';
    $redirect_uri = 'http://localhost/test_system/google-callback.php';
    
    // Exchange code for token
    $token_url = 'https://oauth2.googleapis.com/token';
    $token_data = [
        'code' => $_GET['code'],
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];
    
    // Get access token
    $ch = curl_init($token_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    
    $token_response = curl_exec($ch);
    curl_close($ch);
    
    $token_info = json_decode($token_response, true);
    
    if (isset($token_info['access_token'])) {
        echo "✓ Access token received\n";
        
        // Get user info
        $userinfo_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
        $ch = curl_init($userinfo_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token_info['access_token']
        ]);
        
        $userinfo_response = curl_exec($ch);
        curl_close($ch);
        
        $userinfo = json_decode($userinfo_response, true);
        
        echo "\nUser Info from Google:\n";
        print_r($userinfo);
        
        if (isset($userinfo['email'])) {
            $email = mysqli_real_escape_string($conn, $userinfo['email']);
            $name = mysqli_real_escape_string($conn, $userinfo['name'] ?? $userinfo['email']);
            $google_id = mysqli_real_escape_string($conn, $userinfo['id']);
            
            echo "\n✓ Processing user data:\n";
            echo "Email: $email\n";
            echo "Name: $name\n";
            echo "Google ID: $google_id\n";
            
            // Check if user exists
            echo "\nChecking database...\n";
            $check_sql = "SELECT * FROM users WHERE google_id='$google_id' OR email='$email'";
            echo "SQL: $check_sql\n";
            
            $result = mysqli_query($conn, $check_sql);
            
            if (!$result) {
                echo "✗ Database query failed: " . mysqli_error($conn) . "\n";
                exit();
            }
            
            if (mysqli_num_rows($result) > 0) {
                echo "✓ User exists in database\n";
                $user = mysqli_fetch_assoc($result);
                
                // Update google_id if missing
                if (empty($user['google_id'])) {
                    echo "Updating missing google_id...\n";
                    $update_sql = "UPDATE users SET google_id='$google_id' WHERE id={$user['id']}";
                    if (mysqli_query($conn, $update_sql)) {
                        echo "✓ google_id updated\n";
                    } else {
                        echo "✗ Update failed: " . mysqli_error($conn) . "\n";
                    }
                }
            } else {
                echo "✗ User doesn't exist - creating new user...\n";
                
                // Insert new user
                $sql = "INSERT INTO users (name, email, google_id) VALUES ('$name', '$email', '$google_id')";
                echo "SQL: $sql\n";
                
                if (mysqli_query($conn, $sql)) {
                    $user_id = mysqli_insert_id($conn);
                    echo "✓ User created successfully! ID: $user_id\n";
                    
                    // Verify insertion
                    $verify_sql = "SELECT * FROM users WHERE id='$user_id'";
                    $verify_result = mysqli_query($conn, $verify_sql);
                    if ($verify_result && mysqli_num_rows($verify_result) > 0) {
                        $user = mysqli_fetch_assoc($verify_result);
                        echo "✓ User verified:\n";
                        print_r($user);
                    }
                } else {
                    echo "✗ INSERT failed: " . mysqli_error($conn) . "\n";
                    exit();
                }
            }
            
            // Create session
            if (isset($user)) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                echo "\n✓ Session created:\n";
                echo "User ID: " . $_SESSION['user_id'] . "\n";
                echo "User Name: " . $_SESSION['user_name'] . "\n";
                
                // Redirect to dashboard
                echo "\nRedirecting to dashboard...\n";
                echo "</pre>";
                header("Location: dashboard.php");
                exit();
            }
            
        } else {
            echo "✗ No email in user info\n";
        }
    } else {
        echo "✗ Failed to get access token\n";
        print_r($token_info);
    }
} else {
    echo "✗ No authorization code received\n";
    print_r($_GET);
}

echo "</pre>";
?>