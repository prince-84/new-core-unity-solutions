<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'services_sections')) {
            Schema::table('pages', function (Blueprint $table): void {
                $table->json('services_sections')->nullable()->after('industries_sections');
            });
        }

        $page = Page::where('slug', 'services')->first();
        if ($page && empty($page->services_sections)) {
            $page->services_sections = Page::defaultServicesSections();
            $page->save();
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pages', 'services_sections')) {
            Schema::table('pages', function (Blueprint $table): void {
                $table->dropColumn('services_sections');
            });
        }
    }
};

