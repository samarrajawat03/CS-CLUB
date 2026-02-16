<?php
// Note: db_connect.php (if included before this) should handle session_start().
// We include a check here just in case this file is used standalone for testing.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS Club | Official Website</title>

    <!-- Link to the main stylesheet -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Link Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="light-theme">
    <header class="main-header">
        <div class="container">
            <!-- Logo/Site Title -->
            <a href="index.php" class="logo">CS Club</a>
            
            <!-- Primary Navigation -->
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="team.php">Team</a></li>
                    <li><a href="announcements.php">Announcements</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="join.php" class="btn btn-primary">Join Us</a></li>
                </ul>
            </nav>
            
            <!-- Utility Buttons -->
            <div class="nav-utility">
                <button id="dark-mode-toggle" class="icon-btn" aria-label="Toggle Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>
                <button id="menu-toggle" class="icon-btn" aria-label="Toggle Mobile Menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <main id="main-content">