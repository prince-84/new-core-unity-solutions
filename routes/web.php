<?php

use App\Http\Controllers\CityPageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SummernoteUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Form actions
Route::post('/lead', [PageController::class, 'submitLead'])->name('lead.submit');
Route::post('/newsletter', [PageController::class, 'subscribeNewsletter'])->name('newsletter.submit');

// Summernote editor image upload (sirf logged-in admin)
Route::post('/admin/summernote/upload', SummernoteUploadController::class)
    ->middleware('auth')
    ->name('summernote.upload');

// Dynamic Service Details Route (/service/{slug}) + 301 redirect from legacy /services/{slug}
Route::get('/service/{subservice}', [PageController::class, 'showService'])->name('service.show');
Route::get('/services/{subservice}', fn (string $subservice) => redirect('/service/' . $subservice, 301));

// Dynamic Case Study Main & Details Routes
Route::get('/case-study', function () {
    $page = \App\Models\Page::where('slug', 'case-study')->first() ?? new \App\Models\Page([
        'title' => 'Case Study',
        'slug' => 'case-study',
        'hero_headline' => 'Case Studies That Deliver Real Results',
        'is_published' => true,
    ]);
    $caseStudyHero = \App\Models\CaseStudyHeroSection::where('is_active', true)->latest('updated_at')->first() ?? \App\Models\CaseStudyHeroSection::first();
    return view('pages.case-study', compact('page', 'caseStudyHero'));
})->name('case_study.index');

Route::get('/case-study/{slug}', [PageController::class, 'showCaseStudy'])->name('case_study.show');

// Block deprecated or redundant endpoints
Route::get('/portfolio', function () {
    abort(404);
});
Route::get('/case-studies', function () {
    abort(404);
});

// Dynamic Industry Details Route (/industry/{slug}) + 301 redirect from legacy /industries/{slug}
Route::get('/industry/{industry}', [PageController::class, 'showIndustry'])->name('industry.show');
Route::get('/industries/{industry}', fn (string $industry) => redirect('/industry/' . $industry, 301));

// Dynamic Blog Details Routes (/blogs/{slug} and backwards-compatible /blog/{slug})
Route::get('/blogs/{slug}', [PageController::class, 'showBlog'])->name('blogs.show');
Route::get('/blog/{slug}', [PageController::class, 'showBlog'])->name('blog.show');

// XML Sitemaps (Index + Direct Pages + Detail Pages)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap/page-sitemap.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemap/service-sitemap.xml', [SitemapController::class, 'services'])->name('sitemap.services');
Route::get('/sitemap/industry-sitemap.xml', [SitemapController::class, 'industries'])->name('sitemap.industries');
Route::get('/sitemap/blog-sitemap.xml', [SitemapController::class, 'blogs'])->name('sitemap.blogs');
Route::get('/sitemap/case-study-sitemap.xml', [SitemapController::class, 'caseStudies'])->name('sitemap.case_studies');
Route::get('/sitemap/city-sitemap.xml', [SitemapController::class, 'cities'])->name('sitemap.cities');

// Dynamic robots.txt Route
Route::get('/robots.txt', function () {
    $isIndexingEnabled = \App\Models\GlobalSeoSetting::isIndexingEnabled();

    if ($isIndexingEnabled) {
        $sitemapUrl = url('/sitemap.xml');
        $content = "User-agent: *\nAllow: /\n\nSitemap: {$sitemapUrl}\n";
    } else {
        $content = "User-agent: *\nDisallow: /\n";
    }

    return response($content, 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');

// City Detail Pages (CMS > City): /city/{slug}, detail pages only.
// Purana /city/karachi naam (city.karachi) bhi chalta rahega.
Route::get('/city/karachi', [CityPageController::class, 'show'])->name('city.karachi');
Route::get('/city/{slug}', [CityPageController::class, 'show'])->name('city.detail');

// CMS uploaded images living in storage (works without storage:link symlink)
Route::get('/cms-media/{path}', function (string $path) {
    $path = str_replace('\\', '/', $path);
    if (str_contains($path, '..')) abort(404);
    $file = storage_path('app/public/' . $path);
    if (!is_file($file)) abort(404);
    return response()->file($file);
})->where('path', '.*')->name('cms.media');

// Dynamic Catch-All Route for CMS Pages
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
