<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurWorkSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'mini_title',
        'main_title',
        'categories',
        'cards',
        'card_1_title',
        'card_1_stat_number',
        'card_1_stat_desc',
        'card_1_button_text',
        'card_1_button_link',
        'card_1_image',
        'card_1_bg_image',
        'card_2_title',
        'card_2_stat_number',
        'card_2_stat_desc',
        'card_2_button_text',
        'card_2_button_link',
        'card_2_image',
        'card_2_bg_image',
        'is_active',
    ];

    protected $casts = [
        'categories' => 'array',
        'cards' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'card_1_image_url',
        'card_1_bg_image_url',
        'card_2_image_url',
        'card_2_bg_image_url',
    ];


    public static function defaultCategories(): array
    {
        return [
            ['id' => 'website', 'label' => 'Website'],
            ['id' => 'mobile-app', 'label' => 'Mobile App'],
            ['id' => 'smm', 'label' => 'SMM'],
            ['id' => 'ppc', 'label' => 'PPC'],
            ['id' => 'print', 'label' => 'PRINT'],
            ['id' => 'seo', 'label' => 'SEO'],
            ['id' => 'branding', 'label' => 'BRANDING'],
        ];
    }

    /** Exact cards currently on the UI (7 categories x 2), images at their positions. */
    public static function defaultCards(): array
    {
        return [
            ['category' => 'website', 'title' => 'Website\ndevelopment', 'stat_number' => '145 %', 'stat_desc' => 'An increase in online bookings during the first 90 days.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/website', 'image' => 'dpworld_image.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'website', 'title' => 'Engineered DP World for Global Reach', 'stat_number' => '120 %', 'stat_desc' => 'A surge in website visitors during key events.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/engineered-dp-world-for-global-reach', 'image' => 'sd-4.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'mobile-app', 'title' => 'Mobile\ndevelopment', 'stat_number' => '40 %', 'stat_desc' => 'Share of total online sales driven through the mobile app.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/mobile-app', 'image' => 'sd-3.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'mobile-app', 'title' => 'Seamless User Experience for University of Sharjah', 'stat_number' => '103 %', 'stat_desc' => 'Significant boost in customer engagement and mobile journey.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/seamless-user-experience-for-university-of-sharjah', 'image' => 'sd-3.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'smm', 'title' => 'Social media marketing', 'stat_number' => '180 %', 'stat_desc' => 'A growth in social media followers and community reach.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/smm', 'image' => 'dpworld_image.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'smm', 'title' => 'Engineered DP World for Global Reach', 'stat_number' => '120 %', 'stat_desc' => 'A surge in social conversions and brand visibility.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/engineered-dp-world-for-global-reach', 'image' => 'sd-4.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'ppc', 'title' => 'Pay per click advertising', 'stat_number' => '400 %', 'stat_desc' => 'Improvement in overall ad spend efficiency (ROAS).', 'button_text' => 'View Case Study', 'button_link' => '/case-study/ppc', 'image' => 'sd-3.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'ppc', 'title' => 'Engineered DP World for Global Reach', 'stat_number' => '120 %', 'stat_desc' => 'Targeted PPC surge in conversion volume during key events.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/engineered-dp-world-for-global-reach', 'image' => 'sd-4.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'print', 'title' => 'Print Media & Design Strategy', 'stat_number' => '200 %', 'stat_desc' => 'A surge in foot traffic from customers outside the local area.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/print', 'image' => 'dpworld_image.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'print', 'title' => 'Seamless User Experience for University of Sharjah', 'stat_number' => '103 %', 'stat_desc' => 'Print branding, student guides and collateral transformation.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/seamless-user-experience-for-university-of-sharjah', 'image' => 'sd-3.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'seo', 'title' => 'SEO strategy', 'stat_number' => '250 %', 'stat_desc' => 'A surge in Google Maps local searches and visibility.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/seo', 'image' => 'sd-3.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'seo', 'title' => 'Engineered DP World for Global Reach', 'stat_number' => '120 %', 'stat_desc' => 'Global organic search footprint and keyword ranking surge.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/engineered-dp-world-for-global-reach', 'image' => 'sd-4.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'branding', 'title' => 'Branding & Identity System', 'stat_number' => '25 %', 'stat_desc' => 'Increase in property inquiry conversion rates via new branding.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/branding', 'image' => 'dpworld_image.png', 'bg_image' => 'white_bg.png'],
            ['category' => 'branding', 'title' => 'Seamless User Experience for University of Sharjah', 'stat_number' => '103 %', 'stat_desc' => 'Holistic brand transformation across digital interfaces.', 'button_text' => 'View Case Study', 'button_link' => '/case-study/seamless-user-experience-for-university-of-sharjah', 'image' => 'sd-3.png', 'bg_image' => 'white_bg.png'],
        ];
    }

    /** Categories for the UI tabs; CMS values win, defaults fill gaps. */
    public function resolvedCategories(): array
    {
        $raw = is_array($this->categories) ? array_values(array_filter($this->categories, 'is_array')) : [];
        if ($raw === []) return static::defaultCategories();
        return array_map(fn (array $c, int $i) => [
            'id' => $c['id'] ?? (static::defaultCategories()[$i]['id'] ?? \Illuminate\Support\Str::slug($c['label'] ?? 'category-' . $i)),
            'label' => $c['label'] ?? (static::defaultCategories()[$i]['label'] ?? 'Category'),
        ], $raw, array_keys($raw));
    }

    /**
     * Cards for the UI. Saved CMS cards (with category) are used as-is;
     * legacy/empty data falls back to the exact current UI cards.
     */
    public function resolvedWorkCards(): array
    {
        $raw = $this->attributes['cards'] ?? null;
        $cards = is_string($raw) ? json_decode($raw, true) : $raw;
        if (!is_array($cards) || $cards === [] || empty($cards[0]['category'])) {
            $cards = static::defaultCards();
        }
        return array_map(function (array $card) {
            $card['image_url'] = \App\Support\ImageUrl::resolve($card['image'] ?? null, 'dpworld_image.png');
            $card['bg_image_url'] = \App\Support\ImageUrl::resolve($card['bg_image'] ?? null, 'white_bg.png');
            $card['link'] = $card['button_link'] ?? '#';
            $wide = in_array($card['category'] ?? '', ['mobile-app', 'ppc', 'seo'], true);
            $card['aspect'] = $wide ? 'aspect-[4/3]' : 'aspect-[3/4]';
            $card['max_w'] = $wide ? 'max-w-[190px]' : 'max-w-[170px]';
            return $card;
        }, array_values(array_filter($cards, 'is_array')));
    }

    public function getCardsAttribute($value)
    {
        if (!empty($value)) {
            $decoded = is_string($value) ? json_decode($value, true) : $value;
            if (!empty($decoded) && is_array($decoded)) {
                return $decoded;
            }
        }

        $cards = [];
        if (!empty($this->card_1_title) || !empty($this->card_1_stat_number)) {
            $cards[] = [
                'title' => $this->card_1_title,
                'stat_number' => $this->card_1_stat_number,
                'stat_desc' => $this->card_1_stat_desc,
                'button_text' => $this->card_1_button_text ?: 'View Case Study',
                'button_link' => $this->card_1_button_link ?: '/case-study/website',
                'image' => $this->card_1_image,
                'bg_image' => $this->card_1_bg_image,
            ];
        }
        if (!empty($this->card_2_title) || !empty($this->card_2_stat_number)) {
            $cards[] = [
                'title' => $this->card_2_title,
                'stat_number' => $this->card_2_stat_number,
                'stat_desc' => $this->card_2_stat_desc,
                'button_text' => $this->card_2_button_text ?: 'View Case Study',
                'button_link' => $this->card_2_button_link ?: '/mobile-app',
                'image' => $this->card_2_image,
                'bg_image' => $this->card_2_bg_image,
            ];
        }

        return $cards;
    }

    public function setCardsAttribute($value)
    {
        $this->attributes['cards'] = is_array($value) ? json_encode($value) : $value;

        if (is_array($value)) {
            $items = array_values($value);
            if (isset($items[0])) {
                $this->attributes['card_1_title'] = $items[0]['title'] ?? $this->card_1_title;
                $this->attributes['card_1_stat_number'] = $items[0]['stat_number'] ?? $this->card_1_stat_number;
                $this->attributes['card_1_stat_desc'] = $items[0]['stat_desc'] ?? $this->card_1_stat_desc;
                $this->attributes['card_1_button_text'] = $items[0]['button_text'] ?? $this->card_1_button_text;
                $this->attributes['card_1_button_link'] = $items[0]['button_link'] ?? $this->card_1_button_link;
                $this->attributes['card_1_image'] = $items[0]['image'] ?? $this->card_1_image;
                $this->attributes['card_1_bg_image'] = $items[0]['bg_image'] ?? $this->card_1_bg_image;
            }
            if (isset($items[1])) {
                $this->attributes['card_2_title'] = $items[1]['title'] ?? $this->card_2_title;
                $this->attributes['card_2_stat_number'] = $items[1]['stat_number'] ?? $this->card_2_stat_number;
                $this->attributes['card_2_stat_desc'] = $items[1]['stat_desc'] ?? $this->card_2_stat_desc;
                $this->attributes['card_2_button_text'] = $items[1]['button_text'] ?? $this->card_2_button_text;
                $this->attributes['card_2_button_link'] = $items[1]['button_link'] ?? $this->card_2_button_link;
                $this->attributes['card_2_image'] = $items[1]['image'] ?? $this->card_2_image;
                $this->attributes['card_2_bg_image'] = $items[1]['bg_image'] ?? $this->card_2_bg_image;
            }
        }
    }

    protected function resolveImageUrl(?string $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getCard1ImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_1_image, 'dpworld_image.png');
    }

    public function getCard1BgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_1_bg_image, 'white_bg.png');
    }

    public function getCard2ImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_2_image, 'sd-4.png');
    }

    public function getCard2BgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_2_bg_image, 'white_bg.png');
    }
}
