<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role($pdo, 'admin');
$studentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$studentId || $studentId < 1) {
    http_response_code(400);
    exit('A valid student ID is required.');
}

$statement = $pdo->prepare("SELECT id, fullname, email, phone, gender, created_at FROM users WHERE id = :id AND role = 'student'");
$statement->execute(['id' => $studentId]);
$student = $statement->fetch();
if (!$student) {
    http_response_code(404);
    exit('Student account not found.');
}

$errors = [];
$saved = isset($_GET['saved']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $student['fullname'] = trim((string) ($_POST['fullname'] ?? ''));
    $student['email'] = strtolower(trim((string) ($_POST['email'] ?? '')));
    $student['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $student['gender'] = (string) ($_POST['gender'] ?? '');
    if ($student['fullname'] === '' || strlen($student['fullname']) > 120) {
        $errors[] = 'Enter a full name of no more than 120 characters.';
    }
    if (!filter_var($student['email'], FILTER_VALIDATE_EMAIL) || strlen($student['email']) > 190) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($student['phone'] === '' || strlen($student['phone']) > 30 || !preg_match('/^[0-9+().\-\s]{6,30}$/', $student['phone'])) {
        $errors[] = 'Enter a valid phone number.';
    }
    if (!in_array($student['gender'], ['Female', 'Male', 'Other', 'Prefer not to say'], true)) {
        $errors[] = 'Choose a gender option.';
    }
    if (!$errors) {
        $duplicate = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id <> :id');
        $duplicate->execute(['email' => $student['email'], 'id' => $studentId]);
        if ($duplicate->fetch()) {
            $errors[] = 'Another account already uses that email address.';
        } else {
            $update = $pdo->prepare("UPDATE users SET fullname = :fullname, email = :email, phone = :phone, gender = :gender WHERE id = :id AND role = 'student'");
            $update->execute([
                'fullname' => $student['fullname'],
                'email' => $student['email'],
                'phone' => $student['phone'],
                'gender' => $student['gender'],
                'id' => $studentId,
            ]);
            header('Location: ' . APP_BASE_URL . '/admin/edit_student.php?id=' . $studentId . '&saved=1');
            exit;
        }
    }
}

$pageTitle = 'Edit student';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
    <aside class="dashboard-sidebar"><p class="sidebar-label">ADMINISTRATION</p><a class="sidebar-link" href="<?= e(APP_BASE_URL) ?>/admin/dashboard.php">Overview</a><a class="sidebar-link active" href="<?= e(APP_BASE_URL) ?>/admin/students.php">Students</a></aside>
    <section class="dashboard-main">
        <div class="dashboard-heading"><div><p class="eyebrow">Student record</p><h1>Edit student</h1><p>Update <?= e($student['fullname']) ?>'s profile information.</p></div><a class="button button-outline" href="<?= e(APP_BASE_URL) ?>/admin/students.php">Back to students</a></div>
        <div class="form-card dashboard-form">
            <?php if ($saved): ?><div class="alert alert-success" role="status">Student details updated successfully.</div><?php endif; ?>
            <?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <form method="post" action="<?= e(APP_BASE_URL) ?>/admin/edit_student.php?id=<?= (int) $studentId ?>">
                <?= csrf_field() ?>
                <div class="form-group"><label for="fullname">Full name</label><input id="fullname" name="fullname" maxlength="120" value="<?= e($student['fullname']) ?>" required></div>
                <div class="form-group"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="190" value="<?= e($student['email']) ?>" required></div>
                <div class="form-group"><label for="phone">Phone number</label><input id="phone" name="phone" type="tel" maxlength="30" value="<?= e($student['phone']) ?>" required></div>
                <div class="form-group"><label for="gender">Gender</label><select id="gender" name="gender" required><?php foreach (['Female', 'Male', 'Other', 'Prefer not to say'] as $option): ?><option value="<?= e($option) ?>" <?= $student['gender'] === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></div>
                <button class="button" type="submit">Save changes</button>
            </form>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
