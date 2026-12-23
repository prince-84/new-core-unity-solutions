<?php

use App\Models\Page;
use App\Models\TestimonialSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Update Industries Main Page (slug = 'industries')
        if (Schema::hasTable('pages') && Schema::hasColumn('pages', 'industries_sections')) {
            $payload = [
                'meta_title' => 'Software Solutions for Every Industry: CoreUnity Solutions',
                'meta_description' => 'Custom software solutions for every industry. Build secure web, mobile, and AI-powered applications tailored to your business workflows and goals.',
                'industries_sections' => json_encode(Page::defaultIndustriesSections()),
                'updated_at' => $now,
            ];

            $existing = DB::table('pages')->where('slug', 'industries')->first();
            if ($existing) {
                DB::table('pages')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('pages')->insert(array_merge($payload, [
                    'title' => 'Industries',
                    'slug' => 'industries',
                    'is_published' => true,
                    'show_in_navbar' => true,
                    'navbar_order' => 7,
                    'created_at' => $now,
                ]));
            }
        }

        // 2. Append Dr. Imran Qureshi testimonial to Global Testimonials
        if (Schema::hasTable('testimonial_sections') && Schema::hasColumn('testimonial_sections', 'cards')) {
            $imranCard = [
                'title' => 'Speaking Of Great Software',
                'subtitle' => 'Join the ranks of successful organizations that trust CoreUnity Solutions to help them succeed in their industries.',
                'rating' => 5,
                'review' => "I am impressed by the professionalism this team has shown from day one. Our patient portal and mobile app have cut scheduling calls by more than half. It didn't happen overnight. It is because of Ayesha Raza and her team, who understood our workflows and keep delivering thoughtful suggestions and constant updates.",
                'photo' => 'images/testimonials/dr-imran-qureshi.jpg',
                'name' => 'Dr. Imran Qureshi',
                'role' => 'Director of Operations, Meridian Care Clinics',
                'location' => 'Dubai, UAE',
            ];

            foreach (DB::table('testimonial_sections')->get() as $row) {
                $cards = json_decode((string) ($row->cards ?? ''), true);
                if (! is_array($cards) || empty($cards)) {
                    $cards = TestimonialSection::defaultCards();
                } else {
                    $exists = collect($cards)->contains(fn ($c) => ($c['name'] ?? '') === 'Dr. Imran Qureshi');
                    if (! $exists) {
                        $cards[] = $imranCard;
                    }
                }

                DB::table('testimonial_sections')
                    ->where('id', $row->id)
                    ->update([
                        'cards' => json_encode(array_values($cards)),
                        'updated_at' => $now,
                    ]);
            }
        }
    }

    public function down(): void
    {
        // Content update migration — non-destructive on rollback.
    }
};

