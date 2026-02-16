<?php
// Include the database connection file to ensure session_start() is called
// and any necessary configuration is loaded.
include '../includes/db_connect.php'; 

// 1. Unset all session variables associated with the current session
$_SESSION = array();

// 2. Destroy the session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// 3. Redirect the user to the admin login page
header("Location: index.php");
exit();
?>