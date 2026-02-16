<?php 
include 'includes/db_connect.php'; 
include 'includes/header.php'; 
?>

<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">Club Events & Workshops</h1>
        <p class="section-subtitle">Upcoming hackathons, tech talks, and project deadlines.</p>
    </div>
</section>

<!-- UPCOMING EVENTS -->
<section class="events-list section-padded">
    <div class="container">
        <h2 class="section-heading">Upcoming Events <i class="fas fa-calendar-check icon-primary"></i></h2>
        <div class="events-grid upcoming-events" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php
            $sql = "SELECT * FROM tbl_events WHERE event_type = 'Upcoming' ORDER BY event_date ASC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $img = $row['photo_path'] ? $row['photo_path'] : 'images/default_event.jpg';
                    ?>
                    <div class="event-card" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <div class="event-image-placeholder" style="height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <?php if($row['photo_path']): ?>
                                <img src="<?php echo htmlspecialchars($row['photo_path']); ?>" alt="Event" style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <i class="fas fa-calendar fa-4x" style="color:#aaa;"></i>
                            <?php endif; ?>
                        </div>
                        <div class="event-content" style="padding: 20px;">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <div class="event-date" style="color: #666; margin-bottom: 10px;">
                                <i class="fas fa-clock"></i> <?php echo date('M d, Y', strtotime($row['event_date'])); ?>
                            </div>
                            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p>No upcoming events scheduled.</p>';
            }
            ?>
        </div>

        <div class="divider" style="margin: 50px 0; border-top: 1px solid #eee;"></div>

        <!-- PAST EVENTS -->
        <h2 class="section-heading">Past Events <i class="fas fa-history"></i></h2>
        <div class="events-grid past-events" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php
            $sql = "SELECT * FROM tbl_events WHERE event_type = 'Past' ORDER BY event_date DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="event-card past" style="background: #f9f9f9; border-radius: 10px; overflow: hidden;">
                        <div class="event-content" style="padding: 20px;">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <div class="event-date">
                                <i class="fas fa-calendar"></i> Held: <?php echo date('M d, Y', strtotime($row['event_date'])); ?>
                            </div>
                            <?php if($row['winner_details']): ?>
                                <div class="winner-info" style="background: #e0f2fe; padding: 10px; border-radius: 4px; margin: 10px 0; font-size: 0.9em;">
                                    <strong>Highlights:</strong> <?php echo htmlspecialchars($row['winner_details']); ?>
                                </div>
                            <?php endif; ?>
                            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p>No past events recorded.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>