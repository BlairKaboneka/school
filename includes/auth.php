<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals(csrf_token(), $submittedToken)) {
        http_response_code(403);
        exit('The form expired or could not be verified. Go back, refresh the page, and try again.');
    }
}

function current_user(PDO $pdo): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $statement = $pdo->prepare(
        'SELECT id, fullname, email, phone, gender, role, created_at FROM users WHERE id = :id'
    );
    $statement->execute(['id' => (int) $_SESSION['user_id']]);
    $user = $statement->fetch();

    if (!$user) {
        $_SESSION = [];
        return null;
    }

    return $user;
}

function require_role(PDO $pdo, string $role): array
{
    $user = current_user($pdo);
    if ($user === null) {
        header('Location: ' . APP_BASE_URL . '/login.php');
        exit;
    }

    if ($user['role'] !== $role) {
        $destination = $user['role'] === 'admin'
            ? APP_BASE_URL . '/admin/dashboard.php'
            : APP_BASE_URL . '/student/dashboard.php';
        header('Location: ' . $destination);
        exit;
    }

    return $user;
}
