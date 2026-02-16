<?php
// admin/reset_password.php
// Run this file once to reset the admin password to 'admin'

require_once __DIR__ . '/../includes/db_connect.php';

// 1. The new password you want to use
$new_password_plain = 'admin'; 

// 2. Hash it securely
$new_password_hash = password_hash($new_password_plain, PASSWORD_DEFAULT);

// 3. Update the database
$username = 'admin';
$sql = "UPDATE tbl_admin SET password = '$new_password_hash' WHERE username = '$username'";

if ($conn->query($sql) === TRUE) {
    echo "<h1>Success!</h1>";
    echo "<p>Password for user '<strong>$username</strong>' has been reset to: <strong>$new_password_plain</strong></p>";
    echo "<p><a href='index.php'>Go to Login Page</a></p>";
} else {
    echo "Error updating record: " . $conn->error;
}
?>