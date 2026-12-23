<?php

namespace App\Filament\Components;

use App\Support\ImageUrl;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * CMS image field: previews the image already on the UI (legacy public
 * filename or storage path) and saves NEW uploads into public/cms-uploads
 * so they work even when the storage symlink (public/storage) is missing
 * after an unzip/restore.
 *
 * Button Icon fix: the preview name is ALWAYS the real filename string.
 * Stored/original file names are ignored here -- a bad stored name value
 * (e.g. "[object Object]" saved by an earlier version, or an array/object
 * state value) made FilePond show "[object Object]" and blocked
 * remove/replace. State is also normalized on fill and on save so an
 * array/object/JSON value in the DB can never reach FilePond again.
 * Clicking the preview image itself replaces it (cms-image-click.js);
 * the cross (remove) button works normally.
 */
class ImageField
{
    public static function make(string $name, string $label, string $directory, ?string $default = null): FileUpload
    {
        $field = FileUpload::make($name)
            ->label($label)
            ->image()
            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/gif', 'image/webp', 'image/svg+xml', 'image/avif'])
            ->preserveFilenames()
            ->maxSize(5120)
            ->disk('public')
            ->visibility('public')
            ->directory($directory)
            ->fetchFileInformation(false)
            ->deletable(true)
            ->previewable(true)
            // Save: always store one clean string path, never an array/object.
            ->dehydrateStateUsing(static function (mixed $state) use ($default): ?string {
                return ImageUrl::normalize($state) ?? $default;
            })
            ->saveUploadedFileUsing(static function (TemporaryUploadedFile $file) use ($directory): ?string {
                $name = $file->getClientOriginalName();
                $dir = public_path('cms-uploads/' . trim($directory, '/'));
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $target = $dir . DIRECTORY_SEPARATOR . $name;
                if (file_exists($target) && md5_file($target) !== md5_file($file->getRealPath())) {
                    $name = pathinfo($name, PATHINFO_FILENAME) . '-' . time() . '.' . $file->getClientOriginalExtension();
                    $target = $dir . DIRECTORY_SEPARATOR . $name;
                }
                copy($file->getRealPath(), $target);

                return 'cms-uploads/' . trim($directory, '/') . '/' . $name;
            })
            ->getUploadedFileUsing(static function (FileUpload $component, mixed $file, mixed $storedFileNames = null) use ($default): ?array {
                // $file may arrive as string, array or object depending on
                // old saved data -- normalize first, never trust stored names.
                $file = ImageUrl::normalize($file) ?? $default ?? '';
                if ($file === '') {
                    return null;
                }
                $base = basename(str_replace('\\', '/', $file));
                if ($base === '' || $base === '[object Object]') {
                    $base = $default ? basename($default) : 'image.png';
                    $file = $default ?? $file;
                }
                $ext = strtolower(pathinfo($base, PATHINFO_EXTENSION));
                $mime = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'avif' => 'image/avif'][$ext] ?? 'image/png';
                $size = 0;
                foreach ([public_path($file), public_path($base), storage_path('app/public/' . $file)] as $candidate) {
                    if (is_file($candidate)) { $size = (int) filesize($candidate); break; }
                }
                $url = ImageUrl::resolve($file, $default);
                // Filenames with spaces (e.g. "Core Unity Logo-05.svg")
                // must be URL-encoded or the preview breaks.
                $url = str_replace(' ', '%20', $url);

                return [
                    'name' => $base,
                    'size' => $size,
                    'type' => $mime,
                    'url' => $url !== '' ? $url : null,
                ];
            })
            ->nullable();

        if ($default) $field->default($default);

        return $field;
    }
}
