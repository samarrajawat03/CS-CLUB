<?php 
include 'includes/db_connect.php'; 
include 'includes/header.php'; 
?>

<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">Meet the Team</h1>
        <p class="section-subtitle">The people behind the code.</p>
    </div>
</section>

<section class="team-list section-padded">
    <div class="container">
        <div class="team-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px;">
            <?php
            // Fetch all team members sorted by display order
            $sql = "SELECT * FROM tbl_team ORDER BY display_order ASC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="team-member-card" style="text-align: center; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
                        <div class="member-photo" style="width: 120px; height: 120px; margin: 0 auto 15px; border-radius: 50%; overflow: hidden; background: #eee;">
                            <?php if($row['photo_path']): ?>
                                <img src="<?php echo htmlspecialchars($row['photo_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-user fa-3x" style="line-height: 120px; color: #ccc;"></i>
                            <?php endif; ?>
                        </div>
                        <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p style="color: var(--primary-color); font-weight: bold; margin-bottom: 10px;"><?php echo htmlspecialchars($row['role']); ?></p>
                        <?php if($row['social_link']): ?>
                            <a href="<?php echo htmlspecialchars($row['social_link']); ?>" target="_blank" style="color: #3b82f6;"><i class="fab fa-linkedin"></i> Profile</a>
                        <?php endif; ?>
                    </div>
                    <?php
                }
            } else {
                echo '<p>Team members not added yet.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>