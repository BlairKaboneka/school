<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$student = require_role($pdo, 'student');
$errors = [];
$saved = isset($_GET['saved']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $currentPassword = (string) ($_POST['current_password'] ?? '');
    $newPassword = (string) ($_POST['new_password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $statement = $pdo->prepare('SELECT password FROM users WHERE id = :id AND role = "student"');
    $statement->execute(['id' => $student['id']]);
    $passwordHash = $statement->fetchColumn();

    if (!$passwordHash || !password_verify($currentPassword, $passwordHash)) {
        $errors[] = 'Your current password is incorrect.';
    }
    if (strlen($newPassword) < 8) {
        $errors[] = 'Your new password must be at least 8 characters long.';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'The new passwords do not match.';
    }
    if (!$errors) {
        $update = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        $update->execute(['password' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => $student['id']]);
        header('Location: ' . APP_BASE_URL . '/student/change_password.php?saved=1');
        exit;
    }
}

$pageTitle = 'Change password';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <aside class="dashboard-sidebar"><p class="sidebar-label">MY ACCOUNT</p><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/student/dashboard.php">Overview</a><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/student/profile.php">My profile</a><a class="sidebar-link active" href="<?= e(APP_BASE_URL) ?>/student/change_password.php">Change password</a></aside>
    <section class="dashboard-main">
        <div class="dashboard-heading"><div><p class="eyebrow">Account security</p><h1>Change password</h1><p>Choose a password with at least 8 characters.</p></div></div>
        <div class="form-card dashboard-form">
            <?php if ($saved): ?><div class="alert alert-success" role="status">Your password has been changed.</div><?php endif; ?>
            <?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <form method="post" action="<?= e(APP_BASE_URL) ?>/student/change_password.php">
                <?= csrf_field() ?>
                <div class="form-group"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
                <div class="form-group"><label for="new_password">New password</label><input id="new_password" name="new_password" type="password" minlength="8" autocomplete="new-password" required></div>
                <div class="form-group"><label for="confirm_password">Confirm new password</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required></div>
                <button class="button" type="submit">Update password</button>
            </form>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
