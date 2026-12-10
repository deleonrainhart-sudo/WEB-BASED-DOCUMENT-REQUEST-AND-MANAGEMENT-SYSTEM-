<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Read-only access to config/config.php using dot notation:
 * Config::get('db.host').
 */
final class Config
{
    private static array $items = [];

    /** Load the configuration array returned by the config file. */
    public static function load(string $file): void
    {
        self::$items = require $file;
    }

    /** Fetch a value, e.g. Config::get('app.per_page', 10). */
    public static function get(string $key, $default = null)
    {
        $value = self::$items;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}
