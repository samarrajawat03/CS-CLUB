<?php 
include 'includes/db_connect.php'; 
include 'includes/header.php'; 
?>

<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">Official Club Announcements</h1>
        <p class="section-subtitle">Stay informed on important deadlines and schedules.</p>
    </div>
</section>

<section class="announcements-full-list section-padded">
    <div class="container">
        <h2>All Updates</h2>
        
        <?php
        $sql = "SELECT * FROM tbl_announcements ORDER BY post_date DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $status_class = ($row['is_active']) ? 'text-success' : 'text-danger';
                $status_text = ($row['is_active']) ? 'Active' : 'Archived';
                ?>
                <article class="announcement-item" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px;">
                    <header class="announcement-header" style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                        <h3 class="announcement-title" style="margin:0; color: #333;"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <span class="announcement-meta" style="font-size: 0.9rem; color: #666;">
                            <i class="fas fa-calendar-day"></i> <?php echo date('M d, Y', strtotime($row['post_date'])); ?> | 
                            <span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </span>
                    </header>
                    <div class="announcement-content">
                        <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                    </div>
                </article>
                <?php
            }
        } else {
            echo '<p>No announcements found.</p>';
        }
        ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>