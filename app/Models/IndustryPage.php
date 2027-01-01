<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Industry detail page (e.g. /industries/real-estate).
 * Edited from CMS > Industries (below City).
 * Global sections (Our Work, Our Clients, Testimonials, Inquiry Form)
 * are NOT here — they stay global.
 */
class IndustryPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'status',
        'meta_title',
        'meta_description',
        'hero',
        'roi',
        'cta',
        'stats',
        'process',
        'detail_sections',
    ];

    protected $casts = [
        'hero' => 'array',
        'roi' => 'array',
        'cta' => 'array',
        'stats' => 'array',
        'process' => 'array',
        'detail_sections' => 'array',
    ];

    public function section(string $key): array
    {
        $saved = is_array($this->{$key} ?? null) ? $this->{$key} : [];

        return array_merge(['is_active' => true], $saved);
    }

    public function detailSection(string $key): array
    {
        $saved = is_array($this->detail_sections[$key] ?? null) ? $this->detail_sections[$key] : [];

        if (($this->slug ?? null) === 'detail' && $saved === []) {
            $saved = self::defaultDetailSections()[$key] ?? [];
        }

        return array_merge(['is_active' => true], $saved);
    }

    public static function defaultDetailSections(): array
    {
        return [
            'hero' => [
                'is_active' => true,
                'title' => 'Reputation Management Software',
                'subtitle' => "Gain Actionable Insights and Enhance Your\nCustomer Experience",
                'button_text' => 'GET MY FREE DEMO',
                'button_link' => '#demo-form',
                'banner_text' => 'Home / CoreUnity / Reputation Management Software',
            ],
            'local_software' => [
                'is_active' => true,
                'title' => '<span style="color: #BE1C2A">CoreUnity</span> Local Reputation Software',
                'subtitle' => 'The Best Tool To Establish a Positive Brand Image',
                'content' => '<p>Capitalize on premier reputation management solutions to strengthen client relationships through real-time engagement and total transparency. CoreUnity\'s AI-powered online reputation software delivers a streamlined workflow designed to consistently capture authentic customer reviews across major search engines and social platforms.</p><p>In a market driven by trust and transparency, discerning clients gravitate towards businesses committed to delivering genuine value. Our comprehensive software equips your team with real-time review alerts, automated response workflows, and actionable business intelligence—enabling you to turn customer satisfaction into sustained business expansion.</p>',
                'button_text' => 'GROW MY BUSINESS NOW',
                'button_link' => '#demo-form',
                'image' => 'id-1.png',
            ],
            'trust_strip' => [
                'is_active' => true,
                'items' => [
                    ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                    ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                    ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                ],
            ],
            'all_in_one' => [
                'is_active' => true,
                'title' => "Your All-in-One\n<span style=\"color: #BE1C2A\">Business Reputation</span> Management Software",
                'subtitle' => 'Leverage Customer Reviews To Outperform Your Competitors',
                'content' => '<p>Building a resilient brand reputation demands continuous oversight across every digital touchpoint. Relying on fragmented tools and manual review monitoring drains resources and leaves critical client feedback unanswered.</p><p>CoreUnity provides an integrated, enterprise-grade platform built to automate review requests, centralize feedback monitoring, and generate comprehensive analytics. From local multi-location firms to expanding regional enterprises, our solution streamlines reputation growth so you can stay focused on operational excellence.</p>',
                'image' => 'id-2.png',
            ],
            'platform_features' => [
                'is_active' => true,
                'title' => 'What Are the Features of the Best Online Reputation Management Platform?',
                'subtitle' => 'Keep Your Brand In Check With Automated Reputation Management Software',
                'features_list' => [
                    ['text' => 'Automated Email & SMS Review Invitations'],
                    ['text' => 'Centralized Dashboard for 100+ Review Sites'],
                    ['text' => 'Real-Time Review Alerts & Notifications'],
                    ['text' => 'AI-Assisted Smart Review Response Templates'],
                    ['text' => 'Custom Branded Website Review Widgets'],
                    ['text' => 'Detailed Competitor & Sentiment Analytics'],
                    ['text' => 'Multi-Location Franchise Management Tools'],
                    ['text' => 'Scheduled Executive Performance Reports'],
                ],
                'button_text' => 'GET A FREE SOFTWARE DEMO',
                'button_link' => '#demo-form',
            ],
            'red_cta' => [
                'is_active' => true,
                'title' => "Protect Your Online Identity\nWith Online Reputation Software",
                'content' => '<ul>'
                    . '<li>CoreUnity Local is one of the leading online reputation management partners committed to helping businesses of all sizes improve customer experience (CX) and connect with qualified leads.</li>'
                    . '<li>Our reputation company provides reliable software that offers best-in-class support for online reputation monitoring and digital brand protection. We continuously innovate our review management platform to generate authentic, verified reviews from your satisfied customers.</li>'
                    . '<li>Let us help you aggregate your online reviews and ratings across major platforms and drive more leads and conversions for your digital presence. Get in touch with our team today to get started.</li>'
                    . '</ul>',
                'button_text' => 'MANAGE MY ONLINE REVIEWS EFFORTLESSLY',
                'button_link' => '#demo-form',
            ],
            'why_needed' => [
                'is_active' => true,
                'title' => 'Why Your Business Needs Reputation Management Platform',
                'subtitle' => 'Drive Business Efficiency And Deliver Outstanding Results',
                'description' => "Whether you're pitching new business or engaging with clients, you have one chance to make a first impression. With the right review management software, gaining control of your customer engagement strategy becomes a breeze.\nThe Best Online Reputation Management Platform Allows You To:",
                'cards' => [
                    ['title' => 'Earn Customer Trust', 'description' => "Your brand's reputation management system plays a significant role in perceived trustworthiness and client acquisition strategy. Over 90% of buyers consider customer reviews a significant factor in purchasing decisions, and consumers choose companies with verified positive feedback. Track, aggregate, and analyze your reviews to create compelling social proof."],
                    ['title' => 'Leverage Business Opportunities', 'description' => 'Every online interaction is an opportunity to market your brand, create positive experiences, and win customer loyalty. Over 85% of high-growth businesses report substantial customer acquisition from online review marketing. Spot emerging feedback trends, understand customer sentiments, and optimize your client engagement strategy.'],
                    ['title' => 'Grow Your Online Presence', 'description' => 'Review generation software simplifies your review acquisition and strengthens your local search rankings. Top search placements capture over 30% of high-intent traffic. Leverage automated review requests to systematically generate more positive ratings and elevate your search rankings across Google and Maps.'],
                    ['title' => 'Quickly Resolve Negative Reviews', 'description' => 'Unresolved negative reviews can deter prospective clients. Protect your brand image using real-time alerts and AI-guided response workflows. Receive instant notifications, implement swift corrective actions, and reach out promptly to resolve customer concerns before they impact your brand standing.'],
                ],
                'button_text' => 'IMPROVE MY BRAND PERCEPTION',
                'button_link' => '#demo-form',
            ],
            'comparison' => [
                'is_active' => true,
                'title' => "Why Our Reputation Management Software\nIs Better Than the Rest",
                'subtitle' => 'Retain Customers and Secure Repeat Business',
                'description' => "As one of the established reputation management agencies in the industry, we know how hard it can be to collect more online reviews, especially positive ones. Even if your business offers exceptional products or services, it can still be difficult to capture positive experiences and turn them into online reviews. That's where our reputation management company comes in.\nWe provide you with first-rate online review management software that solidifies your reputation management efforts and delivers results. Our review generation software not only helps you gain more reviews across multiple online platforms but also helps you make the most out of those reviews by getting them seen by more people.\nDiscover what sets our review management platform apart from the competition:",
                'rows' => [
                    ['title' => 'Intuitive Interface', 'content' => '<p>We make online review management and reputation marketing simple. Our automated review software provides easy navigation and organized analytics so you can manage reviews from Google, Facebook, and industry platforms in one place.</p>', 'image' => 'id-3.png'],
                    ['title' => 'Personalized Dashboard', 'content' => '<p>Customize your reputation dashboard to surface the KPIs, location ratings, and sentiment trends that matter most to your business and leadership team.</p>', 'image' => 'id-4.png'],
                    ['title' => 'Smart Analytics', 'content' => '<p>Turn raw customer feedback into actionable intelligence with automated sentiment analysis, keyword tracking, and competitor benchmarking across 100+ review sites.</p>', 'image' => 'id-6.png'],
                    ['title' => 'Review Triggers and Alerts', 'content' => '<p>Receive instant SMS and email notifications whenever a new review is posted so your team can respond rapidly and protect your brand reputation.</p>', 'image' => 'id-5.png'],
                    ['title' => 'Custom Review Widget', 'content' => '<p>Showcase your best verified customer reviews directly on your website with sleek, responsive review widgets that boost visitor trust and conversions.</p>', 'image' => 'id-7.png'],
                    ['title' => 'Scheduled Reports', 'content' => '<p>Automate weekly or monthly executive reports highlighting rating growth, review volume, and response times across all your business locations.</p>', 'image' => 'id-8.png'],
                ],
                'button_text' => 'TAKE CONTROL OF MY REPUTATION',
                'button_link' => '#demo-form',
            ],
            'feedback_steps' => [
                'is_active' => true,
                'title' => "Why Our Reputation Management Software\nIs Better Than the Rest",
                'subtitle' => 'We Analyze and Manage Your Customer Feedback',
                'intro_text' => '<p>Our online review management agency is committed to helping businesses build brand awareness and credibility by encouraging positive reviews and restoring their brand names.</p><p>We know the value of your business\'s online reputation. That is why our online reputation management services team works closely with you to make a difference. We strengthen your reputation management strategy through these four easy steps:</p>',
                'steps' => [
                    ['label' => 'WATCH', 'description' => 'We monitor all online platforms for new customer reviews and brand mentions in real time.'],
                    ['label' => 'ATTACK', 'description' => 'We respond promptly to positive and negative feedback to protect and strengthen your brand image.'],
                    ['label' => 'ACCUMULATE', 'description' => 'We send automated SMS and email review requests to steadily grow your 5-star review volume.'],
                    ['label' => 'STRATEGIZE', 'description' => 'We analyze sentiment and rating trends to refine your customer experience and local SEO strategy.'],
                ],
                'outro_text' => '<p>Still on the fence about our online review services? Don\'t wait until fake negative reviews plague your treasured brand image.</p><p><strong>Schedule a consultation</strong> with trusted reputation management companies and weigh your options carefully.</p><p>Once you\'re ready to commit, CoreUnity offers a free demo so you can explore our software and ask questions before signing up.</p><p>Connect with us today and experience the difference of the best online reputation management service.</p>',
                'button_text' => 'OPTIMIZE MY REPUTATION MANAGEMENT SYSTEM',
                'button_link' => '#demo-form',
            ],
            'why_choose' => [
                'is_active' => true,
                'heading' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                'subtitle' => 'Boost Your Revenue Growth Rate And Achieve Online Success',
                'description' => "CoreUnity Is An Award-Winning Internet Marketing Company Offering Goal-Oriented Website Marketing And Advertising Solutions. We Help Businesses Boost Client Retention And Maximize Conversions, With Full Commitment To Your Brand's Digital Success. Choose Our Inbound Marketing Services And Enjoy These Advantages (And More):",
                'button_text' => 'BOOST YOUR ONLINE AUTHORITY',
                'button_link' => '#proposal-form',
                'cards' => [
                    ['title' => 'Data-Driven Marketing Solutions', 'description' => "Deliver The Right Message To Your Target Audience With Results-Oriented Digital Marketing Services. We Analyze Your Brand's Strengths, Weaknesses And Maximize Opportunities To Launch Digital Marketing Methods That Drive Measurable Performance."],
                    ['title' => 'Industry Experts', 'description' => 'Our Digital Marketing Professionals Boast Decades Of Industry Expertise. We Keep Track Of The Latest Digital Marketing Campaign Innovations, Develop Goal-Oriented Strategies And Ensure All Our Campaigns Meet Search Engine Guidelines.'],
                    ['title' => 'No Long-Term Commitment', 'description' => 'Our Custom Digital Marketing Services Are Flexible. Whether You Need To Scale Up During Peak Seasons, Shift Focus Toward Lead Generation Or Temporarily Reduce Digital Advertising Spend, Our Digital Campaign Experts Will Adapt Your Strategy Accordingly.'],
                    ['title' => 'Human-Driven AI', 'description' => 'Our Digital Marketing Expert Team Leverages AI-Driven Insights To Uncover Opportunities For Growth. However, Unlike Purely Automated Systems, Our Omnichannel Personalization Approach Remains Deeply Human, Guided By Experience And Strategic Thinking.'],
                    ['title' => 'Cross-Industry Expertise', 'description' => 'Our Digital Marketing Company Partners With Businesses Of All Types, Sizes And Budgets. Our Broad Experience Across Multiple Industries Allows Us To Understand Unique Market Challenges And Deliver The Best Digital Marketing Services.'],
                    ['title' => 'Competitive Pricing', 'description' => 'We Build Our Internet Marketing Services Based On Your Financial Capacity. This Ensures You Acquire The Online Attention You Need Without Incurring Significant Expenses. We Also Provide White Label Services That Offer Huge ROI For Your SEO Agency.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => \App\Models\LongContentSection::defaultContentHtml(),
            ],
            'faqs' => [
                'is_active' => true,
                'title' => \App\Models\FaqSection::DEFAULT_TITLE,
                'description' => \App\Models\FaqSection::DEFAULT_DESCRIPTION,
                'items' => \App\Models\FaqSection::defaultItems(),
            ],
        ];
    }

    /**
     * Extract initial seed data for the 7 existing industry detail Blade files
     * so every existing industry page opens in the CMS with its exact UI copy.
     */
    public static function extractFromBlade(string $slug, string $title): array
    {
        $path = resource_path("views/pages/industries/{$slug}.blade.php");
        $html = is_file($path) ? (string) file_get_contents($path) : '';

        $cleanText = static function (string $value): string {
            $value = preg_replace('#<br\s*/?>#i', "\n", $value);
            $value = strip_tags($value);
            $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

            return trim((string) preg_replace('/[ \t]+/', ' ', $value));
        };

        $metaTitle = preg_match("/@section\('title',\s*'([^']*)'\)/", $html, $m) ? $m[1] : "{$title} | CoreUnity Solutions";
        $metaDesc = preg_match("/@section\('meta_description',\s*'([^']*)'\)/", $html, $m) ? $m[1] : '';

        // Hero
        $heroBadge = preg_match('/<h1[^>]*>(.*?)<\/h1>/is', $html, $m) ? $cleanText($m[1]) : '';
        $heroTitle = preg_match('/<!-- Left Content -->.*?<h2[^>]*>(.*?)<\/h2>/is', $html, $m) ? $cleanText($m[1]) : '';
        $heroDesc = preg_match('/<!-- Left Content -->.*?<p[^>]*>(.*?)<\/p>/is', $html, $m) ? $cleanText($m[1]) : '';
        $bullets = [];
        if (preg_match('/<!-- Left Content -->.*?<ul[^>]*>(.*?)<\/ul>/is', $html, $ulMatch)) {
            preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $ulMatch[1], $liMatches);
            foreach ($liMatches[1] ?? [] as $li) {
                $text = trim(ltrim($cleanText($li), "✓ \t\n\r"));
                if ($text !== '') {
                    $bullets[] = ['text' => $text];
                }
            }
        }

        // ROI & Accordions
        $roiTitle = preg_match('/<!-- Left Side: Heading -->.*?<h2[^>]*>(.*?)<\/h2>/is', $html, $m) ? $cleanText($m[1]) : '';
        $accordions = [];
        if (preg_match('/id="accordionContainer"(.*?)<!-- Red Banner Bottom -->/is', $html, $accBlock)) {
            preg_match_all('/<div class="accordion-item[^>]*>.*?<span[^>]*>(.*?)<\/span>.*?<div class="text-gray-500[^>]*>(.*?)<\/div>\s*<a[^>]*>(.*?)<\/a>/is', $accBlock[1], $accMatches, PREG_SET_ORDER);
            foreach ($accMatches as $am) {
                $accordions[] = [
                    'title' => $cleanText($am[1]),
                    'description' => trim($am[2]),
                    'button_text' => $cleanText($am[3]) ?: 'Learn more',
                    'button_link' => '/contact',
                ];
            }
        }

        // Red CTA Banner
        $ctaTitle = '';
        $ctaSubtitle = '';
        $ctaBtn = 'Contact with us';
        if (preg_match('/<!-- Red Banner Bottom -->(.*?)<!-- Our Work/is', $html, $ctaBlock)) {
            $ctaTitle = preg_match('/<h2[^>]*>(.*?)<\/h2>/is', $ctaBlock[1], $m) ? $cleanText($m[1]) : '';
            $ctaSubtitle = preg_match('/<p[^>]*>(.*?)<\/p>/is', $ctaBlock[1], $m) ? $cleanText($m[1]) : '';
            $ctaBtn = preg_match('/<a[^>]*>(.*?)<\/a>/is', $ctaBlock[1], $m) ? trim(str_replace('→', '', $cleanText($m[1]))) : 'Contact with us';
        }

        // Stats
        $statsTitle = '';
        $statsDesc = '';
        $statCards = [];
        if (preg_match('/<!-- Stats Section -->(.*?)<!-- Our Process Section -->/is', $html, $statsBlock)) {
            $statsTitle = preg_match('/<h2[^>]*>(.*?)<\/h2>/is', $statsBlock[1], $m) ? $cleanText($m[1]) : '';
            $statsDesc = preg_match('/<!-- Left Text Content -->.*?<p[^>]*>(.*?)<\/p>/is', $statsBlock[1], $m) ? $cleanText($m[1]) : '';
            if (preg_match('/<!-- Right Cards Grid -->(.*?)<\/section>/is', $statsBlock[1], $grid)) {
                preg_match_all('/<h3[^>]*>(.*?)<\/h3>\s*<p[^>]*>(.*?)<\/p>/is', $grid[1], $cardMatches, PREG_SET_ORDER);
                foreach ($cardMatches as $cm) {
                    $statCards[] = [
                        'number' => $cleanText($cm[1]),
                        'label' => $cleanText($cm[2]),
                    ];
                }
            }
        }

        // Our Process
        $processBadge = 'Our Process';
        $processTitle = '';
        $processCards = [];
        if (preg_match('/<!-- Our Process Section -->(.*?)<!-- Our Clients Section/is', $html, $procBlock)) {
            $processBadge = preg_match('/<h3[^>]*>(.*?)<\/h3>/is', $procBlock[1], $m) ? $cleanText($m[1]) : 'Our Process';
            $processTitle = preg_match('/<h2[^>]*>(.*?)<\/h2>/is', $procBlock[1], $m) ? $cleanText($m[1]) : '';
            preg_match_all('/<h4[^>]*>(.*?)<\/h4>\s*<p[^>]*>(.*?)<\/p>/is', $procBlock[1], $pMatches, PREG_SET_ORDER);
            foreach ($pMatches as $pm) {
                $processCards[] = [
                    'title' => $cleanText($pm[1]),
                    'description' => $cleanText($pm[2]),
                ];
            }
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'status' => 'public',
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'hero' => [
                'is_active' => true,
                'badge' => $heroBadge,
                'title' => $heroTitle,
                'description' => $heroDesc,
                'bullets' => $bullets,
            ],
            'roi' => [
                'is_active' => true,
                'title' => $roiTitle,
                'accordions' => $accordions,
            ],
            'cta' => [
                'is_active' => true,
                'title' => $ctaTitle,
                'subtitle' => $ctaSubtitle,
                'button_text' => $ctaBtn,
                'button_link' => '/contact',
            ],
            'stats' => [
                'is_active' => true,
                'title' => $statsTitle,
                'description' => $statsDesc,
                'cards' => $statCards,
            ],
            'process' => [
                'is_active' => true,
                'badge' => $processBadge,
                'title' => $processTitle,
                'cards' => $processCards,
            ],
        ];
    }

    /**
     * Summernote rich HTML helper: preserves rich tags while converting raw
     * "\n" line breaks outside block-tag boundaries into "<br>" so CMS line
     * breaks and pasted paragraphs render identically on the frontend UI.
     */
    public static function richHtml(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $html = str_replace(["\r\n", "\r"], "\n", $html);
        // Never turn formatting newlines between HTML tags (e.g. <table>\n<thead>\n<tr>) into <br>
        $html = preg_replace('#>\s*\n+\s*<#', '><', $html);
        $html = preg_replace('#(<(?:p|div|h[1-6]|li|ul|ol|blockquote|tr|th|td|table|thead|tbody|tfoot)(?:\s[^>]*)?>|</(?:p|div|h[1-6]|li|ul|ol|blockquote|tr|th|td|table|thead|tbody|tfoot)>|<br\s*/?>)\s*\n+#i', '$1', $html);
        $html = preg_replace('#\n+\s*(</(?:p|div|h[1-6]|li|ul|ol|blockquote|tr|th|td|table|thead|tbody|tfoot)>)#i', '$1', $html);

        return str_replace("\n", '<br>', $html);
    }
}

