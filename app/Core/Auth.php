<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/**
 * Session based authentication.
 * The logged-in user is re-read from the database on each request, so a
 * deactivated account loses access immediately.
 */
final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    /**
     * Check credentials. Returns an error message, or null when login succeeded.
     */
    public static function attempt(string $email, string $password): ?string
    {
        $user = User::findByEmail(trim($email));
        // Same message for "no such user" and "wrong password" so accounts cannot be guessed.
        if ($user === null || !password_verify($password, $user['password'])) {
            return 'Incorrect email or password.';
        }
        if ((int) $user['is_active'] !== 1) {
            return 'This account has been deactivated. Please contact the barangay hall.';
        }
        session_regenerate_id(true);               // prevents session fixation
        $_SESSION['uid'] = (int) $user['user_id'];
        self::$loaded = false;
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        self::$user   = null;
        self::$loaded = false;
    }

    /** Current user row or null. */
    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            if (!empty($_SESSION['uid'])) {
                $row = User::findById((int) $_SESSION['uid']);
                if ($row !== null && (int) $row['is_active'] === 1) {
                    self::$user = $row;
                } else {
                    unset($_SESSION['uid']);
                }
            }
        }
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return self::user() ? (int) self::user()['user_id'] : null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    /** Home page (dashboard) for each role: the role based homepage. */
    public static function homeFor(?string $role): string
    {
        return [
            'resident' => 'resident',
            'staff'    => 'staff',
            'admin'    => 'admin',
        ][$role ?? ''] ?? 'login';
    }
}
