<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;
use Throwable;

/**
 * Data access for `requests` (+ attachments). The heart of the system.
 *
 * Request life cycle (every step is written to request_logs):
 *   pending --staff approves--> approved --captain signs--> signed --staff releases--> released
 *   pending --staff rejects--> rejected        pending --resident cancels--> cancelled
 */
final class DocRequest
{
    /** Shared SELECT: request + resident + document type + payment. */
    private static function baseSelect(): string
    {
        return 'SELECT r.*, u.full_name AS resident_name, u.address AS resident_address, u.birthdate AS resident_birthdate,
                       d.name AS document_name, d.fee AS document_fee, d.requirements AS document_requirements,
                       p.payment_id, p.amount AS paid_amount, p.receipt_no, p.paid_at
                  FROM requests r
                  JOIN users u ON u.user_id = r.user_id
                  JOIN document_types d ON d.document_type_id = r.document_type_id
                  LEFT JOIN payments p ON p.request_id = r.request_id';
    }

    public static function find(int $id): ?array
    {
        return DB::one(self::baseSelect() . ' WHERE r.request_id = ?', [$id]);
    }

    /**
     * Create a request, its attachments and the first log entry in one transaction.
     *
     * @param string[] $filePaths relative paths already stored by Upload::store()
     */
    public static function create(int $userId, int $typeId, string $purpose, array $filePaths): int
    {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $id = DB::insert(
                "INSERT INTO requests (user_id, document_type_id, purpose, status, created_at) VALUES (?, ?, ?, 'pending', NOW())",
                [$userId, $typeId, $purpose]
            );
            foreach ($filePaths as $path) {
                DB::execute('INSERT INTO attachments (request_id, file_path) VALUES (?, ?)', [$id, $path]);
            }
            RequestLog::add($id, $userId, null, 'pending');
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Does the resident already have an open request for this document type? */
    public static function hasOpenRequest(int $userId, int $typeId): bool
    {
        return (int) DB::scalar(
            "SELECT COUNT(*) FROM requests WHERE user_id = ? AND document_type_id = ? AND status IN ('pending','approved','signed')",
            [$userId, $typeId]
        ) > 0;
    }

    /**
     * Search + paginate. Filters: user_id, status, q (resident name or request id), type, from, to (created date).
     */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where  = '1 = 1';
        $params = [];
        if (!empty($f['user_id'])) {
            $where .= ' AND r.user_id = ?';
            $params[] = (int) $f['user_id'];
        }
        if (!empty($f['status'])) {
            $where .= ' AND r.status = ?';
            $params[] = $f['status'];
        }
        if (!empty($f['type'])) {
            $where .= ' AND r.document_type_id = ?';
            $params[] = (int) $f['type'];
        }
        if (!empty($f['q'])) {
            $where .= ' AND (u.full_name LIKE ? OR r.request_id = ?)';
            $params[] = '%' . $f['q'] . '%';
            $params[] = (int) $f['q'];
        }
        if (!empty($f['from'])) {
            $where .= ' AND r.created_at >= ?';
            $params[] = $f['from'] . ' 00:00:00';
        }
        if (!empty($f['to'])) {
            $where .= ' AND r.created_at <= ?';
            $params[] = $f['to'] . ' 23:59:59';
        }

        $total = (int) DB::scalar(
            "SELECT COUNT(*) FROM requests r JOIN users u ON u.user_id = r.user_id WHERE $where",
            $params
        );
        $offset = max(0, ($page - 1) * $perPage);
        $rows = DB::all(
            self::baseSelect() . " WHERE $where ORDER BY r.created_at DESC, r.request_id DESC LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total];
    }

    /** ['pending' => 4, 'approved' => 2, ...] optionally for one resident. */
    public static function countsByStatus(?int $userId = null): array
    {
        $counts = ['pending' => 0, 'approved' => 0, 'signed' => 0, 'rejected' => 0, 'released' => 0, 'cancelled' => 0];
        $sql    = 'SELECT status, COUNT(*) c FROM requests' . ($userId ? ' WHERE user_id = ?' : '') . ' GROUP BY status';
        foreach (DB::all($sql, $userId ? [$userId] : []) as $row) {
            $counts[$row['status']] = (int) $row['c'];
        }
        return $counts;
    }

    public static function attachments(int $requestId): array
    {
        return DB::all('SELECT * FROM attachments WHERE request_id = ? ORDER BY attachment_id', [$requestId]);
    }

    public static function attachment(int $attachmentId): ?array
    {
        return DB::one(
            'SELECT a.*, r.user_id AS owner_id FROM attachments a JOIN requests r ON r.request_id = a.request_id WHERE a.attachment_id = ?',
            [$attachmentId]
        );
    }

    /** Requests that are approved and still waiting for the captain's signature. */
    public static function awaitingSignature(int $limit = 5): array
    {
        return DB::all(self::baseSelect() . " WHERE r.status = 'approved' ORDER BY r.created_at LIMIT " . (int) $limit);
    }

    /**
     * Move a request from one status to the next and write the audit log.
     * The "AND status = :from" guard stops two users from acting on the same request twice.
     *
     * @param array $extra optional columns to update: reject_reason, pickup_date
     * @return bool false when the request was no longer in the expected status
     */
    public static function transition(int $id, string $from, string $to, int $actorId, array $extra = []): bool
    {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $set    = ['status = ?'];
            $params = [$to];
            foreach (['reject_reason', 'pickup_date'] as $column) {
                if (array_key_exists($column, $extra)) {
                    $set[]    = "$column = ?";
                    $params[] = $extra[$column];
                }
            }
            $params[] = $id;
            $params[] = $from;
            $changed  = DB::execute('UPDATE requests SET ' . implode(', ', $set) . ' WHERE request_id = ? AND status = ?', $params);
            if ($changed === 0) {
                $pdo->rollBack();
                return false;
            }
            RequestLog::add($id, $actorId, $from, $to);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Everything a detail page needs: the request, its files, its audit trail. */
    public static function bundle(int $id): ?array
    {
        $request = self::find($id);
        if ($request === null) {
            return null;
        }
        return [
            'request'     => $request,
            'attachments' => self::attachments($id),
            'logs'        => RequestLog::forRequest($id),
        ];
    }

    public static function setPickupDate(int $id, string $date): void
    {
        DB::execute('UPDATE requests SET pickup_date = ? WHERE request_id = ?', [$date, $id]);
    }
}
