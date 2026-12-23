<?php

use App\Models\FaqSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'case-study')->first();
        if (! $page) {
            return;
        }

        $sections = json_decode((string) ($page->sections ?? '[]'), true);
        if (! is_array($sections)) {
            $sections = [];
        }

        if (empty($sections['faqs'])) {
            $sections['faqs'] = [
                'is_active' => true,
                'title' => FaqSection::DEFAULT_TITLE,
                'subtitle' => FaqSection::DEFAULT_DESCRIPTION,
                'items' => FaqSection::defaultItems(),
            ];
        }

        DB::table('pages')
            ->where('id', $page->id)
            ->update([
                'sections' => json_encode($sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'meta_title' => $page->meta_title ?: 'Case Studies | CoreUnity Solutions Dubai',
                'meta_description' => $page->meta_description ?: 'Stories of strategy, creativity, and measurable impact. Explore CoreUnity Solutions digital marketing case studies in Dubai and UAE.',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        //
    }
};

