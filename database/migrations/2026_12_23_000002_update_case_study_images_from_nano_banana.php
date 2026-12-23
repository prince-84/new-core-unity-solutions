<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('case_studies')) {
            return;
        }

        $now = now();

        $imageMap = [
            'dentalzorg-website-redesign' => 'images/case-studies/dentalzorg.jpg',
            'salwa-real-estate-branding' => 'images/case-studies/salwa-real-estate.jpg',
            'kellys-cajun-grill-uae-seo' => 'images/case-studies/kellys-cajun-grill.jpg',
            'uae-offplan-real-estate-smm' => 'images/case-studies/uae-offplan.jpg',
            'the-daily-grind-dubai-smm' => 'images/case-studies/the-daily-grind.jpg',
            'urbancart-custom-shopping-mobile-app' => 'images/case-studies/urbancart.jpg',
            'fs-advisory-lead-nurturing-mobile-app' => 'images/case-studies/fs-advisory.jpg',
            'dubai-prime-real-estate-ppc' => 'images/case-studies/dubai-prime-real-estate.jpg',
        ];

        foreach ($imageMap as $slug => $imgPath) {
            $row = DB::table('case_studies')->where('slug', $slug)->first();
            if (! $row) {
                continue;
            }

            $sections = json_decode((string) $row->detail_sections, true);
            if (! is_array($sections)) {
                $sections = [];
            }

            $sections['card']['image'] = $imgPath;
            $sections['content']['image'] = $imgPath;

            DB::table('case_studies')->where('id', $row->id)->update([
                'featured_image' => $imgPath,
                'hero_image' => $imgPath,
                'detail_sections' => json_encode($sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

