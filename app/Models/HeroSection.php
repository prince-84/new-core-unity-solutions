<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_link',
        'button_icon',
        'image',
        'globe_image',
        'global_presence_label',
        'global_presence',
        'logo_ticker',
        'media_logos',
        'is_active',
    ];

    protected $casts = [
        'global_presence' => 'array',
        'logo_ticker' => 'array',
        'media_logos' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'button_icon_url',
        'image_url',
        'globe_image_url',
        'logo_ticker_urls',
        'media_logos_list',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return \App\Support\ImageUrl::resolve($this->image, 'earth_globe.png');
    }

    public function getButtonIconUrlAttribute(): ?string
    {
        return \App\Support\ImageUrl::resolve($this->button_icon, 'Core Unity Logo-05.svg');
    }

    public function getGlobeImageUrlAttribute(): ?string
    {
        return \App\Support\ImageUrl::resolve($this->globe_image, 'earth_globe.png');
    }

    public function getLogoTickerUrlsAttribute(): array
    {
        if (!$this->logo_ticker || !is_array($this->logo_ticker)) {
            return [];
        }
        return array_map(fn ($logo) => \App\Support\ImageUrl::resolve(is_string($logo) ? $logo : null), $this->logo_ticker);
    }

    public static function defaultMediaLogos(): array
    {
        return [
            ['image' => 'al-jazeera.png', 'title' => 'Al Jazeera', 'url' => null],
            ['image' => 'zaaya.png', 'title' => 'Zaaya', 'url' => null],
            ['image' => 'gulf_logo.png', 'title' => 'Gulf News', 'url' => null],
            ['image' => 'khaleej_logo.png', 'title' => 'Khaleej Times', 'url' => null],
            ['image' => 'arabian_logo.png', 'title' => 'Arabian Business', 'url' => null],
        ];
    }

    public function getMediaLogosListAttribute(): array
    {
        $logos = (!empty($this->media_logos) && is_array($this->media_logos)) ? $this->media_logos : static::defaultMediaLogos();
        $formatted = [];
        $defaults = [];
        foreach (static::defaultMediaLogos() as $d) $defaults[strtolower($d['title'])] = $d['image'];
        foreach ($logos as $item) {
            $img = is_array($item) ? ($item['image'] ?? ($item['logo'] ?? null)) : null;
            $title = is_array($item) ? ($item['title'] ?? 'Media Logo') : 'Media Logo';
            $default = $defaults[strtolower(trim((string) $title))] ?? null;
            if (!$img && !$default) {
                continue;
            }
            $formatted[] = [
                // Hamesha <img>: stored path galat/khaali ho to asal logo filename.
                'image_url' => \App\Support\ImageUrl::resolve($img, $default),
                'image_exists' => \App\Support\ImageUrl::exists($img ?: $default),
                'title' => $title,
                'url' => !empty($item['url']) ? $item['url'] : null,
            ];
        }
        return $formatted;
    }

    /** Title as plain text for CMS: no HTML tags ever shown to the user. */
    public function getPlainTitleAttribute(): string
    {
        $title = (string) ($this->title ?? '');
        $title = preg_replace('/<br\s*\/?>/i', ' ', $title);
        return trim(preg_replace('/\s+/', ' ', strip_tags($title)));
    }
}
