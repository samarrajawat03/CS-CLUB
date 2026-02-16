<?php 
include 'includes/db_connect.php'; 
include 'includes/header.php'; 

// Check for status messages from process.php
$msg = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') $msg = "<div class='message-success' style='color: green; margin-bottom: 15px;'>Message sent successfully!</div>";
    if ($_GET['status'] == 'error') $msg = "<div class='message-error' style='color: red; margin-bottom: 15px;'>Failed to send message.</div>";
}
?>

<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">Get in Touch</h1>
    </div>
</section>

<section class="contact-section section-padded">
    <div class="container">
        <div class="contact-form-container" style="max-width: 600px; margin: 0 auto;">
            <h2>Send Us a Message</h2>
            <?php echo $msg; ?>
            <!-- Note the Action points to Admin Process -->
            <form action="admin/process.php" method="POST" class="main-form">
                <input type="hidden" name="action" value="submit_contact">
                
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Subject:</label>
                    <input type="text" name="subject" class="form-control">
                </div>
                <div class="form-group">
                    <label>Message:</label>
                    <textarea name="message" rows="5" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>