<?php

use App\Models\AboutIntroSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $intro = AboutIntroSection::first();
        if (! $intro) {
            return;
        }

        $changed = false;
        if (blank($intro->main_image)) {
            $intro->main_image = 'id-9.png';
            $changed = true;
        }
        if (blank($intro->floating_logo)) {
            $intro->floating_logo = 'logo1.png';
            $changed = true;
        }

        if ($changed) {
            $intro->save();
        }
    }

    public function down(): void
    {
        // Data seed only; no schema changes to revert.
    }
};

