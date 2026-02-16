<?php
// Includes the security check, session start, and database connection.
include '../includes/admin_header.php'; 

$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// Initialize variables for the Add/Edit form
$edit_id = $_GET['edit'] ?? null;
$form_action = 'add_event';
$page_title_suffix = 'Schedule New Event';
$event = [
    'title' => '',
    'description' => '',
    'event_date' => '',
    'event_type' => 'Upcoming', // Default type
    'photo_path' => '',
    'winner_details' => ''
];

// =============================================
// PHP LOGIC: Fetch event data for editing
// =============================================
if ($edit_id) {
    // Sanitize the ID
    $edit_id = (int)$edit_id;
    $sql = "SELECT * FROM tbl_events WHERE event_id = $edit_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $event = $result->fetch_assoc();
        $form_action = 'update_event';
        $page_title_suffix = 'Edit Event (ID: ' . $edit_id . ')';
    } else {
        $message = "Error: Event not found.";
        $message_type = "error";
        $edit_id = null; // Revert to list view
    }
}

// =============================================
// PHP LOGIC: Fetch all events for list view
// =============================================
$events = [];
// Order by date, newest first, regardless of type
$sql_list = "SELECT event_id, title, event_date, event_type, winner_details FROM tbl_events ORDER BY event_date DESC";
$result_list = $conn->query($sql_list);

if ($result_list) {
    while ($row = $result_list->fetch_assoc()) {
        $events[] = $row;
    }
} else {
    $error_message_list = "Database error: " . $conn->error;
}
?>

<div class="event-management-page">
    <h1 class="page-title-admin"><i class="fas fa-calendar-alt"></i> Manage Club Events</h1>
    
    <?php if ($message): ?>
        <div class="message-<?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- 1. ADD/EDIT EVENT FORM -->
    <div class="content-box">
        <h2><?php echo $page_title_suffix; ?></h2>
        
        <!-- NOTE: The form enctype="multipart/form-data" is mandatory for file uploads -->
        <form method="POST" action="process.php" class="form-vertical" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo htmlspecialchars($form_action); ?>">
            
            <?php if ($edit_id): ?>
                <input type="hidden" name="event_id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Event Title (Required)</label>
                <input type="text" id="title" name="title" class="form-control" required maxlength="200" value="<?php echo htmlspecialchars($event['title']); ?>">
            </div>
            
            <div class="form-group">
                <label for="event_date">Event Date (Required)</label>
                <!-- Use 'date' type for easy date selection -->
                <input type="date" id="event_date" name="event_date" class="form-control" required value="<?php echo htmlspecialchars($event['event_date']); ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description (Required)</label>
                <textarea id="description" name="description" rows="5" class="form-control" required><?php echo htmlspecialchars($event['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="event_type">Event Type (Required)</label>
                <select id="event_type" name="event_type" class="form-control" required>
                    <option value="Upcoming" <?php echo ($event['event_type'] == 'Upcoming') ? 'selected' : ''; ?>>Upcoming Event</option>
                    <option value="Past" <?php echo ($event['event_type'] == 'Past') ? 'selected' : ''; ?>>Past Event</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="photo_path">Event Photo (Max 2MB, JPG/PNG)</label>
                <input type="file" id="photo_path" name="photo_path" class="form-control file-input">
                <?php if ($edit_id && $event['photo_path']): ?>
                    <p class="file-info">Current Photo: <a href="<?php echo '../' . htmlspecialchars($event['photo_path']); ?>" target="_blank">View File</a> (Will be replaced if a new file is uploaded)</p>
                    <input type="hidden" name="current_photo_path" value="<?php echo htmlspecialchars($event['photo_path']); ?>">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="winner_details">Winner/Key Details (Optional - for Past Events)</label>
                <textarea id="winner_details" name="winner_details" rows="3" class="form-control" placeholder="E.g., Winners: Team Alpha. Key Speaker: Dr. XYZ."><?php echo htmlspecialchars($event['winner_details']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-calendar-plus"></i> 
                    <?php echo ($edit_id) ? 'Update Event' : 'Schedule Event'; ?>
                </button>
                
                <?php if ($edit_id): ?>
                    <a href="manage_events.php" class="btn-admin-secondary">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- 2. EVENT LIST -->
    <div class="content-box">
        <h2>All Scheduled Events (<?php echo count($events); ?> Total)</h2>
        
        <?php if (isset($error_message_list)): ?>
            <div class="message-error"><?php echo htmlspecialchars($error_message_list); ?></div>
        <?php elseif (count($events) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Winner Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $evt): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($evt['event_id']); ?></td>
                            <td><?php echo htmlspecialchars($evt['title']); ?></td>
                            <td><?php echo date('d M Y', strtotime($evt['event_date'])); ?></td>
                            <td>
                                <?php 
                                    $type_class = ($evt['event_type'] == 'Upcoming') ? 'status-active' : 'status-inactive'; 
                                    $type_icon = ($evt['event_type'] == 'Upcoming') ? 'calendar-check' : 'calendar-day'; 
                                ?>
                                <span class="<?php echo $type_class; ?>"><i class="fas fa-<?php echo $type_icon; ?>"></i> <?php echo htmlspecialchars($evt['event_type']); ?></span>
                            </td>
                            <td title="<?php echo htmlspecialchars($evt['winner_details'] ?? 'N/A'); ?>">
                                <?php echo htmlspecialchars(substr($evt['winner_details'] ?? 'N/A', 0, 50)) . ((strlen($evt['winner_details'] ?? '') > 50) ? '...' : ''); ?>
                            </td>
                            <td>
                                <!-- Edit Link -->
                                <a href="manage_events.php?edit=<?php echo htmlspecialchars($evt['event_id']); ?>" class="btn-admin-info btn-small" title="Edit Event">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <!-- Form for Deletion -->
                                <form method="POST" action="process.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to permanently delete the event: <?php echo htmlspecialchars($evt['title']); ?>? This cannot be undone and will delete the photo.');">
                                    <input type="hidden" name="action" value="delete_event">
                                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($evt['event_id']); ?>">
                                    <button type="submit" class="btn-admin-danger btn-small" title="Delete Event">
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
            <p>No events have been scheduled yet.</p>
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