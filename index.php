<?php 
// Include the database connection file first (assuming it starts the session)
include 'includes/db_connect.php'; 

// Include the header file which contains the opening HTML and navigation
include 'includes/header.php'; 
?>

<!-- <!-- ============================================== -->
<!-- 1. HERO SECTION -->
<!-- ============================================== -->
<section class="hero-section" style="position: relative;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        
        <div class="hero-content">
            <h1>Ignite Your Future in Computer Science.</h1>
            <p class="subtitle">The official hub for BCA students to learn, collaborate, and innovate through technology.</p>
            <div class="hero-actions">
                <a href="join.php" class="btn btn-primary btn-large">Join the Club Today <i class="fas fa-arrow-right"></i></a>
                <a href="events.php" class="btn btn-secondary btn-large">See Upcoming Events</a>
            </div>
        </div>

        <!-- NEW IMAGE WITH ANIMATION -->
        <div class="hero-image" 
             style="width: 350px; text-align: center; opacity: 0; transform: translateY(30px); transition: all 1s ease;">
            <img src="https://prestigegwl.org/img/logo-new-home.png" 
                 alt="CS Club Image" 
                 style="width: 100%; border-radius: 10px;">
        </div>

    </div>
</section>

<!-- Inline Animation Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const img = document.querySelector(".hero-image");
    setTimeout(() => {
        img.style.opacity = "1";
        img.style.transform = "translateY(0px)";
    }, 300);
});
</script>

<!-- ============================================== -->
<!-- 2. ANNOUNCEMENTS PREVIEW -->
<!-- ============================================== -->
<section class="announcements-preview section-padded">
    <div class="container">
        <h2>Latest Announcements</h2>
        <div class="announcements-grid">
            
            <?php

            ?>

            <!-- Mock Announcement Card 1 -->
            <div class="announcement-card">
                <h3>Semester Project Deadline Extended!</h3>
                <p>Due to high request volume, the submission deadline for the BCA 3rd Sem mini-project has been moved to October 30th. Please check the notice board for updated guidelines.</p>
                <span class="post-date">Posted: Oct 20, 2025</span>
                <a href="announcements.php" class="read-more">Read More <i class="fas fa-angle-right"></i></a>
            </div>

            <!-- Mock Announcement Card 2 -->
            <div class="announcement-card">
                <h3>New Python Workshop Registration Open</h3>
                <p>Sign up now for our advanced Python data structures workshop. Limited seats available. First session starts next Monday.</p>
                <span class="post-date">Posted: Oct 15, 2025</span>
                <a href="announcements.php" class="read-more">Read More <i class="fas fa-angle-right"></i></a>
            </div>

            <!-- Mock Announcement Card 3 -->
            <div class="announcement-card">
                <h3>General Body Meeting Today</h3>
                <p>All club members are required to attend the GBM at 4 PM in Lab 1. We will be discussing the Annual Tech Fest planning.</p>
                <span class="post-date">Posted: Oct 10, 2025</span>
                <a href="announcements.php" class="read-more">Read More <i class="fas fa-angle-right"></i></a>
            </div>

        </div>
        <div class="text-center mt-6">
            <a href="announcements.php" class="btn btn-secondary">View All Announcements</a>
        </div>
    </div>
</section>

<!-- ============================================== -->
<!-- 3. FEATURE SECTION (WHY JOIN) -->
<!-- ============================================== -->
<section class="features-section section-padded bg-light-gray">
    <div class="container text-center">
        <h2>What We Do</h2>
        <p class="section-subtitle">Empowering students through practical skills and community networking.</p>
        <div class="features-grid">
            
            <div class="feature-item">
                <i class="fas fa-code fa-3x icon-blue"></i>
                <h3>Coding Challenges</h3>
                <p>Participate in weekly challenges to hone your problem-solving skills and compete with peers.</p>
            </div>
            
            <div class="feature-item">
                <i class="fas fa-users-gear fa-3x icon-green"></i>
                <h3>Collaborative Projects</h3>
                <p>Work in teams on real-world projects to build a strong portfolio and learn version control.</p>
            </div>
            
            <div class="feature-item">
                <i class="fas fa-calendar-alt fa-3x icon-red"></i>
                <h3>Workshops & Events</h3>
                <p>Attend expert-led workshops on cutting-edge technologies like AI, Blockchain, and DevOps.</p>
            </div>
            
            <div class="feature-item">
                <i class="fas fa-graduation-cap fa-3x icon-yellow"></i>
                <h3>Career Guidance</h3>
                <p>Get mentorship from alumni and industry professionals to prepare for internships and job interviews.</p>
            </div>
            
        </div>
    </div>
</section>


<!-- ============================================== -->
<!-- 4. EVENTS CALL TO ACTION -->
<!-- ============================================== -->
<section class="cta-events-section section-padded">
    <div class="container cta-box">
        <div class="cta-content">
            <h2>Ready to Elevate Your Tech Journey?</h2>
            <p>Don't miss out on our next Hackathon or Tech Talk. Check out the full event schedule and register early!</p>
            <a href="events.php" class="btn btn-primary btn-large cta-btn">Explore All Events</a>
        </div>
        <div class="cta-icon">
            <i class="fas fa-rocket fa-4x"></i>
        </div>
    </div>
</section>


<?php 
// Include the footer file which contains the closing HTML and scripts
include 'includes/footer.php'; 
?>