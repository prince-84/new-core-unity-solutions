<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseStudy extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'case_studies';

    protected $fillable = [
        'title',
        'project_title',
        'slug',
        'badge',
        'category',
        'client_name',
        'excerpt',
        'featured_image',
        'hero_image',
        'challenge_text',
        'solution_text',
        'content',
        'blocks',
        'detail_sections',
        'metrics',
        'highlights',
        'stats',
        'faqs',
        'gallery',
        'meta_title',
        'meta_description',
        'og_image',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'blocks' => 'array',
        'detail_sections' => 'array',
        'metrics' => 'array',
        'highlights' => 'array',
        'stats' => 'array',
        'faqs' => 'array',
        'gallery' => 'array',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getDisplayTitleAttribute(): string
    {
        return $this->title ?: ($this->project_title ?: 'Case Study');
    }

    protected function resolveImageUrl(?string $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->featured_image ?: $this->hero_image, 'website.jpg');
    }

    public function getHeroImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->hero_image ?: $this->featured_image, 'website.jpg');
    }

    public function detailSection(string $key, mixed $default = null): array
    {
        $saved = is_array($this->detail_sections ?? null) ? ($this->detail_sections[$key] ?? null) : null;
        if (is_array($saved)) {
            return $saved;
        }

        if ($this->slug === 'detail') {
            $defaults = static::defaultDetailSections();
            if (isset($defaults[$key]) && is_array($defaults[$key])) {
                return $defaults[$key];
            }
        }

        return is_array($default) ? $default : [];
    }

    public static function inlineHtml(?string $html): string
    {
        $text = trim((string) $html);
        if ($text === '') {
            return '';
        }

        $text = preg_replace('/<\/p>\s*<p[^>]*>/i', '<br>', $text);
        $text = preg_replace('/^<p[^>]*>|<\/p>$/i', '', $text);
        $text = str_replace(["\r\n", "\r", "\n"], '<br>', $text);

        return trim($text);
    }

    public static function richHtml(?string $html): string
    {
        $text = trim((string) $html);
        if ($text === '') {
            return '';
        }

        $text = preg_replace('/\s*<script\b[^>]*>.*?<\/script>\s*/is', '', $text);
        $text = preg_replace('/<p[^>]*>\s*(?:&nbsp;|\x{00A0}|<br\s*\/?>|\s)*<\/p>/iu', '<p class="h-3">&nbsp;</p>', $text);
        if (! str_contains($text, '<p') && ! str_contains($text, '<ul') && ! str_contains($text, '<ol') && ! str_contains($text, '<h')) {
            $text = nl2br($text);
        }

        return trim($text);
    }

    public static function defaultDetailSections(): array
    {
        $body = <<<'HTML'
<h3>Project Overview</h3>
<p>CoreUnity Solutions is a fast-growing AI-powered strategy platform helping businesses make smarter digital decisions. While the product was highly capable, the existing website failed to communicate its value clearly. The interface felt outdated, messaging lacked focus, and conversions were underperforming despite strong traffic.</p>
<p>Our goal was to create a sharp, modern web experience that instantly communicates intelligence, trust, and clarity. The result is a high-performance website designed to guide users smoothly from understanding to action.</p>

<h3>Project Goal</h3>
<ul>
    <li>Clarify Product Value Within The First Scroll</li>
    <li>Improve Conversions Through Structured Storytelling</li>
    <li>Elevate Brand Perception With A Premium Interface</li>
    <li>Build A Scalable UI System For Future Growth</li>
</ul>

<h3>The Challenge</h3>
<ul>
    <li>Clarify Product Value Within The First Scroll</li>
    <li>Improve Conversions Through Structured Storytelling</li>
    <li>Elevate Brand Perception With A Premium Interface</li>
    <li>Build A Scalable UI System For Future Growth</li>
</ul>

<h3>Our Approach</h3>
<p>CoreUnity Solutions is a fast-growing AI-powered strategy platform helping businesses make smarter digital decisions. While the product was highly capable, the existing website failed to communicate its value clearly. The interface felt outdated, messaging lacked focus, and conversions were underperforming despite strong traffic.</p>
<p>Our goal was to create a sharp, modern web experience that instantly communicates intelligence, trust, and clarity. The result is a high-performance website designed to guide users smoothly from understanding to action.</p>

<h3>The Outcomes</h3>
<ul>
    <li>Clarify Product Value Within The First Scroll</li>
    <li>Improve Conversions Through Structured Storytelling</li>
    <li>Elevate Brand Perception With A Premium Interface</li>
    <li>Build A Scalable UI System For Future Growth</li>
</ul>
HTML;

        return [
            'card' => [
                'tagline' => 'Increase in qualified leads',
                'percentage' => '450%',
                'image' => 'cs_image.png',
            ],
            'hero' => [
                'is_active' => true,
                'badge' => 'Case Studies',
                'title' => "Stories of strategy,\ncreativity, and measurable impact.",
                'subtitle' => "Real brands, real challenges, real transformations. Explore how we help\nteams grow with design, data, and intelligent marketing.",
            ],
            'content' => [
                'is_active' => true,
                'image' => 'cs_image.png',
                'body' => $body,
            ],
            'cta' => [
                'is_active' => true,
                'title' => 'Ready to grow your brand?',
                'subtitle' => "Let's build a strategy that delivers real results.",
                'button_text' => 'Contact with us',
                'button_link' => '/contact',
            ],
            'long_content' => [
                'is_active' => true,
                'title' => 'Off-Plan Properties in Dubai',
                'content' => '<p>Off-plan properties in Dubai offer attractive payment plans and strong capital appreciation potential across prime master-planned communities.</p>',
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Digital Strategy Development FAQs',
                'subtitle' => 'Everything you need to know about our case studies and digital marketing process.',
                'items' => \App\Models\FaqSection::defaultItems(),
            ],
        ];
    }
}
