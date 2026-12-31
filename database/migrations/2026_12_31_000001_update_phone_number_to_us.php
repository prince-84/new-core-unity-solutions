<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $replace = static function (?string $value): ?string {
            if ($value === null || $value === '') {
                return $value;
            }

            return str_replace(
                ['+971 50 555 9646', '+971505559646', 'wa.me/971505559646', '971505559646', '866-9084454', '8669084454'],
                ['+1 786 992 4808', '+17869924808', 'wa.me/17869924808', '17869924808', '+1 786 992 4808', '+17869924808'],
                $value
            );
        };

        $tables = [
            'city_pages',
            'menu_sections',
            'footer_sections',
            'contact_details_sections',
            'site_settings',
            'pages',
            'services',
            'industry_pages',
            'posts',
        ];

        $skipCols = ['id', 'slug', 'created_at', 'updated_at', 'deleted_at'];

        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $columns = array_diff(Schema::getColumnListing($table), $skipCols);
            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $updates = [];
                foreach ($columns as $col) {
                    $old = $row->{$col} ?? null;
                    if (is_string($old)) {
                        $new = $replace($old);
                        if ($new !== $old) {
                            $updates[$col] = $new;
                        }
                    }
                }
                if (! empty($updates)) {
                    if (Schema::hasColumn($table, 'updated_at')) {
                        $updates['updated_at'] = now();
                    }
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};
