<?php

use App\Models\TestimonialSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('testimonial_sections') && Schema::hasColumn('testimonial_sections', 'cards')) {
            DB::table('testimonial_sections')->update([
                'cards' => json_encode(TestimonialSection::defaultCards()),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Content update migration — non-destructive on rollback.
    }
};

