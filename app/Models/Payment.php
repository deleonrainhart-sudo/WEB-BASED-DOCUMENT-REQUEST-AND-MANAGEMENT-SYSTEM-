<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;
use PDOException;
use RuntimeException;

/**
 * Data access for `payments` (one payment per request, recorded by staff).
 */
final class Payment
{
    public static function forRequest(int $requestId): ?array
    {
        return DB::one(
            'SELECT p.*, u.full_name AS recorded_by_name
               FROM payments p JOIN users u ON u.user_id = p.recorded_by
              WHERE p.request_id = ?',
            [$requestId]
        );
    }

    /** @throws RuntimeException when the receipt number is already used or a payment exists. */
    public static function record(int $requestId, float $amount, string $receiptNo, int $staffId): void
    {
        try {
            DB::insert(
                'INSERT INTO payments (request_id, amount, receipt_no, recorded_by, paid_at) VALUES (?, ?, ?, ?, NOW())',
                [$requestId, $amount, $receiptNo, $staffId]
            );
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('That official receipt number is already used, or this request already has a payment.');
            }
            throw $e;
        }
    }
}
