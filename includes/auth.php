<?php
require_once __DIR__ . '/session.php';

function require_login(string $basePath = ''): void
{
    resume_session();

    if (!is_logged_in()) {
        header('Location: ' . $basePath . 'login.php');
        exit;
    }
}

function current_user_id(): int
{
    return (int) $_SESSION['user_id'];
}

function current_username(): string
{
    return (string) $_SESSION['username'];
}

function current_role(): string
{
    return (string) $_SESSION['role'];
}
