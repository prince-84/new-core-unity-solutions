<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Home page "FAQs" section (Digital Strategy Development FAQs, below
 * the Long Content section). Edited from Pages > Home > FAQs.
 * Only the Home page reads this record; other pages that include the
 * shared partial keep showing the exact default texts below.
 */
class FaqSection extends Model
{
    use HasFactory;

    public const DEFAULT_TITLE = 'Digital Strategy Development FAQs';

    public const DEFAULT_DESCRIPTION = 'Answers To The Most Common Questions About Digital Marketing, From Our Services And Strategies To Content Creation, Social Media Management, Paid Advertising, And What To Consider Before Partnering With A Digital Media Agency.';

    protected $fillable = [
        'title',
        'description',
        'items',
        'is_active',
    ];

    protected $casts = [
        'items' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Exact current UI questions/answers, used as CMS defaults and as
     * the rendering fallback when no record/items exist yet.
     */
    public static function defaultItems(): array
    {
        return [
            [
                'question' => 'What does a digital marketing company in Dubai actually do?',
                'answer' => 'A digital marketing company in Dubai manages your online visibility and lead generation across search, social, paid media, and web. That includes SEO, Google and Meta Ads, content, social media, branding, and website development, usually as an integrated strategy rather than disconnected services.',
            ],
            [
                'question' => 'How is CoreUnity different from other digital marketing agencies in the UAE?',
                'answer' => "Most agencies sell tactics. We build systems. Every service we offer is designed to feed the next, so your marketing compounds instead of resetting each month. As a digital marketing company in Dubai, we're also accountable for outcomes, not just activity reports.",
            ],
            [
                'question' => 'Do you work with small businesses and startups?',
                'answer' => "Yes. We're a digital marketing agency for small businesses and a go-to partner as a digital marketing agency for startups across the UAE and beyond. Our solutions are scalable, so you can start with what moves revenue fastest and add channels as you grow.",
            ],
            [
                'question' => 'Do you serve clients outside Dubai and the UAE?',
                'answer' => 'We do. Our headquarters is in Dubai, but our client base spans the region and beyond. We work as a digital marketing agency Abu Dhabi resource, a digital marketing agency Saudi Arabia partner, and a digital marketing company USA option for cross-border growth.',
            ],
            [
                'question' => 'What should clients expect from your digital marketing services USA offering?',
                'answer' => 'For USA-based clients, we provide the same full-service model including SEO, paid media, content, branding, and web development. Our digital marketing services USA engagements are built for saturated markets where differentiation and conversion matter more than reach.',
            ],
            [
                'question' => 'How long before I see results from SEO or paid ads?',
                'answer' => "Paid campaigns can generate leads within weeks. SEO typically shows meaningful traction in three to six months, with compounding returns after that. During your free audit, we'll give you a realistic timeline based on your market and competition.",
            ],
            [
                'question' => 'What industries do you specialise in?',
                'answer' => 'We work across hospitality, real estate, professional services, technology, e-commerce, and B2B. Our approach is industry-agnostic because the fundamentals like search intent, positioning, and conversion apply everywhere. What changes is the strategy, not the standard.',
            ],
            [
                'question' => 'How much does digital marketing cost in Dubai?',
                'answer' => 'Pricing depends on scope, channels, and competition in your sector. We offer tiered engagements from starter packages for small businesses to full-service retainers for enterprises.',
            ],
            [
                'question' => 'Do you offer one-off services or only monthly retainers?',
                'answer' => "Both. Some clients need a website rebuild or a branding project. Others need ongoing SEO, ads, and content. We'll recommend the model that fits your stage and tell you honestly if a retainer isn't the right answer yet.",
            ],
            [
                'question' => "What's the first step to working with CoreUnity?",
                'answer' => "Book a free growth audit. We'll review your current marketing, identify the biggest opportunities, and show you exactly how we'd approach your growth, no commitment required. It's the fastest way to see whether a digital marketing company in Dubai is the right fit for your business.",
            ],
        ];
    }
}
