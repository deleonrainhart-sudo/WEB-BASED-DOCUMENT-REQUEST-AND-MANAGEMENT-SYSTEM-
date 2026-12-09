<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

/**
 * Read-only aggregate queries for the administrator's Reports module.
 * $from / $to are "YYYY-MM-DD" strings (inclusive).
 */
final class Report
{
    public static function requestsPerType(string $from, string $to): array
    {
        return DB::all(
            'SELECT d.name, COUNT(r.request_id) AS total
               FROM document_types d
               LEFT JOIN requests r ON r.document_type_id = d.document_type_id AND r.created_at BETWEEN ? AND ?
              GROUP BY d.document_type_id, d.name ORDER BY total DESC, d.name',
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );
    }

    public static function requestsPerMonth(string $from, string $to): array
    {
        return DB::all(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS total
               FROM requests WHERE created_at BETWEEN ? AND ? GROUP BY month ORDER BY month",
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );
    }

    public static function requestsPerStatus(string $from, string $to): array
    {
        return DB::all(
            'SELECT status, COUNT(*) AS total FROM requests WHERE created_at BETWEEN ? AND ? GROUP BY status ORDER BY total DESC',
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );
    }

    public static function feesPerMonth(string $from, string $to): array
    {
        return DB::all(
            "SELECT DATE_FORMAT(paid_at, '%Y-%m') AS month, SUM(amount) AS total
               FROM payments WHERE paid_at BETWEEN ? AND ? GROUP BY month ORDER BY month",
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );
    }

    public static function totalFees(string $from, string $to): float
    {
        return (float) DB::scalar(
            'SELECT COALESCE(SUM(amount), 0) FROM payments WHERE paid_at BETWEEN ? AND ?',
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );
    }

    public static function totalRequests(string $from, string $to): int
    {
        return (int) DB::scalar(
            'SELECT COUNT(*) FROM requests WHERE created_at BETWEEN ? AND ?',
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );
    }
}
