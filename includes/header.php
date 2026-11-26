<?php
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'Student Portal';
$navigationUser = isset($pdo) && $pdo instanceof PDO ? current_user($pdo) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Student Portal</title>
    <link rel="stylesheet" href="<?= e(APP_BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(APP_BASE_URL) ?>/index.php">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span>Student<span class="brand-light">Portal</span></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
        <nav class="main-nav" id="main-nav" aria-label="Main navigation">
            <a href="<?= e(APP_BASE_URL) ?>/index.php">Home</a>
            <a href="<?= e(APP_BASE_URL) ?>/about.php">About</a>
            <a href="<?= e(APP_BASE_URL) ?>/contact.php">Contact</a>
            <?php if ($navigationUser === null): ?>
                <a href="<?= e(APP_BASE_URL) ?>/register.php">Register</a>
                <a class="button button-small" href="<?= e(APP_BASE_URL) ?>/login.php">Login</a>
            <?php else: ?>
                <a href="<?= e(APP_BASE_URL) ?>/<?= $navigationUser['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php' ?>">Dashboard</a>
                <form class="nav-logout" action="<?= e(APP_BASE_URL) ?>/logout.php" method="post">
                    <?= csrf_field() ?>
                    <button class="nav-logout-button" type="submit">Logout</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
