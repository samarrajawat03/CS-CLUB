<?php
// Includes the security check, session start, and database connection.
include '../includes/admin_header.php'; 

$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// Initialize variables for the Add/Edit form
$edit_id = $_GET['edit'] ?? null;
$form_action = 'add_team_member';
$page_title_suffix = 'Add New Team Member';
$member = [
    'name' => '',
    'role' => '',
    'photo_path' => '',
    'social_link' => '',
    'display_order' => 0 // Default to 0, admin can set priority
];

// =============================================
// PHP LOGIC: Fetch member data for editing
// =============================================
if ($edit_id) {
    // Sanitize the ID
    $edit_id = (int)$edit_id;
    $sql = "SELECT * FROM tbl_team WHERE member_id = $edit_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $member = $result->fetch_assoc();
        $form_action = 'update_team_member';
        $page_title_suffix = 'Edit Team Member (ID: ' . $edit_id . ')';
    } else {
        $message = "Error: Team member not found.";
        $message_type = "error";
        $edit_id = null; // Revert to list view
    }
}

// =============================================
// PHP LOGIC: Fetch all team members for list view
// =============================================
$team_members = [];
// Order by display_order for easier management
$sql_list = "SELECT member_id, name, role, photo_path, social_link, display_order FROM tbl_team ORDER BY display_order ASC, member_id ASC";
$result_list = $conn->query($sql_list);

if ($result_list) {
    while ($row = $result_list->fetch_assoc()) {
        $team_members[] = $row;
    }
} else {
    $error_message_list = "Database error: " . $conn->error;
}
?>

<div class="team-management-page">
    <h1 class="page-title-admin"><i class="fas fa-users"></i> Manage Club Team Members</h1>
    
    <?php if ($message): ?>
        <div class="message-<?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- 1. ADD/EDIT TEAM MEMBER FORM -->
    <div class="content-box">
        <h2><?php echo $page_title_suffix; ?></h2>
        
        <!-- NOTE: enctype="multipart/form-data" is essential for photo uploads -->
        <form method="POST" action="process.php" class="form-vertical" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo htmlspecialchars($form_action); ?>">
            
            <?php if ($edit_id): ?>
                <input type="hidden" name="member_id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="name">Full Name (Required)</label>
                <input type="text" id="name" name="name" class="form-control" required maxlength="150" value="<?php echo htmlspecialchars($member['name']); ?>">
            </div>
            
            <div class="form-group">
                <label for="role">Role/Designation (Required)</label>
                <input type="text" id="role" name="role" class="form-control" required maxlength="100" placeholder="E.g., President, Technical Coordinator, Faculty Advisor" value="<?php echo htmlspecialchars($member['role']); ?>">
            </div>

            <div class="form-group">
                <label for="display_order">Display Order (Lower number = Higher up)</label>
                <input type="number" id="display_order" name="display_order" class="form-control" value="<?php echo htmlspecialchars($member['display_order']); ?>" min="0">
                <small class="text-secondary">Use this number to control the order members appear on the public `team.php` page.</small>
            </div>
            
            <div class="form-group">
                <label for="photo_path">Member Photo (Max 2MB, JPG/PNG)</label>
                <input type="file" id="photo_path" name="photo_path" class="form-control file-input">
                <?php if ($edit_id && $member['photo_path']): ?>
                    <p class="file-info">Current Photo: <a href="<?php echo '../' . htmlspecialchars($member['photo_path']); ?>" target="_blank">View File</a> (Will be replaced if a new file is uploaded)</p>
                    <input type="hidden" name="current_photo_path" value="<?php echo htmlspecialchars($member['photo_path']); ?>">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="social_link">Social Media Link (Optional)</label>
                <input type="url" id="social_link" name="social_link" class="form-control" maxlength="255" placeholder="E.g., https://linkedin.com/in/..." value="<?php echo htmlspecialchars($member['social_link']); ?>">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> 
                    <?php echo ($edit_id) ? 'Update Member' : 'Add Member'; ?>
                </button>
                
                <?php if ($edit_id): ?>
                    <a href="manage_team.php" class="btn-admin-secondary">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- 2. TEAM MEMBER LIST -->
    <div class="content-box">
        <h2>Current Team Members (<?php echo count($team_members); ?> Total)</h2>
        
        <?php if (isset($error_message_list)): ?>
            <div class="message-error"><?php echo htmlspecialchars($error_message_list); ?></div>
        <?php elseif (count($team_members) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Photo</th>
                            <th>Social Link</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($team_members as $mem): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($mem['display_order']); ?></td>
                            <td><?php echo htmlspecialchars($mem['member_id']); ?></td>
                            <td><?php echo htmlspecialchars($mem['name']); ?></td>
                            <td><?php echo htmlspecialchars($mem['role']); ?></td>
                            <td>
                                <?php if ($mem['photo_path']): ?>
                                    <a href="<?php echo '../' . htmlspecialchars($mem['photo_path']); ?>" target="_blank" title="View Photo">
                                        <i class="fas fa-image"></i>
                                    </a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($mem['social_link']): ?>
                                    <a href="<?php echo htmlspecialchars($mem['social_link']); ?>" target="_blank" title="View Profile">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Edit Link -->
                                <a href="manage_team.php?edit=<?php echo htmlspecialchars($mem['member_id']); ?>" class="btn-admin-info btn-small" title="Edit Member">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <!-- Form for Deletion -->
                                <form method="POST" action="process.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently delete team member <?php echo htmlspecialchars($mem['name']); ?>? This will also delete their photo.');">
                                    <input type="hidden" name="action" value="delete_team_member">
                                    <input type="hidden" name="member_id" value="<?php echo htmlspecialchars($mem['member_id']); ?>">
                                    <button type="submit" class="btn-admin-danger btn-small" title="Delete Member">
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
            <p>No team members have been added yet.</p>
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