<?php

use App\Models\FaqSection;
use App\Models\LongContentSection;
use App\Models\ServicesSection;
use App\Models\TestimonialSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Pages (Home meta title & description)
        if (Schema::hasTable('pages')) {
            DB::table('pages')
                ->where('slug', 'home')
                ->update([
                    'meta_title' => 'Digital Marketing Company in Dubai: CoreUnity Solutions',
                    'meta_description' => 'CoreUnity Solutions is a digital marketing company in Dubai delivering SEO, PPC, branding & web development globally. Book a free audit.',
                    'updated_at' => $now,
                ]);
        }

        // 2. Hero Section
        if (Schema::hasTable('hero_sections')) {
            $heroUpdate = [
                'title' => 'We’re a Digital Marketing Company in Dubai Driving Growth Globally',
                'button_text' => 'Schedule a call',
                'global_presence' => json_encode([
                    ['country' => 'USA'],
                    ['country' => 'UAE'],
                    ['country' => 'Saudi Arabia'],
                    ['country' => 'Pakistan'],
                ]),
                'updated_at' => $now,
            ];
            if (Schema::hasColumn('hero_sections', 'global_presence_label')) {
                $heroUpdate['global_presence_label'] = 'Our Global Presence';
            }
            DB::table('hero_sections')->update($heroUpdate);
        }

        // 3. Services Section (preserve existing icons/images/orders if present)
        if (Schema::hasTable('services_sections')) {
            $links = [
                ['label' => 'Signature Growth System'],
                ['label' => 'Venture Marketing'],
                ['label' => 'Marketing Strategy'],
                ['label' => 'Marketing Advisory'],
                ['label' => 'SEO Consulting'],
            ];

            $rows = DB::table('services_sections')->get();
            foreach ($rows as $row) {
                $existingCards = json_decode((string) ($row->cards ?? ''), true);
                if (is_array($existingCards) && count($existingCards) === 3) {
                    $updatedCards = array_map(function ($card) use ($links) {
                        $design = $card['design'] ?? '';
                        if ($design === 'websites') {
                            $card['title'] = "WEBSITES &\nBRANDING";
                            $card['description'] = 'From branding to website, we build to attract, engage, and convert.';
                        } elseif ($design === 'growth') {
                            $card['title_highlight'] = 'GROWTH';
                            $card['title'] = 'STRATEGY';
                            $card['links'] = $links;
                        } elseif ($design === 'digital') {
                            $card['title'] = 'DIGITAL MARKETING';
                            $card['description'] = 'Intent-driven SEO, CRO, social media, and PR that capture attention, spark engagement, and drive results.';
                        }
                        return $card;
                    }, $existingCards);
                } else {
                    $updatedCards = ServicesSection::defaultCards();
                }

                $update = [
                    'mini_title' => 'Digital Marketing Services',
                    'main_title' => 'How We Help You Grow',
                    'card_1_title' => "WEBSITES &\nBRANDING",
                    'card_1_description' => 'From branding to website, we build to attract, engage, and convert.',
                    'card_2_title_highlight' => 'GROWTH',
                    'card_2_title_main' => 'STRATEGY',
                    'card_2_links' => json_encode($links),
                    'card_3_title' => 'DIGITAL MARKETING',
                    'card_3_description' => 'Intent-driven SEO, CRO, social media, and PR that capture attention, spark engagement, and drive results.',
                    'updated_at' => $now,
                ];
                if (Schema::hasColumn('services_sections', 'cards')) {
                    $update['cards'] = json_encode($updatedCards);
                }

                DB::table('services_sections')->where('id', $row->id)->update($update);
            }
        }

        // 4. Core Strengths Section
        if (Schema::hasTable('core_strengths_sections')) {
            DB::table('core_strengths_sections')->update([
                'mini_title' => 'Our Core Strengths',
                'main_title' => 'What Makes Our Digital Marketing Agency Special',
                'points' => json_encode([
                    [
                        'number' => '01',
                        'title' => 'Results-Driven Approach',
                        'description' => 'We build strategies that deliver scalable, real wins.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Transparent Communication',
                        'description' => 'Clear updates. Honest timelines. No surprises.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Customized Solutions',
                        'description' => 'No templates. Every plan fits your goals, not ours.',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Affordable & Scalable Services',
                        'description' => 'Cost-effective solutions that scale as fast as your business.',
                    ],
                    [
                        'number' => '05',
                        'title' => 'Full-Service Team',
                        'description' => 'From content to ads to SEO, one team handles it all, under one roof.',
                    ],
                    [
                        'number' => '06',
                        'title' => 'Client-Centric Mindset',
                        'description' => 'Your goals guide everything we do, we treat your brand as our own.',
                    ],
                ]),
                'updated_at' => $now,
            ]);
        }

        // 5. Our Work / Our Wins Section (heading only — cards are dynamic from Case Studies)
        if (Schema::hasTable('our_work_sections')) {
            DB::table('our_work_sections')->update([
                'mini_title' => 'Our Wins',
                'main_title' => '10+ yrs of digital marketing expertise in the UAE.',
                'updated_at' => $now,
            ]);
        }

        // 6. Our Clients Section
        if (Schema::hasTable('our_clients_sections')) {
            DB::table('our_clients_sections')->update([
                'mini_title' => 'Our Clients',
                'main_title' => '5-Star Rated, Brands that Trust CoreUnity Solutions',
                'globe_text' => "500+ Clients\nworldwide",
                'updated_at' => $now,
            ]);
        }

        // 7. Team Section
        if (Schema::hasTable('team_sections')) {
            DB::table('team_sections')->update([
                'mini_title' => 'Our Passionate Team',
                'main_title' => 'The Brilliant Minds Driving Your Growth',
                'updated_at' => $now,
            ]);
        }

        // 8. Testimonials Section
        if (Schema::hasTable('testimonial_sections')) {
            $testimonialUpdate = [
                'mini_title' => 'Our Clients',
                'main_title' => 'Software That Delivers',
                'review_text' => "They built a digital experience tailored to our exact needs. From first consultation to final deployment, their professionalism, responsiveness, and technical expertise were unmatched. The system streamlined our operations, boosted customer engagement, and scaled effortlessly with our growth. We couldn't be happier.",
                'author_name' => 'Alex Hales',
                'author_role' => 'Managing Partner',
                'updated_at' => $now,
            ];
            if (Schema::hasColumn('testimonial_sections', 'cards')) {
                $testimonialUpdate['cards'] = json_encode(TestimonialSection::defaultCards());
            }
            DB::table('testimonial_sections')->update($testimonialUpdate);
        }

        // 9. Blog Section (heading only — cards are dynamic from Blogs)
        if (Schema::hasTable('blog_sections')) {
            DB::table('blog_sections')->update([
                'mini_title' => 'Our Blog',
                'main_title' => "What's moving in the industry today?",
                'updated_at' => $now,
            ]);
        }

        // 10. Long Content Section
        if (Schema::hasTable('long_content_sections')) {
            $longContentUpdate = [
                'updated_at' => $now,
            ];
            if (Schema::hasColumn('long_content_sections', 'content')) {
                $longContentUpdate['content'] = LongContentSection::defaultContentHtml();
            }
            if (DB::table('long_content_sections')->count() > 0) {
                DB::table('long_content_sections')->update($longContentUpdate);
            } else {
                DB::table('long_content_sections')->insert(array_merge($longContentUpdate, [
                    'blocks' => json_encode([]),
                    'is_active' => true,
                    'created_at' => $now,
                ]));
            }
        }

        // 11. FAQ Section
        if (Schema::hasTable('faq_sections')) {
            $faqUpdate = [
                'title' => FaqSection::DEFAULT_TITLE,
                'description' => FaqSection::DEFAULT_DESCRIPTION,
                'items' => json_encode(FaqSection::defaultItems()),
                'updated_at' => $now,
            ];
            if (DB::table('faq_sections')->count() > 0) {
                DB::table('faq_sections')->update($faqUpdate);
            } else {
                DB::table('faq_sections')->insert(array_merge($faqUpdate, [
                    'is_active' => true,
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        // Content update migration — non-destructive on rollback.
    }
};

