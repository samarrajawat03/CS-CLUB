<?php
// Includes the security check, session start, and database connection.
include '../includes/admin_header.php'; 

$message = $_SESSION['message'] ?? '';
$message_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// =============================================
// PHP LOGIC: Fetch all students
// =============================================
$students = [];
$sql = "SELECT student_id, full_name, email, phone, course, join_date FROM tbl_students ORDER BY join_date DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
} else {
    // Handle database error
    $error_message = "Database error: " . $conn->error;
}
?>

<div class="student-management-page">
    <h1 class="page-title-admin"><i class="fas fa-user-graduate"></i> Manage Registered Students</h1>
    
    <?php if ($message): ?>
        <div class="message-<?php echo htmlspecialchars($message_type); ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php elseif (isset($error_message)): ?>
        <div class="message-error"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <div class="content-box">
        <h2>Student List (<?php echo count($students); ?> Total)</h2>
        
        <?php if (count($students) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course/Sem</th>
                            <th>Join Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($student['course']); ?></td>
                            <td><?php echo date('d M Y', strtotime($student['join_date'])); ?></td>
                            <td>
                                <!-- Form for Deletion -->
                                <form method="POST" action="process.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete the registration for <?php echo htmlspecialchars($student['full_name']); ?>?');">
                                    <input type="hidden" name="action" value="delete_student">
                                    <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student['student_id']); ?>">
                                    <button type="submit" class="btn-admin-danger btn-small" title="Delete Student">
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
            <p>No students have registered yet via the "Join Us" form.</p>
        <?php endif; ?>
    </div>
    
    <!-- Manual Add Feature (Quickly adding a student from the admin side, if needed) -->
    <div class="content-box">
        <h2><i class="fas fa-user-plus"></i> Manually Add Student</h2>
        <form method="POST" action="process.php" class="form-horizontal">
            <input type="hidden" name="action" value="add_student">
            
            <div class="form-group">
                <label for="new_full_name">Full Name (Required)</label>
                <input type="text" id="new_full_name" name="full_name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="new_email">Email (Required)</label>
                <input type="email" id="new_email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="new_phone">Phone Number (Optional)</label>
                <input type="text" id="new_phone" name="phone" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="new_course">Course/Semester (Required)</label>
                <!-- Reuse the options from the public join form -->
                <select id="new_course" name="course" class="form-control" required>
                    <option value="" disabled selected>Select Course & Semester</option>
                    <option value="BCA 1st Sem">BCA 1st Sem</option>
                    <option value="BCA 2nd Sem">BCA 2nd Sem</option>
                    <option value="BCA 3rd Sem">BCA 3rd Sem</option>
                    <option value="BCA 4th Sem">BCA 4th Sem</option>
                    <option value="BCA 5th Sem">BCA 5th Sem</option>
                    <option value="BCA 6th Sem">BCA 6th Sem</option>
                    <option value="MCA 1st Year">MCA 1st Year</option>
                    <option value="MCA 2nd Year">MCA 2nd Year</option>
                </select>
            </div>
            
            <button type="submit" class="btn-admin-primary">Add Student</button>
        </form>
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