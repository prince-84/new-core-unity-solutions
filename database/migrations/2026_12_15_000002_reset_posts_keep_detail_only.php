<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('posts', 'detail_sections')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->json('detail_sections')->nullable()->after('og_image');
            });
        }

        // Remove legacy seeded posts and keep only slug = 'detail'
        Post::withTrashed()->where('slug', '!=', 'detail')->forceDelete();

        Post::updateOrCreate(
            ['slug' => 'detail'],
            [
                'user_id' => User::query()->orderBy('id')->value('id') ?? 1,
                'title' => 'How to Get Your Local Business on Google Maps (Step-by-Step)',
                'content' => '',
                'is_published' => true,
                'sort_order' => 1,
                'meta_title' => 'How to Get Your Local Business on Google Maps (Step-by-Step Guide) | CoreUnity Solutions',
                'meta_description' => 'Learn how to create a Google Business Profile, verify it, and optimize it for local search: A complete step-by-step guide to getting found on Google Maps.',
                'detail_sections' => Post::defaultDetailSections(),
            ]
        );
    }

    public function down(): void
    {
        if (Schema::hasColumn('posts', 'detail_sections')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->dropColumn('detail_sections');
            });
        }
    }
};
