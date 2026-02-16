<?php
// includes/admin_header.php
// This file is included by all manage_*.php files in the admin folder
// It handles session checks, DATABASE CONNECTION, and the HTML sidebar/layout

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. DATABASE CONNECTION (FIX: Added this line so $conn is available everywhere)
require_once __DIR__ . '/db_connect.php';

// 2. Security Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // If not logged in, redirect to login page (adjusting path since we are in includes folder)
    header("Location: ../admin/index.php");
    exit();
}

// Determine active page for sidebar highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | CS Club</title>
    <!-- Admin CSS -->
    <link rel="stylesheet" href="../css/admin.css"> 
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Embed basic admin styles here to ensure it works without external css file initially */
        :root { --admin-primary: #0f172a; --admin-accent: #3b82f6; --admin-bg: #f1f5f9; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; background: var(--admin-bg); }
        .sidebar { width: 250px; background: var(--admin-primary); color: white; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-brand { padding: 20px; font-size: 1.5rem; font-weight: bold; border-bottom: 1px solid #334155; color: white; text-decoration: none; }
        .sidebar-menu { padding: 20px 10px; flex-grow: 1; }
        .sidebar-menu a { display: block; padding: 12px 15px; color: #94a3b8; text-decoration: none; border-radius: 6px; margin-bottom: 5px; transition: 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #1e293b; color: white; border-left: 4px solid var(--admin-accent); }
        .main-content { flex-grow: 1; overflow-y: auto; padding: 30px; }
        .content-box { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .page-title-admin { margin-bottom: 25px; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        
        /* Table Styles */
        .table-responsive { overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .data-table th, .data-table td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .data-table th { background: #f8fafc; color: #475569; font-weight: 600; }
        
        /* Form Styles */
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; margin-top: 5px; margin-bottom: 15px; }
        .btn-admin-primary { background: var(--admin-accent); color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
        .btn-admin-danger { background: #ef4444; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-admin-info { background: #3b82f6; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
        .message-success { background: #dcfce7; color: #166534; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .message-error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="../index.php" class="sidebar-brand" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="manage_announcements.php" class="<?php echo ($current_page == 'manage_announcements.php') ? 'active' : ''; ?>"><i class="fas fa-bullhorn"></i> Announcements</a>
            <a href="manage_events.php" class="<?php echo ($current_page == 'manage_events.php') ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Events</a>
            <a href="manage_gallery.php" class="<?php echo ($current_page == 'manage_gallery.php') ? 'active' : ''; ?>"><i class="fas fa-images"></i> Gallery</a>
            <a href="manage_team.php" class="<?php echo ($current_page == 'manage_team.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Team</a>
            <a href="manage_students.php" class="<?php echo ($current_page == 'manage_students.php') ? 'active' : ''; ?>"><i class="fas fa-user-graduate"></i> Students</a>
            <a href="manage_contact.php" class="<?php echo ($current_page == 'manage_contact.php') ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Messages</a>
            <hr style="border-color: #334155; margin: 15px 0;">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-content">
        <div class="container-fluid">