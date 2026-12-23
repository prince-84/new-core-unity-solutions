<?php

use App\Models\MenuSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menu_sections')) {
            return;
        }

        DB::table('menu_sections')->update([
            'mega_menu_categories' => json_encode(MenuSection::defaultMegaMenuCategories(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

