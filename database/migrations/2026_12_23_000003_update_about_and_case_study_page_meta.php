<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        $now = now();

        DB::table('pages')->where('slug', 'about')->update([
            'meta_title' => 'Digital Marketing Agency in Dubai | CoreUnity Solutions',
            'meta_description' => 'CoreUnity Solutions is a results-driven digital marketing agency in Dubai, combining creativity, data, and technology to help ambitious brands grow and lead online.',
            'updated_at' => $now,
        ]);

        DB::table('pages')->where('slug', 'case-study')->update([
            'meta_title' => 'Digital Marketing Case Studies in Dubai | CoreUnity Solutions',
            'meta_description' => 'Explore CoreUnity Solutions case studies and discover how our digital marketing strategies help brands achieve measurable growth.',
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

