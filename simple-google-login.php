<?php
include 'config.php';

// When Google sends back the user data (you'll get this from Google OAuth)
// This is a simplified version - for actual implementation you need to set up Google OAuth properly

// For now, let's create a simple version that simulates Google login
if (isset($_GET['simulate_google'])) {
    $google_id = "google_" . uniqid();
    $email = "testuser@gmail.com";
    $name = "Google User";
    
    // Check if user exists
    $check_sql = "SELECT * FROM users WHERE google_id='$google_id' OR email='$email'";
    $result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
    } else {
        // Create new user
        $sql = "INSERT INTO users (name, email, google_id) VALUES ('$name', '$email', '$google_id')";
        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);
            $user = ['id' => $user_id, 'name' => $name, 'email' => $email];
        }
    }
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Google Login</title>
</head>
<body style="text-align: center; margin-top: 100px;">
    <h2>Google Login Simulation</h2>
    <p>This is a simulation of Google Login.</p>
    <p>In a real application, this would redirect to Google's login page.</p>
    
    <a href="simple-google-login.php?simulate_google=1" 
       style="display: inline-block; padding: 12px 24px; background: #DB4437; color: white; text-decoration: none; border-radius: 4px;">
       Simulate Google Login
    </a>
    
    <p><a href="index.php">Back to Registration</a></p>
</body>
</html>