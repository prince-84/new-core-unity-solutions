<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'industries_sections')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->json('industries_sections')->nullable()->after('sections');
            });
        }

        $existing = DB::table('pages')->where('slug', 'industries')->first();
        if (! $existing) {
            DB::table('pages')->insert([
                'title' => 'Industries',
                'slug' => 'industries',
                'hero_headline' => 'Pay-for-Performance Software & Service Solutions',
                'meta_title' => 'Industries & Software Solutions | CoreUnity Solutions',
                'meta_description' => 'Pay-for-performance software and digital marketing solutions for local businesses across every industry. No contracts needed, 100% done-for-you lead generation.',
                'industries_sections' => json_encode(Page::defaultIndustriesSections()),
                'show_in_navbar' => true,
                'navbar_order' => 7,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } elseif (empty($existing->industries_sections)) {
            DB::table('pages')->where('id', $existing->id)->update([
                'industries_sections' => json_encode(Page::defaultIndustriesSections()),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pages', 'industries_sections')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->dropColumn('industries_sections');
            });
        }
    }
};

