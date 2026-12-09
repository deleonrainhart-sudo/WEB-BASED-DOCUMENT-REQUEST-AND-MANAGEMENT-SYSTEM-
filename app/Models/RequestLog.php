<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

/**
 * Data access for `request_logs`: the audit trail of every status change.
 */
final class RequestLog
{
    public static function add(int $requestId, int $changedBy, ?string $old, string $new): void
    {
        DB::execute(
            'INSERT INTO request_logs (request_id, changed_by, old_status, new_status, changed_at) VALUES (?, ?, ?, ?, NOW())',
            [$requestId, $changedBy, $old, $new]
        );
    }

    /** Timeline of one request (oldest first). */
    public static function forRequest(int $requestId): array
    {
        return DB::all(
            'SELECT l.*, u.full_name AS changed_by_name, u.role AS changed_by_role
               FROM request_logs l JOIN users u ON u.user_id = l.changed_by
              WHERE l.request_id = ? ORDER BY l.changed_at, l.log_id',
            [$requestId]
        );
    }

    /** Administrator log viewer with optional filters. */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where  = '1 = 1';
        $params = [];
        if (!empty($f['request_id'])) {
            $where .= ' AND l.request_id = ?';
            $params[] = (int) $f['request_id'];
        }
        if (!empty($f['status'])) {
            $where .= ' AND l.new_status = ?';
            $params[] = $f['status'];
        }
        if (!empty($f['from'])) {
            $where .= ' AND l.changed_at >= ?';
            $params[] = $f['from'] . ' 00:00:00';
        }
        if (!empty($f['to'])) {
            $where .= ' AND l.changed_at <= ?';
            $params[] = $f['to'] . ' 23:59:59';
        }
        $total  = (int) DB::scalar("SELECT COUNT(*) FROM request_logs l WHERE $where", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $rows   = DB::all(
            "SELECT l.*, u.full_name AS changed_by_name, u.role AS changed_by_role, d.name AS document_name, res.full_name AS resident_name
               FROM request_logs l
               JOIN users u ON u.user_id = l.changed_by
               JOIN requests r ON r.request_id = l.request_id
               JOIN document_types d ON d.document_type_id = r.document_type_id
               JOIN users res ON res.user_id = r.user_id
              WHERE $where
              ORDER BY l.changed_at DESC, l.log_id DESC
              LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total];
    }
}
