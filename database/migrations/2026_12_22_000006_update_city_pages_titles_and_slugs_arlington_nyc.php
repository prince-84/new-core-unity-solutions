<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('city_pages')) {
            return;
        }

        $now = now();

        DB::table('city_pages')
            ->whereIn('slug', ['lahore', 'lahor', 'arlington-digital-marketing-agency'])
            ->update([
                'title' => 'Arlington',
                'slug' => 'arlington-digital-marketing-agency',
                'updated_at' => $now,
            ]);

        DB::table('city_pages')
            ->whereIn('slug', ['karachi', 'nyc-digital-marketing-agency'])
            ->update([
                'title' => 'NYC',
                'slug' => 'nyc-digital-marketing-agency',
                'updated_at' => $now,
            ]);
    }

    public function down(): void
    {
        // Non-destructive slug/title rename migration.
    }
};

