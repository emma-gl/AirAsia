<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/message-page.php';

const PERMISSIONS = [
    'view_cards'   => ['Admin', 'Customer'],
    'manage_cards' => ['Admin'],
    'add_customer' => ['Admin'],
    'view_profile' => ['Customer'],
    'redeem'       => ['Admin', 'Customer'],
];

function can(string $permission): bool
{
    return is_logged_in() && in_array(current_role(), PERMISSIONS[$permission] ?? [], true);
}

function require_permission(string $permission, string $basePath = ''): void
{
    require_login($basePath);

    if (!can($permission)) {
        show_message_page(
            403,
            'Access Denied',
            'Your account (' . current_role() . ') does not have permission to view this page.',
            $basePath . 'card-list.php',
            'Return to Gift Card List',
            $basePath
        );
    }
}
