<?php
declare(strict_types=1);

namespace App\Core;

/**
 * One-time messages ("Request submitted.") shown after a redirect.
 */
final class Flash
{
    /** Queue a message. $type is "success", "error" or "info". */
    public static function add(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    /** Return all queued messages and clear them. */
    public static function pull(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }

    /** Remember submitted form values so the form can be re-filled. */
    public static function old(array $input): void
    {
        unset($input['password'], $input['password_confirm'], $input['_token']);
        $_SESSION['_old'] = $input;
    }
}
