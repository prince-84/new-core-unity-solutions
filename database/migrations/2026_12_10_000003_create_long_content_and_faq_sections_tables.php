<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Home page Long Content + FAQs CMS sections.
     *
     * Creates two new tables only. No existing table/data is changed.
     * The UI keeps showing the exact current texts (model defaults)
     * until content is edited in the CMS, so nothing changes visually
     * by running this migration.
     */
    public function up(): void
    {
        if (! Schema::hasTable('long_content_sections')) {
            Schema::create('long_content_sections', function (Blueprint $table) {
                $table->id();
                $table->json('blocks')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('faq_sections')) {
            Schema::create('faq_sections', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->json('items')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_sections');
        Schema::dropIfExists('long_content_sections');
    }
};
