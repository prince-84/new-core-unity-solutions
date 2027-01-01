<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class OurClientsSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'mini_title',
        'main_title',
        'bg_image',
        'client_logos',
        'globe_image',
        'globe_text',
        'is_active',
    ];

    protected $casts = [
        'client_logos' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'bg_image_url',
        'globe_image_url',
        'resolved_client_logos',
    ];

    public static function defaultLogos(): array
    {
        return [
            ['image' => 'salwa.png', 'name' => 'Salwa Real Estate', 'url' => null],
            ['image' => 'dental.png', 'name' => 'Dental Clinic', 'url' => null],
            ['image' => 'SkillBridge Academy.png', 'name' => 'SkillBridge Academy', 'url' => null],
            ['image' => 'cajun.png', 'name' => 'Cajun', 'url' => null],
            ['image' => 'UAEofplan.png', 'name' => 'UAE Off Plan', 'url' => null],
            ['image' => 'alhilal.png', 'name' => 'Al Hilal', 'url' => null],
            ['image' => 'fs.png', 'name' => 'FS Group', 'url' => null],
            ['image' => 'handyman.png', 'name' => 'Handyman', 'url' => null],
            ['image' => 'soulnsoil.png', 'name' => 'Soul & Soil', 'url' => null],
            ['image' => 'appello.png', 'name' => 'Appello', 'url' => null],
            ['image' => 'sukihana.png', 'name' => 'Sukihana', 'url' => null],
        ];
    }

    public static function current(): ?self
    {
        if (!Schema::hasTable('our_clients_sections')) {
            return null;
        }

        return static::where('is_active', true)->latest('updated_at')->first() ?? static::first();
    }

    protected function resolveImageUrl(mixed $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getBgImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->bg_image, 'grid_bg.png');
    }

    public function getGlobeImageUrlAttribute(): string
    {
        $img = $this->globe_image === 'World.png' ? 'globe2.gif' : $this->globe_image;
        return $this->resolveImageUrl($img, 'globe2.gif');
    }

    public function getResolvedClientLogosAttribute(): array
    {
        $raw = $this->client_logos;

        if (empty($raw) || !is_array($raw)) {
            $raw = static::defaultLogos();
        }

        $results = [];
        foreach ($raw as $item) {
            if (is_string($item)) {
                $name = ucwords(str_replace(['_', '-'], ' ', pathinfo($item, PATHINFO_FILENAME)));
                $imgUrl = $this->resolveImageUrl($item, $item);
                $results[] = [
                    'url' => $imgUrl,
                    'image_url' => $imgUrl,
                    'name' => $name,
                    'alt' => $name,
                    'redirect_url' => null,
                ];
            } elseif (is_array($item)) {
                $imgPath = \App\Support\ImageUrl::normalize($item['image'] ?? ($item['logo'] ?? ($item['filename'] ?? null))) ?? '';
                if (!$imgPath) {
                    continue;
                }
                $name = $item['name'] ?? ($item['title'] ?? pathinfo($imgPath, PATHINFO_FILENAME));
                $imgUrl = $this->resolveImageUrl($imgPath, $imgPath);
                $results[] = [
                    'url' => $imgUrl,
                    'image_url' => $imgUrl,
                    'name' => $name,
                    'alt' => $name,
                    'redirect_url' => !empty($item['url']) ? $item['url'] : null,
                ];
            }
        }

        return $results;
    }
}
