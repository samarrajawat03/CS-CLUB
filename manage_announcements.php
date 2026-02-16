<?php
// Includes the security check, session start, and database connection.
include '../includes/admin_header.php'; 

$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// Initialize variables for the Add/Edit form
$edit_id = $_GET['edit'] ?? null;
$form_action = 'add_announcement';
$page_title_suffix = 'Add New Announcement';
$announcement = [
    'title' => '',
    'content' => '',
    'is_active' => 1 // Default to active
];

// =============================================
// PHP LOGIC: Fetch announcement data for editing
// =============================================
if ($edit_id) {
    // Sanitize the ID
    $edit_id = (int)$edit_id;
    $sql = "SELECT announcement_id, title, content, is_active FROM tbl_announcements WHERE announcement_id = $edit_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $announcement = $result->fetch_assoc();
        $form_action = 'update_announcement';
        $page_title_suffix = 'Edit Announcement (ID: ' . $edit_id . ')';
    } else {
        $message = "Error: Announcement not found.";
        $message_type = "error";
        $edit_id = null; // Revert to list view
    }
}

// =============================================
// PHP LOGIC: Fetch all announcements for list view
// =============================================
$announcements = [];
$sql_list = "SELECT announcement_id, title, post_date, is_active FROM tbl_announcements ORDER BY post_date DESC";
$result_list = $conn->query($sql_list);

if ($result_list) {
    while ($row = $result_list->fetch_assoc()) {
        $announcements[] = $row;
    }
} else {
    $error_message_list = "Database error: " . $conn->error;
}
?>

<div class="announcement-management-page">
    <h1 class="page-title-admin"><i class="fas fa-bullhorn"></i> Manage Club Announcements</h1>
    
    <?php if ($message): ?>
        <div class="message-<?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- 1. ADD/EDIT ANNOUNCEMENT FORM -->
    <div class="content-box">
        <h2><?php echo $page_title_suffix; ?></h2>
        
        <form method="POST" action="process.php" class="form-vertical">
            <input type="hidden" name="action" value="<?php echo htmlspecialchars($form_action); ?>">
            
            <?php if ($edit_id): ?>
                <input type="hidden" name="announcement_id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Title (Max 255 chars)</label>
                <input type="text" id="title" name="title" class="form-control" required maxlength="255" value="<?php echo htmlspecialchars($announcement['title']); ?>">
            </div>
            
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" rows="8" class="form-control" required><?php echo htmlspecialchars($announcement['content']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="is_active">Status</label>
                <select id="is_active" name="is_active" class="form-control">
                    <option value="1" <?php echo ($announcement['is_active'] == 1) ? 'selected' : ''; ?>>Active (Show on Website)</option>
                    <option value="0" <?php echo ($announcement['is_active'] == 0) ? 'selected' : ''; ?>>Inactive (Hide from Website)</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> 
                    <?php echo ($edit_id) ? 'Update Announcement' : 'Publish Announcement'; ?>
                </button>
                
                <?php if ($edit_id): ?>
                    <a href="manage_announcements.php" class="btn-admin-secondary">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- 2. ANNOUNCEMENT LIST -->
    <div class="content-box">
        <h2>Published Announcements (<?php echo count($announcements); ?> Total)</h2>
        
        <?php if (isset($error_message_list)): ?>
            <div class="message-error"><?php echo htmlspecialchars($error_message_list); ?></div>
        <?php elseif (count($announcements) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Date Posted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $ann): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ann['announcement_id']); ?></td>
                            <td><?php echo htmlspecialchars($ann['title']); ?></td>
                            <td><?php echo date('d M Y h:i A', strtotime($ann['post_date'])); ?></td>
                            <td>
                                <?php if ($ann['is_active'] == 1): ?>
                                    <span class="status-active"><i class="fas fa-check-circle"></i> Active</span>
                                <?php else: ?>
                                    <span class="status-inactive"><i class="fas fa-times-circle"></i> Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Edit Link -->
                                <a href="manage_announcements.php?edit=<?php echo htmlspecialchars($ann['announcement_id']); ?>" class="btn-admin-info btn-small" title="Edit Announcement">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <!-- Form for Deletion -->
                                <form method="POST" action="process.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently delete the announcement: <?php echo htmlspecialchars($ann['title']); ?>?');">
                                    <input type="hidden" name="action" value="delete_announcement">
                                    <input type="hidden" name="announcement_id" value="<?php echo htmlspecialchars($ann['announcement_id']); ?>">
                                    <button type="submit" class="btn-admin-danger btn-small" title="Delete Announcement">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No announcements have been published yet.</p>
        <?php endif; ?>
    </div>

</div>

<?php
// Close the page content wrapper and the admin wrapper div opened in admin_header.php
?>
            </div> 
        </div> 
    </div>
    <!-- Link to admin JavaScript -->
    <script src="../js/admin.js"></script>
</body>
</html>