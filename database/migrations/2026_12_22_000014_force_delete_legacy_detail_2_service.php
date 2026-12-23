<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('services')) {
            DB::table('services')->where('slug', 'detail-2')->delete();
        }
    }

    public function down(): void
    {
        // Permanent removal of legacy test record detail-2.
    }
};

