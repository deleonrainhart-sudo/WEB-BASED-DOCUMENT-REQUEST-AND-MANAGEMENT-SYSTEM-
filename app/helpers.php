<?php
/**
 * Small global helper functions used mostly inside the views.
 * Kept deliberately tiny: anything with logic lives in a class.
 */
declare(strict_types=1);

use App\Core\Csrf;

/** Escape a value for safe output inside HTML (prevents XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Folder the app is installed in, e.g. "/alapan1b" under XAMPP (empty when at web root). */
function base_path(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return $dir === '/' ? '' : $dir;
}

/** Build an application URL: url('login') -> /alapan1b/login */
function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

/** URL of a file inside /assets. */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/** Send a redirect and stop. */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/** Value the user typed in the previous (failed) submission. */
function old(string $key, $default = ''): string
{
    return e($_SESSION['_old_now'][$key] ?? $default);
}

/** Hidden CSRF input for every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** 1250 -> "₱1,250.00" */
function money($amount): string
{
    return '₱' . number_format((float) $amount, 2);
}

/** "2026-11-05" -> "Nov 05, 2026" (empty string when null). */
function fdate(?string $date, string $format = 'M d, Y'): string
{
    if ($date === null || $date === '' || $date === '0000-00-00') {
        return '';
    }
    $ts = strtotime($date);
    return $ts === false ? '' : date($format, $ts);
}

/** "2026-11-05 14:30:00" -> "Nov 05, 2026 2:30 PM" */
function fdatetime(?string $date): string
{
    return fdate($date, 'M d, Y g:i A');
}

/** Human label for a request status. */
function status_label(string $status): string
{
    return [
        'pending'   => 'Pending review',
        'approved'  => 'Approved by staff',
        'signed'    => 'Signed by captain',
        'rejected'  => 'Rejected',
        'released'  => 'Released',
        'cancelled' => 'Cancelled',
    ][$status] ?? ucfirst($status);
}

/** Coloured badge HTML for a request status. */
function status_badge(string $status): string
{
    return '<span class="badge badge-' . e($status) . '">' . e(status_label($status)) . '</span>';
}

/** Coloured badge HTML for a resident verification status. */
function verification_badge(string $status): string
{
    $label = ['pending' => 'Pending verification', 'verified' => 'Verified', 'rejected' => 'Rejected'][$status] ?? $status;
    return '<span class="badge badge-v-' . e($status) . '">' . e($label) . '</span>';
}

/** Small tag shown next to a log entry when a rejection was undone (rejected -> pending). */
function log_note(?string $old, string $new): string
{
    return ($old === 'rejected' && $new === 'pending')
        ? '<span class="log-note">Rejection undone</span>'
        : '';
}

/** Read a page number from ?page= (always >= 1). */
function current_page(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}
