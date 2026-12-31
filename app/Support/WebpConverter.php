<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class WebpConverter
{
    public static function isConvertibleExtension(string $ext): bool
    {
        return in_array(strtolower(ltrim($ext, '.')), ['png', 'jpg', 'jpeg', 'gif'], true);
    }

    public static function convertToWebp(string $sourcePath, string $destPath, int $quality = 85): bool
    {
        if (!is_file($sourcePath)) {
            return false;
        }

        $info = @getimagesize($sourcePath);
        $type = $info[2] ?? null;

        if ($type === IMAGETYPE_GIF && static::isAnimatedGif($sourcePath)) {
            return false;
        }

        $destDir = dirname($destPath);
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0775, true);
        }

        if (function_exists('imagewebp')) {
            $img = match ($type) {
                IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
                IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
                IMAGETYPE_GIF => @imagecreatefromgif($sourcePath),
                default => null,
            };

            if (!$img) {
                return false;
            }

            if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
                $img = static::applyExifOrientation($img, $sourcePath);
            }

            if (function_exists('imageistruecolor') && !imageistruecolor($img)) {
                @imagepalettetotruecolor($img);
            }

            @imagealphablending($img, true);
            @imagesavealpha($img, true);

            $ok = @imagewebp($img, $destPath, $quality);
            @imagedestroy($img);

            if ($ok && is_file($destPath) && filesize($destPath) > 0) {
                return true;
            }

            @unlink($destPath);
        }

        if (extension_loaded('imagick') && class_exists(\Imagick::class)) {
            try {
                $im = new \Imagick($sourcePath);
                $im->setImageFormat('webp');
                $im->setImageCompressionQuality($quality);
                $im->writeImage($destPath);
                $im->clear();
                $im->destroy();

                return is_file($destPath) && filesize($destPath) > 0;
            } catch (\Throwable) {
                @unlink($destPath);
            }
        }

        return false;
    }

    public static function storeToPublicCmsUploads(TemporaryUploadedFile $file, string $directory, int $quality = 85): string
    {
        $cleanDir = trim($directory, '/');
        $dir = public_path('cms-uploads/' . $cleanDir);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $originalName = $file->getClientOriginalName();
        $stem = pathinfo($originalName, PATHINFO_FILENAME) ?: 'image';
        $ext = strtolower((string) ($file->getClientOriginalExtension() ?: pathinfo($originalName, PATHINFO_EXTENSION)));
        $sourcePath = $file->getRealPath();

        if ($sourcePath && static::isConvertibleExtension($ext)) {
            $tmpWebp = tempnam(sys_get_temp_dir(), 'webp_') . '.webp';
            if (static::convertToWebp($sourcePath, $tmpWebp, $quality)) {
                $webpName = $stem . '.webp';
                $target = $dir . DIRECTORY_SEPARATOR . $webpName;
                if (file_exists($target) && md5_file($target) !== md5_file($tmpWebp)) {
                    $webpName = $stem . '-' . time() . '.webp';
                    $target = $dir . DIRECTORY_SEPARATOR . $webpName;
                }
                @rename($tmpWebp, $target) || (@copy($tmpWebp, $target) && @unlink($tmpWebp));

                return 'cms-uploads/' . $cleanDir . '/' . $webpName;
            }
            @unlink($tmpWebp);
        }

        $name = $originalName;
        $target = $dir . DIRECTORY_SEPARATOR . $name;
        if (file_exists($target) && $sourcePath && md5_file($target) !== md5_file($sourcePath)) {
            $name = $stem . '-' . time() . '.' . $ext;
            $target = $dir . DIRECTORY_SEPARATOR . $name;
        }
        copy($sourcePath, $target);

        return 'cms-uploads/' . $cleanDir . '/' . $name;
    }

    public static function storeToDisk(
        TemporaryUploadedFile $file,
        string $disk,
        string $directory,
        string $visibility = 'public',
        int $quality = 85
    ): string {
        $cleanDir = trim($directory, '/');
        $originalName = $file->getClientOriginalName();
        $stem = pathinfo($originalName, PATHINFO_FILENAME) ?: 'image';
        $ext = strtolower((string) ($file->getClientOriginalExtension() ?: pathinfo($originalName, PATHINFO_EXTENSION)));
        $sourcePath = $file->getRealPath();

        if ($sourcePath && static::isConvertibleExtension($ext)) {
            $tmpWebp = tempnam(sys_get_temp_dir(), 'webp_') . '.webp';
            if (static::convertToWebp($sourcePath, $tmpWebp, $quality)) {
                $webpName = $stem . '.webp';
                $relPath = ($cleanDir !== '' ? $cleanDir . '/' : '') . $webpName;
                $storage = Storage::disk($disk);

                if ($storage->exists($relPath)) {
                    $webpName = $stem . '-' . time() . '.webp';
                    $relPath = ($cleanDir !== '' ? $cleanDir . '/' : '') . $webpName;
                }

                $storage->put($relPath, file_get_contents($tmpWebp), ['visibility' => $visibility]);
                @unlink($tmpWebp);

                return $relPath;
            }
            @unlink($tmpWebp);
        }

        $method = $visibility === 'public' ? 'storePubliclyAs' : 'storeAs';
        return (string) $file->{$method}($cleanDir, $originalName, $disk);
    }

    protected static function isAnimatedGif(string $path): bool
    {
        $fh = @fopen($path, 'rb');
        if (!$fh) {
            return false;
        }

        $count = 0;
        while (!feof($fh) && $count < 2) {
            $chunk = fread($fh, 1024 * 100);
            $count += preg_match_all('#\x00\x21\xF9\x04.{4}\x00[\x2C\x21]#s', (string) $chunk);
        }
        fclose($fh);

        return $count > 1;
    }

    protected static function applyExifOrientation(mixed $img, string $path): mixed
    {
        $exif = @exif_read_data($path);
        $orientation = $exif['Orientation'] ?? null;

        return match ($orientation) {
            3 => imagerotate($img, 180, 0) ?: $img,
            6 => imagerotate($img, -90, 0) ?: $img,
            8 => imagerotate($img, 90, 0) ?: $img,
            default => $img,
        };
    }
}

