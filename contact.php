<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Contact';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><p class="eyebrow">Contact</p><h1>We're here to help.</h1><p>Reach out to your school administrator for account support.</p></div></section>
<section class="section"><div class="container contact-grid"><div><h2>Student support</h2><p>For help with registration, sign-in, or profile details, contact the administrator responsible for your student records.</p><p class="contact-label">Email</p><a class="text-link" href="mailto:admin@example.com">admin@example.com</a><p class="small-muted">Replace this sample email address with your school's contact information.</p></div><aside class="contact-card"><h3>Need an account?</h3><p>Create a student account to get started. For administrator access, contact your system administrator.</p><a class="button" href="<?= e(APP_BASE_URL) ?>/register.php">Register as a student</a></aside></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
