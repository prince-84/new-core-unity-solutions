<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('industry_pages')) {
            DB::table('industry_pages')->whereIn('slug', [
                'real-estate',
                'healthcare',
                'fintech',
                'hospitality',
                'education',
                'legal-and-law',
                'government',
            ])->delete();
        }
    }

    public function down(): void
    {
        // Legacy records intentionally removed.
    }
};

