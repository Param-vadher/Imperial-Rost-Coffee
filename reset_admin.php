<?php
// Reset Admin Password Script
require_once 'includes/db_connect.php';

$email = 'admin@coffeeshop.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin user exists
$check = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    // Update existing admin
    $update = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
    if (mysqli_query($conn, $update)) {
        echo "✅ Admin password updated successfully!<br>";
        echo "<strong>Email:</strong> admin@coffeeshop.com<br>";
        echo "<strong>Password:</strong> admin123<br><br>";
        echo "<a href='login.php' style='display: inline-block; padding: 10px 20px; background: #00704A; color: white; text-decoration: none; border-radius: 8px;'>Go to Login</a>";
    } else {
        echo "❌ Error updating password: " . mysqli_error($conn);
    }
} else {
    // Create new admin user
    $insert = "INSERT INTO users (name, email, password, role) VALUES ('Admin', '$email', '$hashed_password', 'admin')";
    if (mysqli_query($conn, $insert)) {
        echo "✅ Admin user created successfully!<br>";
        echo "<strong>Email:</strong> admin@coffeeshop.com<br>";
        echo "<strong>Password:</strong> admin123<br><br>";
        echo "<a href='login.php' style='display: inline-block; padding: 10px 20px; background: #00704A; color: white; text-decoration: none; border-radius: 8px;'>Go to Login</a>";
    } else {
        echo "❌ Error creating admin: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
