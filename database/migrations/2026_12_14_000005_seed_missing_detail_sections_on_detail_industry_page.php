<?php

use App\Models\IndustryPage;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = IndustryPage::where('slug', 'detail')->first();
        if (! $page) {
            return;
        }

        $defaults = IndustryPage::defaultDetailSections();
        $sections = is_array($page->detail_sections) ? $page->detail_sections : [];
        $changed = false;

        $isSectionEmpty = static function (?array $sec, array $keys): bool {
            if (! is_array($sec) || $sec === []) {
                return true;
            }
            foreach ($keys as $k) {
                $val = $sec[$k] ?? null;
                if (is_array($val) && $val !== []) {
                    return false;
                }
                if (is_string($val) && trim($val) !== '') {
                    return false;
                }
            }
            return true;
        };

        $checks = [
            'why_choose' => ['heading', 'subtitle', 'description', 'cards'],
            'long_content' => ['content'],
            'faqs' => ['title', 'description', 'items'],
        ];

        foreach ($checks as $key => $contentKeys) {
            if ($isSectionEmpty($sections[$key] ?? null, $contentKeys) && isset($defaults[$key])) {
                $sections[$key] = $defaults[$key];
                $changed = true;
            }
        }

        if ($changed) {
            $page->detail_sections = $sections;
            $page->save();
        }
    }

    public function down(): void
    {
        // Data seed only; no schema changes to revert.
    }
};

