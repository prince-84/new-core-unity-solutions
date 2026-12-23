<?php

use App\Models\CityPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * City detail CMS (CMS > City, /city/{slug}).
 * One table, one JSON column per UI section. The current Karachi
 * page is seeded with its exact UI texts (CityPage::defaults()) and
 * status "public", so /city/karachi looks identical the moment the
 * migration runs. New cities start as "draft" (UI par 404) with every
 * field empty; only "public" pages show on the UI.
 * Idempotent: safe if the table or the Karachi record already exist.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('city_pages')) {
            Schema::create('city_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('status')->default('draft'); // draft | public
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->json('hero')->nullable();
                $table->json('cta')->nullable();
                $table->json('review_strip')->nullable();
                $table->json('tools')->nullable();
                $table->json('services')->nullable();
                $table->json('why_choose')->nullable();
                $table->json('long_content')->nullable();
                $table->json('faqs')->nullable();
                $table->timestamps();
            });
        }

        if (! DB::table('city_pages')->where('slug', 'karachi')->exists()) {
            $record = CityPage::defaultRecord('Karachi', 'karachi');
            foreach (['hero', 'cta', 'review_strip', 'tools', 'services', 'why_choose', 'long_content', 'faqs'] as $section) {
                $record[$section] = json_encode($record[$section]);
            }
            $record['created_at'] = now();
            $record['updated_at'] = now();
            DB::table('city_pages')->insert($record);
        }
    }

    public function down(): void
    {
        // NOTE: city pages ka sara CMS data khatam ho jayega.
        Schema::dropIfExists('city_pages');
    }
};
