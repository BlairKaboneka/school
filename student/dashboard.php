<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$student = require_role($pdo, 'student');
$pageTitle = 'Student dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <aside class="dashboard-sidebar"><p class="sidebar-label">MY ACCOUNT</p><a class="sidebar-link active" href="<?= e(APP_BASE_URL) ?>/student/dashboard.php">Overview</a><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/student/profile.php">My profile</a><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/student/change_password.php">Change password</a><div class="sidebar-bottom"><span>Signed in as</span><strong><?= e($student['fullname']) ?></strong></div></aside>
    <section class="dashboard-main">
        <div class="dashboard-heading"><div><p class="eyebrow">Student portal</p><h1>Welcome, <?= e($student['fullname']) ?></h1><p>Your personal information and account details are available here.</p></div><a class="button" href="<?= e(APP_BASE_URL) ?>/student/profile.php">Edit profile</a></div>
        <section class="panel profile-panel"><div class="panel-heading"><div><h2>Your profile</h2><p>Only you and authorized administrators can view these details.</p></div></div>
            <dl class="detail-grid"><div><dt>Full name</dt><dd><?= e($student['fullname']) ?></dd></div><div><dt>Email address</dt><dd><?= e($student['email']) ?></dd></div><div><dt>Phone number</dt><dd><?= e($student['phone']) ?></dd></div><div><dt>Gender</dt><dd><?= e($student['gender']) ?></dd></div><div><dt>Account type</dt><dd>Student</dd></div><div><dt>Member since</dt><dd><?= e(date('F j, Y', strtotime($student['created_at']))) ?></dd></div></dl>
        </section>
        <div class="quick-links"><a class="quick-link" href="<?= e(APP_BASE_URL) ?>/student/profile.php"><strong>Update your profile</strong><span>Keep your contact details current &rarr;</span></a><a class="quick-link" href="<?= e(APP_BASE_URL) ?>/student/change_password.php"><strong>Change password</strong><span>Protect your account with a new password &rarr;</span></a></div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
