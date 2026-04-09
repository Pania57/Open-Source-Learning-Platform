<section class="hero-section" style="background-image: url('<?php echo BASE_URL; ?>/assets/images/hero-bg.jpg'), url('https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');">
    <div class="hero-overlay"></div>
    <div class="hero-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-badge">BEST ONLINE COURSES</span>
            <h1>Get Educated Online From Your Home</h1>
            <p>Transform your learning experience with our comprehensive online platform. Access high-quality educational content, interactive courses, and expert guidance from the comfort of your home. Start your journey towards academic excellence today.</p>
            <div class="hero-actions">
                <?php if (is_logged_in()): ?>
                    <?php $user = current_user(); ?>
                    <a class="btn btn-primary-hero" href="<?php echo BASE_URL; ?>/index.php?page=dashboard">Read More</a>
                    <a class="btn btn-secondary-hero" href="<?php echo BASE_URL; ?>/index.php?page=dashboard">Join Now</a>
                <?php else: ?>
                    <a class="btn btn-primary-hero" href="<?php echo BASE_URL; ?>/index.php?page=register">Read More</a>
                    <a class="btn btn-secondary-hero" href="<?php echo BASE_URL; ?>/index.php?page=register">Join Now</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="hero-nav-arrows">
        <button class="hero-arrow" aria-label="Previous">↑</button>
        <button class="hero-arrow" aria-label="Next">↓</button>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <h3>For Students</h3>
                <p>Browse notes by class and subject, download PDFs, and watch videos.</p>
            </div>
            <div class="feature-card">
                <h3>For Instructors</h3>
                <p>Upload notes and video lectures, manage your content, and engage students.</p>
            </div>
            <div class="feature-card">
                <h3>For Admins</h3>
                <p>Manage users, classes, subjects, and approve all uploaded content.</p>
            </div>
        </div>
    </div>
</section>


