<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

/**
 * Data access for the `users` table (residents, barangay staff and administrator).
 * Models only talk to the database. No HTML and no request handling here.
 */
final class User
{
    public static function findById(int $id): ?array
    {
        return DB::one('SELECT * FROM users WHERE user_id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return DB::one('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function emailExists(string $email, ?int $exceptId = null): bool
    {
        return (int) DB::scalar(
            'SELECT COUNT(*) FROM users WHERE email = ? AND user_id <> ?',
            [$email, $exceptId ?? 0]
        ) > 0;
    }

    /** Requirement: prevent duplicate resident records by checking name + birthdate. */
    public static function duplicateResident(string $fullName, string $birthdate, ?int $exceptId = null): bool
    {
        return (int) DB::scalar(
            "SELECT COUNT(*) FROM users
              WHERE role = 'resident' AND LOWER(TRIM(full_name)) = LOWER(TRIM(?)) AND birthdate = ? AND user_id <> ?",
            [$fullName, $birthdate, $exceptId ?? 0]
        ) > 0;
    }

    public static function createResident(array $d): int
    {
        return DB::insert(
            "INSERT INTO users (full_name, email, password, role, address, birthdate, valid_id_path, is_verified, verification_status, is_active)
             VALUES (?, ?, ?, 'resident', ?, ?, ?, 0, 'pending', 1)",
            [$d['full_name'], $d['email'], $d['password'], $d['address'], $d['birthdate'], $d['valid_id_path']]
        );
    }

    public static function updateProfile(int $id, array $d): void
    {
        DB::execute(
            'UPDATE users SET full_name = ?, address = ?, birthdate = ? WHERE user_id = ?',
            [$d['full_name'], $d['address'], $d['birthdate'], $id]
        );
    }

    public static function updatePassword(int $id, string $hash): void
    {
        DB::execute('UPDATE users SET password = ? WHERE user_id = ?', [$hash, $id]);
    }

    /** Replace the valid ID. A rejected registration goes back to "pending" for re-checking. */
    public static function updateValidId(int $id, string $path): void
    {
        DB::execute(
            // MySQL evaluates SET assignments left to right, so the remarks are cleared BEFORE the status changes.
            "UPDATE users SET valid_id_path = ?,
                    verification_remarks = IF(verification_status = 'rejected', NULL, verification_remarks),
                    verification_status = IF(verification_status = 'rejected', 'pending', verification_status)
              WHERE user_id = ?",
            [$path, $id]
        );
    }

    /** Staff decision on a registration: 'verified' or 'rejected'. */
    public static function setVerification(int $id, string $status, ?string $remarks): bool
    {
        return DB::execute(
            "UPDATE users SET verification_status = ?, is_verified = ?, verification_remarks = ?
              WHERE user_id = ? AND role = 'resident' AND verification_status = 'pending'",
            [$status, $status === 'verified' ? 1 : 0, $remarks, $id]
        ) > 0;
    }

    /** Undo a rejected registration: the resident goes back to the "pending" list for a new decision. */
    public static function undoRejection(int $id): bool
    {
        return DB::execute(
            "UPDATE users SET verification_status = 'pending', is_verified = 0, verification_remarks = NULL
              WHERE user_id = ? AND role = 'resident' AND verification_status = 'rejected'",
            [$id]
        ) > 0;
    }

    /** Paginated resident list for staff, filtered by verification status and a name/email search. */
    public static function residents(string $status, string $q, int $page, int $perPage): array
    {
        $where  = "role = 'resident' AND verification_status = ?";
        $params = [$status];
        if ($q !== '') {
            $where   .= ' AND (full_name LIKE ? OR email LIKE ?)';
            $params[] = "%$q%";
            $params[] = "%$q%";
        }
        $total  = (int) DB::scalar("SELECT COUNT(*) FROM users WHERE $where", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $rows   = DB::all(
            "SELECT * FROM users WHERE $where ORDER BY created_at DESC LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return ['rows' => $rows, 'total' => $total];
    }

    public static function countResidentsByVerification(): array
    {
        $out = ['pending' => 0, 'verified' => 0, 'rejected' => 0];
        foreach (DB::all("SELECT verification_status s, COUNT(*) c FROM users WHERE role = 'resident' GROUP BY verification_status") as $r) {
            $out[$r['s']] = (int) $r['c'];
        }
        return $out;
    }

    public static function staffAccounts(): array
    {
        return DB::all("SELECT * FROM users WHERE role = 'staff' ORDER BY is_active DESC, full_name");
    }

    public static function createStaff(string $name, string $email, string $hash): int
    {
        return DB::insert(
            "INSERT INTO users (full_name, email, password, role, address, birthdate, is_verified, verification_status, is_active)
             VALUES (?, ?, ?, 'staff', 'Barangay Hall, Alapan 1-B, Imus, Cavite', '1990-01-01', 1, 'verified', 1)",
            [$name, $email, $hash]
        );
    }

    public static function updateStaff(int $id, string $name, string $email, ?string $hash): void
    {
        if ($hash !== null) {
            DB::execute("UPDATE users SET full_name = ?, email = ?, password = ? WHERE user_id = ? AND role = 'staff'", [$name, $email, $hash, $id]);
        } else {
            DB::execute("UPDATE users SET full_name = ?, email = ? WHERE user_id = ? AND role = 'staff'", [$name, $email, $id]);
        }
    }

    public static function setStaffActive(int $id, bool $active): void
    {
        DB::execute("UPDATE users SET is_active = ? WHERE user_id = ? AND role = 'staff'", [$active ? 1 : 0, $id]);
    }

    /** The administrator who signs documents (printed as the Punong Barangay). */
    public static function captain(): ?array
    {
        return DB::one("SELECT * FROM users WHERE role = 'admin' AND is_active = 1 ORDER BY user_id LIMIT 1");
    }
}
