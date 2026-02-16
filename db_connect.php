<?php
// includes/db_connect.php

// 1. Start Session (Required for Login & Messages)
// We check if a session is already active to prevent errors
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Database Credentials
$db_servername = "localhost";
$db_port = 3307;             // UPDATED: Using Port 3307 as seen in your screenshot
$db_username = "root";       // Default XAMPP username
$db_password = "";           // Default XAMPP password (empty)
$db_name = "cs_club_db";     // Your database name

// 3. Create connection (Object-Oriented Style)
// The port must be the 5th argument, NOT part of the servername string
$conn = new mysqli($db_servername, $db_username, $db_password, $db_name, $db_port);

// 4. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>