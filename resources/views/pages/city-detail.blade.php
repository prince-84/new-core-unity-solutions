@extends('layouts.app')

@php
    // CMS > City record. Record na ho (migration se pehle) to exact
    // Karachi defaults, taake page kabhi toote nahi.
    $cityPage = $cityPage ?? new \App\Models\CityPage(\App\Models\CityPage::defaultRecord('Karachi', 'karachi'));
    $cityName = $cityPage->title ?: ($city ?? 'Karachi');
    $title = $cityPage->meta_title ?: "Digital Marketing Agency in {$cityName} | CoreUnity Solutions";
    $metaDescription = $cityPage->meta_description ?: "CoreUnity Solutions is a premier digital marketing agency in {$cityName}. Data-driven SEO, PPC management, web development, and ROI-focused marketing strategies.";

    $cityHero = $cityPage->section('hero');
    $cityCta = $cityPage->section('cta');
    $cityReviews = $cityPage->section('review_strip');
    $cityTools = $cityPage->section('tools');
    $cityServices = $cityPage->section('services');
    $cityWhy = $cityPage->section('why_choose');
    $cityLong = $cityPage->section('long_content');
    $cityFaqs = $cityPage->section('faqs');
@endphp
@include('partials.page_schema', [
    'kind' => 'city',
    'title' => $title,
    'description' => $metaDescription,
    'cityName' => $cityName,
])
@php

    // GLOBAL RULE: nayi city bilkul khaali hoti hai, is liye khaali
    // section UI par aata hi nahi (tooti hui khaali cards/bands nahi).
    // Summernote ka khaali editor ("<p><br></p>") bhi khaali hi gina
    // jata hai. Bhara hua section bilkul wohi design dikhata hai.
    $cityHasText = fn ($value): bool => is_string($value)
        && trim(str_replace(['&nbsp;', "\xC2\xA0"], ' ', strip_tags($value))) !== '';
    $cityAnyText = function (array $section, array $keys) use ($cityHasText): bool {
        foreach ($keys as $key) {
            if ($cityHasText($section[$key] ?? null)) {
                return true;
            }
        }
        return false;
    };

    // Color wale heading/description fields: ek hi field, CMS mein
    // sirf Color ka button. Yahan bhi inlineHtml() se guzarta hai,
    // taake sirf colour spans / <br> / bold render ho, design waisa hi.
    $cityInline = fn ($value): string => \App\Models\CityPage::inlineHtml(is_string($value) ? $value : null);

    // Tools ka designed pattern position se: red-wide, black, black,
    // red-wide -- 4 ke baad wohi pattern repeat hota hai. Icons bhi
    // position se hain (inline SVG code hai, image nahi).
    $toolPatterns = [
        ['span' => 'md:col-span-7', 'bg' => 'bg-[#BE1C2A]', 'icon' => 'gauge',  'icon_color' => 'text-[#BE1C2A]', 'label_class' => 'text-white/90', 'desc_class' => 'text-white/90', 'desc_width' => ' max-w-lg', 'line' => 'bg-white/35', 'footer' => 'text-white/95'],
        ['span' => 'md:col-span-5', 'bg' => 'bg-[#141414]', 'icon' => 'chart',  'icon_color' => 'text-[#141414]', 'label_class' => 'text-gray-300', 'desc_class' => 'text-gray-300', 'desc_width' => '',           'line' => 'bg-white/25', 'footer' => 'text-gray-200'],
        ['span' => 'md:col-span-5', 'bg' => 'bg-[#141414]', 'icon' => 'ai',     'icon_color' => 'text-[#141414]', 'label_class' => 'text-gray-300', 'desc_class' => 'text-gray-300', 'desc_width' => '',           'line' => 'bg-white/25', 'footer' => 'text-gray-200'],
        ['span' => 'md:col-span-7', 'bg' => 'bg-[#BE1C2A]', 'icon' => 'growth', 'icon_color' => 'text-[#BE1C2A]', 'label_class' => 'text-white/90', 'desc_class' => 'text-white/90', 'desc_width' => ' max-w-lg', 'line' => 'bg-white/35', 'footer' => 'text-white/95'],
    ];

    // Why Choose icons bhi position se (6 ke baad repeat).
    $whyIcons = [
        ['color' => 'text-blue-600', 'path' => '<path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>'],
        ['color' => 'text-teal-600', 'path' => '<path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>'],
        ['color' => 'text-emerald-600', 'path' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>'],
        ['color' => 'text-green-600', 'path' => '<path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>'],
        ['color' => 'text-emerald-600', 'path' => '<path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm4 0h2v2h-2V5zm-4 4h2v2H7V9zm4 0h2v2h-2V9z" clip-rule="evenodd"/>'],
        ['color' => 'text-amber-600', 'path' => '<path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>'],
    ];
@endphp

@section('title', $title)
@section('meta_description', $metaDescription)

@section('content')
<main class="w-full flex flex-col font-sans overflow-hidden bg-black text-white">
    <style>
        /* Description ke andar pehle se maujood bold, purane design jaisa */
        .city-cta-desc strong{color:#fff;font-weight:600}
        .city-why-desc strong{color:#1f2937;font-weight:600}
    </style>

    <!-- 1. Hero Section & Free Proposal Card (Matching Figma Red & Black Mix) -->
    <!-- Left content CMS se hai; right proposal FORM static hai. -->
    @if($cityHero['is_active'] ?? true)
    <section class="w-full text-white pt-32 sm:pt-36 md:pt-40 pb-16 md:pb-20 px-6 md:px-12 lg:px-20 relative overflow-hidden"
             style="background: radial-gradient(ellipse 40% 36% at 52% 30%, rgba(115, 16, 24, 0.34) 0%, rgba(55, 8, 12, 0.15) 48%, rgba(0, 0, 0, 0) 78%), radial-gradient(ellipse 34% 34% at 88% 52%, rgba(90, 12, 18, 0.16) 0%, rgba(0, 0, 0, 0) 72%), #000000;">

        <div class="max-w-[1300px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start relative z-10">
            <!-- Left Column: Agency Headline & Value Proposition -->
            <div class="lg:col-span-7 flex flex-col items-start text-left pt-2">
                @if($cityHasText($cityHero['title'] ?? null))
                <h1 class="text-2xl sm:text-3xl lg:text-[40px] font-semibold text-white tracking-tight leading-[1.2] mb-5">{!! nl2br(e($cityHero['title'])) !!}</h1>
                @endif

                {{-- Hero order (11 Dec 2026): Short Content, us ke neeche
                     auto "See More", phir wohi purani gradient line, phir
                     Long Content ki sirf 2 lines. See More click = poora
                     Long Content + aakhir mein "See Less"; See Less =
                     wapas 2 lines. Long Content khaali ho to See More,
                     line aur Long Content teeno nahi aate. Metrics strip
                     khatam hai (11 Dec 2026): Karachi ke numbers Long
                     Content ke text ke andar hain, hero mein sirf ye do
                     text hain. Design/classes purane wale hi hain. --}}
                <style>
                    .city-hero-rich strong,#hero-long-content strong{color:#fff;font-weight:700}
                    .city-hero-rich,#hero-long-content{overflow-wrap:break-word;word-break:break-word}
                    .city-hero-rich img,#hero-long-content img{max-width:100%;height:auto}
                    /* Long Content ki sirf 2 lines: clamp container par hai,
                       is liye Summernote ka HTML (bold, paragraphs, lists)
                       bhi 2 lines mein hi rehta hai. Clamped halat mein
                       paragraph margins band, warna 2 lines se zyada
                       jagah ghir jati. */
                    #hero-long-content.is-clamped{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;overflow:hidden}
                    #hero-long-content.is-clamped>*{margin-top:0!important;margin-bottom:0!important}
                </style>

                @if($cityHasText($cityHero['short_content'] ?? null))
                <div class="city-hero-rich text-gray-200 text-base sm:text-lg font-normal leading-relaxed max-w-xl mb-4">
                    {!! $cityHero['short_content'] !!}
                </div>
                @endif

                @if($cityHasText($cityHero['long_content'] ?? null))
                <button type="button" id="hero-see-more" onclick="toggleHeroSeeMore()" class="underline text-white font-medium hover:text-[#BE1C2A] text-sm sm:text-base tracking-wide inline-block mb-6 transition-colors cursor-pointer select-none">
                    See More
                </button>
                @endif

                <!-- Bold Gradient Divider Line (Hidden when See More is expanded) -->
                <div id="hero-divider" class="w-full max-w-xl h-[2px] bg-gradient-to-r from-white/95 via-white/35 to-transparent mb-5"></div>

                @if($cityHasText($cityHero['long_content'] ?? null))
                <div id="hero-long-content" class="hidden city-hero-rich w-full text-base sm:text-lg text-gray-200 font-normal leading-relaxed max-w-xl space-y-4 mb-6">
                    {!! $cityHero['long_content'] !!}
                </div>
                @endif

                <!-- Static 2-line Stats (Shown below divider initially; moves after long_content when expanded) -->
                <div id="hero-static-stats" class="w-full max-w-xl text-base sm:text-lg text-gray-200 font-normal leading-relaxed space-y-1">
                    <p><strong class="text-white font-bold">20+</strong> years in business &nbsp; <strong class="text-white font-bold">95%</strong> client retention &nbsp; <strong class="text-white font-bold">7Ã—</strong> Inc. 5000</p>
                    <p>#1 in Google, Google Maps and ChatGPT search</p>
                </div>

                @if($cityHasText($cityHero['long_content'] ?? null))
                <div id="hero-see-less" class="hidden pt-4">
                    <button type="button" onclick="toggleHeroSeeMore()" class="underline text-white font-medium hover:text-[#BE1C2A] text-sm inline-block transition-colors cursor-pointer select-none">
                        See Less
                    </button>
                </div>
                @endif

            </div>

            <!-- Right Column: Get Your Free Proposal Card (Matching Figma Clean Card) -->
            <div id="proposal-form" class="lg:col-span-5 w-full">
                <div class="bg-white rounded-t-2xl p-6 sm:p-7 text-gray-900 shadow-2xl border border-gray-100">
                    <h2 class="text-xl sm:text-2xl font-bold text-[#212121] tracking-tight mb-1.5">
                        Get your free proposal
                    </h2>
                    <p class="text-xs sm:text-[13px] text-gray-500 font-normal mb-5 leading-normal">
                        Tell us a little about your business. We'll follow up within one business day.
                    </p>

                    <form action="{{ route('lead.submit') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="source" value="Hero Proposal Form - {{ $cityName }}" />

                        <!-- Row: First Name & Last Name -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs sm:text-[13px] font-semibold text-gray-700 mb-1">First name</label>
                                <input type="text" name="first_name" required placeholder="" 
                                       class="w-full px-3 py-2.5 rounded-md border border-gray-200 text-sm font-normal text-gray-900 focus:outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] bg-gray-50/50" />
                            </div>
                            <div>
                                <label class="block text-xs sm:text-[13px] font-semibold text-gray-700 mb-1">Last name</label>
                                <input type="text" name="last_name" required placeholder="" 
                                       class="w-full px-3 py-2.5 rounded-md border border-gray-200 text-sm font-normal text-gray-900 focus:outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] bg-gray-50/50" />
                            </div>
                        </div>

                        <!-- Work Email -->
                        <div>
                            <label class="block text-xs sm:text-[13px] font-semibold text-gray-700 mb-1">Work email</label>
                            <input type="email" name="email" required placeholder="" 
                                   class="w-full px-3 py-2.5 rounded-md border border-gray-200 text-sm font-normal text-gray-900 focus:outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] bg-gray-50/50" />
                        </div>

                        <!-- Row: Phone & Company -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs sm:text-[13px] font-semibold text-gray-700 mb-1">Phone</label>
                                <input type="tel" name="phone" required placeholder="+1 786 992 4808" 
                                       class="w-full px-3 py-2.5 rounded-md border border-gray-200 text-sm font-normal text-gray-700 focus:outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] bg-gray-50/50" />
                            </div>
                            <div>
                                <label class="block text-xs sm:text-[13px] font-semibold text-gray-700 mb-1">Company</label>
                                <input type="text" name="company" placeholder="" 
                                       class="w-full px-3 py-2.5 rounded-md border border-gray-200 text-sm font-normal text-gray-900 focus:outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] bg-gray-50/50" />
                            </div>
                        </div>

                        <!-- Monthly Marketing Budget -->
                        <div>
                            <label class="block text-xs sm:text-[13px] font-semibold text-gray-700 mb-1">Monthly marketing budget</label>
                            <select name="budget" class="w-full px-3 py-2.5 rounded-md border border-gray-200 text-sm font-normal text-gray-700 focus:outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] bg-gray-50/50 cursor-pointer">
                                <option value="">Select a range</option>
                                <option value="$500 - $1,500">$500 - $1,500</option>
                                <option value="$1,500 - $3,000">$1,500 - $3,000</option>
                                <option value="$3,000 - $5,000">$3,000 - $5,000</option>
                                <option value="$5,000 - $10,000">$5,000 - $10,000</option>
                                <option value="$10,000+">$10,000+</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold py-3 rounded-md text-sm tracking-wide transition-all duration-200 shadow-md hover:shadow-lg mt-2 cursor-pointer">
                            Get my proposal
                        </button>

                        <p class="text-xs text-gray-500 font-medium text-center pt-1 leading-tight">
                            Prefer to talk? Call <a href="tel:+17869924808" class="font-semibold text-gray-800 hover:text-[#BE1C2A]">+1 786 992 4808</a> and reach a real person.
                        </p>
                    </form>
                </div>

                <!-- Attached Bottom Red How-It-Works Badge (Matching Figma Exactly) -->
                <div class="bg-[#BE1C2A] text-white rounded-b-2xl p-4 shadow-xl border-t border-red-700">
                    <div class="flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-wider mb-2.5">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                        <span>How It Works</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center text-[10px] sm:text-[11px]">
                        <div class="bg-white/15 rounded-md px-1.5 py-1.5">
                            <span class="block text-[9px] uppercase tracking-wider opacity-80 font-bold">STEP 1</span>
                            <span class="font-bold">Complete form</span>
                        </div>
                        <div class="bg-white/15 rounded-md px-1.5 py-1.5">
                            <span class="block text-[9px] uppercase tracking-wider opacity-80 font-bold">STEP 2</span>
                            <span class="font-bold">Free Consultation</span>
                        </div>
                        <div class="bg-white/15 rounded-md px-1.5 py-1.5">
                            <span class="block text-[9px] uppercase tracking-wider opacity-80 font-bold">STEP 3</span>
                            <span class="font-bold">Get Proposal</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    @endif

    <!-- 2. Red CTA Banner ("Ready to grow your business?") Matching Figma -->
    @if(($cityCta['is_active'] ?? true) && $cityAnyText($cityCta, ['badge', 'title', 'description', 'button_text', 'button_link', 'phone_text']))
    <section class="w-full bg-[#BE1C2A] text-white py-12 md:py-14 px-6 md:px-12 lg:px-20 relative overflow-hidden">
        <!-- Concentric Watermark Graphic On The Right Side -->
        <div class="absolute right-0 md:right-10 -top-4 md:-top-6 w-[440px] md:w-[520px] h-[440px] md:h-[520px] pointer-events-none select-none opacity-95">
            <img src="{{ \App\Support\ImageUrl::resolve($cityCta['pattern_image'] ?? null, 'bg-footer.png') }}" alt="Pattern" class="w-full h-full object-contain brightness-0 invert" />
        </div>

        <div class="max-w-[1300px] mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-8 relative z-10">
            <!-- Left Info -->
            <div class="flex flex-col items-start">
                @if($cityHasText($cityCta['badge'] ?? null))
                <span class="border border-white/25 bg-white/15 rounded-full px-4 py-1 text-xs font-semibold uppercase tracking-wider text-white mb-3 inline-block">
                    {{ $cityCta['badge'] }}
                </span>
                @endif
                <h3 class="text-2xl sm:text-3xl lg:text-[40px] font-bold text-white tracking-tight leading-[1.2]">{!! implode('<br class="hidden sm:inline"> ', array_map(fn ($line) => e(trim($line)), explode("\n", (string) ($cityCta['title'] ?? '')))) !!}</h3>
                <p class="city-cta-desc text-sm sm:text-base lg:text-[17px] text-white/95 font-normal mt-3">
                    {!! $cityInline($cityCta['description'] ?? null) !!}
                </p>
            </div>

            <!-- Right Action Box -->
            <div class="flex flex-col items-start">
                <a href="{{ ($cityCta['button_link'] ?? '') ?: '#proposal-form' }}"
                   class="inline-flex items-center gap-2.5 bg-white text-[#BE1C2A] hover:bg-gray-100 font-bold text-xs sm:text-sm px-6 sm:px-7 py-3.5 rounded-lg shadow-lg uppercase tracking-wider transition-all duration-200 hover:scale-105">
                    <span>{{ $cityHasText($cityCta['button_text'] ?? null) ? $cityCta['button_text'] : 'GET ACTIONABLE INSIGHTS' }}</span>
                    <svg class="w-4 h-4 text-[#BE1C2A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                </a>
                <span class="text-sm sm:text-base text-white font-medium tracking-wide mt-3">
                    {{ $cityHasText($cityCta['phone_text'] ?? null) ? $cityCta['phone_text'] : 'CALL +1 786 992 4808' }}
                </span>
            </div>
        </div>
    </section>
    @endif

    <!-- 3. Review Proof Strip Matching Figma (White Clean Strip) -->
    @if(($cityCta['is_active'] ?? true) && !empty($cityReviews['items']))
    <section class="w-full bg-white py-5 px-6 border-b border-gray-100 overflow-hidden">
        <div class="max-w-[1300px] mx-auto flex flex-wrap items-center justify-center sm:justify-around gap-6 text-gray-700 text-sm sm:text-base font-normal">
            @foreach($cityReviews['items'] ?? [] as $reviewItem)
            <div class="flex items-center {{ !empty($reviewItem['show_stars']) ? 'gap-1.5' : 'gap-2' }}">
                @if(!empty($reviewItem['show_stars']))
                <span class="text-[#BE1C2A] text-base">â˜…â˜…â˜…â˜…â˜…</span>
                @endif
                <span><strong class="font-semibold text-gray-900">{{ $reviewItem['value'] ?? '' }}</strong> {{ $reviewItem['label'] ?? '' }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 4. CoreUnity Proprietary Tools (4 Cards 2x2 Grid) -->
    @if(($cityTools['is_active'] ?? true) && ($cityAnyText($cityTools, ['title', 'subtitle', 'description', 'advantage_label', 'heading', 'side_text']) || !empty($cityTools['cards'])))
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1300px] mx-auto">
            <!-- Top Centered Header -->
            <div class="text-center max-w-6xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-gray-950 tracking-tight leading-snug mb-2">
                    {!! $cityInline($cityTools['title'] ?? null) !!}
                </h2>
                <p class="text-sm sm:text-base text-gray-600 font-medium mb-4">
                    {{ $cityTools['subtitle'] ?? '' }}
                </p>
                <p class="text-xs sm:text-[13px] text-gray-500 font-normal leading-relaxed max-w-[1120px] mx-auto">
                    {{ $cityTools['description'] ?? '' }}
                </p>
            </div>

            <!-- Subheader Bar (The CoreUnity Advantage) -->
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-8 pt-4 border-t border-gray-100">
                <div>
                    <span class="text-sm sm:text-base font-semibold text-gray-500 block mb-1">
                        {{ $cityTools['advantage_label'] ?? '' }}
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-[#171717] tracking-tight leading-tight">
                        {!! $cityInline($cityTools['heading'] ?? null) !!}
                    </h3>
                </div>
                <p class="text-sm sm:text-[15px] text-gray-600 font-normal max-w-md text-left leading-relaxed">
                    {{ $cityTools['side_text'] ?? '' }}
                </p>
            </div>

            <!-- Cards Asymmetric Bento Grid Matching Figma -->
            <!-- Colour/width/icon/number position se: red-wide, black, black, red-wide, repeat. -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                @foreach($cityTools['cards'] ?? [] as $toolCard)
                @php $pattern = $toolPatterns[$loop->index % 4]; @endphp
                <div class="{{ $pattern['span'] }} {{ $pattern['bg'] }} text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between shadow-xl min-h-[250px]">
                    <div>
                        <div class="flex items-start justify-between mb-6">
                            @if($pattern['icon'] === 'ai')
                            <div class="w-11 h-11 rounded-xl bg-white text-[#141414] flex items-center justify-center font-semibold text-base tracking-tight shadow-sm">
                                AI
                            </div>
                            @else
                            <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center shadow-sm">
                                @if($pattern['icon'] === 'gauge')
                                <svg class="w-6 h-6 {{ $pattern['icon_color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>
                                @elseif($pattern['icon'] === 'chart')
                                <svg class="w-6 h-6 {{ $pattern['icon_color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 16v-4"/><path d="M12 16V8"/><path d="M17 16V5"/></svg>
                                @else
                                <svg class="w-6 h-6 {{ $pattern['icon_color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                                @endif
                            </div>
                            @endif
                            <span class="text-[11px] font-semibold tracking-widest uppercase {{ $pattern['label_class'] }}">{{ $toolCard['label'] ?? '' }}</span>
                        </div>
                        <h4 class="text-xl sm:text-2xl font-bold mb-2.5">{{ $toolCard['title'] ?? '' }}</h4>
                        <p class="{{ $pattern['desc_class'] }} text-xs sm:text-[13.5px] font-normal leading-relaxed mb-6{{ $pattern['desc_width'] }}">
                            {{ $toolCard['description'] ?? '' }}
                        </p>
                    </div>
                    <div>
                        <div class="flex items-center gap-4 mb-2.5">
                            <div class="flex-1 h-[1px] {{ $pattern['line'] }}"></div>
                            <span class="text-2xl sm:text-3xl font-bold text-white leading-none">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs sm:text-[13px] font-medium {{ $pattern['footer'] }}">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>{{ $toolCard['footer_text'] ?? '' }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 5. All Engine Digital Marketing Services (3x3 Grid on Dark Background) -->
    @if(($cityServices['is_active'] ?? true) && ($cityAnyText($cityServices, ['title', 'subtitle']) || !empty($cityServices['cards'])))
    <section class="w-full bg-[#110506] text-white py-20 md:py-28 px-6 md:px-12 lg:px-20 relative overflow-hidden">
        <!-- Center Ambient Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[550px] bg-red-950/20 blur-[180px] rounded-full pointer-events-none"></div>

        <div class="max-w-[1300px] mx-auto relative z-10 text-left">
            <!-- Header -->
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-white tracking-tight leading-snug mb-2">
                {!! $cityInline($cityServices['title'] ?? null) !!}
            </h2>
            <p class="text-gray-200 text-sm sm:text-base font-normal mb-10">
                {{ $cityServices['subtitle'] ?? '' }}
            </p>

            <!-- Card Grid (number position se auto) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left">
                @foreach($cityServices['cards'] ?? [] as $serviceCard)
                <div class="bg-white text-gray-900 rounded-xl overflow-hidden shadow-2xl flex flex-col">
                    <div class="bg-[#BE1C2A] text-white px-5 py-3.5 font-bold text-sm sm:text-base tracking-wide">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} {{ $serviceCard['title'] ?? '' }}
                    </div>
                    <div class="p-6 text-sm sm:text-[15px] font-normal text-gray-700 leading-relaxed flex-1">
                        {{ $serviceCard['description'] ?? '' }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 6. Get My FREE Digital Marketing Proposal Form (STATIC, CMS mein nahi) -->
    @include('partials.get_free_proposal_form')

    <!-- 7. Testimonials (Global cards, auto-rotate, bg left) -->
    @include('partials.testimonial_dark', ['cityName' => $cityName ?? null])

    <!-- 8. Why Choose CoreUnity As Your Digital Marketing Agency (6 Feature Cards) -->
    @if(($cityWhy['is_active'] ?? true) && ($cityAnyText($cityWhy, ['title', 'subtitle', 'description', 'button_text']) || !empty($cityWhy['cards'])))
    <section class="w-full bg-white text-gray-900 py-12 sm:py-20 px-4 sm:px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto text-center">
            <!-- Header -->
            <h2 class="text-xl sm:text-3xl lg:text-[34px] font-semibold text-[#1c1c1c] tracking-tight leading-snug mb-2">
                {{ $cityWhy['title'] ?? '' }}
            </h2>
            <p class="text-xs sm:text-[14px] font-medium text-[#BE1C2A] tracking-wide mb-3 sm:mb-4">
                {{ $cityWhy['subtitle'] ?? '' }}
            </p>
            <p class="city-why-desc text-[13px] sm:text-[13.5px] text-gray-500 font-light max-w-4xl mx-auto leading-relaxed mb-8 sm:mb-12">
                {!! $cityInline($cityWhy['description'] ?? null) !!}
            </p>

            <!-- Feature Cards Grid (icon + colour position se) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left mb-12">
                @foreach($cityWhy['cards'] ?? [] as $whyCard)
                @php $whyIcon = $whyIcons[$loop->index % 6]; @endphp
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm {{ $whyIcon['color'] }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">{!! $whyIcon['path'] !!}</svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">{{ $whyCard['title'] ?? '' }}</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        {{ $whyCard['description'] ?? '' }}
                    </p>
                </div>
                @endforeach
            </div>

            <!-- Bottom Red Button -->
            @if($cityHasText($cityWhy['button_text'] ?? null))
            <a href="{{ ($cityWhy['button_link'] ?? '') ?: '#proposal-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-bold text-xs sm:text-sm px-8 py-3.5 rounded-md shadow-md uppercase tracking-wider transition-all duration-200">
                {{ $cityWhy['button_text'] }}
            </a>
            @endif
        </div>
    </section>
    @endif

    <!-- 9. Long Content (per city, wohi shared partial + styling) -->
    @include('partials.editorial_seo_section', ['longContentSection' => (object) [
        'content_html' => $cityLong['content'] ?? '',
        // Khaali Long Content = section band (partial ke default texts
        // nayi khaali city par wapas nahi aayenge).
        'is_active' => ($cityLong['is_active'] ?? true) && $cityHasText($cityLong['content'] ?? null),
    ]])

    <!-- 10. FAQs (per city, wohi shared partial + styling) -->
    @include('partials.digital_strategy_faqs', ['faqSection' => (object) [
        'title' => $cityFaqs['title'] ?? null,
        'description' => $cityFaqs['description'] ?? null,
        'items' => $cityFaqs['items'] ?? [],
        // Saari questions delete hon to section band (partial ke defaults wapas nahi aayenge).
        'is_active' => ($cityFaqs['is_active'] ?? true) && !empty($cityFaqs['items']),
    ]])

</main>

<script>
    // Hero Long Content: pehle 2 lines (is-clamped), See More click par
    // poora + aakhir mein See Less, See Less par wapas 2 lines. Short
    // Content aur line dono halaton mein wahin rehte hain.
    function toggleHeroSeeMore() {
        const longContent = document.getElementById('hero-long-content');
        const divider = document.getElementById('hero-divider');
        const seeMore = document.getElementById('hero-see-more');
        const seeLess = document.getElementById('hero-see-less');
        if (!longContent) {
            return;
        }
        const expanded = longContent.classList.toggle('hidden') === false;
        if (divider) {
            divider.classList.toggle('hidden', expanded);
        }
        if (seeMore) {
            seeMore.classList.toggle('hidden', expanded);
        }
        if (seeLess) {
            seeLess.classList.toggle('hidden', !expanded);
        }
    }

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
