<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicesSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'mini_title',
        'main_title',
        'cards',
        'card_1_icon',
        'card_1_title',
        'card_1_description',
        'card_1_image',
        'card_2_bg_image',
        'card_2_title_highlight',
        'card_2_title_main',
        'card_2_links',
        'card_3_icon',
        'card_3_title',
        'card_3_description',
        'card_3_image',
        'card_3_badge_text',
        'card_1_order',
        'card_2_order',
        'card_3_order',
        'is_active',
    ];

    protected $casts = [
        'cards' => 'array',
        'card_2_links' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'card_1_icon_url',
        'card_1_image_url',
        'card_2_bg_image_url',
        'card_3_icon_url',
        'card_3_image_url',
    ];

    protected function resolveImageUrl(mixed $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getCard1IconUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_1_icon, 'webnbrand_logo.png');
    }

    public function getCard1ImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_1_image, 'digital_image.png');
    }

    public function getCard2BgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_2_bg_image, 'growth_bg.png');
    }

    public function getCard3IconUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_3_icon, 'digi_logo.png');
    }

    public function getCard3ImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->card_3_image, 'laptop_chart.png');
    }

    public static function defaultCards(): array
    {
        return [
            ['design' => 'websites', 'icon' => 'webnbrand_logo.png', 'title_highlight' => null, 'title' => "WEBSITES &\nBRANDING",
             'description' => 'From branding to website, we build to attract, engage, and convert.',
             'badge_text' => null, 'image' => 'digital_image.png', 'links' => []],
            ['design' => 'growth', 'icon' => null, 'title_highlight' => 'GROWTH', 'title' => 'STRATEGY',
             'description' => null, 'badge_text' => null, 'image' => 'growth_bg.png',
             'links' => [['label' => 'Signature Growth System'], ['label' => 'Venture Marketing'], ['label' => 'Marketing Strategy'], ['label' => 'Marketing Advisory'], ['label' => 'SEO Consulting']]],
            ['design' => 'digital', 'icon' => 'digi_logo.png', 'title_highlight' => null, 'title' => 'DIGITAL MARKETING',
             'description' => 'Intent-driven SEO, CRO, social media, and PR that capture attention, spark engagement, and drive results.',
             'badge_text' => "Don't Settle For Slow Growth!", 'image' => 'laptop_chart.png', 'links' => []],
        ];
    }

    /** Cards in CMS drag-drop order; builds from legacy card_* columns if cards json empty. */
    public function orderedCards(): array
    {
        $cards = is_array($this->cards) ? array_values(array_filter($this->cards, 'is_array')) : [];
        if (count($cards) !== 3) {
            $legacy = [
                ['design' => 'websites', 'icon' => $this->card_1_icon, 'title_highlight' => null, 'title' => $this->card_1_title,
                 'description' => $this->card_1_description, 'badge_text' => null, 'image' => $this->card_1_image, 'links' => [], '_order' => (int) ($this->card_1_order ?? 1)],
                ['design' => 'growth', 'icon' => null, 'title_highlight' => $this->card_2_title_highlight, 'title' => $this->card_2_title_main,
                 'description' => null, 'badge_text' => null, 'image' => $this->card_2_bg_image, 'links' => is_array($this->card_2_links) ? $this->card_2_links : [], '_order' => (int) ($this->card_2_order ?? 2)],
                ['design' => 'digital', 'icon' => $this->card_3_icon, 'title_highlight' => null, 'title' => $this->card_3_title,
                 'description' => $this->card_3_description, 'badge_text' => $this->card_3_badge_text, 'image' => $this->card_3_image, 'links' => [], '_order' => (int) ($this->card_3_order ?? 3)],
            ];
            usort($legacy, fn ($a, $b) => $a['_order'] <=> $b['_order']);
            $cards = $legacy;
        }
        $defaults = collect(static::defaultCards())->keyBy('design');
        return array_map(function (array $card) use ($defaults) {
            $d = $defaults[$card['design'] ?? ''] ?? [];
            foreach (['icon','image'] as $k) $card[$k] = \App\Support\ImageUrl::normalize($card[$k] ?? null) ?: ($d[$k] ?? null);
            foreach (['title','title_highlight','description','badge_text'] as $k) {
                if (empty($card[$k])) $card[$k] = $d[$k] ?? null;
            }
            if (empty($card['links'])) $card['links'] = $d['links'] ?? [];
            unset($card['_order']);
            return $card;
        }, $cards);
    }

    /** Sync legacy card_* columns from repeater cards (rollback safety). */
    public function syncLegacyCards(): void
    {
        foreach ($this->orderedCards() as $i => $card) {
            $order = $i + 1;
            if (($card['design'] ?? '') === 'websites') {
                $this->card_1_icon = $card['icon'] ?? null; $this->card_1_title = $card['title'] ?? null;
                $this->card_1_description = $card['description'] ?? null; $this->card_1_image = $card['image'] ?? null;
                $this->card_1_order = $order;
            } elseif (($card['design'] ?? '') === 'growth') {
                $this->card_2_bg_image = $card['image'] ?? null; $this->card_2_title_highlight = $card['title_highlight'] ?? null;
                $this->card_2_title_main = $card['title'] ?? null; $this->card_2_links = $card['links'] ?? [];
                $this->card_2_order = $order;
            } elseif (($card['design'] ?? '') === 'digital') {
                $this->card_3_icon = $card['icon'] ?? null; $this->card_3_title = $card['title'] ?? null;
                $this->card_3_description = $card['description'] ?? null; $this->card_3_image = $card['image'] ?? null;
                $this->card_3_badge_text = $card['badge_text'] ?? null; $this->card_3_order = $order;
            }
        }
    }
}
