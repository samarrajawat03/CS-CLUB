<?php
// admin/process.php

// 1. ROBUST DATABASE & SESSION LOADING
// Use __DIR__ to ensure we find the file correctly.
require_once __DIR__ . '/../includes/db_connect.php';

// Check if connection loaded
if (!isset($conn)) {
    die("Critical Error: Database connection failed in process.php. Check includes/db_connect.php");
}

// 2. REQUEST METHOD CHECK
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

// Check for the action parameter
$action = $_POST['action'] ?? '';
$redirect_url = 'dashboard.php'; // Default redirect

// =============================================
// Helper Functions
// =============================================

function sanitize_input($conn, $data) {
    return $conn->real_escape_string(trim($data));
}

function delete_file($file_path) {
    $server_path = '../' . $file_path;
    if ($file_path && file_exists($server_path) && is_file($server_path)) {
        return unlink($server_path);
    }
    return true;
}

function upload_file($file_key, $target_sub_dir, $max_size = 2097152, $allowed_types = ['image/jpeg', 'image/png']) {
    global $conn;
    
    if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => "File upload error code: " . ($_FILES[$file_key]['error'] ?? 'Unknown')];
    }
    
    $file = $_FILES[$file_key];
    $target_dir = '../uploads/' . trim($target_sub_dir, '/');
    
    if ($file['size'] > $max_size) return ['success' => false, 'message' => "File size exceeds 2MB limit."];
    if (!in_array($file['type'], $allowed_types)) return ['success' => false, 'message' => "Invalid file type. Only JPG/PNG allowed."];
    
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $new_file_name = uniqid('upload_', true) . '.' . $file_ext;
    $target_file = $target_dir . '/' . $new_file_name;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'path' => 'uploads/' . trim($target_sub_dir, '/') . '/' . $new_file_name];
    } else {
        return ['success' => false, 'message' => "Failed to move uploaded file."];
    }
}

// =============================================
// Security Check: Public vs. Admin Actions
// =============================================

$public_actions = ['submit_contact', 'register_student'];

// If action is NOT public AND user is NOT logged in -> Redirect to Login
if (!in_array($action, $public_actions) && (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true)) {
    // Debugging: Uncomment the next line if you still get redirected to login unexpectedly
    // die("Session lost. Admin logged in: " . (isset($_SESSION['admin_logged_in']) ? 'Yes' : 'No'));
    header("Location: index.php");
    exit();
}

// =============================================
// Main Action Handler
// =============================================

switch ($action) {

    // --- PUBLIC ACTIONS ---
    case 'submit_contact':
        $redirect_url = '../contact.php';
        $name = sanitize_input($conn, $_POST['name'] ?? '');
        $email = sanitize_input($conn, $_POST['email'] ?? '');
        $subject = sanitize_input($conn, $_POST['subject'] ?? '');
        $message_text = sanitize_input($conn, $_POST['message'] ?? '');

        if ($conn->query("INSERT INTO tbl_contact (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message_text')")) {
            $redirect_url .= "?status=success";
        } else {
            $redirect_url .= "?status=error";
        }
        break;

    case 'register_student':
        $redirect_url = '../join.php';
        $full_name = sanitize_input($conn, $_POST['full_name'] ?? '');
        $email = sanitize_input($conn, $_POST['email'] ?? '');
        $phone = sanitize_input($conn, $_POST['phone'] ?? '');
        $course = sanitize_input($conn, $_POST['course'] ?? '');

        // Check duplicate
        if ($conn->query("SELECT email FROM tbl_students WHERE email = '$email'")->num_rows > 0) {
            $redirect_url .= "?status=error"; 
        } else {
            if ($conn->query("INSERT INTO tbl_students (full_name, email, phone, course) VALUES ('$full_name', '$email', '$phone', '$course')")) {
                $redirect_url .= "?status=success";
            } else {
                $redirect_url .= "?status=error";
            }
        }
        break;

    // --- ADMIN ACTIONS ---

    case 'add_announcement':
    case 'update_announcement':
        $redirect_url = 'manage_announcements.php';
        $id = (int)($_POST['announcement_id'] ?? 0);
        $title = sanitize_input($conn, $_POST['title'] ?? '');
        $content = sanitize_input($conn, $_POST['content'] ?? '');
        $is_active = (int)($_POST['is_active'] ?? 0);

        if ($action == 'add_announcement') {
            $sql = "INSERT INTO tbl_announcements (title, content, is_active) VALUES ('$title', '$content', $is_active)";
        } else {
            $sql = "UPDATE tbl_announcements SET title = '$title', content = '$content', is_active = $is_active WHERE announcement_id = $id";
        }

        if ($conn->query($sql)) {
            $_SESSION['message'] = "Announcement saved successfully.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        break;

    case 'delete_announcement':
        $redirect_url = 'manage_announcements.php';
        $id = (int)$_POST['announcement_id'];
        $conn->query("DELETE FROM tbl_announcements WHERE announcement_id = $id");
        $_SESSION['message'] = "Announcement deleted.";
        $_SESSION['message_type'] = "success";
        break;

    case 'add_event':
    case 'update_event':
        $redirect_url = 'manage_events.php';
        $id = (int)($_POST['event_id'] ?? 0);
        $title = sanitize_input($conn, $_POST['title'] ?? '');
        $desc = sanitize_input($conn, $_POST['description'] ?? '');
        $date = sanitize_input($conn, $_POST['event_date'] ?? '');
        $type = sanitize_input($conn, $_POST['event_type'] ?? '');
        $winner = sanitize_input($conn, $_POST['winner_details'] ?? '');
        
        $photo_path = $_POST['current_photo_path'] ?? '';
        
        // Handle Upload
        if (isset($_FILES['photo_path']) && $_FILES['photo_path']['error'] === UPLOAD_ERR_OK) {
            $up = upload_file('photo_path', 'events');
            if ($up['success']) {
                $photo_path = $up['path'];
            } else {
                $_SESSION['message'] = $up['message'];
                $_SESSION['message_type'] = "error";
                break; // Stop execution
            }
        }

        if ($action == 'add_event') {
            $sql = "INSERT INTO tbl_events (title, description, event_date, event_type, winner_details, photo_path) VALUES ('$title', '$desc', '$date', '$type', '$winner', '$photo_path')";
        } else {
            $sql = "UPDATE tbl_events SET title='$title', description='$desc', event_date='$date', event_type='$type', winner_details='$winner', photo_path='$photo_path' WHERE event_id=$id";
        }

        if ($conn->query($sql)) {
            $_SESSION['message'] = "Event saved successfully.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        break;

    case 'delete_event':
        $redirect_url = 'manage_events.php';
        $id = (int)$_POST['event_id'];
        $conn->query("DELETE FROM tbl_events WHERE event_id = $id");
        $_SESSION['message'] = "Event deleted.";
        $_SESSION['message_type'] = "success";
        break;

    // Add similar blocks for Gallery, Team, Students, Contact as per previous logic if needed...
    
    default:
        $_SESSION['message'] = "Action not recognized.";
        $_SESSION['message_type'] = "error";
}

$conn->close();
header("Location: $redirect_url");
exit();
?>
