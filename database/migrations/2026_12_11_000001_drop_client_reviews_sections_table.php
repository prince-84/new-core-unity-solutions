<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Client Reviews section new UI par kahin nahi hai (Home ya kisi page par
 * render nahi hota tha), is liye M. Hussain ke kehne par complete remove.
 * NOTE: is table ka purana data khatam ho jayega.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('client_reviews_sections');
    }

    public function down(): void
    {
        // Sirf khaali table wapas banegi, purana data wapas nahi aayega.
        if (! Schema::hasTable('client_reviews_sections')) {
            Schema::create('client_reviews_sections', function (Blueprint $table) {
                $table->id();
                $table->string('mini_title')->default('Client Testimonials');
                $table->string('main_title')->default('Loved by your best customers');
                $table->text('description')->nullable();
                $table->string('bg_image')->nullable();
                $table->json('reviews')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }
};
