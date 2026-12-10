<?php
/**
 * Command-line helper: prints a bcrypt hash for a password, e.g. to reset an account in phpMyAdmin.
 *
 * Usage (XAMPP):  C:\xampp\php\php.exe database\make_hash.php "NewPassword123"
 * Then run:       UPDATE users SET password = '<printed hash>' WHERE email = 'captain@alapan1b.test';
 */
if (PHP_SAPI !== 'cli') {
    exit('Run this file from the command line.');
}
if ($argc < 2) {
    exit("Usage: php make_hash.php \"password\"\n");
}
echo password_hash($argv[1], PASSWORD_DEFAULT), PHP_EOL;
