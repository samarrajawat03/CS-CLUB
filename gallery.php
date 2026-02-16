<?php 
include 'includes/db_connect.php'; 
include 'includes/header.php'; 
?>

<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">Gallery</h1>
        <p class="section-subtitle">Moments from our events and workshops.</p>
    </div>
</section>

<section class="gallery-section section-padded">
    <div class="container">
        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
            <?php
            $sql = "SELECT * FROM tbl_gallery ORDER BY upload_date DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="gallery-item" style="border: 1px solid #eee; border-radius: 8px; overflow: hidden;">
                        <div class="media-container" style="height: 200px; overflow: hidden; background: #000; display: flex; align-items: center; justify-content: center;">
                            <?php if ($row['media_type'] == 'Image'): ?>
                                <img src="<?php echo htmlspecialchars($row['file_path']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: // Video ?>
                                <iframe width="100%" height="100%" src="<?php echo str_replace("watch?v=", "embed/", htmlspecialchars($row['file_path'])); ?>" frameborder="0" allowfullscreen></iframe>
                            <?php endif; ?>
                        </div>
                        <div class="media-caption" style="padding: 15px;">
                            <h3 style="font-size: 1.1rem; margin-bottom: 5px;"><?php echo htmlspecialchars($row['title']); ?></h3>
                            <span class="upload-date" style="font-size: 0.8rem; color: #888;"><?php echo date('M d, Y', strtotime($row['upload_date'])); ?></span>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p>No media in gallery yet.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>