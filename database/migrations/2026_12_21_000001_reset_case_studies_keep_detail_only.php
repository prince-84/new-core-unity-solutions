<?php

use App\Models\CaseStudy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('case_studies', 'detail_sections')) {
            Schema::table('case_studies', function (Blueprint $table) {
                $table->json('detail_sections')->nullable()->after('blocks');
                $table->text('challenge_text')->nullable()->change();
                $table->text('solution_text')->nullable()->change();
            });
        } else {
            Schema::table('case_studies', function (Blueprint $table) {
                $table->text('challenge_text')->nullable()->change();
                $table->text('solution_text')->nullable()->change();
            });
        }

        // Remove legacy seeded case studies and keep only the 'detail' page
        DB::table('case_studies')->delete();

        $now = now();
        DB::table('case_studies')->insert([
            'title' => 'Stories of strategy, creativity, and measurable impact.',
            'project_title' => 'Stories of strategy, creativity, and measurable impact.',
            'slug' => 'detail',
            'badge' => 'Case Studies',
            'category' => 'Digital Marketing',
            'client_name' => 'CoreUnity Solutions',
            'challenge_text' => '',
            'solution_text' => '',
            'excerpt' => 'Real brands, real challenges, real transformations. Explore how we help teams grow with design, data, and intelligent marketing.',
            'featured_image' => 'cs_image.png',
            'hero_image' => 'cs_image.png',
            'is_published' => true,
            'sort_order' => 0,
            'meta_title' => 'Case Study Detail | CoreUnity Solutions Dubai',
            'meta_description' => 'Stories of strategy, creativity, and measurable impact. Explore CoreUnity Solutions digital marketing case studies.',
            'detail_sections' => json_encode(CaseStudy::defaultDetailSections(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('case_studies', 'detail_sections')) {
            Schema::table('case_studies', function (Blueprint $table) {
                $table->dropColumn('detail_sections');
            });
        }
    }
};
