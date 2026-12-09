<?php
/**
 * Command-line repair tool for the demo logins.
 *
 * It (1) checks that PHP can reach the database, (2) tells you how many users were imported,
 * and (3) sets the demo passwords again using PHP's own password_hash(), so they always match
 * what the login page checks.
 *
 * Usage (XAMPP / Windows):
 *     C:\xampp\php\php.exe C:\xampp\htdocs\alapan1b\database\reset_demo_passwords.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Run this file from the command line, not in the browser.');
}

define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (strncmp($class, 'App\\', 4) === 0 && is_file($file)) {
        require $file;
    }
});

use App\Core\Config;
use App\Core\Database;

Config::load(ROOT_PATH . '/config/config.php');

$accounts = [
    'captain@alapan1b.test'         => 'Admin@12345',
    'staff.secretary@alapan1b.test' => 'Staff@12345',
    'staff.clerk@alapan1b.test'     => 'Staff@12345',
    'maria.santos@example.com'      => 'Resident@12345',
    'juan.delapena@example.com'     => 'Resident@12345',
    'angela.reyes@example.com'      => 'Resident@12345',
    'paolo.garcia@example.com'      => 'Resident@12345',
    'liza.mendoza@example.com'      => 'Resident@12345',
    'ramon.torres@example.com'      => 'Resident@12345',
];

try {
    $count = (int) Database::scalar('SELECT COUNT(*) FROM users');
} catch (Throwable $e) {
    echo "Cannot use the database: " . $e->getMessage() . PHP_EOL;
    echo "Check that MySQL is running, that database/schema.sql was imported, and config/config.php." . PHP_EOL;
    exit(1);
}

echo "Connected. The users table has $count rows." . PHP_EOL;
if ($count === 0) {
    echo "The table is empty: import database/seed.sql in phpMyAdmin first, then run this again." . PHP_EOL;
    exit(1);
}

foreach ($accounts as $email => $password) {
    $changed = Database::execute(
        'UPDATE users SET password = ?, is_active = 1 WHERE email = ?',
        [password_hash($password, PASSWORD_DEFAULT), $email]
    );
    echo str_pad($email, 34) . ($changed > 0 ? 'password reset' : 'NOT FOUND in the users table') . PHP_EOL;
}
echo "Done. Log in with the demo accounts shown on the login page." . PHP_EOL;
