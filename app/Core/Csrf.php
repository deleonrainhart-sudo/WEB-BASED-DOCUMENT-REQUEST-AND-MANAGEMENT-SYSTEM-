<?php
declare(strict_types=1);

namespace App\Core;

/**
 * CSRF protection. A random token is stored in the session, printed in every
 * form (csrf_field()) and checked by the Router on every POST request.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verify(?string $token): bool
    {
        return is_string($token) && isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }
}
