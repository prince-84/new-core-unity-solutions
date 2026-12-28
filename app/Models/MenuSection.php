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
                $path = '/service/' . ltrim((string) $s->slug, '/');
                $options[$path] = "Service: {$s->title} ({$path})";
            }
            foreach (IndustryPage::query()->orderBy('title')->get(['title', 'slug']) as $i) {
                $path = '/industry/' . ltrim((string) $i->slug, '/');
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
        $item = static fn (string $label, string $url = '#'): array => [
            'label' => $label,
            'link_type' => $url === '#' ? 'custom' : 'internal',
            'internal_url' => $url === '#' ? null : $url,
            'custom_url' => $url,
            'is_active' => true,
        ];

        return [
            [
                'title' => 'Services',
                'column' => 1,
                'icon' => 'monitor',
                'link_type' => 'internal',
                'internal_url' => '/services',
                'custom_url' => '/services',
                'is_active' => true,
                'items' => [
                    $item('Web Development Service in Dubai', '/service/web-development-service-in-dubai'),
                    $item('UX Design Services', '/service/ux-design-services-in-dubai'),
                    $item('E-Commerce Development Services', '/service/ecommerce-development-company-in-dubai'),
                    $item('Mobile App Development Company in UAE', '/service/mobile-app-development-company-in-uae'),
                    $item('Custom AI Development', '/service/custom-ai-development-company-in-dubai'),
                    $item('Virtual Reality Development', '/service/vr-solutions-in-dubai'),
                    $item('AI Chatbot Development Services', '/service/ai-chatbot-development-services'),
                    $item('Augmented Reality Development', '/service/augmented-reality-development-services'),
                    $item('Best Digital marketing agency in UAE', '/service/best-digital-marketing-agency-in-uae'),
                    $item('Best SEO agency in Dubai', '/service/best-seo-agency-in-dubai'),
                    $item('Generative Engine Optimization Services', '/service/generative-engine-optimization-services'),
                    $item('PPC Campaign Management', '/service/ppc-campaign-management'),
                    $item('Social Media Marketing Agency Dubai', '/service/social-media-marketing-agency-dubai'),
                    $item('Influencer Marketing Consultant', '/service/influencer-marketing-consultant'),
                    $item('Creative Design Agency in Dubai', '/service/creative-design-agency-in-dubai'),
                    $item('AI Development Company', '/service/ai-business-solutions'),
                ],
            ],
            [
                'title' => 'Industries',
                'column' => 2,
                'icon' => 'megaphone',
                'link_type' => 'internal',
                'internal_url' => '/industries',
                'custom_url' => '/industries',
                'is_active' => true,
                'items' => [
                    $item('Real Estate Marketing Services', '/industry/real-estate-marketing-services'),
                    $item('Government Software Development Company', '/industry/government-software-development-company'),
                    $item('Healthcare Digital Marketing Services', '/industry/healthcare-digital-marketing-services'),
                    $item('Education Marketing Agency in Dubai', '/industry/education-marketing-agency-in-dubai'),
                    $item('Hospitality Digital Marketing', '/industry/hospitality-digital-marketing'),
                    $item('Digital Marketing for Law Firms', '/industry/digital-marketing-for-law-firms'),
                    $item('Fintech Software Development Company', '/industry/fintech-software-development-company'),
                ],
            ],
        ];
    }
}

