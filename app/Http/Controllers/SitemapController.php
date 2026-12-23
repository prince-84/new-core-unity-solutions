<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\CityPage;
use App\Models\IndustryPage;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $now = now()->utc()->format('Y-m-d\TH:i:s.000000\Z');

        $sitemaps = [
            ['loc' => url('/sitemap/page-sitemap.xml'), 'lastmod' => $this->latestMod(Page::class, 'updated_at', $now)],
            ['loc' => url('/sitemap/service-sitemap.xml'), 'lastmod' => $this->latestMod(Service::class, 'updated_at', $now)],
            ['loc' => url('/sitemap/industry-sitemap.xml'), 'lastmod' => $this->latestMod(IndustryPage::class, 'updated_at', $now)],
            ['loc' => url('/sitemap/blog-sitemap.xml'), 'lastmod' => $this->latestMod(Post::class, 'updated_at', $now)],
            ['loc' => url('/sitemap/case-study-sitemap.xml'), 'lastmod' => $this->latestMod(CaseStudy::class, 'updated_at', $now)],
            ['loc' => url('/sitemap/city-sitemap.xml'), 'lastmod' => $this->latestMod(CityPage::class, 'updated_at', $now)],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($sitemaps as $sm) {
            $xml .= "  <sitemap>\n";
            $xml .= '    <loc>' . e($sm['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . e($sm['lastmod']) . "</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }
        $xml .= '</sitemapindex>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function pages(): Response
    {
        $urls = [];
        $seen = [];

        $addUrl = function (string $loc, mixed $lastmod, string $changefreq, string $priority) use (&$urls, &$seen): void {
            $loc = rtrim($loc, '/') ?: url('/');
            if ($loc === url('/')) {
                $loc = rtrim(url('/'), '/') . '/';
            }
            if (isset($seen[$loc])) {
                return;
            }
            $seen[$loc] = true;
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $this->formatDate($lastmod),
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        $homePage = Schema::hasTable('pages') ? Page::where('slug', 'home')->first() : null;
        $addUrl(url('/'), $homePage?->updated_at, 'daily', '1.0');

        if (Schema::hasTable('pages')) {
            $cmsPages = Page::query()
                ->where('is_published', true)
                ->where('slug', '!=', 'home')
                ->orderBy('id')
                ->get(['slug', 'updated_at']);

            foreach ($cmsPages as $p) {
                $slug = ltrim((string) $p->slug, '/');
                if ($slug === '') {
                    continue;
                }
                $freq = in_array($slug, ['contact', 'about'], true) ? 'monthly' : 'weekly';
                $prio = in_array($slug, ['services', 'industries', 'case-study'], true) ? '0.9' : '0.7';
                $addUrl(url('/' . $slug), $p->updated_at, $freq, $prio);
            }
        }

        // Static / Blade-driven direct pages
        $latestPostMod = Schema::hasTable('posts') ? Post::where('is_published', true)->max('updated_at') : null;
        $addUrl(url('/blog'), $latestPostMod, 'weekly', '0.8');
        $addUrl(url('/privacy-policy'), null, 'yearly', '0.4');
        $addUrl(url('/terms-and-conditions'), null, 'yearly', '0.4');

        return $this->renderUrlSet($urls);
    }

    public function services(): Response
    {
        $urls = [];
        if (Schema::hasTable('services')) {
            $items = Service::where('is_published', true)->orderBy('id')->get(['slug', 'updated_at']);
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/services/' . ltrim((string) $item->slug, '/')),
                    'lastmod' => $this->formatDate($item->updated_at),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        return $this->renderUrlSet($urls);
    }

    public function industries(): Response
    {
        $urls = [];
        if (Schema::hasTable('industry_pages')) {
            $items = IndustryPage::where('status', 'public')->orderBy('id')->get(['slug', 'updated_at']);
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/industries/' . ltrim((string) $item->slug, '/')),
                    'lastmod' => $this->formatDate($item->updated_at),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        return $this->renderUrlSet($urls);
    }

    public function blogs(): Response
    {
        $urls = [];
        if (Schema::hasTable('posts')) {
            $items = Post::where('is_published', true)->orderBy('id')->get(['slug', 'updated_at', 'published_at']);
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/blog/' . ltrim((string) $item->slug, '/')),
                    'lastmod' => $this->formatDate($item->updated_at ?? $item->published_at),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        return $this->renderUrlSet($urls);
    }

    public function caseStudies(): Response
    {
        $urls = [];
        if (Schema::hasTable('case_studies')) {
            $items = CaseStudy::where('is_published', true)->orderBy('id')->get(['slug', 'updated_at']);
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/case-study/' . ltrim((string) $item->slug, '/')),
                    'lastmod' => $this->formatDate($item->updated_at),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        return $this->renderUrlSet($urls);
    }

    public function cities(): Response
    {
        $urls = [];
        if (Schema::hasTable('city_pages')) {
            $items = CityPage::where('status', 'public')->orderBy('id')->get(['slug', 'updated_at']);
            foreach ($items as $item) {
                $urls[] = [
                    'loc' => url('/city/' . ltrim((string) $item->slug, '/')),
                    'lastmod' => $this->formatDate($item->updated_at),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        return $this->renderUrlSet($urls);
    }

    protected function renderUrlSet(array $urls): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
            $xml .= '    <changefreq>' . e($u['changefreq']) . "</changefreq>\n";
            $xml .= '    <priority>' . e($u['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    protected function formatDate(mixed $value): string
    {
        if ($value instanceof Carbon) {
            return $value->copy()->utc()->format('Y-m-d\TH:i:s.000000\Z');
        }
        if (is_string($value) && trim($value) !== '') {
            try {
                return Carbon::parse($value)->utc()->format('Y-m-d\TH:i:s.000000\Z');
            } catch (\Throwable) {
            }
        }

        return now()->utc()->format('Y-m-d\TH:i:s.000000\Z');
    }

    protected function latestMod(string $modelClass, string $column, string $fallback): string
    {
        try {
            $latest = $modelClass::max($column);
            return $latest ? $this->formatDate($latest) : $fallback;
        } catch (\Throwable) {
            return $fallback;
        }
    }
}

