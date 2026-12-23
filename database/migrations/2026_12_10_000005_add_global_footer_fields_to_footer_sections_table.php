<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('footer_sections')) {
            return;
        }

        Schema::table('footer_sections', function (Blueprint $table) {
            if (!Schema::hasColumn('footer_sections', 'about_text')) {
                $table->text('about_text')->nullable();
            }
            if (!Schema::hasColumn('footer_sections', 'call_label')) {
                $table->string('call_label')->nullable();
            }
            if (!Schema::hasColumn('footer_sections', 'top_links')) {
                $table->json('top_links')->nullable();
            }
            if (!Schema::hasColumn('footer_sections', 'heading')) {
                $table->string('heading')->nullable();
            }
            foreach (['city_col_1', 'city_col_2', 'city_col_3', 'city_col_4', 'bottom_links'] as $column) {
                if (!Schema::hasColumn('footer_sections', $column)) {
                    $table->json($column)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('footer_sections')) {
            return;
        }

        $columns = array_filter(
            ['about_text', 'call_label', 'top_links', 'heading', 'city_col_1', 'city_col_2', 'city_col_3', 'city_col_4', 'bottom_links'],
            fn ($column) => Schema::hasColumn('footer_sections', $column)
        );

        if ($columns) {
            Schema::table('footer_sections', function (Blueprint $table) use ($columns) {
                $table->dropColumn(array_values($columns));
            });
        }
    }
};
