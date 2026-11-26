<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$admin = require_role($pdo, 'admin');
$studentCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$adminCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$recentStudents = $pdo->query("SELECT id, fullname, email, created_at FROM users WHERE role = 'student' ORDER BY created_at DESC LIMIT 5")->fetchAll();
$pageTitle = 'Admin dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <aside class="dashboard-sidebar"><p class="sidebar-label">ADMINISTRATION</p><a class="sidebar-link active" href="<?= e(APP_BASE_URL) ?>/admin/dashboard.php">Overview</a><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/admin/students.php">Students</a><div class="sidebar-bottom"><span>Signed in as</span><strong><?= e($admin['fullname']) ?></strong></div></aside>
    <section class="dashboard-main">
        <div class="dashboard-heading"><div><p class="eyebrow">Administration</p><h1>Dashboard overview</h1><p>Welcome back, <?= e($admin['fullname']) ?>. Here's the current portal summary.</p></div><a class="button" href="<?= e(APP_BASE_URL) ?>/admin/students.php">Manage students</a></div>
        <div class="stats-grid"><article class="stat-card"><span>Total students</span><strong><?= $studentCount ?></strong><small>Registered student accounts</small></article><article class="stat-card"><span>Administrators</span><strong><?= $adminCount ?></strong><small>Accounts with admin access</small></article></div>
        <section class="panel"><div class="panel-heading"><div><h2>Recently registered</h2><p>The latest student accounts</p></div><a class="text-link" href="<?= e(APP_BASE_URL) ?>/admin/students.php">View all <span aria-hidden="true">&rarr;</span></a></div>
        <?php if (!$recentStudents): ?><p class="empty-state">No student accounts have been registered yet.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Student</th><th>Email</th><th>Joined</th><th></th></tr></thead><tbody><?php foreach ($recentStudents as $student): ?><tr><td><?= e($student['fullname']) ?></td><td><?= e($student['email']) ?></td><td><?= e(date('M j, Y', strtotime($student['created_at']))) ?></td><td><a class="table-action" href="<?= e(APP_BASE_URL) ?>/admin/edit_student.php?id=<?= (int) $student['id'] ?>">View / edit</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
        </section>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
