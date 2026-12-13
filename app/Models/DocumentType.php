<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

/**
 * Data access for `document_types` (barangay clearance, certificate of residency ...).
 */
final class DocumentType
{
    public static function all(bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM document_types' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY name';
        return DB::all($sql);
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM document_types WHERE document_type_id = ?', [$id]);
    }

    public static function nameExists(string $name, ?int $exceptId = null): bool
    {
        return (int) DB::scalar(
            'SELECT COUNT(*) FROM document_types WHERE LOWER(name) = LOWER(?) AND document_type_id <> ?',
            [$name, $exceptId ?? 0]
        ) > 0;
    }

    public static function create(string $name, float $fee, string $requirements): int
    {
        return DB::insert(
            'INSERT INTO document_types (name, fee, requirements, is_active) VALUES (?, ?, ?, 1)',
            [$name, $fee, $requirements]
        );
    }

    public static function update(int $id, string $name, float $fee, string $requirements): void
    {
        DB::execute(
            'UPDATE document_types SET name = ?, fee = ?, requirements = ? WHERE document_type_id = ?',
            [$name, $fee, $requirements, $id]
        );
    }

    public static function setActive(int $id, bool $active): void
    {
        DB::execute('UPDATE document_types SET is_active = ? WHERE document_type_id = ?', [$active ? 1 : 0, $id]);
    }
}
