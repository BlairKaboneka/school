<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'About';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><p class="eyebrow">About us</p><h1>A clear, simple student portal.</h1><p>Tools that help students and administrators keep essential information organized.</p></div></section>
<section class="section"><div class="container content-narrow"><h2>Our purpose</h2><p>Student Portal is a lightweight student management website for maintaining student accounts and profiles. Students can review and update their own contact details. Administrators can view and maintain student records through a protected dashboard.</p><h2>Built around privacy</h2><p>Passwords are securely hashed, account access is role-based, and student pages are restricted to the signed-in student's own account. The application is intended for local learning and can be adapted to a school's needs.</p><a class="button" href="<?= e(APP_BASE_URL) ?>/register.php">Join the portal</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
