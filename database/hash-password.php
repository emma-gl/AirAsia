<?php
/*
 * Prints a password_hash() result for use in seed.sql.
 * Run from the command line:   php database/hash-password.php "the-password"
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

if ($argc !== 2 || $argv[1] === '') {
    fwrite(STDERR, 'Usage: php database/hash-password.php "the-password"' . PHP_EOL);
    exit(1);
}

echo password_hash($argv[1], PASSWORD_DEFAULT) . PHP_EOL;
