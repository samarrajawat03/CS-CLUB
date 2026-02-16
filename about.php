<?php 
// Include the database connection file first
include 'includes/db_connect.php'; 

// Include the header file
include 'includes/header.php'; 
?>

<!-- ============================================== -->
<!-- 1. PAGE HEADER / HERO -->
<!-- ============================================== -->
<section class="page-header bg-light-gray">
    <div class="container text-center">
        <h1 class="page-title">About the CS Club</h1>
        <p class="section-subtitle">Our mission is to foster a vibrant community where passion for technology meets practical application.</p>
    </div>
</section>

<!-- ============================================== -->
<!-- 2. MISSION, VISION, AND VALUES -->
<!-- ============================================== -->
<section class="mission-section section-padded">
    <div class="container">
        <div class="mission-grid">
            <div class="mission-text">
                <h2>Our Story: Coding the Future</h2>
                <p>Founded in 2018 by a group of passionate BCA students, the CS Club started as a small gathering dedicated to tackling complex coding problems outside of the regular curriculum. Today, we are the largest student-run organization in the department, driving innovation and preparing our members for the demands of the modern tech industry.</p>
                
                <h3>Vision</h3>
                <p>To be the premier platform for computer science education and professional development, setting a standard for practical, project-based learning within the college.</p>
                
                <h3>Values</h3>
                <ul class="value-list">
                    <li><i class="fas fa-handshake"></i> **Collaboration:** We believe the best code is written together.</li>
                    <li><i class="fas fa-lightbulb"></i> **Innovation:** Encouraging bold ideas and cutting-edge projects.</li>
                    <li><i class="fas fa-book"></i> **Excellence:** Striving for high standards in every event and challenge.</li>
                    <li><i class="fas fa-user-tie"></i> **Professionalism:** Bridging the gap between academia and industry.</li>
                </ul>
            </div>
            
            <!-- Placeholder for a descriptive image -->
            <div class="mission-image-placeholder">
                <i class="fas fa-sitemap fa-5x icon-blue"></i>
                <p>Community Structure</p>
            </div>
        </div>
    </div>
</section>


<!-- ============================================== -->
<!-- 3. KEY ACHIEVEMENTS (Mock Statistics) -->
<!-- ============================================== -->
<section class="stats-section section-padded bg-light-gray">
    <div class="container text-center">
        <h2>Our Impact by the Numbers</h2>
        <p class="section-subtitle">Since our founding, we have significantly contributed to the skill development of our members.</p>
        
        <div class="stats-grid">
            
            <div class="stats-item">
                <i class="fas fa-users-gear fa-3x icon-primary"></i>
                <div class="stat-number">400+</div>
                <div class="stat-label">Active Members</div>
            </div>
            
            <div class="stats-item">
                <i class="fas fa-chalkboard-teacher fa-3x icon-primary"></i>
                <div class="stat-number">50+</div>
                <div class="stat-label">Workshops Conducted</div>
            </div>
            
            <div class="stats-item">
                <i class="fas fa-trophy fa-3x icon-primary"></i>
                <div class="stat-number">10+</div>
                <div class="stat-label">National Competition Wins</div>
            </div>
            
            <div class="stats-item">
                <i class="fas fa-code-branch fa-3x icon-primary"></i>
                <div class="stat-number">12</div>
                <div class="stat-label">Major Annual Events</div>
            </div>
            
        </div>
    </div>
</section>


==============================================
<!-- 4. LEADERSHIP CTA -->
<!-- ============================================== -->
<section class="cta-section section-padded text-center">
    <div class="container">
        <h2>Meet the People Behind the Code</h2>
        <p class="section-subtitle">Our club is run by dedicated students and guided by faculty advisors.</p>
        <a href="team.php" class="btn btn-primary btn-large">View the CS Club Team <i class="fas fa-users"></i></a>
    </div>
</section>


<?php 
// Include the footer file
include 'includes/footer.php'; 
?>