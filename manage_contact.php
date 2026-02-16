<?php
// Includes the security check, session start, and database connection.
include '../includes/admin_header.php'; 

$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// =============================================
// PHP LOGIC: Fetch all contact messages
// =============================================
$messages = [];
// Order by received_date, newest first
$sql_list = "SELECT message_id, name, email, subject, message, received_date FROM tbl_contact ORDER BY received_date DESC";
$result_list = $conn->query($sql_list);

if ($result_list) {
    while ($row = $result_list->fetch_assoc()) {
        $messages[] = $row;
    }
} else {
    $error_message_list = "Database error: " . $conn->error;
}
?>

<div class="contact-management-page">
    <h1 class="page-title-admin"><i class="fas fa-envelope-open-text"></i> View Contact Messages</h1>
    
    <?php if ($message): ?>
        <div class="message-<?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php elseif (isset($error_message_list)): ?>
        <div class="message-error"><?php echo htmlspecialchars($error_message_list); ?></div>
    <?php endif; ?>

    <!-- 1. CONTACT MESSAGE LIST -->
    <div class="content-box">
        <h2>Received Messages (<?php echo count($messages); ?> Total)</h2>
        
        <?php if (count($messages) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Received</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message Preview</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr class="message-row">
                            <td><?php echo htmlspecialchars($msg['message_id']); ?></td>
                            <td><?php echo date('d M Y h:i A', strtotime($msg['received_date'])); ?></td>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                            <td><?php echo htmlspecialchars($msg['subject'] ?? 'N/A'); ?></td>
                            <!-- Preview the first 70 characters of the message -->
                            <td title="<?php echo htmlspecialchars($msg['message']); ?>">
                                <?php echo htmlspecialchars(substr($msg['message'], 0, 70)) . (strlen($msg['message']) > 70 ? '...' : ''); ?>
                            </td>
                            <td>
                                <!-- View Button (could trigger a modal in a more advanced app) -->
                                <button type="button" class="btn-admin-info btn-small" onclick="viewFullMessage(<?php echo htmlspecialchars(json_encode($msg)); ?>)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                
                                <!-- Form for Deletion -->
                                <form method="POST" action="process.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete the message from <?php echo htmlspecialchars($msg['name']); ?>?');">
                                    <input type="hidden" name="action" value="delete_contact_message">
                                    <input type="hidden" name="message_id" value="<?php echo htmlspecialchars($msg['message_id']); ?>">
                                    <button type="submit" class="btn-admin-danger btn-small" title="Delete Message">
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
            <p>You currently have no messages in your contact inbox.</p>
        <?php endif; ?>
    </div>
    
    <!-- 2. MODAL FOR VIEWING FULL MESSAGE CONTENT (Requires simple JS/CSS) -->
    <div id="messageModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Full Message</h3>
                <span class="close-btn" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p><strong>From:</strong> <span id="modal-name"></span> (<span id="modal-email"></span>)</p>
                <p><strong>Subject:</strong> <span id="modal-subject"></span></p>
                <p><strong>Received:</strong> <span id="modal-date"></span></p>
                <hr>
                <p><strong>Message:</strong></p>
                <div id="modal-message-text" class="full-message-text"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
    
    <!-- JavaScript to handle the modal display -->
    <script>
        function viewFullMessage(msg) {
            document.getElementById('modal-name').textContent = msg.name;
            document.getElementById('modal-email').textContent = msg.email;
            document.getElementById('modal-subject').textContent = msg.subject || 'N/A';
            
            // Format date for better readability (assuming msg.received_date is a MySQL timestamp string)
            const date = new Date(msg.received_date);
            const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            document.getElementById('modal-date').textContent = date.toLocaleDateString('en-US', options);
            
            document.getElementById('modal-message-text').textContent = msg.message;
            document.getElementById('messageModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('messageModal').style.display = 'none';
        }
    </script>
    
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