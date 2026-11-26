<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">A better way to stay connected</p>
            <h1>Your student journey, <span>all in one place.</span></h1>
            <p class="hero-description">A simple, secure portal to manage student profiles and keep important information organized.</p>
            <div class="hero-actions">
                <a class="button" href="<?= e(APP_BASE_URL) ?>/register.php">Get started</a>
                <a class="text-link" href="<?= e(APP_BASE_URL) ?>/about.php">Learn about the portal <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
        <div class="hero-card" aria-label="Student portal highlights">
            <div class="hero-card-top"><span class="status-dot"></span> Your school, in sync</div>
            <div class="hero-card-icon">SP</div>
            <h2>One place to manage your profile</h2>
            <p>Update your details securely and access your information whenever you need it.</p>
            <div class="hero-card-footer"><span>Simple</span><span>Secure</span><span>Connected</span></div>
        </div>
    </div>
</section>
<section class="section" id="about">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Designed to be straightforward</p>
            <h2>Everything important, made easier</h2>
            <p>Student Portal gives students and administrators a clear, organized place to manage essential records.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-number">01</span><h3>Your profile</h3><p>Keep contact information and personal details current in one secure place.</p></article>
            <article class="feature-card"><span class="feature-number">02</span><h3>Clear access</h3><p>Students see their own information while administrators manage student records.</p></article>
            <article class="feature-card"><span class="feature-number">03</span><h3>Easy to use</h3><p>A responsive, uncluttered interface works across desktop, tablet, and mobile.</p></article>
        </div>
    </div>
</section>
<section class="callout">
    <div class="container callout-inner"><div><p class="eyebrow">Get started today</p><h2>Make your student information easy to manage.</h2></div><a class="button button-white" href="<?= e(APP_BASE_URL) ?>/register.php">Create an account</a></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
