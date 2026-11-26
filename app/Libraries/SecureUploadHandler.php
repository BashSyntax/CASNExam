<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Hardened image & document upload processor:
 * - Verifies real binary MIME via finfo (ignores spoofed client extensions)
 * - Validates magic bytes for PDF and getimagesize() for images
 * - Guards against decompression / pixel-flood bombs (> 40 MP)
 * - Fixes smartphone EXIF orientation (JPEG)
 * - Auto-resizes large mobile photos & re-encodes via GD to strip EXIF/GPS & embedded polyglot payloads
 * - Writes directory hardening (.htaccess + index.html)
 */
class SecureUploadHandler
{
    public const MAX_IMAGE_INPUT_BYTES = 12 * 1024 * 1024; // 12 MB raw mobile camera photo accepted before resize
    public const MAX_PDF_INPUT_BYTES   = 4 * 1024 * 1024;  // 4 MB PDF
    public const MAX_MEGAPIXELS        = 40_000_000;       // 40 MP anti-decompression-bomb limit
    public const MAX_DIMENSION_RAW     = 10000;

    /**
     * Process an uploaded payment proof (JPG, PNG, WEBP -> resized & re-encoded JPEG; or PDF validated).
     *
     * @return array{ok:bool, error?:string, path?:string, saved_bytes?:int, width?:int, height?:int}
     */
    public static function processPaymentProof(UploadedFile $file, string $invoiceCode): array
    {
        return self::processUpload($file, [
            'target_dir'    => WRITEPATH . 'uploads/payment_proofs',
            'rel_prefix'    => 'payment_proofs/',
            'name_prefix'   => strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $invoiceCode) ?: 'proof'),
            'allow_pdf'     => true,
            'max_dim'       => 1280,
            'jpeg_quality'  => 80,
            'output_format' => 'jpg', // Re-encode images to compact JPEG (~80-180 KB)
        ]);
    }

    /**
     * Process an uploaded QRIS image (JPG, PNG, WEBP -> resized <= 1000px, crisp PNG/JPG).
     *
     * @return array{ok:bool, error?:string, path?:string, saved_bytes?:int, width?:int, height?:int}
     */
    public static function processQrisImage(UploadedFile $file): array
    {
        return self::processUpload($file, [
            'target_dir'    => FCPATH . 'uploads/qris',
            'rel_prefix'    => 'uploads/qris/',
            'name_prefix'   => 'qris_' . date('YmdHis'),
            'allow_pdf'     => false,
            'max_dim'       => 1000,
            'jpeg_quality'  => 90,
            'output_format' => 'png', // Crisp lossless QR modules for reliable scanning
        ]);
    }

    /**
     * Core secure upload & resize pipeline for HTTP UploadedFile.
     *
     * @return array{ok:bool, error?:string, path?:string, saved_bytes?:int, width?:int, height?:int}
     */
    public static function processUpload(UploadedFile $file, array $opts): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'error' => 'File unggahan tidak valid atau rusak.'];
        }

        return self::processFilePath($file->getTempName(), (int) $file->getSize(), $opts);
    }

    /**
     * Core validation, EXIF auto-orient, resize & clean re-encoding pipeline on a local temp file path.
     *
     * @return array{ok:bool, error?:string, path?:string, saved_bytes?:int, width?:int, height?:int}
     */
    public static function processFilePath(string $tmpPath, int $rawSize, array $opts): array
    {
        if (! is_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Berkas sementara tidak ditemukan.'];
        }

        // 1. Real MIME detection via finfo (never trust client extension/Content-Type alone)
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = strtolower((string) $finfo->file($tmpPath));

        $allowedImageMimes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];
        $allowPdf = (bool) ($opts['allow_pdf'] ?? false);

        if ($mime === 'application/pdf') {
            if (! $allowPdf) {
                return ['ok' => false, 'error' => 'Format PDF tidak diizinkan. Gunakan gambar JPG, PNG, atau WEBP.'];
            }
            $size = $rawSize;
            if ($size <= 0 || $size > self::MAX_PDF_INPUT_BYTES) {
                return ['ok' => false, 'error' => 'Ukuran file PDF maksimal 4 MB.'];
            }
            // Verify %PDF- magic header
            $header = (string) file_get_contents($tmpPath, false, null, 0, 5);
            if ($header !== '%PDF-') {
                return ['ok' => false, 'error' => 'Isi file PDF tidak valid (header tidak cocok).'];
            }

            $targetDir = rtrim((string) $opts['target_dir'], '/');
            self::ensureHardenedDirectory($targetDir);
            $newName  = $opts['name_prefix'] . '_' . bin2hex(random_bytes(5)) . '.pdf';
            $destPath = $targetDir . '/' . $newName;
            if (! @copy($tmpPath, $destPath)) {
                return ['ok' => false, 'error' => 'Gagal menyimpan file PDF.'];
            }
            @chmod($destPath, 0644);

            return [
                'ok'          => true,
                'path'        => $opts['rel_prefix'] . $newName,
                'saved_bytes' => is_file($destPath) ? (int) filesize($destPath) : $size,
            ];
        }

        if (! in_array($mime, $allowedImageMimes, true)) {
            return ['ok' => false, 'error' => 'Format file ditolak demi keamanan. Hanya mendukung gambar JPG, PNG, WEBP' . ($allowPdf ? ', atau PDF' : '') . '.'];
        }

        // 2. Raw file size guard (12 MB max before resize)
        if ($rawSize <= 0 || $rawSize > self::MAX_IMAGE_INPUT_BYTES) {
            return ['ok' => false, 'error' => 'Ukuran file gambar terlalu besar (maksimal 12 MB sebelum kompresi otomatis).'];
        }

        // 3. Structural image verification + Decompression Bomb protection
        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
            return ['ok' => false, 'error' => 'File bukan gambar valid atau rusak.'];
        }
        $srcW = (int) $imgInfo[0];
        $srcH = (int) $imgInfo[1];
        if ($srcW > self::MAX_DIMENSION_RAW || $srcH > self::MAX_DIMENSION_RAW || ($srcW * $srcH) > self::MAX_MEGAPIXELS) {
            return ['ok' => false, 'error' => 'Resolusi gambar terlalu besar (maksimal 40 MP).'];
        }

        // 4. Decode into GD resource (also rejects malformed/polyglot files)
        $srcImg = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmpPath),
            'image/png'  => @imagecreatefrompng($tmpPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false,
            default      => false,
        };

        if (! $srcImg) {
            return ['ok' => false, 'error' => 'Gagal memproses gambar. Pastikan file tidak rusak.'];
        }

        // 5. Auto-rotate JPEG based on smartphone EXIF Orientation tag before stripping EXIF
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmpPath);
            $ori  = (int) ($exif['Orientation'] ?? 1);
            $rotated = match ($ori) {
                3 => @imagerotate($srcImg, 180, 0),
                6 => @imagerotate($srcImg, -90, 0),
                8 => @imagerotate($srcImg, 90, 0),
                default => false,
            };
            if ($rotated) {
                $srcImg = $rotated;
                $srcW   = imagesx($srcImg);
                $srcH   = imagesy($srcImg);
            }
        }

        // 6. Proportional resize down to max_dim (never upscale small images)
        $maxDim = (int) ($opts['max_dim'] ?? 1280);
        $dstW   = $srcW;
        $dstH   = $srcH;
        if ($srcW > $maxDim || $srcH > $maxDim) {
            $ratio = min($maxDim / $srcW, $maxDim / $srcH);
            $dstW  = max(1, (int) round($srcW * $ratio));
            $dstH  = max(1, (int) round($srcH * $ratio));
        }

        $dstImg = imagecreatetruecolor($dstW, $dstH);
        // Fill white background cleanly (handles transparent PNG/WEBP -> JPEG cleanly, also ensures readable QRIS)
        $white = imagecolorallocate($dstImg, 255, 255, 255);
        imagefill($dstImg, 0, 0, $white);
        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
        unset($srcImg);

        // 7. Re-encode cleanly (destroys EXIF GPS & any appended PHP/HTML payloads)
        $targetDir = rtrim((string) $opts['target_dir'], '/');
        self::ensureHardenedDirectory($targetDir);

        $format   = ($opts['output_format'] ?? 'jpg') === 'png' ? 'png' : 'jpg';
        $quality  = (int) ($opts['jpeg_quality'] ?? 80);
        $newName  = $opts['name_prefix'] . '_' . bin2hex(random_bytes(5)) . '.' . $format;
        $destPath = $targetDir . '/' . $newName;

        $saved = $format === 'png'
            ? @imagepng($dstImg, $destPath, 6)
            : @imagejpeg($dstImg, $destPath, $quality);

        unset($dstImg);

        if (! $saved || ! is_file($destPath)) {
            return ['ok' => false, 'error' => 'Gagal menyimpan gambar hasil kompresi.'];
        }
        @chmod($destPath, 0644);

        return [
            'ok'          => true,
            'path'        => $opts['rel_prefix'] . $newName,
            'saved_bytes' => (int) filesize($destPath),
            'width'       => $dstW,
            'height'      => $dstH,
        ];
    }

    /**
     * Delete a single payment proof stored under writable/uploads/
     */
    public static function deleteProofFile(?string $relativePath): bool
    {
        if (empty($relativePath)) {
            return false;
        }
        $safeRel  = ltrim(str_replace(['..', '\\'], ['', '/'], $relativePath), '/');
        $fullPath = WRITEPATH . 'uploads/' . $safeRel;
        if (is_file($fullPath)) {
            return @unlink($fullPath);
        }
        return false;
    }

    /**
     * Delete all uploaded proof images/PDFs in writable/uploads/payment_proofs/
     *
     * @return array{deleted_files:int, freed_bytes:int}
     */
    public static function purgeDirectory(string $dirPath): array
    {
        $deleted = 0;
        $freed   = 0;
        if (! is_dir($dirPath)) {
            return ['deleted_files' => 0, 'freed_bytes' => 0];
        }

        $items = @scandir($dirPath) ?: [];
        foreach ($items as $item) {
            if ($item === '.' || $item === '..' || $item === '.htaccess' || $item === 'index.html' || $item === '.gitkeep') {
                continue;
            }
            $full = rtrim($dirPath, '/') . '/' . $item;
            if (is_file($full)) {
                $size = (int) @filesize($full);
                if (@unlink($full)) {
                    $deleted++;
                    $freed += $size;
                }
            }
        }

        return ['deleted_files' => $deleted, 'freed_bytes' => $freed];
    }

    /**
     * Get file count & total size (bytes) of an upload folder (ignoring hardening files).
     *
     * @return array{count:int, bytes:int, formatted:string}
     */
    public static function getDirectoryStats(string $dirPath): array
    {
        $count = 0;
        $bytes = 0;
        if (is_dir($dirPath)) {
            $items = @scandir($dirPath) ?: [];
            foreach ($items as $item) {
                if ($item === '.' || $item === '..' || $item === '.htaccess' || $item === 'index.html' || $item === '.gitkeep') {
                    continue;
                }
                $full = rtrim($dirPath, '/') . '/' . $item;
                if (is_file($full)) {
                    $count++;
                    $bytes += (int) @filesize($full);
                }
            }
        }

        return [
            'count'     => $count,
            'bytes'     => $bytes,
            'formatted' => self::formatBytes($bytes),
        ];
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    private static function ensureHardenedDirectory(string $dirPath): void
    {
        if (! is_dir($dirPath)) {
            mkdir($dirPath, 0775, true);
        }

        $htaccess = $dirPath . '/.htaccess';
        if (! is_file($htaccess)) {
            @file_put_contents(
                $htaccess,
                "Options -Indexes\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|phar|pl|py|cgi|sh)$\">\n    Require all denied\n</FilesMatch>\n"
            );
        }

        $index = $dirPath . '/index.html';
        if (! is_file($index)) {
            @file_put_contents($index, '');
        }
    }
}
