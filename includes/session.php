<?php


const SESSION_NAME = 'AIRASIA_SESSION';

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');  
    ini_set('session.use_only_cookies', '1');  

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,                          
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,                       
        'samesite' => 'Lax',
    ]);
    session_start();
}

function resume_session(): void
{
    if (isset($_COOKIE[SESSION_NAME])) {
        start_secure_session();
    }
}

function is_logged_in(): bool
{
    return session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['user_id']);
}

function start_page_for_role(string $role): string
{
    return 'card-list.php';
}
