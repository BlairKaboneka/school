<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role($pdo, 'admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

verify_csrf();
$studentId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$studentId || $studentId < 1) {
    http_response_code(400);
    exit('A valid student ID is required.');
}

$statement = $pdo->prepare("DELETE FROM users WHERE id = :id AND role = 'student'");
$statement->execute(['id' => $studentId]);
header('Location: ' . APP_BASE_URL . '/admin/students.php');
exit;
