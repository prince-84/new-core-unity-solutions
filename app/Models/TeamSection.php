<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TeamSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'mini_title',
        'main_title',
        'badge_logo',
        'members',
        'is_active',
    ];

    protected $casts = [
        'members' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'badge_logo_url',
        'resolved_members',
    ];

    public static function defaultMembers(): array
    {
        return [
            ['name' => 'Faraz Shafi', 'role' => 'CEO', 'image' => 'farazbhai_image.png'],
            ['name' => 'Osama Rasheed', 'role' => 'Managing Partner', 'image' => 'osama_image.png'],
            ['name' => 'Babar Ali Khan', 'role' => 'Sr. Developer', 'image' => 'babar_image.png'],
            ['name' => 'Muhammad Jawed', 'role' => 'Marketing Manager', 'image' => 'jawed_image.png'],
        ];
    }

    public static function current(): ?self
    {
        if (!Schema::hasTable('team_sections')) {
            return null;
        }

        return static::where('is_active', true)->latest('updated_at')->first() ?? static::first();
    }

    protected function resolveImageUrl(mixed $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getBadgeLogoUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->badge_logo, 'red_logoimage.png');
    }

    public function getResolvedMembersAttribute(): array
    {
        $raw = $this->members;

        if (empty($raw) || !is_array($raw)) {
            $raw = static::defaultMembers();
        }

        $defaultImages = [
            0 => 'farazbhai_image.png',
            1 => 'osama_image.png',
            2 => 'babar_image.png',
            3 => 'jawed_image.png',
        ];

        $results = [];
        foreach ($raw as $index => $m) {
            $name = $m['name'] ?? '';
            $role = $m['role'] ?? '';
            $imgPath = \App\Support\ImageUrl::normalize($m['image'] ?? ($m['photo'] ?? null));

            $fallback = match (strtolower(trim($name))) {
                'faraz shafi' => 'farazbhai_image.png',
                'osama rasheed' => 'osama_image.png',
                'babar ali khan' => 'babar_image.png',
                'muhammad jawed' => 'jawed_image.png',
                default => ($defaultImages[$index] ?? 'farazbhai_image.png'),
            };

            $results[] = [
                'name' => $name,
                'role' => $role,
                'image' => $imgPath ?: $fallback,
                'image_url' => $this->resolveImageUrl($imgPath, $fallback),
            ];
        }

        return $results;
    }
}
