<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/session.php';

function fail_login(): never
{
    header('Location: login.php?error=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = input_string($_POST, 'username');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

if ($username === '' || $password === '' || strlen($username) > 100) {
    fail_login();
}

$stmt = $pdo->prepare('SELECT userId, userName, password, role FROM USER WHERE userName = :userName');
$stmt->execute([':userName' => $username]);
$user = $stmt->fetch();

$dummyHash = '$2y$12$G8oS6aV0aVPZ8P951omkWeEBiUEzGS1sqU5lW3GgVN8v5JSZES9xS';
$passwordOk = password_verify($password, $user['password'] ?? $dummyHash);

if ($user === false || !$passwordOk) {
    fail_login();
}

start_secure_session();
session_regenerate_id(true);
$_SESSION = [
    'user_id'  => (int) $user['userId'],
    'username' => $user['userName'],
    'role'     => $user['role'],
];

header('Location: ' . start_page_for_role($user['role']));
exit;
