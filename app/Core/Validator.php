<?php
declare(strict_types=1);

namespace App\Core;

use DateTime;

/**
 * Tiny server-side validation helpers. Browser checks (HTML5 attributes) are only
 * a convenience; these checks are the ones that actually protect the system.
 */
final class Validator
{
    public static function email(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false && strlen($value) <= 150;
    }

    /** Strict "YYYY-MM-DD" check (rejects 2026-02-31). */
    public static function date(string $value): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $value);
        return $d !== false && $d->format('Y-m-d') === $value;
    }

    public static function length(string $value, int $min, int $max): bool
    {
        $len = mb_strlen($value);
        return $len >= $min && $len <= $max;
    }

    /** Non-negative decimal with up to 2 places. */
    public static function money(string $value): bool
    {
        return preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value) === 1;
    }

    /** Official receipt numbers: letters, digits, dash, up to 50 characters. */
    public static function receipt(string $value): bool
    {
        return preg_match('/^[A-Za-z0-9\-]{1,50}$/', $value) === 1;
    }
}
