<?php
include '../includes/admin_header.php'; 
include '../includes/db_connect.php'; 

// Fetch Stats
$total_members = $conn->query("SELECT COUNT(*) as count FROM tbl_students")->fetch_assoc()['count'];
$total_events = $conn->query("SELECT COUNT(*) as count FROM tbl_events")->fetch_assoc()['count'];
$total_msgs = $conn->query("SELECT COUNT(*) as count FROM tbl_contact")->fetch_assoc()['count'];
?>

<h1 class="page-title-admin">Dashboard Overview</h1>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
    <div class="content-box" style="text-align: center;">
        <i class="fas fa-users fa-3x" style="color: #3b82f6; margin-bottom: 10px;"></i>
        <h3>Total Students</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_members; ?></p>
    </div>
    <div class="content-box" style="text-align: center;">
        <i class="fas fa-calendar fa-3x" style="color: #10b981; margin-bottom: 10px;"></i>
        <h3>Total Events</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_events; ?></p>
    </div>
    <div class="content-box" style="text-align: center;">
        <i class="fas fa-envelope fa-3x" style="color: #f59e0b; margin-bottom: 10px;"></i>
        <h3>Messages</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_msgs; ?></p>
    </div>
</div>

</div> <!-- Closing container-fluid from header -->
</div> <!-- Closing main-content from header -->
</body>
</html>