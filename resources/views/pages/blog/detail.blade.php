@extends('layouts.app')

@php
    $post = $post ?? \App\Models\Post::where('slug', 'detail')->first();
    $sec = fn (string $key): array => $post instanceof \App\Models\Post
        ? $post->detailSection($key)
        : (\App\Models\Post::defaultDetailSections()[$key] ?? ['is_active' => true]);

    $bHero = $sec('hero');
    $bContent = $sec('content');
    $bFaqs = $sec('faqs');

    $hasText = fn ($v): bool => is_string($v) && trim(str_replace(['&nbsp;', "\xC2\xA0"], ' ', strip_tags($v))) !== '';
    $anyText = function (array $s, array $keys) use ($hasText): bool {
        foreach ($keys as $k) {
            if ($hasText($s[$k] ?? null)) {
                return true;
            }
        }
        return false;
    };
    $faqItems = array_values(array_filter(
        (array) ($bFaqs['items'] ?? []),
        fn ($item) => is_array($item) && ($hasText($item['question'] ?? null) || $hasText($item['answer'] ?? null))
    ));
@endphp

@section('og_type', 'article')
@section('title', filled($post?->meta_title) ? $post->meta_title : 'How to Get Your Local Business on Google Maps (Step-by-Step Guide) | CoreUnity Solutions')
@section('meta_description', filled($post?->meta_description) ? $post->meta_description : 'Learn how to create a Google Business Profile, verify it, and optimize it for local search: A complete step-by-step guide to getting found on Google Maps.')
@php
    $blogPublishDate = ($post?->published_at ?? $post?->created_at)?->format('Y-m-d') ?? date('Y-m-d');
    $blogModifiedDate = ($post?->updated_at ?? $post?->published_at ?? $post?->created_at)?->format('Y-m-d') ?? $blogPublishDate;
    $blogHeroImg = \App\Support\ImageUrl::resolve($bHero['bg_image'] ?? $post?->featured_image ?? null, 'og-default.png');
@endphp
@include('partials.page_schema', [
    'kind' => 'blog',
    'title' => filled($post?->meta_title) ? $post->meta_title : ($bHero['title'] ?? $post?->title ?? 'Blog Post'),
    'description' => filled($post?->meta_description) ? $post->meta_description : '',
    'headline' => ($bHero['title'] ?? $post?->title ?? 'Blog Post'),
    'image' => $blogHeroImg,
    'datePublished' => $blogPublishDate,
    'dateModified' => $blogModifiedDate,
])

