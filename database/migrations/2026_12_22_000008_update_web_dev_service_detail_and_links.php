<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (Schema::hasTable('services') && Schema::hasColumn('services', 'detail_sections')) {
            $payload = [
                'title' => 'Web Development Service in Dubai',
                'slug' => 'web-development-service-in-dubai',
                'meta_title' => 'Web Development Service in Dubai :CoreUnity Solutions',
                'meta_description' => 'Looking for a web development service in Dubai? CoreUnity Solutions builds responsive, secure and scalable websites tailored to your business goals.',
                'detail_sections' => json_encode(Service::defaultDetailSections()),
                'is_published' => true,
                'updated_at' => $now,
            ];

            $existing = DB::table('services')
                ->whereNull('deleted_at')
                ->whereIn('slug', ['detail', 'web-development-service-in-dubai'])
                ->first();

            if ($existing) {
                DB::table('services')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('services')->insert(array_merge($payload, [
                    'sort_order' => 1,
                    'created_at' => $now,
                ]));
            }
        }

        // Update internal Mega Menu link from /services/detail to /services/web-development-service-in-dubai
        if (Schema::hasTable('menu_sections') && Schema::hasColumn('menu_sections', 'mega_menu_categories')) {
            foreach (DB::table('menu_sections')->get() as $menu) {
                $categories = json_decode((string) ($menu->mega_menu_categories ?? ''), true);
                if (! is_array($categories)) {
                    continue;
                }

                $changed = false;
                foreach ($categories as &$cat) {
                    if (($cat['internal_url'] ?? null) === '/services/detail') {
                        $cat['internal_url'] = '/services/web-development-service-in-dubai';
                        $changed = true;
                    }
                    if (! empty($cat['items']) && is_array($cat['items'])) {
                        foreach ($cat['items'] as &$item) {
                            if (($item['internal_url'] ?? null) === '/services/detail') {
                                $item['label'] = 'Web Development Service in Dubai';
                                $item['internal_url'] = '/services/web-development-service-in-dubai';
                                $item['custom_url'] = '/services/web-development-service-in-dubai';
                                $changed = true;
                            }
                        }
                        unset($item);
                    }
                }
                unset($cat);

                if ($changed) {
                    DB::table('menu_sections')
                        ->where('id', $menu->id)
                        ->update([
                            'mega_menu_categories' => json_encode($categories),
                            'updated_at' => $now,
                        ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Content & slug update migration — non-destructive on rollback.
    }
};

