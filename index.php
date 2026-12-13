<?php
/**
 * Front controller.
 *
 * Every HTTP request enters the application here (see .htaccess).
 * Responsibilities: bootstrap (autoload, config, session), load the route
 * table, and hand the request to the Router.
 */
declare(strict_types=1);

define('ROOT_PATH', __DIR__);

// --- Autoloader: App\Core\Router -> app/Core/Router.php -------------------
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require ROOT_PATH . '/app/helpers.php';

use App\Core\Config;
use App\Core\Router;
use App\Core\View;

Config::load(ROOT_PATH . '/config/config.php');
date_default_timezone_set((string) Config::get('app.timezone', 'Asia/Manila'));

// --- Session hardening ----------------------------------------------------
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// "Old input" survives exactly one request so forms can be re-filled after a validation error.
$_SESSION['_old_now'] = $_SESSION['_old'] ?? [];
unset($_SESSION['_old']);

// --- Error handling -------------------------------------------------------
set_exception_handler(static function (Throwable $e): void {
    http_response_code(500);
    $debug = (bool) Config::get('app.debug', false);
    try {
        View::render('errors/500', ['message' => $debug ? $e->getMessage() : null], 'layouts/main');
    } catch (Throwable $inner) {
        // The error page itself needs the database (logged-in user). If that is what failed, show plain HTML.
        echo '<h1>The system could not start</h1><p>Check that MySQL is running in XAMPP, that '
           . '<code>database/schema.sql</code> and <code>database/seed.sql</code> were imported, and that the '
           . 'values in <code>config/config.php</code> are correct.</p>';
        if ($debug) {
            echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
        }
    }
});

// --- Routing --------------------------------------------------------------
$router = new Router();
require ROOT_PATH . '/config/routes.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
