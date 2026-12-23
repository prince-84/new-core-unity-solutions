<?php

use App\Models\MenuSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menu_sections')) {
            Schema::create('menu_sections', function (Blueprint $table): void {
                $table->id();
                $table->string('logo')->nullable()->default('logo.png');
                $table->string('cta_text')->nullable()->default('Speak to an expert');
                $table->string('cta_link')->nullable()->default('#expert-modal');
                $table->string('whatsapp_url')->nullable()->default('https://wa.me/971505559646');
                $table->string('phone_url')->nullable()->default('tel:+971505559646');
                $table->json('nav_links')->nullable();
                $table->json('mega_menu_categories')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! MenuSection::query()->exists()) {
            MenuSection::create([
                'logo' => 'logo.png',
                'cta_text' => 'Speak to an expert',
                'cta_link' => '#expert-modal',
                'whatsapp_url' => 'https://wa.me/971505559646',
                'phone_url' => 'tel:+971505559646',
                'nav_links' => MenuSection::defaultNavLinks(),
                'mega_menu_categories' => MenuSection::defaultMegaMenuCategories(),
                'is_active' => true,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_sections');
    }
};

