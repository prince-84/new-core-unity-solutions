<?php

use App\Models\IndustryPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('industry_pages')) {
            Schema::create('industry_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('status')->default('draft'); // draft | public
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->json('hero')->nullable();
                $table->json('roi')->nullable();
                $table->json('cta')->nullable();
                $table->json('stats')->nullable();
                $table->json('process')->nullable();
                $table->timestamps();
            });
        }

        $industries = [
            'real-estate' => 'Real Estate',
            'healthcare' => 'Healthcare',
            'fintech' => 'Fintech',
            'hospitality' => 'Hospitality',
            'education' => 'Education',
            'legal-and-law' => 'Legal & Law',
            'government' => 'Government',
        ];

        foreach ($industries as $slug => $title) {
            if (! DB::table('industry_pages')->where('slug', $slug)->exists()) {
                $record = IndustryPage::extractFromBlade($slug, $title);
                foreach (['hero', 'roi', 'cta', 'stats', 'process'] as $section) {
                    $record[$section] = json_encode($record[$section]);
                }
                $record['created_at'] = now();
                $record['updated_at'] = now();
                DB::table('industry_pages')->insert($record);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('industry_pages');
    }
};

