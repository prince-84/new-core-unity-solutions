<?php

namespace App\Console\Commands;

use App\Support\WebpConverter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConvertUploadsToWebp extends Command
{
    protected $signature = 'media:convert-webp {--keep-originals : Keep original PNG/JPG/GIF files alongside WebP}';
    protected $description = 'Convert existing uploaded CMS images in public/cms-uploads and storage/app/public to WebP and update DB references.';

    public function handle(): int
    {
        $roots = [
            'cms-uploads' => public_path('cms-uploads'),
            'images' => public_path('images'),
            'storage' => storage_path('app/public'),
        ];

        $replacements = [];
        $converted = 0;
        $skipped = 0;

        foreach ($roots as $label => $root) {
            if (!is_dir($root)) {
                continue;
            }

            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($it as $file) {
                if (!$file->isFile()) {
                    continue;
                }

                $ext = strtolower($file->getExtension());
                $srcPath = $file->getPathname();
                $rel = str_replace('\\', '/', substr($srcPath, strlen($root) + 1));

                // Also sync DB references for already-converted .webp files
                if ($ext === 'webp') {
                    $stemRel = preg_replace('/\.webp$/i', '', $rel);
                    foreach (['png', 'jpg', 'jpeg', 'gif', 'PNG', 'JPG', 'JPEG', 'GIF'] as $oldExt) {
                        if ($label === 'cms-uploads' || $label === 'images') {
                            $replacements[$label . '/' . $stemRel . '.' . $oldExt] = $label . '/' . $rel;
                        } else {
                            $replacements['cms-media/' . $stemRel . '.' . $oldExt] = 'cms-media/' . $rel;
                            $replacements[$stemRel . '.' . $oldExt] = $rel;
                        }
                    }
                    continue;
                }

                if (!WebpConverter::isConvertibleExtension($ext)) {
                    continue;
                }

                $destPath = preg_replace('/\.[^.]+$/', '.webp', $srcPath);

                if (is_file($destPath) && filesize($destPath) > 0) {
                    $ok = true;
                } else {
                    $ok = WebpConverter::convertToWebp($srcPath, $destPath, 85);
                }

                if (!$ok) {
                    $skipped++;
                    continue;
                }

                $converted++;
                $relNew = preg_replace('/\.[^.]+$/', '.webp', $rel);

                if ($label === 'cms-uploads' || $label === 'images') {
                    $replacements[$label . '/' . $rel] = $label . '/' . $relNew;
                } else {
                    $replacements['cms-media/' . $rel] = 'cms-media/' . $relNew;
                    $replacements[$rel] = $relNew;
                }

                if (!$this->option('keep-originals') && $srcPath !== $destPath) {
                    @unlink($srcPath);
                }
            }
        }

        $updatedRows = 0;
        if (!empty($replacements)) {
            // Also include JSON-escaped slash variants (e.g. images\/blog\/foo.jpg)
            $allReplacements = [];
            foreach ($replacements as $k => $v) {
                $allReplacements[$k] = $v;
                $escapedK = str_replace('/', '\\/', $k);
                $escapedV = str_replace('/', '\\/', $v);
                if ($escapedK !== $k) {
                    $allReplacements[$escapedK] = $escapedV;
                }
            }
            // Longest keys first so full relative paths replace before shorter subpaths
            uksort($allReplacements, fn (string $a, string $b): int => strlen($b) <=> strlen($a));
            $search = array_keys($allReplacements);
            $replace = array_values($allReplacements);

            $skipTables = ['migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens', 'personal_access_tokens'];
            $skipCols = ['id', 'slug', 'created_at', 'updated_at', 'deleted_at', 'password', 'remember_token'];

            $tables = array_map('current', DB::select('SHOW TABLES'));
            foreach ($tables as $table) {
                if (in_array($table, $skipTables, true) || !Schema::hasTable($table)) {
                    continue;
                }
                $columns = array_diff(Schema::getColumnListing($table), $skipCols);
                $rows = DB::table($table)->get();
                foreach ($rows as $row) {
                    $updates = [];
                    foreach ($columns as $col) {
                        $old = $row->{$col} ?? null;
                        if (is_string($old) && $old !== '') {
                            $new = str_replace($search, $replace, $old);
                            if ($new !== $old) {
                                $updates[$col] = $new;
                            }
                        }
                    }
                    if (!empty($updates)) {
                        DB::table($table)->where('id', $row->id)->update($updates);
                        $updatedRows++;
                    }
                }
            }
        }

        $this->info("Converted: {$converted}, Skipped: {$skipped}, DB rows updated: {$updatedRows}");

        return self::SUCCESS;
    }
}

