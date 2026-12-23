<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hero_sections') && ! Schema::hasColumn('hero_sections', 'is_active')) {
            Schema::table('hero_sections', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }
        if (Schema::hasTable('long_content_sections') && ! Schema::hasColumn('long_content_sections', 'content')) {
            Schema::table('long_content_sections', function (Blueprint $table) {
                $table->longText('content')->nullable();
            });
        }
        if (Schema::hasTable('services_sections')) {
            Schema::table('services_sections', function (Blueprint $table) {
                foreach (['card_1_order' => 1, 'card_2_order' => 2, 'card_3_order' => 3] as $column => $default) {
                    if (! Schema::hasColumn('services_sections', $column)) {
                        $table->unsignedTinyInteger($column)->default($default);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hero_sections') && Schema::hasColumn('hero_sections', 'is_active')) {
            Schema::table('hero_sections', fn (Blueprint $table) => $table->dropColumn('is_active'));
        }
        if (Schema::hasTable('long_content_sections') && Schema::hasColumn('long_content_sections', 'content')) {
            Schema::table('long_content_sections', fn (Blueprint $table) => $table->dropColumn('content'));
        }
        if (Schema::hasTable('services_sections')) {
            $columns = array_values(array_filter(
                ['card_1_order', 'card_2_order', 'card_3_order'],
                fn ($column) => Schema::hasColumn('services_sections', $column)
            ));
            if ($columns) {
                Schema::table('services_sections', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }
    }
};
