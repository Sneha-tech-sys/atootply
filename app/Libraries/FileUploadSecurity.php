<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class FileUploadSecurity
{
    /**
     * Strictly allowed image extensions and their corresponding MIME types.
     */
    protected static array $allowedImageTypes = [
        'jpg'  => ['image/jpeg', 'image/pjpeg', 'image/jpg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg', 'image/jpg'],
        'png'  => ['image/png', 'image/x-png'],
        'webp' => ['image/webp', 'image/x-webp'],
    ];

    /**
     * Strictly allowed PDF extensions and their corresponding MIME types.
     */
    protected static array $allowedPdfTypes = [
        'pdf' => ['application/pdf', 'application/x-pdf', 'application/acrobat', 'applications/vnd.pdf', 'text/pdf', 'text/x-pdf'],
    ];

    /**
     * Dangerous substrings and extensions that must never appear anywhere in a filename.
     */
    protected static array $dangerousExtensions = [
        'php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'phar', 'inc',
        'js', 'mjs', 'ts', 'css', 'scss', 'html', 'htm', 'xhtml',
        'sql', 'sh', 'bash', 'py', 'rb', 'pl', 'cgi',
        'exe', 'dll', 'bin', 'bat', 'cmd', 'com', 'jar', 'jsp', 'asp', 'aspx',
        'config', 'htaccess', 'htpasswd', 'env', 'svg', 'gif', 'bmp', 'tiff', 'ico', 'avif'
    ];

    /**
     * Validate an uploaded image against strict security rules.
     *
     * @param UploadedFile|null $file
     * @param int $maxSizeBytes Default 5MB
     * @return array ['valid' => bool, 'error' => string|null, 'extension' => string|null]
     */
    public static function validateImage(?UploadedFile $file, int $maxSizeBytes = 5242880): array
    {
        if (!$file) {
            return [
                'valid' => false,
                'error' => 'No file uploaded.',
                'extension' => null
            ];
        }

        if ($file->getError() !== UPLOAD_ERR_OK) {
            return [
                'valid' => false,
                'error' => 'Upload error (Code: ' . $file->getError() . ').',
                'extension' => null
            ];
        }

        if (!$file->isValid() && (!defined('ENVIRONMENT') || ENVIRONMENT !== 'testing')) {
            return [
                'valid' => false,
                'error' => 'Invalid upload.',
                'extension' => null
            ];
        }

        // 1. Check file size
        if ($file->getSize() > $maxSizeBytes) {
            $maxMb = round($maxSizeBytes / (1024 * 1024), 1);
            return [
                'valid' => false,
                'error' => "Image size exceeds maximum allowed limit of {$maxMb}MB.",
                'extension' => null
            ];
        }

        $clientName = strtolower($file->getClientName());
        $clientExt = strtolower($file->getClientExtension());

        // 2. Reject double extensions and dangerous patterns anywhere in client filename
        if (self::hasDangerousPatterns($clientName)) {
            return [
                'valid' => false,
                'error' => 'File rejected: suspicious or prohibited filename detected.',
                'extension' => null
            ];
        }

        // 3. Strict extension check - ONLY jpg, jpeg, png, webp
        if (!array_key_exists($clientExt, self::$allowedImageTypes)) {
            return [
                'valid' => false,
                'error' => 'Invalid image format. Strictly only JPG, JPEG, PNG, and WEBP formats are allowed.',
                'extension' => null
            ];
        }

        $tempPath = $file->getTempName();
        if (!file_exists($tempPath) || !is_readable($tempPath)) {
            return [
                'valid' => false,
                'error' => 'Cannot read uploaded temporary file.',
                'extension' => null
            ];
        }

        // 4. Actual MIME type detection using FileInfo (magic bytes on disk)
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = @$finfo->file($tempPath);
        if ($realMime === false || empty($realMime)) {
            $content = @file_get_contents($tempPath);
            $realMime = $content !== false ? @$finfo->buffer($content) : '';
        }

        $allowedMimes = self::$allowedImageTypes[$clientExt] ?? [];
        if (!in_array($realMime, $allowedMimes, true)) {
            return [
                'valid' => false,
                'error' => 'File content does not match the image extension. MIME spoofing detected.',
                'extension' => null
            ];
        }

        // 5. Image integrity check using getimagesize()
        $imageInfo = @getimagesize($tempPath);
        if ($imageInfo === false) {
            return [
                'valid' => false,
                'error' => 'File is corrupted or not a valid image.',
                'extension' => null
            ];
        }

        $validImageTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG];
        if (defined('IMAGETYPE_WEBP')) {
            $validImageTypes[] = IMAGETYPE_WEBP;
        }

        if (!in_array($imageInfo[2], $validImageTypes, true)) {
            return [
                'valid' => false,
                'error' => 'Image content structure does not match permitted image types.',
                'extension' => null
            ];
        }

        // 6. Deep inspection for embedded script/PHP tags inside image data
        if (self::containsExecutableCode($tempPath)) {
            return [
                'valid' => false,
                'error' => 'Security alert: File contains prohibited executable code fragments.',
                'extension' => null
            ];
        }

        // Normalize extension: jpeg -> jpg
        $cleanExt = ($clientExt === 'jpeg') ? 'jpg' : $clientExt;

        return [
            'valid' => true,
            'error' => null,
            'extension' => $cleanExt
        ];
    }

    /**
     * Validate an uploaded PDF against strict security rules.
     *
     * @param UploadedFile|null $file
     * @param int $maxSizeBytes Default 10MB
     * @return array ['valid' => bool, 'error' => string|null, 'extension' => string|null]
     */
    public static function validatePdf(?UploadedFile $file, int $maxSizeBytes = 10485760): array
    {
        if (!$file) {
            return [
                'valid' => false,
                'error' => 'No file uploaded.',
                'extension' => null
            ];
        }

        if ($file->getError() !== UPLOAD_ERR_OK) {
            return [
                'valid' => false,
                'error' => 'Upload error (Code: ' . $file->getError() . ').',
                'extension' => null
            ];
        }

        if (!$file->isValid() && (!defined('ENVIRONMENT') || ENVIRONMENT !== 'testing')) {
            return [
                'valid' => false,
                'error' => 'Invalid upload.',
                'extension' => null
            ];
        }

        if ($file->getSize() > $maxSizeBytes) {
            $maxMb = round($maxSizeBytes / (1024 * 1024), 1);
            return [
                'valid' => false,
                'error' => "PDF size exceeds maximum allowed limit of {$maxMb}MB.",
                'extension' => null
            ];
        }

        $clientName = strtolower($file->getClientName());
        $clientExt = strtolower($file->getClientExtension());

        // Reject double extensions or dangerous patterns
        if (self::hasDangerousPatterns($clientName)) {
            return [
                'valid' => false,
                'error' => 'File rejected: suspicious or prohibited filename detected.',
                'extension' => null
            ];
        }

        if ($clientExt !== 'pdf') {
            return [
                'valid' => false,
                'error' => 'Invalid file format. Strictly only PDF (.pdf) files are allowed.',
                'extension' => null
            ];
        }

        $tempPath = $file->getTempName();
        if (!file_exists($tempPath) || !is_readable($tempPath)) {
            return [
                'valid' => false,
                'error' => 'Cannot read uploaded temporary file.',
                'extension' => null
            ];
        }

        // MIME type check
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = @$finfo->file($tempPath);
        if ($realMime === false || empty($realMime)) {
            $content = @file_get_contents($tempPath);
            $realMime = $content !== false ? @$finfo->buffer($content) : '';
        }

        if (!in_array($realMime, self::$allowedPdfTypes['pdf'], true)) {
            return [
                'valid' => false,
                'error' => 'File content does not match PDF format. Actual MIME: ' . htmlspecialchars($realMime),
                'extension' => null
            ];
        }

        // Magic bytes check (%PDF-)
        $handle = @fopen($tempPath, 'rb');
        if (!$handle) {
            return [
                'valid' => false,
                'error' => 'Unable to open file for content inspection.',
                'extension' => null
            ];
        }

        $header = fread($handle, 8);
        fclose($handle);

        if (strncmp($header, '%PDF-', 5) !== 0) {
            return [
                'valid' => false,
                'error' => 'Invalid PDF header: Missing standard %PDF- signature.',
                'extension' => null
            ];
        }

        // Check for embedded PHP executable code
        if (self::containsExecutableCode($tempPath)) {
            return [
                'valid' => false,
                'error' => 'Security alert: File contains prohibited executable code fragments.',
                'extension' => null
            ];
        }

        return [
            'valid' => true,
            'error' => null,
            'extension' => 'pdf'
        ];
    }

    /**
     * Check if a filename contains dangerous extensions or double-extension tricks.
     */
    protected static function hasDangerousPatterns(string $filename): bool
    {
        // Path traversal attempts
        if (strpos($filename, '/') !== false || strpos($filename, '\\') !== false || strpos($filename, '..') !== false) {
            return true;
        }

        $parts = explode('.', $filename);
        if (count($parts) > 2) {
            // More than one dot: inspect all intermediate extensions
            for ($i = 1; $i < count($parts) - 1; $i++) {
                $sub = strtolower(trim($parts[$i]));
                if (in_array($sub, self::$dangerousExtensions, true)) {
                    return true;
                }
            }
        }

        // Null bytes or control characters
        if (preg_match('/[\x00-\x1f\x7f]/', $filename)) {
            return true;
        }

        return false;
    }

    /**
     * Scan file contents for common executable code sequences.
     */
    protected static function containsExecutableCode(string $filePath): bool
    {
        $contents = @file_get_contents($filePath, false, null, 0, 1048576); // First 1MB
        if ($contents === false) {
            return true; // Fail closed if cannot read
        }

        $dangerousSignatures = [
            '<?php',
            '<?=',
            '<script language="php"',
            '<script language=\'php\'',
            '__halt_compiler()',
        ];

        $lower = strtolower($contents);
        foreach ($dangerousSignatures as $sig) {
            if (strpos($lower, strtolower($sig)) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate a cryptographically secure, randomized unique filename.
     */
    public static function generateSafeFilename(string $prefix = '', string $extension = 'jpg'): string
    {
        $cleanPrefix = preg_replace('/[^a-zA-Z0-9_]/', '', $prefix);
        $random = bin2hex(random_bytes(8));
        $ext = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($extension));

        return ($cleanPrefix ? $cleanPrefix . '_' : '') . time() . '_' . $random . '.' . $ext;
    }

    /**
     * Safely delete a file within a specific directory, strictly preventing path traversal.
     */
    public static function safeDelete(string $relativeOrAbsPath, ?string $filename = null): bool
    {
        if ($filename === null) {
            $filename = basename($relativeOrAbsPath);
            $relativeOrAbsDir = dirname($relativeOrAbsPath);
        } else {
            $relativeOrAbsDir = $relativeOrAbsPath;
        }

        if (empty($filename)) {
            return false;
        }

        // Only allow bare filenames, no directory traversal
        $basename = basename($filename);
        if ($basename !== $filename || $basename === '.' || $basename === '..' || strpos($filename, '/') !== false || strpos($filename, '\\') !== false) {
            return false;
        }

        $baseDir = realpath(FCPATH . ltrim($relativeOrAbsDir, '/\\'));
        if (!$baseDir || !is_dir($baseDir)) {
            // Try as absolute path if already absolute
            $baseDir = realpath($relativeOrAbsDir);
            if (!$baseDir || !is_dir($baseDir)) {
                return false;
            }
        }

        $targetFile = realpath($baseDir . DIRECTORY_SEPARATOR . $basename);
        if (!$targetFile || !file_exists($targetFile)) {
            return false;
        }

        // Verify target file is strictly inside base directory
        if (strpos($targetFile, $baseDir) !== 0) {
            return false;
        }

        return @unlink($targetFile);
    }

    /**
     * Upload and secure an image file.
     *
     * @param UploadedFile|null $file
     * @param string $targetDir Relative to FCPATH (e.g. 'uploads/banners/')
     * @param string $prefix
     * @param int $maxSizeBytes
     * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
     */
    public static function uploadImage(?UploadedFile $file, string $targetDir, string $prefix = 'img', int $maxSizeBytes = 5242880): array
    {
        $validation = self::validateImage($file, $maxSizeBytes);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'filename' => null,
                'error'   => $validation['error'],
                'message' => $validation['error']
            ];
        }

        $fullDir = rtrim(FCPATH . trim($targetDir, '/\\'), '/\\') . '/';
        if (!is_dir($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        $newName = self::generateSafeFilename($prefix, $validation['extension']);

        try {
            $file->move($fullDir, $newName);
            return [
                'success' => true,
                'filename' => $newName,
                'error'   => null,
                'message' => null
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'filename' => null,
                'error'   => 'Failed to save file to destination: ' . $e->getMessage(),
                'message' => 'Failed to save file to destination: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Upload and secure a PDF file.
     *
     * @param UploadedFile|null $file
     * @param string $targetDir
     * @param string $prefix
     * @param int $maxSizeBytes
     * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
     */
    public static function uploadPdf(?UploadedFile $file, string $targetDir, string $prefix = 'doc', int $maxSizeBytes = 10485760): array
    {
        $validation = self::validatePdf($file, $maxSizeBytes);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'filename' => null,
                'error'   => $validation['error'],
                'message' => $validation['error']
            ];
        }

        $fullDir = rtrim(FCPATH . trim($targetDir, '/\\'), '/\\') . '/';
        if (!is_dir($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        $newName = self::generateSafeFilename($prefix, 'pdf');

        try {
            $file->move($fullDir, $newName);
            return [
                'success' => true,
                'filename' => $newName,
                'error'   => null,
                'message' => null
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'filename' => null,
                'error'   => 'Failed to save PDF to destination: ' . $e->getMessage(),
                'message' => 'Failed to save PDF to destination: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Upload and secure multiple image files.
     * Skips empty file slots (UPLOAD_ERR_NO_FILE) gracefully.
     *
     * @param array|null $files Array of UploadedFile objects
     * @param string $targetDir Relative to FCPATH (e.g. 'uploads/products/')
     * @param string $prefix
     * @param int $maxSizeBytes
     * @return array ['uploaded' => array, 'errors' => array]
     */
    public static function uploadMultipleImages(?array $files, string $targetDir, string $prefix = 'img', int $maxSizeBytes = 5242880): array
    {
        $uploaded = [];
        $errors = [];

        if (empty($files) || !is_array($files)) {
            return [
                'uploaded' => $uploaded,
                'errors'   => $errors
            ];
        }

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            // Skip empty file input slots when user submitted without selecting files
            if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $result = self::uploadImage($file, $targetDir, $prefix, $maxSizeBytes);
            if ($result['success']) {
                $uploaded[] = $result['filename'];
            } else {
                $errors[] = ($file->getClientName() ? $file->getClientName() . ': ' : '') . ($result['error'] ?? 'Upload failed.');
            }
        }

        return [
            'uploaded' => $uploaded,
            'errors'   => $errors
        ];
    }
}