@section('content')
<div class="bg-white text-gray-900 font-sans relative flex flex-col min-h-screen">

    <!-- ======================================================== -->
    <!-- SECTION 1: HERO HEADER WITH ATMOSPHERIC GLOW              -->
    <!-- ======================================================== -->
    @if(($bHero['is_active'] ?? true) && ($anyText($bHero, ['badge', 'title', 'subtitle']) || !empty($bHero['bg_image'])))
    <section class="w-full bg-black relative z-10 pt-32 sm:pt-36 md:pt-40 pb-16 md:pb-24 px-6 md:px-12 overflow-hidden text-center"
             style="background: radial-gradient(ellipse 65% 75% at 50% 20%, rgba(160, 20, 30, 0.45) 0%, rgba(40, 5, 10, 0.3) 50%, #000000 85%), #000000;">
        @if(!empty($bHero['bg_image']))
        <img src="{{ \App\Support\ImageUrl::resolve($bHero['bg_image']) }}"
             alt="{{ $bHero['title'] ?? 'Blog Hero Cover' }}"
             class="absolute inset-0 w-full h-full object-cover object-center z-0 pointer-events-none" />
        <div class="absolute inset-0 bg-black/65 z-0 pointer-events-none"></div>
        @endif
        <div class="max-w-4xl mx-auto flex flex-col items-center relative z-10">
            @if(!empty($bHero['badge']))
            <div class="inline-flex items-center gap-2 mb-6">
                <span class="w-2.5 h-2.5 rounded-full bg-[#BE1C2A] shadow-[0_0_12px_rgba(190, 28, 42,0.9)]"></span>
                <span class="text-sm font-semibold tracking-wider text-gray-200">{{ $bHero['badge'] }}</span>
            </div>
            @endif

            @if(!empty($bHero['title']))
            <h1 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold text-white tracking-tight leading-[1.2] mb-6">
                {!! nl2br(e($bHero['title'])) !!}
            </h1>
            @endif

            @if(!empty($bHero['subtitle']))
            <p class="text-sm sm:text-base md:text-lg text-gray-300 max-w-2xl leading-relaxed font-light">
                {!! nl2br(e($bHero['subtitle'])) !!}
            </p>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 2: MAIN ARTICLE & STICKY SIDEBAR CONTAINER       -->
    <!-- ======================================================== -->
    @if(($bContent['is_active'] ?? true) && $anyText($bContent, ['article_title', 'body']))
    <section class="w-full py-16 md:py-24 px-6 md:px-12 bg-white relative z-10">
        <div class="max-w-[1300px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- LEFT COLUMN: ARTICLE CONTENT (8 COLUMNS) -->
            <article class="lg:col-span-8 text-gray-700 font-sans">
                @if($hasText($bContent['body'] ?? null))
                <div class="long-content blog-article-content">
                    {!! \App\Models\LongContentSection::cleanPastedHtml(\App\Models\IndustryPage::richHtml($bContent['body'])) !!}
                </div>
                @endif
            </article>

            <!-- RIGHT COLUMN: AUTO STICKY SIDEBAR (4 COLUMNS) -->
            <aside class="hidden lg:block lg:col-span-4 space-y-8 lg:sticky lg:top-28 self-start">
                <div>
                    <h4 class="font-bold text-base text-black mb-3">
                        Contact With Us Now !
                    </h4>

                    <div class="bg-[#f8f9fa] rounded-2xl p-6 border border-gray-200/80 shadow-sm flex flex-col gap-5">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full overflow-hidden shrink-0 shadow-sm flex items-center justify-center bg-white border border-gray-100">
                                <img src="{{ asset('Core Unity Logo-05.svg') }}" alt="CoreUnity Solutions" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-900 text-base">CoreUnity Solutions</h5>
                                <div class="flex items-center gap-1.5 text-xs sm:text-sm text-gray-700 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-black shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <a href="tel:+17869924808" class="hover:text-[#BE1C2A] font-semibold transition-colors">+1 786 992 4808</a>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <a href="tel:+17869924808"
                               class="bg-black hover:bg-gray-800 text-white font-semibold text-xs py-2.5 px-4 rounded-full text-center transition-all shadow-sm">
                                Call
                            </a>
                            <a href="https://wa.me/17869924808"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs py-2.5 px-4 rounded-full text-center flex items-center justify-center gap-1.5 transition-all shadow-sm">
                                <img src="{{ asset('whatsapp_logo.png') }}" alt="WhatsApp" class="w-3.5 h-3.5 object-contain">
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>

                @php
                    $sidebarCities = \Illuminate\Support\Facades\Schema::hasTable('city_pages')
                        ? \App\Models\CityPage::where('status', 'public')->latest('id')->take(10)->get(['title', 'slug'])
                        : collect();
                    $sidebarServices = \Illuminate\Support\Facades\Schema::hasTable('services')
                        ? \App\Models\Service::where('is_published', true)->latest('id')->take(10)->get(['title', 'slug'])
                        : collect();
                    $sidebarIndustries = \Illuminate\Support\Facades\Schema::hasTable('industry_pages')
                        ? \App\Models\IndustryPage::where('status', 'public')->latest('id')->take(10)->get(['title', 'slug'])
                        : collect();
                @endphp

                @if($sidebarCities->isNotEmpty() || $sidebarServices->isNotEmpty() || $sidebarIndustries->isNotEmpty())
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    @if($sidebarCities->isNotEmpty())
                    <div class="bg-[#fef2f2] border-b border-gray-200/80 px-5 py-3">
                        <h4 class="text-[11px] font-bold tracking-[0.12em] uppercase text-[#BE1C2A]">
                            Cities
                        </h4>
                    </div>
                    <ul class="py-1.5">
                        @foreach($sidebarCities as $sCity)
                        <li>
                            <a href="{{ url('/' . ltrim((string) $sCity->slug, '/')) }}" class="block px-5 py-2 text-[13px] font-normal text-gray-700 hover:text-[#BE1C2A] hover:bg-gray-50/70 transition-colors truncate">
                                {{ $sCity->title }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    @if($sidebarServices->isNotEmpty())
                    <div class="bg-[#fef2f2] border-y border-gray-200/80 px-5 py-3">
                        <h4 class="text-[11px] font-bold tracking-[0.12em] uppercase text-[#BE1C2A]">
                            Services
                        </h4>
                    </div>
                    <ul class="py-1.5">
                        @foreach($sidebarServices as $sSrv)
                        <li>
                            <a href="{{ url('/service/' . ltrim((string) $sSrv->slug, '/')) }}" class="block px-5 py-2 text-[13px] font-normal text-gray-700 hover:text-[#BE1C2A] hover:bg-gray-50/70 transition-colors truncate">
                                {{ $sSrv->title }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    @if($sidebarIndustries->isNotEmpty())
                    <div class="bg-[#fef2f2] border-y border-gray-200/80 px-5 py-3">
                        <h4 class="text-[11px] font-bold tracking-[0.12em] uppercase text-[#BE1C2A]">
                            Industries
                        </h4>
                    </div>
                    <ul class="py-1.5">
                        @foreach($sidebarIndustries as $sInd)
                        <li>
                            <a href="{{ url('/industry/' . ltrim((string) $sInd->slug, '/')) }}" class="block px-5 py-2 text-[13px] font-normal text-gray-700 hover:text-[#BE1C2A] hover:bg-gray-50/70 transition-colors truncate">
                                {{ $sInd->title }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endif
            </aside>

        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 3: DIGITAL STRATEGY DEVELOPMENT FAQS             -->
    <!-- ======================================================== -->
    @if(($bFaqs['is_active'] ?? true) && ($anyText($bFaqs, ['title', 'description']) || !empty($faqItems)))
    @include('partials.digital_strategy_faqs', [
        'faqSection' => (object) [
            'is_active' => true,
            'title' => $bFaqs['title'] ?? '',
            'description' => $bFaqs['description'] ?? '',
            'items' => $faqItems,
        ],
    ])
    @endif

    @php
        $relatedQuery = \App\Models\Post::query()->where('is_published', true);
        if (!empty($post?->id)) {
            $relatedQuery->where('id', '!=', $post->id);
        }
        $relatedPosts = $relatedQuery->orderByDesc('published_at')->orderByDesc('id')->take(3)->get();
        if ($relatedPosts->isEmpty()) {
            $relatedPosts = \App\Models\Post::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get();
        }
        $related = $relatedPosts->map(function ($p) {
            $dateSource = $p->published_at ?? $p->created_at ?? $p->updated_at;
            $rawBody = strip_tags((string) ($p->detail_sections['content']['body'] ?? $p->content ?? $p->excerpt ?? ''));
            $cleanBody = trim(preg_replace('/\s+/', ' ', html_entity_decode($rawBody, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            return [
                'title' => $p->title,
                'date' => $dateSource ? $dateSource->format('F j, Y') : '',
                'cat' => $p->category ?: 'General',
                'slug' => $p->slug,
                'img' => \App\Support\ImageUrl::resolve($p->detail_sections['hero']['bg_image'] ?? $p->featured_image ?? $p->hero_banner, 'blog_image.png'),
                'excerpt' => \Illuminate\Support\Str::limit($cleanBody, 145),
            ];
        })->all();
    @endphp
    @if(!empty($related))
    <!-- ======================================================== -->
    <!-- SECTION 4: RELATED ARTICLES (DYNAMIC CMS POSTS)          -->
    <!-- ======================================================== -->
    <section class="w-full py-16 md:py-20 px-6 md:px-12 bg-white relative z-10 border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($related as $card)
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-200/90 shadow-sm hover:shadow-md transition-shadow group flex flex-col justify-between">
                    <div>
                        <a href="{{ url('/blog/' . $card['slug']) }}" class="block aspect-[16/10] overflow-hidden bg-black">
                            <img src="{{ $card['img'] }}"
                                 alt="{{ $card['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>

                        <div class="p-6">
                            <h4 class="text-base sm:text-lg font-bold text-black tracking-tight leading-snug group-hover:text-[#BE1C2A] transition-colors mb-3 line-clamp-2 min-h-[2.6em]">
                                <a href="{{ url('/blog/' . $card['slug']) }}">
                                    {{ $card['title'] }}
                                </a>
                            </h4>

                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-3">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ $card['date'] }}</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    <span>{{ $card['cat'] }}</span>
                                </span>
                            </div>

                            @if(!empty($card['excerpt']))
                            <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed line-clamp-3">
                                {{ $card['excerpt'] }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

</div>

<!-- FAQ Accordion Script -->
<script>
    function toggleFaqRow(button) {
        const row = button.closest('.faq-row');
        const answer = row.querySelector('.faq-answer');
        const indicator = row.querySelector('.faq-indicator');
        const isHidden = answer.classList.contains('hidden');

        if (isHidden) {
            answer.classList.remove('hidden');
            indicator.textContent = 'âˆ’';
            indicator.classList.add('text-[#BE1C2A]');
        } else {
            answer.classList.add('hidden');
            indicator.textContent = '+';
            indicator.classList.remove('text-[#BE1C2A]');
        }
    }
</script>
@endsection
