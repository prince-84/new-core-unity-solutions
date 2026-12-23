<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class FooterSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'newsletter_title',
        'newsletter_subtitle',
        'newsletter_button_text',
        'newsletter_is_active',
        'logo',
        'navbar_logo',
        'whatsapp_icon',
        'phone_icon',
        'watermark_image',
        'address',
        'email',
        'phone',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'linkedin_url',
        'tiktok_url',
        'col_2_title',
        'col_2_links',
        'col_3_title',
        'col_3_links',
        'col_4_title',
        'col_4_links',
        'copyright_text',
        'privacy_policy_url',
        'terms_conditions_url',
        'is_active',
        'about_text',
        'call_label',
        'top_links',
        'heading',
        'city_col_1',
        'city_col_2',
        'city_col_3',
        'city_col_4',
        'bottom_links',
    ];

    protected $casts = [
        'newsletter_is_active' => 'boolean',
        'col_2_links' => 'array',
        'col_3_links' => 'array',
        'col_4_links' => 'array',
        'is_active' => 'boolean',
        'top_links' => 'array',
        'city_col_1' => 'array',
        'city_col_2' => 'array',
        'city_col_3' => 'array',
        'city_col_4' => 'array',
        'bottom_links' => 'array',
    ];

    protected $appends = [
        'logo_url',
        'navbar_logo_url',
        'whatsapp_icon_url',
        'phone_icon_url',
        'watermark_image_url',
        'resolved_col_2_links',
        'resolved_col_3_links',
        'resolved_col_4_links',
        'resolved_top_links',
        'resolved_city_col_1',
        'resolved_city_col_2',
        'resolved_city_col_3',
        'resolved_city_col_4',
        'resolved_bottom_links',
    ];

    protected function resolveImageUrl(?string $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getLogoUrlAttribute(): string
    {
        $logo = in_array($this->logo, ['logo.png', 'logo2.png', 'formimage.png'], true) ? null : $this->logo;

        return $this->resolveImageUrl($logo, 'logo1.png');
    }

    public function getNavbarLogoUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->navbar_logo ?? null, 'logo.png');
    }

    public function getWhatsappIconUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->whatsapp_icon ?? null, 'whatsapp_logo.png');
    }

    public function getPhoneIconUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->phone_icon ?? null, 'phone_logo.png');
    }

    public function getWatermarkImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->watermark_image ?? null, 'bg-footer.png');
    }

    public function getResolvedCol2LinksAttribute(): array
    {
        $raw = $this->col_2_links;

        if (empty($raw) || !is_array($raw)) {
            return [
                ['label' => 'Web Development', 'url' => '/services/web-development'],
                ['label' => 'UI/UX Design', 'url' => '/services/ui-ux-design'],
                ['label' => 'Ecommerce Web Development', 'url' => '/services/ecommerce-web-development'],
                ['label' => 'Mobile App Development', 'url' => '/services/mobile-app-development'],
                ['label' => 'Artificial Intelligence', 'url' => '/services/artificial-intelligence'],
                ['label' => 'Chatbot Development', 'url' => '/services/chatbot-development'],
                ['label' => 'Virtual Reality Development', 'url' => '/services/virtual-reality-development'],
                ['label' => 'Augmented Reality Development', 'url' => '/services/augmented-reality-development'],
            ];
        }

        return $raw;
    }

    public function getResolvedCol3LinksAttribute(): array
    {
        $raw = $this->col_3_links;

        if (empty($raw) || !is_array($raw)) {
            return [
                ['label' => 'Digital Marketing', 'url' => '/services/digital-marketing'],
                ['label' => 'Search Engine Optimization (SEO)', 'url' => '/services/search-engine-optimization'],
                ['label' => 'Generative Engine Optimization (GEO)', 'url' => '/services/generative-engine-optimization'],
                ['label' => 'Pay-Per-Click Advertising (PPC)', 'url' => '/services/pay-per-click-advertising'],
                ['label' => 'Social Media Marketing', 'url' => '/services/social-media-marketing'],
                ['label' => 'Influencer Marketing', 'url' => '/services/influencer-marketing'],
                ['label' => 'Branding & Creative Design', 'url' => '/services/branding-and-creative-design'],
                ['label' => 'AI Development Company', 'url' => '/services/ai-development-company'],
            ];
        }

        return $raw;
    }

    public function getResolvedCol4LinksAttribute(): array
    {
        $raw = $this->col_4_links;

        if (empty($raw) || !is_array($raw)) {
            return [
                ['label' => 'Real Estate', 'url' => '/industries/real-estate'],
                ['label' => 'Government', 'url' => '/industries/government'],
                ['label' => 'Healthcare', 'url' => '/industries/healthcare'],
                ['label' => 'Education', 'url' => '/industries/education'],
                ['label' => 'Hospitality', 'url' => '/industries/hospitality'],
                ['label' => 'legal & law', 'url' => '/industries/legal-and-law'],
                ['label' => 'FinTech', 'url' => '/industries/fintech'],
            ];
        }

        return $raw;
    }

    public static function defaultAboutText(): string
    {
        return 'CoreUnity Solutions is a full-service company that helps businesses of every size grow. We focus on clear, affordable pricing, long-term client relationships and work that delivers measurable results.';
    }

    public static function defaultTopLinks(): array
    {
        return [
            ['label' => 'Contact Us', 'url' => '/contact'],
            ['label' => 'About Us', 'url' => '/about'],
        ];
    }

    public static function defaultCityColumns(): array
    {
        $colA = ['MIAMI', 'MINNEAPOLIS', 'PHOENIX', 'NEW ORLEANS', 'ORLANDO'];
        $colB = ['CLEVELAND', 'DALLAS', 'DENVER', 'HOUSTON', 'JACKSONVILLE'];
        $make = fn (array $cities) => array_map(fn ($city) => ['label' => $city, 'url' => '/city/karachi'], $cities);

        return [$make($colA), $make($colB), $make($colA), $make($colB)];
    }

    public static function defaultBottomLinks(): array
    {
        return [
            ['label' => 'Refer CoreUnity', 'url' => '/services#'],
            ['label' => 'Terms', 'url' => '/terms-and-conditions'],
            ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
            ['label' => 'Sitemap', 'url' => '/sitemap.xml'],
            ['label' => 'Contact Us', 'url' => '/contact'],
        ];
    }

    public static function current(): ?self
    {
        if (!Schema::hasTable('footer_sections')) {
            return null;
        }

        return static::where('is_active', true)->latest('updated_at')->first() ?? static::first();
    }

    protected function resolvedLinks(string $column, array $default): array
    {
        $raw = Schema::hasColumn('footer_sections', $column) ? $this->{$column} : null;

        if (empty($raw) || !is_array($raw)) {
            return $default;
        }

        return array_values(array_filter(array_map(fn ($link) => [
            'label' => $link['label'] ?? '',
            'url' => $link['url'] ?? '#',
        ], $raw), fn ($link) => $link['label'] !== ''));
    }

    public function getResolvedTopLinksAttribute(): array
    {
        return $this->resolvedLinks('top_links', static::defaultTopLinks());
    }

    public function getResolvedCityCol1Attribute(): array
    {
        return $this->resolvedLinks('city_col_1', static::defaultCityColumns()[0]);
    }

    public function getResolvedCityCol2Attribute(): array
    {
        return $this->resolvedLinks('city_col_2', static::defaultCityColumns()[1]);
    }

    public function getResolvedCityCol3Attribute(): array
    {
        return $this->resolvedLinks('city_col_3', static::defaultCityColumns()[2]);
    }

    public function getResolvedCityCol4Attribute(): array
    {
        return $this->resolvedLinks('city_col_4', static::defaultCityColumns()[3]);
    }

    public function getResolvedBottomLinksAttribute(): array
    {
        return $this->resolvedLinks('bottom_links', static::defaultBottomLinks());
    }
}
