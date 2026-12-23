<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the editable "Our Global Presence" label shown in the home hero.
     * Default matches the current UI text exactly, so nothing changes visually.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('hero_sections', 'global_presence_label')) {
            Schema::table('hero_sections', function (Blueprint $table) {
                $table->string('global_presence_label')->nullable()->default('Our Global Presence');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hero_sections', 'global_presence_label')) {
            Schema::table('hero_sections', function (Blueprint $table) {
                $table->dropColumn('global_presence_label');
            });
        }
    }
};
