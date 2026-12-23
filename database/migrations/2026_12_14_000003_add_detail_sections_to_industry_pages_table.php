<?php

use App\Models\IndustryPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('industry_pages') && ! Schema::hasColumn('industry_pages', 'detail_sections')) {
            Schema::table('industry_pages', function (Blueprint $table) {
                $table->json('detail_sections')->nullable()->after('process');
            });
        }

        if (Schema::hasTable('industry_pages') && ! DB::table('industry_pages')->where('slug', 'detail')->exists()) {
            DB::table('industry_pages')->insert([
                'title' => 'Reputation Management Software',
                'slug' => 'detail',
                'status' => 'public',
                'meta_title' => 'Reputation Management Software | CoreUnity Solutions',
                'meta_description' => 'Gain actionable insights and enhance your customer experience with CoreUnity Local Reputation Management Software.',
                'detail_sections' => json_encode(IndustryPage::defaultDetailSections()),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('industry_pages') && Schema::hasColumn('industry_pages', 'detail_sections')) {
            Schema::table('industry_pages', function (Blueprint $table) {
                $table->dropColumn('detail_sections');
            });
        }
    }
};

