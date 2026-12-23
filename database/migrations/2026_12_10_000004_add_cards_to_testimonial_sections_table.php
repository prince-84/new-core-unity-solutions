<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('testimonial_sections') && !Schema::hasColumn('testimonial_sections', 'cards')) {
            Schema::table('testimonial_sections', function (Blueprint $table) {
                $table->json('cards')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('testimonial_sections') && Schema::hasColumn('testimonial_sections', 'cards')) {
            Schema::table('testimonial_sections', function (Blueprint $table) {
                $table->dropColumn('cards');
            });
        }
    }
};
