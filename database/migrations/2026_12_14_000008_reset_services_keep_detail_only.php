<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('services', 'detail_sections')) {
            Schema::table('services', function (Blueprint $table): void {
                $table->json('detail_sections')->nullable()->after('og_image');
            });
        }

        // Remove all legacy seeded services and keep only slug = 'detail'
        Service::withTrashed()->where('slug', '!=', 'detail')->forceDelete();

        Service::updateOrCreate(
            ['slug' => 'detail'],
            [
                'title' => 'Digital Marketing Strategy Development',
                'is_published' => true,
                'sort_order' => 1,
                'meta_title' => 'Digital Marketing Strategy Development | CoreUnity Solutions Dubai',
                'meta_description' => 'Discover strategic digital marketing strategy development tailored to grow your brand with CoreUnity Solutions Dubai.',
                'detail_sections' => Service::defaultDetailSections(),
            ]
        );
    }

    public function down(): void
    {
        if (Schema::hasColumn('services', 'detail_sections')) {
            Schema::table('services', function (Blueprint $table): void {
                $table->dropColumn('detail_sections');
            });
        }
    }
};

