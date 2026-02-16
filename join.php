<?php 
include 'includes/db_connect.php'; 
include 'includes/header.php'; 

$msg = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') $msg = "<div class='message-success' style='color: green; margin-bottom: 15px;'>Registration successful!</div>";
    if ($_GET['status'] == 'error') $msg = "<div class='message-error' style='color: red; margin-bottom: 15px;'>Registration failed. Email might already exist.</div>";
}
?>

<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">Join the CS Club</h1>
    </div>
</section>

<section class="join-section section-padded">
    <div class="container">
        <div class="membership-form-container" style="max-width: 600px; margin: 0 auto;">
            <h2>Registration Form</h2>
            <?php echo $msg; ?>
            
            <form action="admin/process.php" method="POST" class="main-form">
                <input type="hidden" name="action" value="register_student">
                
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Phone:</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="form-group">
                    <label>Course:</label>
                    <select name="course" class="form-control" required>
                        <option value="BCA 1st Sem">BCA 1st Sem</option>
                        <option value="BCA 2nd Sem">BCA 2nd Sem</option>
                        <option value="BCA 3rd Sem">BCA 3rd Sem</option>
                        <option value="BCA 4th Sem">BCA 4th Sem</option>
                        <option value="BCA 5th Sem">BCA 5th Sem</option>
                        <option value="BCA 6th Sem">BCA 6th Sem</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>