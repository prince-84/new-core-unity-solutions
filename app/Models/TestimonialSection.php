<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TestimonialSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'mini_title',
        'main_title',
        'review_text',
        'author_name',
        'author_role',
        'author_image',
        'light_bg_image',
        'cards',
        'is_active',
    ];

    protected $casts = [
        'cards' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'author_image_url',
        'light_bg_image_url',
        'resolved_cards',
    ];

    public static function defaultCards(): array
    {
        return [
            [
                'title' => 'Software That Delivers',
                'subtitle' => '',
                'rating' => 0,
                'review' => "They built a digital experience tailored to our exact needs. From first consultation to final deployment, their professionalism, responsiveness, and technical expertise were unmatched. The system streamlined our operations, boosted customer engagement, and scaled effortlessly with our growth. We couldn't be happier.",
                'photo' => 'managingpart_image.png',
                'name' => 'Alex Hales',
                'role' => 'Managing Partner',
                'location' => '',
            ],
            [
                'title' => 'Digital Marketing',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'Working with the team completely changed the way we approached digital marketing. Their strategy was tailored to our Dubai market, and we saw a noticeable improvement in our online visibility, engagement, and lead generation. They were professional, responsive, and genuinely focused on our business goals.',
                'photo' => 'images/testimonials/james-carter.jpg',
                'name' => 'James Carter',
                'role' => 'Managing Director, Dubai-based Business',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'Social Media Marketing',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'Our social media presence has grown significantly since partnering with the team. They understood our brand, created engaging content, and developed a strategy that connected with our target audience in Dubai. The consistency and quality of their work have made a real difference.',
                'photo' => 'images/testimonials/emily-brooks.jpg',
                'name' => 'Emily Brooks',
                'role' => 'Founder, Dubai-based Lifestyle Brand',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'SEO',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'We were looking for a long-term SEO partner who understood the competitive Dubai market, and we found exactly that. Their approach was structured, transparent, and focused on sustainable growth. We’ve seen stronger search visibility and a steady increase in relevant organic traffic.',
                'photo' => 'images/testimonials/oliver-bennett.jpg',
                'name' => 'Oliver Bennett',
                'role' => 'Marketing Manager, Dubai-based Company',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'Branding',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'The branding process was seamless from start to finish. The team took the time to understand our vision and transformed it into a professional identity that truly represents our business. Our new brand has given us much more confidence when presenting ourselves to customers and partners in Dubai.',
                'photo' => 'images/testimonials/sophia-turner.jpg',
                'name' => 'Sophia Turner',
                'role' => 'Founder, Dubai-based Startup',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'PPC',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'Our previous PPC campaigns were generating clicks but not enough quality leads. The team completely reworked our approach, refined the targeting, and continuously optimized our campaigns. We now have a much clearer understanding of our paid marketing performance and are seeing better-quality enquiries.',
                'photo' => 'images/testimonials/daniel-thomas.jpg',
                'name' => 'Daniel Thomas',
                'role' => 'Business Owner, Dubai',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'Mobile App Development',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'From the initial concept to the final launch, the development team handled our mobile app project with great professionalism. They understood our requirements, communicated clearly throughout the process, and delivered a solution that was both functional and user-friendly. We’re extremely pleased with the result.',
                'photo' => 'images/testimonials/liam-anderson.jpg',
                'name' => 'Liam Anderson',
                'role' => 'CEO, Dubai-based Technology Company',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'Branding & Digital Marketing',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'We needed a partner who could bring our branding and digital marketing together under one clear strategy. The team delivered exactly that. From our visual identity to our online campaigns, everything now feels consistent, professional, and aligned with our business objectives.',
                'photo' => 'images/testimonials/charlotte-evans.jpg',
                'name' => 'Charlotte Evans',
                'role' => 'Co-Founder, UAE Business',
                'location' => 'UAE',
            ],
            [
                'title' => 'Digital Growth',
                'subtitle' => 'Trusted by your best customers',
                'rating' => 5,
                'review' => 'What stood out most was their understanding of the local market. They didn’t simply apply a generic digital strategy. They took the time to understand our audience, competition, and goals in Dubai. The results have been impressive, and we’re excited to continue growing with them.',
                'photo' => 'images/testimonials/noah-mitchell.jpg',
                'name' => 'Noah Mitchell',
                'role' => 'Director, Dubai-based Enterprise',
                'location' => 'Dubai, UAE',
            ],
            [
                'title' => 'What Businesses Say',
                'subtitle' => 'Business owners on partnering with our expert digital team.',
                'rating' => 5,
                'review' => "We were truly amazed by the incredible ROI this agency delivered. Our ecommerce store's revenue skyrocketed drastically thanks to their targeted PPC campaigns and advanced SEO. They don't just guess; they use data and AI to drive real results. The team's constant communication and innovative digital suggestions have completely transformed our online presence and overall business growth today.",
                'photo' => 'images/testimonials/kate-thorne.jpg',
                'name' => 'Kate Thorne',
                'role' => 'Founder, Nexus Retail Group',
                'location' => 'Dallas, Texas',
            ],
            [
                'title' => 'Speaking Of Great Software',
                'subtitle' => 'Join the ranks of successful organizations that trust CoreUnity Solutions to help them succeed in their industries.',
                'rating' => 5,
                'review' => "I am impressed by the professionalism this team has shown from day one. Our patient portal and mobile app have cut scheduling calls by more than half. It didn't happen overnight. It is because of Ayesha Raza and her team, who understood our workflows and keep delivering thoughtful suggestions and constant updates.",
                'photo' => 'images/testimonials/dr-imran-qureshi.jpg',
                'name' => 'Dr. Imran Qureshi',
                'role' => 'Director of Operations, Meridian Care Clinics',
                'location' => 'Dubai, UAE',
            ],
        ];
    }

    public static function current(): ?self
    {
        if (!Schema::hasTable('testimonial_sections')) {
            return null;
        }

        return static::where('is_active', true)->latest('updated_at')->first() ?? static::first();
    }

    protected function resolveImageUrl(?string $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getAuthorImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->author_image, 'managingpart_image.png');
    }

    public function getLightBgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->light_bg_image ?? null, 'white_bg.png');
    }

    public function getResolvedCardsAttribute(): array
    {
        $raw = (Schema::hasColumn('testimonial_sections', 'cards') ? $this->cards : null);

        if (empty($raw) || !is_array($raw)) {
            // Purana single-card record: pehla card usi se, doosra default Deepak card.
            $raw = static::defaultCards();
            $raw[0] = array_merge($raw[0], array_filter([
                'title' => $this->main_title,
                'review' => $this->review_text,
                'photo' => $this->author_image,
                'name' => $this->author_name,
                'role' => $this->author_role,
            ]));
        }

        $results = [];
        foreach ($raw as $i => $card) {
            $photo = $card['photo'] ?? null;
            $results[] = [
                'title' => $card['title'] ?? '',
                'subtitle' => $card['subtitle'] ?? '',
                'rating' => (int) ($card['rating'] ?? 0),
                'review' => $card['review'] ?? '',
                'photo' => $photo ?: (static::defaultCards()[$i]['photo'] ?? 'managingpart_image.png'),
                'photo_url' => $this->resolveImageUrl($photo, static::defaultCards()[$i]['photo'] ?? 'managingpart_image.png'),
                'name' => $card['name'] ?? '',
                'role' => $card['role'] ?? '',
                'location' => $card['location'] ?? '',
            ];
        }

        return $results;
    }
}
