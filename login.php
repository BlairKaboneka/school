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

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        $statement = $pdo->prepare('SELECT id, password, role FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        $account = $statement->fetch();
        if ($account && password_verify($password, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $account['id'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: ' . APP_BASE_URL . ($account['role'] === 'admin' ? '/admin/dashboard.php' : '/student/dashboard.php'));
            exit;
        }
        $error = 'The email address or password is incorrect.';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<section class="form-section"><div class="form-card">
    <div class="form-heading"><p class="eyebrow">Welcome back</p><h1>Sign in</h1><p>Use your registered email and password.</p></div>
    <?php if (isset($_GET['registered'])): ?><div class="alert alert-success" role="status">Your account is ready. Sign in to continue.</div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(APP_BASE_URL) ?>/login.php">
        <?= csrf_field() ?>
        <div class="form-group"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= e($email) ?>" required></div>
        <div class="form-group"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
        <button class="button button-full" type="submit">Login</button>
    </form>
    <p class="form-footnote">Don't have an account? <a href="<?= e(APP_BASE_URL) ?>/register.php">Register as a student</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
