<?php

use App\Models\TestimonialSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('testimonial_sections') || ! Schema::hasColumn('testimonial_sections', 'cards')) {
            return;
        }

        $kateCard = [
            'title' => 'What Businesses Say',
            'subtitle' => 'Business owners on partnering with our expert digital team.',
            'rating' => 5,
            'review' => "We were truly amazed by the incredible ROI this agency delivered. Our ecommerce store's revenue skyrocketed drastically thanks to their targeted PPC campaigns and advanced SEO. They don't just guess; they use data and AI to drive real results. The team's constant communication and innovative digital suggestions have completely transformed our online presence and overall business growth today.",
            'photo' => 'images/testimonials/kate-thorne.jpg',
            'name' => 'Kate Thorne',
            'role' => 'Founder, Nexus Retail Group',
            'location' => 'Dallas, Texas',
        ];

        $rows = DB::table('testimonial_sections')->get();
        foreach ($rows as $row) {
            $cards = json_decode((string) ($row->cards ?? ''), true);
            if (! is_array($cards) || empty($cards)) {
                $cards = TestimonialSection::defaultCards();
            } else {
                $exists = collect($cards)->contains(fn ($c) => ($c['name'] ?? '') === 'Kate Thorne');
                if (! $exists) {
                    $cards[] = $kateCard;
                }
            }

            DB::table('testimonial_sections')
                ->where('id', $row->id)
                ->update([
                    'cards' => json_encode(array_values($cards)),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Non-destructive content addition.
    }
};

