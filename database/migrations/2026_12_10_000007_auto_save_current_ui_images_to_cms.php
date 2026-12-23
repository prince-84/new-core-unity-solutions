<?php

use App\Support\CmsImageDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * UI par jo images lagi hain, unhein CMS mein unki position par auto-save karo.
 * Sirf khaali/null image fields backfill hoti hain; existing CMS values nahi badaltin.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('footer_sections')) {
            Schema::table('footer_sections', function (Blueprint $table) {
                foreach (['navbar_logo', 'whatsapp_icon', 'phone_icon', 'watermark_image'] as $column) {
                    if (! Schema::hasColumn('footer_sections', $column)) {
                        $table->string($column)->nullable();
                    }
                }
            });
        }
        if (Schema::hasTable('testimonial_sections') && ! Schema::hasColumn('testimonial_sections', 'light_bg_image')) {
            Schema::table('testimonial_sections', fn (Blueprint $table) => $table->string('light_bg_image')->nullable());
        }

        $this->backfillScalars('hero_sections', CmsImageDefaults::hero());
        $this->backfillJson('hero_sections', 'media_logos', \App\Models\HeroSection::defaultMediaLogos(), ['image'], ['title']);
        $this->backfillScalars('services_sections', CmsImageDefaults::servicesLegacy());
        $this->backfillJson('services_sections', 'cards', \App\Models\ServicesSection::defaultCards(), ['icon', 'image'], ['design'], onlyIfCount: 3);
        $this->backfillScalars('core_strengths_sections', CmsImageDefaults::coreStrengths());
        $this->backfillScalars('our_work_sections', CmsImageDefaults::ourWorkLegacy());
        $this->backfillWorkCards();
        $this->backfillScalars('our_clients_sections', CmsImageDefaults::ourClients());
        $this->backfillJson('our_clients_sections', 'client_logos', \App\Models\OurClientsSection::defaultLogos(), ['image'], ['name']);
        $this->backfillScalars('client_reviews_sections', CmsImageDefaults::clientReviews());
        $this->backfillScalars('blog_sections', CmsImageDefaults::blog());
        $this->backfillJson('blog_sections', 'posts', \App\Models\BlogSection::defaultPosts(), ['image'], ['title']);
        $this->backfillScalars('team_sections', CmsImageDefaults::team());
        $this->backfillJson('team_sections', 'members', \App\Models\TeamSection::defaultMembers(), ['image'], ['name']);
        $this->backfillScalars('testimonial_sections', CmsImageDefaults::testimonial());
        $this->backfillJson('testimonial_sections', 'cards', \App\Models\TestimonialSection::defaultCards(), ['photo'], ['name']);
        $this->backfillScalars('footer_sections', CmsImageDefaults::footer());
    }

    public function down(): void
    {
        // Backfilled image paths rehne do (UI ki asal images hain); sirf naye columns drop.
        if (Schema::hasTable('footer_sections')) {
            $columns = array_values(array_filter(
                ['navbar_logo', 'whatsapp_icon', 'phone_icon', 'watermark_image'],
                fn ($column) => Schema::hasColumn('footer_sections', $column)
            ));
            if ($columns) {
                Schema::table('footer_sections', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }
        if (Schema::hasTable('testimonial_sections') && Schema::hasColumn('testimonial_sections', 'light_bg_image')) {
            Schema::table('testimonial_sections', fn (Blueprint $table) => $table->dropColumn('light_bg_image'));
        }
    }

    protected function backfillScalars(string $table, array $defaults): void
    {
        if (! Schema::hasTable($table)) return;
        foreach (DB::table($table)->get() as $row) {
            $updates = [];
            foreach ($defaults as $column => $default) {
                if (! Schema::hasColumn($table, $column)) continue;
                $value = $row->{$column} ?? null;
                if ($column === 'logo' && $value === 'logo1.png') $value = null;
                if ($value === null || trim((string) $value) === '') $updates[$column] = $default;
            }
            if ($updates) DB::table($table)->where('id', $row->id)->update($updates);
        }
    }

    protected function backfillJson(string $table, string $column, array $defaults, array $imageKeys, array $matchKeys, ?int $onlyIfCount = null): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) return;
        foreach (DB::table($table)->get() as $row) {
            $items = json_decode($row->{$column} ?? '', true);
            if (! is_array($items) || $items === []) {
                $items = $defaults;
            } elseif ($onlyIfCount !== null && count($items) !== $onlyIfCount) {
                continue;
            } else {
                $items = CmsImageDefaults::fillItems($items, $defaults, $imageKeys, $matchKeys);
            }
            DB::table($table)->where('id', $row->id)->update([$column => json_encode(array_values($items))]);
        }
    }

    /** Our Work: UI ke 14 cards (7 categories x 2) CMS mein save karo. */
    protected function backfillWorkCards(): void
    {
        if (! Schema::hasTable('our_work_sections')) return;
        foreach (DB::table('our_work_sections')->get() as $row) {
            $updates = [];
            $categories = json_decode($row->categories ?? '', true);
            if (! is_array($categories) || $categories === [] || empty($categories[0]['id'])) {
                $updates['categories'] = json_encode(\App\Models\OurWorkSection::defaultCategories());
            }
            $cards = json_decode($row->cards ?? '', true);
            if (! is_array($cards) || $cards === [] || empty($cards[0]['category'])) {
                // Purane 2 legacy cards UI par render nahi hotay thay; UI wale 14 cards save karo.
                $updates['cards'] = json_encode(\App\Models\OurWorkSection::defaultCards());
            } else {
                $updates['cards'] = json_encode(CmsImageDefaults::fillItems(
                    $cards, \App\Models\OurWorkSection::defaultCards(), ['image', 'bg_image'], ['category', 'title']
                ));
            }
            DB::table('our_work_sections')->where('id', $row->id)->update($updates);
        }
    }
};
