<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    $user = current_user($pdo);
    if ($user !== null) {
        header('Location: ' . APP_BASE_URL . ($user['role'] === 'admin' ? '/admin/dashboard.php' : '/student/dashboard.php'));
        exit;
    }
}

$errors = [];
$fullname = '';
$email = '';
$phone = '';
$gender = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullname = trim((string) ($_POST['fullname'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $gender = (string) ($_POST['gender'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($fullname === '' || strlen($fullname) > 120) {
        $errors[] = 'Enter your full name (no more than 120 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($phone === '' || strlen($phone) > 30 || !preg_match('/^[0-9+().\-\s]{6,30}$/', $phone)) {
        $errors[] = 'Enter a valid phone number.';
    }
    if (!in_array($gender, ['Female', 'Male', 'Other', 'Prefer not to say'], true)) {
        $errors[] = 'Choose a gender option.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Your password must be at least 8 characters long.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'The passwords do not match.';
    }

    if (!$errors) {
        $statement = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        if ($statement->fetch()) {
            $errors[] = 'An account with that email address already exists.';
        } else {
            $statement = $pdo->prepare(
                'INSERT INTO users (fullname, email, password, phone, gender, role) VALUES (:fullname, :email, :password, :phone, :gender, "student")'
            );
            $statement->execute([
                'fullname' => $fullname,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'phone' => $phone,
                'gender' => $gender,
            ]);
            header('Location: ' . APP_BASE_URL . '/login.php?registered=1');
            exit;
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<section class="form-section"><div class="form-card form-card-wide">
    <div class="form-heading"><p class="eyebrow">Create your account</p><h1>Student registration</h1><p>Enter your details to create a student account.</p></div>
    <?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="<?= e(APP_BASE_URL) ?>/register.php" novalidate>
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="form-group form-span-2"><label for="fullname">Full name</label><input id="fullname" name="fullname" type="text" maxlength="120" autocomplete="name" value="<?= e($fullname) ?>" required></div>
            <div class="form-group"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= e($email) ?>" required></div>
            <div class="form-group"><label for="phone">Phone number</label><input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel" value="<?= e($phone) ?>" required></div>
            <div class="form-group"><label for="gender">Gender</label><select id="gender" name="gender" required><option value="">Select an option</option><?php foreach (['Female', 'Male', 'Other', 'Prefer not to say'] as $option): ?><option value="<?= e($option) ?>" <?= $gender === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><small>Use at least 8 characters.</small></div>
            <div class="form-group form-span-2"><label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required></div>
        </div>
        <button class="button button-full" type="submit">Create account</button>
    </form>
    <p class="form-footnote">Already registered? <a href="<?= e(APP_BASE_URL) ?>/login.php">Sign in</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
