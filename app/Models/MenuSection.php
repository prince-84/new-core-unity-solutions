<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;

class MenuSection extends Model
{
    protected $fillable = [
        'logo',
        'cta_text',
        'cta_link',
        'whatsapp_url',
        'phone_url',
        'nav_links',
        'mega_menu_categories',
        'is_active',
    ];

    protected $casts = [
        'nav_links' => 'array',
        'mega_menu_categories' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = ['logo_url'];

    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }

    public function getLogoUrlAttribute(): string
    {
        return ImageUrl::resolve($this->logo, 'logo.png');
    }

    public static function resolveHref(array $item): string
    {
        $type = $item['link_type'] ?? 'custom';
        $raw = $type === 'internal'
            ? (string) ($item['internal_url'] ?? '')
            : (string) ($item['custom_url'] ?? ($item['href'] ?? ''));

        $raw = trim($raw);
        if ($raw === '') {
            return '#';
        }
        if (str_starts_with($raw, '#') || str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, 'mailto:') || str_starts_with($raw, 'tel:')) {
            return $raw;
        }

        return url('/' . ltrim($raw, '/'));
    }

    /**
     * Searchable list of internal pages, services, industries, cities, blogs, and case studies.
     */
    public static function internalLinkOptions(): array
    {
        $options = [
            '/' => 'Page: Home (/)',
            '/about' => 'Page: About (/about)',
            '/services' => 'Page: Services (/services)',
            '/case-study' => 'Page: Case Study (/case-study)',
            '/blog' => 'Page: Blog (/blog)',
            '/industries' => 'Page: Industries (/industries)',
            '/contact' => 'Page: Contact (/contact)',
        ];

        try {
            foreach (Page::query()->orderBy('navbar_order')->get(['title', 'slug']) as $p) {
                $path = $p->slug === 'home' ? '/' : '/' . ltrim((string) $p->slug, '/');
                $options[$path] = "Page: {$p->title} ({$path})";
            }
            foreach (Service::query()->orderBy('title')->get(['title', 'slug']) as $s) {
                $path = '/services/' . ltrim((string) $s->slug, '/');
                $options[$path] = "Service: {$s->title} ({$path})";
            }
            foreach (IndustryPage::query()->orderBy('title')->get(['title', 'slug']) as $i) {
                $path = '/industries/' . ltrim((string) $i->slug, '/');
                $options[$path] = "Industry: {$i->title} ({$path})";
            }
            foreach (CityPage::query()->orderBy('title')->get(['title', 'slug']) as $c) {
                $path = '/city/' . ltrim((string) $c->slug, '/');
                $options[$path] = "City: {$c->title} ({$path})";
            }
            foreach (Post::query()->orderBy('title')->get(['title', 'slug']) as $post) {
                $path = '/blog/' . ltrim((string) $post->slug, '/');
                $options[$path] = "Blog: {$post->title} ({$path})";
            }
            foreach (CaseStudy::query()->orderBy('title')->get(['title', 'slug']) as $cs) {
                $path = '/case-study/' . ltrim((string) $cs->slug, '/');
                $options[$path] = "Case Study: {$cs->title} ({$path})";
            }
        } catch (\Throwable) {
            // Ignore during early migrations before tables are ready.
        }

        return $options;
    }

    public static function iconOptions(): array
    {
        return [
            'megaphone' => 'Megaphone (Digital Marketing)',
            'search' => 'Search (SEO)',
            'trending' => 'Trending Chart (CRO)',
            'cursor' => 'Cursor Click (PPC)',
            'chat' => 'Chat Bubbles (Social Media)',
            'share' => 'Share Nodes (Social Ads)',
            'link' => 'Link Chain (Link Building)',
            'monitor' => 'Monitor (Web Design & Dev)',
            'video' => 'Video Camera (Media Production)',
            'pencil' => 'Edit Pencil (Content Marketing)',
            'bag' => 'Shopping Bag (eCommerce)',
            'cart' => 'Shopping Cart (Marketplace)',
        ];
    }

    public static function categoryIconSvg(string $key): string
    {
        $paths = [
            'megaphone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>',
            'search' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>',
            'trending' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>',
            'cursor' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>',
            'chat' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>',
            'share' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>',
            'link' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>',
            'monitor' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>',
            'video' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>',
            'pencil' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>',
            'bag' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>',
            'cart' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>',
        ];

        $path = $paths[$key] ?? $paths['megaphone'];

        return '<svg class="w-4 h-4 text-[#BE1C2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">' . $path . '</svg>';
    }

    public static function defaultNavLinks(): array
    {
        return [
            ['name' => 'Home', 'link_type' => 'internal', 'internal_url' => '/', 'custom_url' => '/', 'has_mega_menu' => false, 'is_active' => true],
            ['name' => 'About', 'link_type' => 'internal', 'internal_url' => '/about', 'custom_url' => '/about', 'has_mega_menu' => false, 'is_active' => true],
            ['name' => 'Services', 'link_type' => 'internal', 'internal_url' => '/services', 'custom_url' => '/services', 'has_mega_menu' => true, 'is_active' => true],
            ['name' => 'Case Study', 'link_type' => 'internal', 'internal_url' => '/case-study', 'custom_url' => '/case-study', 'has_mega_menu' => false, 'is_active' => true],
            ['name' => 'Blog', 'link_type' => 'internal', 'internal_url' => '/blog', 'custom_url' => '/blog', 'has_mega_menu' => false, 'is_active' => true],
            ['name' => 'Industries', 'link_type' => 'internal', 'internal_url' => '/industries', 'custom_url' => '/industries', 'has_mega_menu' => false, 'is_active' => true],
            ['name' => 'Contact', 'link_type' => 'internal', 'internal_url' => '/contact', 'custom_url' => '/contact', 'has_mega_menu' => false, 'is_active' => true],
        ];
    }

    public static function defaultMegaMenuCategories(): array
    {
        $item = static fn (string $label, string $url): array => [
            'label' => $label,
            'link_type' => 'custom',
            'internal_url' => null,
            'custom_url' => $url,
            'is_active' => true,
        ];

        return [
            [
                'title' => 'Digital Marketing',
                'column' => 1,
                'icon' => 'megaphone',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/digital-marketing',
                'is_active' => true,
                'items' => [
                    ['label' => 'Web Development Service in Dubai', 'link_type' => 'internal', 'internal_url' => '/services/web-development-service-in-dubai', 'custom_url' => '/services/web-development-service-in-dubai', 'is_active' => true],
                    ['label' => 'Digital Marketing Agency in UAE', 'link_type' => 'internal', 'internal_url' => '/services/best-digital-marketing-agency-in-uae', 'custom_url' => '/services/best-digital-marketing-agency-in-uae', 'is_active' => true],
                    $item('Franchise Digital Marketing', '/services/franchise-digital-marketing'),
                    $item('Enterprise Digital Marketing', '/services/enterprise-digital-marketing'),
                ],
            ],
            [
                'title' => 'Search Engine Optimization (SEO)',
                'column' => 1,
                'icon' => 'search',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/search-engine-optimization',
                'is_active' => true,
                'items' => [
                    $item('Local SEO', '/services/local-seo'),
                    ['label' => 'SEO Agency in Dubai', 'link_type' => 'internal', 'internal_url' => '/services/best-seo-agency-in-dubai', 'custom_url' => '/services/best-seo-agency-in-dubai', 'is_active' => true],
                    ['label' => 'Generative Engine Optimization (GEO)', 'link_type' => 'internal', 'internal_url' => '/services/generative-engine-optimization-services', 'custom_url' => '/services/generative-engine-optimization-services', 'is_active' => true],
                    $item('Technical SEO', '/services/technical-seo'),
                    $item('AI SEO Services', '/services/ai-seo-services'),
                    $item('Franchise SEO', '/services/franchise-seo'),
                    $item('Enterprise SEO', '/services/enterprise-seo'),
                    $item('SEO Audits', '/services/seo-audits'),
                    $item('Franchise SEO Audit', '/services/franchise-seo-audit'),
                    $item('Enterprise SEO Audit', '/services/enterprise-seo-audit'),
                ],
            ],
            [
                'title' => 'CRO Services',
                'column' => 1,
                'icon' => 'trending',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/cro-services',
                'is_active' => true,
                'items' => [
                    $item('CRO Audits', '/services/cro-audits'),
                    $item('User Experience Testing', '/services/user-experience-testing'),
                    $item('User Behavior Analytics', '/services/user-behavior-analytics'),
                ],
            ],
            [
                'title' => 'Pay Per Click (PPC) Marketing',
                'column' => 2,
                'icon' => 'cursor',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/pay-per-click-marketing',
                'is_active' => true,
                'items' => [
                    $item('Search Engine Marketing (SEM)', '/services/search-engine-marketing-sem'),
                    ['label' => 'PPC Campaign Management', 'link_type' => 'internal', 'internal_url' => '/services/ppc-campaign-management', 'custom_url' => '/services/ppc-campaign-management', 'is_active' => true],
                    $item('Google Ads Management', '/services/google-ads-management'),
                    $item('YouTube Ads Management', '/services/youtube-ads-management'),
                    $item('Programmatic Advertising', '/services/programmatic-advertising'),
                    $item('Lead Generation Services', '/services/lead-generation-services'),
                    $item('Franchise PPC', '/services/franchise-ppc'),
                    $item('Enterprise PPC', '/services/enterprise-ppc'),
                ],
            ],
            [
                'title' => 'Social Media Marketing',
                'column' => 2,
                'icon' => 'chat',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/social-media-marketing',
                'is_active' => true,
                'items' => [
                    $item('Social Media Management', '/services/social-media-management'),
                    ['label' => 'Social Media Marketing Agency Dubai', 'link_type' => 'internal', 'internal_url' => '/services/social-media-marketing-agency-dubai', 'custom_url' => '/services/social-media-marketing-agency-dubai', 'is_active' => true],
                    ['label' => 'Influencer Marketing Consultant', 'link_type' => 'internal', 'internal_url' => '/services/influencer-marketing-consultant', 'custom_url' => '/services/influencer-marketing-consultant', 'is_active' => true],
                    $item('Social Media Brand Management', '/services/social-media-brand-management'),
                    $item('Franchise Social Media', '/services/franchise-social-media'),
                    $item('Enterprise Social Media', '/services/enterprise-social-media'),
                ],
            ],
            [
                'title' => 'Social Media Advertising',
                'column' => 2,
                'icon' => 'share',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/social-media-advertising',
                'is_active' => true,
                'items' => [
                    $item('Facebook', '/services/facebook-advertising'),
                    $item('LinkedIn', '/services/linkedin-advertising'),
                    $item('Twitter', '/services/twitter-advertising'),
                    $item('Instagram', '/services/instagram-advertising'),
                ],
            ],
            [
                'title' => 'Link Building',
                'column' => 3,
                'icon' => 'link',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/link-building',
                'is_active' => true,
                'items' => [
                    $item('Digital PR Outreach', '/services/digital-pr-outreach'),
                    $item('HARO Link Building', '/services/haro-link-building'),
                ],
            ],
            [
                'title' => 'Web Design & Development',
                'column' => 3,
                'icon' => 'monitor',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/web-design-development',
                'is_active' => true,
                'items' => [
                    $item('Branding Services', '/services/branding-services'),
                    ['label' => 'UX Design Services', 'link_type' => 'internal', 'internal_url' => '/services/ux-design-services-in-dubai', 'custom_url' => '/services/ux-design-services-in-dubai', 'is_active' => true],
                    ['label' => 'Mobile App Development', 'link_type' => 'internal', 'internal_url' => '/services/mobile-app-development-company-in-uae', 'custom_url' => '/services/mobile-app-development-company-in-uae', 'is_active' => true],
                    ['label' => 'Custom AI Development', 'link_type' => 'internal', 'internal_url' => '/services/custom-ai-development-company-in-dubai', 'custom_url' => '/services/custom-ai-development-company-in-dubai', 'is_active' => true],
                    ['label' => 'Virtual Reality Development', 'link_type' => 'internal', 'internal_url' => '/services/vr-solutions-in-dubai', 'custom_url' => '/services/vr-solutions-in-dubai', 'is_active' => true],
                    ['label' => 'AI Chatbot Development', 'link_type' => 'internal', 'internal_url' => '/services/ai-chatbot-development-services', 'custom_url' => '/services/ai-chatbot-development-services', 'is_active' => true],
                    ['label' => 'Augmented Reality Development', 'link_type' => 'internal', 'internal_url' => '/services/augmented-reality-development-services', 'custom_url' => '/services/augmented-reality-development-services', 'is_active' => true],
                    ['label' => 'Creative Design Agency in Dubai', 'link_type' => 'internal', 'internal_url' => '/services/creative-design-agency-in-dubai', 'custom_url' => '/services/creative-design-agency-in-dubai', 'is_active' => true],
                    ['label' => 'AI Business Solutions', 'link_type' => 'internal', 'internal_url' => '/services/ai-business-solutions', 'custom_url' => '/services/ai-business-solutions', 'is_active' => true],
                    $item('Custom Website Design', '/services/custom-website-design'),
                    $item('WordPress Website Design', '/services/wordpress-website-design'),
                    $item('Website Hosting', '/services/website-hosting'),
                    $item('ADA Compliance Services', '/services/ada-compliance-services'),
                ],
            ],
            [
                'title' => 'Media Production',
                'column' => 3,
                'icon' => 'video',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/media-production',
                'is_active' => true,
                'items' => [
                    $item('Video Production', '/services/video-production'),
                    $item('Video Testimonial Services', '/services/video-testimonial-services'),
                    $item('Product Photography Services', '/services/product-photography-services'),
                    $item('Drone Video and Photography Services', '/services/drone-video-and-photography-services'),
                ],
            ],
            [
                'title' => 'Content Marketing',
                'column' => 3,
                'icon' => 'pencil',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/content-marketing',
                'is_active' => true,
                'items' => [
                    $item('SEO Content Writing', '/services/seo-content-writing'),
                    $item('Copywriting Services', '/services/copywriting-services'),
                    $item('Translation Services', '/services/translation-services'),
                    $item('Email Marketing Services', '/services/email-marketing-services'),
                    $item('Outbound Marketing', '/services/outbound-marketing'),
                ],
            ],
            [
                'title' => 'eCommerce Marketing',
                'column' => 4,
                'icon' => 'bag',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/ecommerce-marketing',
                'is_active' => true,
                'items' => [
                    $item('eCommerce SEO', '/services/ecommerce-seo'),
                    $item('eCommerce PPC', '/services/ecommerce-ppc'),
                    $item('eCommerce Optimization', '/services/ecommerce-optimization'),
                    $item('Shopify SEO', '/services/shopify-seo'),
                    $item('Shopify Web Design', '/services/shopify-web-design'),
                    ['label' => 'eCommerce Web Design', 'link_type' => 'internal', 'internal_url' => '/services/ecommerce-development-company-in-dubai', 'custom_url' => '/services/ecommerce-development-company-in-dubai', 'is_active' => true],
                ],
            ],
            [
                'title' => 'Online Marketplace Marketing',
                'column' => 4,
                'icon' => 'cart',
                'link_type' => 'custom',
                'internal_url' => null,
                'custom_url' => '/services/online-marketplace-marketing',
                'is_active' => true,
                'items' => [
                    $item('Amazon Marketing Services', '/services/amazon-marketing-services'),
                    $item('Amazon SEO', '/services/amazon-seo'),
                    $item('Amazon Advertising/PPC', '/services/amazon-advertising-ppc'),
                    $item('Amazon Storefront & Branding', '/services/amazon-storefront-branding'),
                    $item('Amazon Seller Consulting', '/services/amazon-seller-consulting'),
                    $item('Amazon Posts Management', '/services/amazon-posts-management'),
                    $item('Amazon DSP Advertising Management', '/services/amazon-dsp-advertising-management'),
                    $item('Walmart Marketplace', '/services/walmart-marketplace'),
                    $item('Target Plus Marketplace', '/services/target-plus-marketplace'),
                ],
            ],
        ];
    }
}

