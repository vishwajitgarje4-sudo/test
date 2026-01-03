<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Database Debug for Google Login</h3>";
echo "<pre>";

// Include config
require_once 'config.php';
echo "✓ Database config loaded\n";

// Simulate Google user data (like what you'd get from OAuth)
$email = "testuser" . rand(100, 999) . "@gmail.com";
$name = "Google Test User " . rand(1, 100);
$google_id = "google_" . time() . rand(1000, 9999);

echo "\nTest Data:\n";
echo "Email: $email\n";
echo "Name: $name\n";
echo "Google ID: $google_id\n";

// Check if user exists
$check_sql = "SELECT * FROM users WHERE email='$email' OR google_id='$google_id'";
echo "\nSQL Query (Check): $check_sql\n";

$result = mysqli_query($conn, $check_sql);
if ($result) {
    $num_rows = mysqli_num_rows($result);
    echo "✓ Query successful\n";
    echo "Rows found: $num_rows\n";
    
    if ($num_rows > 0) {
        echo "User already exists\n";
        $user = mysqli_fetch_assoc($result);
        print_r($user);
    } else {
        echo "User doesn't exist - creating new user\n";
        
        // Insert new user
        $sql = "INSERT INTO users (name, email, google_id) VALUES ('$name', '$email', '$google_id')";
        echo "\nSQL Query (Insert): $sql\n";
        
        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);
            echo "✓ INSERT successful!\n";
            echo "New User ID: $user_id\n";
            
            // Verify insertion
            $verify_sql = "SELECT * FROM users WHERE id='$user_id'";
            $verify_result = mysqli_query($conn, $verify_sql);
            if ($verify_result && mysqli_num_rows($verify_result) > 0) {
                echo "✓ User verified in database:\n";
                $user_data = mysqli_fetch_assoc($verify_result);
                print_r($user_data);
            } else {
                echo "✗ User NOT found after insertion!\n";
            }
        } else {
            echo "✗ INSERT failed!\n";
            echo "Error: " . mysqli_error($conn) . "\n";
        }
    }
} else {
    echo "✗ Query failed!\n";
    echo "Error: " . mysqli_error($conn) . "\n";
}

// Show current users in database
echo "\n\n--- Current Users in Database ---\n";
$all_users = mysqli_query($conn, "SELECT id, name, email, google_id FROM users ORDER BY id DESC LIMIT 5");
if ($all_users) {
    while ($row = mysqli_fetch_assoc($all_users)) {
        print_r($row);
    }
} else {
    echo "Error fetching users: " . mysqli_error($conn) . "\n";
}

echo "</pre>";

// Test form
echo "<hr><h3>Test Google Login Flow</h3>";
echo '<form action="test-google-insert.php" method="POST">
<input type="hidden" name="test" value="1">
<button type="submit">Test Google User Insertion</button>
</form>';
?>