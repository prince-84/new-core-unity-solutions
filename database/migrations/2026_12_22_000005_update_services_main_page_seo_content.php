<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages') || ! Schema::hasColumn('pages', 'services_sections')) {
            return;
        }

        $now = now();
        $payload = [
            'meta_title' => 'Digital Marketing & Tech Services: CoreUnity Solutions',
            'meta_description' => "Accelerate your growth with CoreUnity's digital services. We deliver web development, AI business solutions, SEO, GEO, and PPC strategies.",
            'services_sections' => json_encode(Page::defaultServicesSections()),
            'updated_at' => $now,
        ];

        $existing = DB::table('pages')->where('slug', 'services')->first();
        if ($existing) {
            DB::table('pages')->where('id', $existing->id)->update($payload);
        } else {
            DB::table('pages')->insert(array_merge($payload, [
                'title' => 'Services',
                'slug' => 'services',
                'is_published' => true,
                'show_in_navbar' => true,
                'navbar_order' => 3,
                'created_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        // Content update migration — non-destructive on rollback.
    }
};

