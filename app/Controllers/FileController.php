<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Upload;
use App\Models\DocRequest;
use App\Models\User;

/**
 * Streams private uploads (valid IDs and request attachments).
 * Files live in storage/uploads (blocked by Apache) so they can only be read
 * here, after checking who is asking.
 */
final class FileController extends Controller
{
    /** A request attachment: the owner, staff or the administrator may view it. */
    public function attachment(int $id): void
    {
        $file = DocRequest::attachment($id);
        if ($file === null || !$this->allowed((int) $file['owner_id'])) {
            $this->notFound();
            return;
        }
        $this->stream($file['file_path']);
    }

    /** A resident's valid ID: the owner, staff or the administrator may view it. */
    public function validId(int $userId): void
    {
        $user = User::findById($userId);
        if ($user === null || $user['valid_id_path'] === null || !$this->allowed($userId)) {
            $this->notFound();
            return;
        }
        $this->stream($user['valid_id_path']);
    }

    private function allowed(int $ownerId): bool
    {
        return Auth::id() === $ownerId || in_array(Auth::role(), ['staff', 'admin'], true);
    }

    private function stream(string $relativePath): void
    {
        $full = Upload::absolutePath($relativePath);
        if ($full === null) {
            $this->notFound();
            return;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($full) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: inline; filename="' . basename($full) . '"');
        readfile($full);
    }
}
