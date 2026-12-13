<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Safe file uploads for valid IDs and request requirements.
 *
 * Safety rules: size limit, real MIME type check (not the browser's claim),
 * random file name, stored outside the public web path.
 */
final class Upload
{
    /**
     * Validate and move one uploaded file. Returns the path relative to storage/uploads.
     *
     * @throws RuntimeException with a message that is safe to show the user.
     */
    public static function store(array $file, string $subdir): string
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException('A file is too large. The limit is ' . self::maxMb() . ' MB per file.');
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('The file could not be uploaded. Please try again.');
        }
        if ($file['size'] > (int) Config::get('upload.max_bytes')) {
            throw new RuntimeException('A file is too large. The limit is ' . self::maxMb() . ' MB per file.');
        }

        $mime  = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $mimes = Config::get('upload.mimes');
        if (!isset($mimes[$mime])) {
            throw new RuntimeException('Only JPG, PNG or PDF files are allowed.');
        }

        $dir = rtrim((string) Config::get('upload.dir'), '/\\') . '/' . $subdir;
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('The upload folder is not writable.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . $mimes[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            throw new RuntimeException('The file could not be saved.');
        }
        return $subdir . '/' . $name;
    }

    /**
     * Turn the awkward $_FILES layout of <input type="file" multiple> into a list of single files.
     */
    public static function normalizeMultiple(?array $files): array
    {
        $list = [];
        if ($files === null || !isset($files['name']) || !is_array($files['name'])) {
            return $list;
        }
        foreach ($files['name'] as $i => $name) {
            if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $list[] = [
                'name'     => $name,
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
        }
        return $list;
    }

    /** True when a single-file input actually received a file. */
    public static function has(?array $file): bool
    {
        return $file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /** Absolute path of a stored file, or null if it is missing or escapes the upload folder. */
    public static function absolutePath(string $relative): ?string
    {
        $base = realpath((string) Config::get('upload.dir'));
        $full = realpath($base . '/' . $relative);
        if ($base === false || $full === false || strncmp($full, $base, strlen($base)) !== 0 || !is_file($full)) {
            return null;
        }
        return $full;
    }

    /** Remove a stored file (ignored when it does not exist). */
    public static function delete(?string $relative): void
    {
        if ($relative === null || $relative === '') {
            return;
        }
        $full = self::absolutePath($relative);
        if ($full !== null) {
            @unlink($full);
        }
    }

    private static function maxMb(): int
    {
        return (int) round(((int) Config::get('upload.max_bytes')) / 1048576);
    }
}
