<?php
require_once __DIR__ . '/includes/session.php';

resume_session();

if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION = [];

    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'],
    ]);

    session_destroy();
}

header('Location: login.php?logged_out=1');
exit;
