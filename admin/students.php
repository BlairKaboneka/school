<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role($pdo, 'admin');
$students = $pdo->query("SELECT id, fullname, email, phone, gender, created_at FROM users WHERE role = 'student' ORDER BY fullname ASC")->fetchAll();
$pageTitle = 'Manage students';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <aside class="dashboard-sidebar"><p class="sidebar-label">ADMINISTRATION</p><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/admin/dashboard.php">Overview</a><a class="sidebar-link active" href="<?= e(APP_BASE_URL) ?>/admin/students.php">Students</a></aside>
    <section class="dashboard-main">
        <div class="dashboard-heading"><div><p class="eyebrow">Student records</p><h1>Registered students</h1><p>View, update, or remove student accounts.</p></div><span class="count-pill"><?= count($students) ?> students</span></div>
        <section class="panel"><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
        <?php if (!$students): ?><tr><td class="table-empty" colspan="6">There are no student accounts yet.</td></tr><?php else: foreach ($students as $student): ?><tr><td><?= e($student['fullname']) ?></td><td><?= e($student['email']) ?></td><td><?= e($student['phone']) ?></td><td><?= e($student['gender']) ?></td><td><?= e(date('M j, Y', strtotime($student['created_at']))) ?></td><td><div class="table-actions"><a class="table-action" href="<?= e(APP_BASE_URL) ?>/admin/edit_student.php?id=<?= (int) $student['id'] ?>">Edit</a><form method="post" action="<?= e(APP_BASE_URL) ?>/admin/delete_student.php" onsubmit="return confirm('Delete this student account? This cannot be undone.');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $student['id'] ?>"><button class="table-action danger-link" type="submit">Delete</button></form></div></td></tr><?php endforeach; endif; ?>
        </tbody></table></div></section>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
