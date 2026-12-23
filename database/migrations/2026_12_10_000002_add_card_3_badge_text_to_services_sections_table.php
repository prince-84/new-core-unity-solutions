<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the editable badge text shown on Card 3 of the home Services
     * Highlights section. Default matches the current UI text exactly,
     * so nothing changes visually.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('services_sections', 'card_3_badge_text')) {
            Schema::table('services_sections', function (Blueprint $table) {
                $table->string('card_3_badge_text')->nullable()->default("Don't Settle For Slow Growth!");
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('services_sections', 'card_3_badge_text')) {
            Schema::table('services_sections', function (Blueprint $table) {
                $table->dropColumn('card_3_badge_text');
            });
        }
    }
};
