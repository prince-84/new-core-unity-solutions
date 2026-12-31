@extends('layouts.app')

@php
    $page = $page ?? \App\Models\Page::where('slug', 'services')->first();
    $sec = fn (string $key): array => $page instanceof \App\Models\Page
        ? $page->servicesSection($key)
        : (\App\Models\Page::defaultServicesSections()[$key] ?? ['is_active' => true]);

    $sHero = $sec('hero');
    $sAgency = $sec('strategy_agency');
    $sStrip = $sec('trust_strip');
    $sGrowth = $sec('drive_growth');
    $sTools = $sec('proprietary_tools');
    $sGrid = $sec('services_grid');
    $sWhyUse = $sec('why_use');
    $sWhyChoose = $sec('why_choose');
    $sLong = $sec('long_content');
    $sFaqs = $sec('faqs');

    $toolIcons = [
        '<svg class="w-6 h-6 text-[#BE1C2A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
        '<svg class="w-6 h-6 text-[#141414]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 16v-4"/><path d="M12 16V8"/><path d="M17 16V5"/></svg>',
        '<span class="text-[#141414] font-bold text-base tracking-tight">AI</span>',
        '<svg class="w-6 h-6 text-[#BE1C2A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>',
    ];

    $whyBullets = array_values(array_filter((array) ($sWhyUse['bullets'] ?? []), fn ($b) => trim((string) (is_array($b) ? ($b['text'] ?? '') : $b)) !== ''));
    $halfBullets = (int) ceil(count($whyBullets) / 2);
@endphp

@section('title', filled($page?->meta_title) ? $page->meta_title : 'Digital Marketing & Tech Services: CoreUnity Solutions')
@section('meta_description', filled($page?->meta_description) ? $page->meta_description : "Accelerate your growth with CoreUnity's digital services. We deliver web development, AI business solutions, SEO, GEO, and PPC strategies.")
@include('partials.page_schema', [
    'kind' => 'inner',
    'pageType' => 'WebPage',
    'title' => filled($page?->meta_title) ? $page->meta_title : 'Digital Marketing & Tech Services: CoreUnity Solutions',
    'crumbName' => 'Services',
])

@section('content')
<div class="bg-black text-white relative flex flex-col font-sans overflow-hidden">

    <!-- ======================================================== -->
    <!-- SECTION 1: HERO SECTION                                  -->
    <!-- ======================================================== -->
    @if($sHero['is_active'] ?? true)
    <section class="relative min-h-[500px] md:min-h-[540px] flex flex-col items-center justify-center text-center px-6 pt-28 pb-16 overflow-hidden"
             style="background: radial-gradient(ellipse 70% 50% at 50% 20%, rgba(130, 20, 30, 0.35) 0%, rgba(70, 10, 16, 0.22) 35%, rgba(15, 2, 4, 0.6) 70%, #000000 95%), #000000;">
        <div class="max-w-4xl mx-auto flex flex-col items-center relative z-10">
            <h1 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold text-white tracking-tight leading-tight">
                {{ $sHero['title'] ?? '' }}
            </h1>
            @if(!empty($sHero['subtitle']))
            <p class="text-gray-300 text-sm sm:text-base md:text-lg lg:text-[19px] max-w-2xl mt-4 leading-relaxed font-light">
                {!! nl2br(e($sHero['subtitle'])) !!}
            </p>
            @endif
            @if(!empty($sHero['button_text']))
            <div class="mt-8">
                <a href="{{ ($sHero['button_link'] ?? '') ?: '#proposal-form' }}"
                   class="bg-[#BE1C2A] hover:bg-red-700 text-white font-bold uppercase tracking-wider text-xs md:text-sm px-8 py-3.5 rounded-full shadow-[0_0_20px_rgba(190, 28, 42,0.4)] hover:shadow-[0_0_30px_rgba(190, 28, 42,0.6)] hover:scale-105 transition-all inline-block">
                    {{ $sHero['button_text'] }}
                </a>
            </div>
            @endif
        </div>
    </section>

    @if(!empty($sHero['breadcrumb_text']))
    <!-- Full-Width Red Breadcrumb Bar -->
    <div class="w-full bg-[#BE1C2A] text-white py-3 text-center text-xs md:text-sm font-semibold tracking-wide shadow-md relative z-20">
        {{ $sHero['breadcrumb_text'] }}
    </div>
    @endif
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 2: A STRATEGY-FIRST DIGITAL MARKETING AGENCY     -->
    <!-- ======================================================== -->
    @if($sAgency['is_active'] ?? true)
    <section class="bg-white text-gray-900 py-16 md:py-20 px-6 md:px-12 font-sans relative z-10">
        <div class="max-w-[1300px] mx-auto">
            @if(!empty($sAgency['title']))
            <div class="text-center mb-10 md:mb-12">
                <h2 class="text-2xl sm:text-3xl md:text-[32px] font-bold text-black tracking-tight leading-tight">
                    {!! \App\Models\CityPage::inlineHtml($sAgency['title']) !!}
                </h2>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 flex flex-col">
                    <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 text-gray-600 text-[13px] sm:text-[14px] leading-[1.8]">
                        {!! \App\Models\IndustryPage::richHtml($sAgency['content'] ?? '') !!}
                    </div>
                    @if(!empty($sAgency['button_text']))
                    <div class="pt-6">
                        <a href="{{ ($sAgency['button_link'] ?? '') ?: '#proposal-form' }}"
                           class="bg-[#BE1C2A] hover:bg-red-700 text-white font-bold uppercase tracking-wider text-xs px-8 py-3.5 rounded-full inline-flex items-center gap-2 shadow-md transition-all hover:scale-105">
                            {{ $sAgency['button_text'] }}
                        </a>
                    </div>
                    @endif
                </div>

                <div class="lg:col-span-6 flex flex-col items-center">
                    @if(!empty($sAgency['image']))
                    <div class="w-full max-w-[540px] rounded-2xl overflow-hidden shadow-xl border border-gray-100 bg-gray-900 relative group">
                        <img src="{{ \App\Support\ImageUrl::resolve($sAgency['image'], 's-1.png') }}"
                             alt="Digital Marketing Agency"
                             class="w-full h-auto object-cover block group-hover:scale-[1.02] transition-transform duration-500" />
                    </div>
                    @endif
                    @if(!empty($sAgency['image_caption']))
                    <p class="text-xs sm:text-[13px] text-gray-500 italic font-medium mt-3 text-center">
                        {{ $sAgency['image_caption'] }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 3: TRUST & REVIEW METRICS STRIP                  -->
    <!-- ======================================================== -->
    @if(($sStrip['is_active'] ?? true) && !empty($sStrip['items']))
    <section class="bg-white border-y border-gray-100 py-6 px-6 font-sans relative z-10">
        <div class="max-w-[1300px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-4 text-center items-center">
            @foreach($sStrip['items'] as $item)
            <div class="text-sm md:text-base font-bold text-gray-900 tracking-wide flex items-center justify-center gap-1.5">
                @if(!empty($item['show_stars']))
                <span class="text-[#BE1C2A] text-lg">★★★★★</span>
                @endif
                <span><span class="text-[#BE1C2A]">{{ $item['value'] ?? '' }}</span> {{ $item['label'] ?? '' }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 4: GET MY FREE DIGITAL MARKETING PROPOSAL FORM   -->
    <!-- ======================================================== -->
    @include('partials.get_free_proposal_form')

    <!-- ======================================================== -->
    <!-- SECTION 5: HOW INTERNET MARKETING SERVICES DRIVE GROWTH  -->
    <!-- ======================================================== -->
    @if($sGrowth['is_active'] ?? true)
    <section class="bg-white text-gray-900 py-16 md:py-20 px-6 md:px-12 font-sans relative z-10">
        <div class="max-w-[1300px] mx-auto">
            <div class="text-center mb-10 md:mb-12">
                @if(!empty($sGrowth['title']))
                <h2 class="text-2xl sm:text-3xl md:text-[32px] font-bold text-black tracking-tight leading-tight">
                    {{ $sGrowth['title'] }}
                </h2>
                @endif
                @if(!empty($sGrowth['subtitle']))
                <p class="text-sm sm:text-base font-medium text-[#BE1C2A] mt-2">
                    {{ $sGrowth['subtitle'] }}
                </p>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 flex flex-col">
                    <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-2 [&_ul]:mb-4 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-2 [&_ol]:mb-4 text-gray-600 text-[13px] sm:text-[14px] leading-[1.8]">
                        {!! \App\Models\IndustryPage::richHtml($sGrowth['content'] ?? '') !!}
                    </div>
                </div>

                @if(!empty($sGrowth['image']))
                <div class="lg:col-span-6">
                    <div class="w-full rounded-2xl overflow-hidden shadow-sm border border-gray-100 bg-gray-50">
                        <img src="{{ \App\Support\ImageUrl::resolve($sGrowth['image'], 's-2.png') }}"
                             alt="{{ $sGrowth['title'] ?? 'Internet Marketing Services Growth' }}"
                             class="w-full h-auto object-cover block" />
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- SECTION 6: TESTIMONIALS (Global) -->
    @include('partials.testimonial_dark')

    <!-- ======================================================== -->
    <!-- SECTION 7: COREUNITY PROPRIETARY TOOLS                   -->
    <!-- ======================================================== -->
    @if($sTools['is_active'] ?? true)
    <section class="bg-white text-gray-900 py-16 md:py-20 px-6 md:px-12 font-sans relative z-10">
        <div class="max-w-[1300px] mx-auto">
            <div class="text-center max-w-6xl mx-auto mb-12">
                @if(!empty($sTools['title']))
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold tracking-tight leading-snug mb-2 text-gray-950">
                    {!! \App\Models\CityPage::inlineHtml($sTools['title']) !!}
                </h2>
                @endif
                @if(!empty($sTools['subtitle']))
                <p class="text-gray-600 font-medium text-sm sm:text-base mb-4">
                    {{ $sTools['subtitle'] }}
                </p>
                @endif
                @if(!empty($sTools['description']))
                <p class="text-gray-500 text-xs sm:text-[13px] font-normal leading-relaxed max-w-[1060px] mx-auto">
                    {{ $sTools['description'] }}
                </p>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center mb-8 pb-6 border-b border-gray-100">
                <div class="lg:col-span-5">
                    @if(!empty($sTools['intro_badge']))
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500 block mb-1">
                        {{ $sTools['intro_badge'] }}
                    </span>
                    @endif
                    @if(!empty($sTools['intro_title']))
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900">
                        {{ $sTools['intro_title'] }}
                    </h3>
                    @endif
                </div>
                <div class="lg:col-span-7">
                    @if(!empty($sTools['intro_description']))
                    <p class="text-gray-600 text-xs sm:text-[13.5px] leading-relaxed">
                        {{ $sTools['intro_description'] }}
                    </p>
                    @endif
                </div>
            </div>

            @if(!empty($sTools['cards']))
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                @foreach($sTools['cards'] as $card)
                @php
                    $pos = $loop->index % 4;
                    $isRed = in_array($pos, [0, 3], true);
                    $spanClass = $isRed ? 'md:col-span-7 bg-[#BE1C2A]' : 'md:col-span-5 bg-[#141414]';
                    $iconHtml = $toolIcons[$pos] ?? $toolIcons[0];
                @endphp
                <div class="{{ $spanClass }} text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between shadow-xl min-h-[250px]">
                    <div>
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center shadow-sm">
                                {!! $iconHtml !!}
                            </div>
                            <span class="text-[11px] font-semibold tracking-widest uppercase {{ $isRed ? 'text-white/90' : 'text-gray-300' }}">
                                {{ $card['badge'] ?? '' }}
                            </span>
                        </div>
                        <h4 class="text-xl sm:text-2xl font-bold mb-2.5">{{ $card['title'] ?? '' }}</h4>
                        <p class="{{ $isRed ? 'text-white/90 max-w-lg' : 'text-gray-300' }} text-xs sm:text-[13.5px] font-normal leading-relaxed mb-6">
                            {{ $card['description'] ?? '' }}
                        </p>
                    </div>
                    <div>
                        <div class="flex items-center gap-4 mb-2.5">
                            <div class="flex-1 h-[1px] {{ $isRed ? 'bg-white/35' : 'bg-white/25' }}"></div>
                            <span class="text-2xl sm:text-3xl font-bold text-white leading-none">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        @if(!empty($card['footer_note']))
                        <div class="flex items-center gap-2 text-xs sm:text-[13px] font-medium {{ $isRed ? 'text-white/95' : 'text-gray-200' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>{{ $card['footer_note'] }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 8: DIGITAL MARKETING SERVICES - 9 SERVICES CARDS -->
    <!-- ======================================================== -->
    @if($sGrid['is_active'] ?? true)
    <section class="bg-[#110506] text-white py-20 md:py-28 px-6 md:px-12 font-sans relative z-10 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-red-900/25 blur-[160px] rounded-full pointer-events-none"></div>
        <div class="max-w-[1300px] mx-auto relative z-10">
            <div class="text-left mb-10">
                @if(!empty($sGrid['title']))
                <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold tracking-tight leading-snug mb-2">
                    {!! \App\Models\CityPage::inlineHtml($sGrid['title']) !!}
                </h2>
                @endif
                @if(!empty($sGrid['subtitle']))
                <p class="text-gray-200 text-sm sm:text-base font-normal">
                    {{ $sGrid['subtitle'] }}
                </p>
                @endif
            </div>

            @if(!empty($sGrid['cards']))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($sGrid['cards'] as $card)
                <div class="bg-white text-gray-900 rounded-xl overflow-hidden shadow-2xl transition-all flex flex-col min-h-[250px]">
                    <div class="bg-[#BE1C2A] text-white px-5 py-3.5 font-semibold text-sm sm:text-[15px] flex items-center gap-2">
                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $card['title'] ?? '' }}</span>
                    </div>
                    <div class="p-6 text-gray-600 text-xs sm:text-[13.5px] leading-relaxed flex-1">
                        {{ $card['description'] ?? '' }}
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 9: WHY YOUR BUSINESS SHOULD BE USING SERVICES    -->
    <!-- ======================================================== -->
    @if($sWhyUse['is_active'] ?? true)
    <section class="w-full bg-white text-gray-900 py-20 px-6 md:px-12 lg:px-20 font-sans relative border-t border-gray-100">
        <div class="max-w-[1200px] mx-auto relative z-10 text-center">
            @if(!empty($sWhyUse['title']))
            <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-gray-950 tracking-tight mb-2">
                {{ $sWhyUse['title'] }}
            </h2>
            @endif
            @if(!empty($sWhyUse['subtitle']))
            <p class="text-base sm:text-lg font-normal text-[#BE1C2A] mb-5">
                {{ $sWhyUse['subtitle'] }}
            </p>
            @endif

            @if(!empty($sWhyUse['intro_content']))
            <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_p]:max-w-[1060px] [&_p]:mx-auto text-xs sm:text-[13px] text-gray-500 leading-relaxed mb-10">
                {!! \App\Models\IndustryPage::richHtml($sWhyUse['intro_content']) !!}
            </div>
            @endif

            @if(!empty($whyBullets))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-3 max-w-3xl mx-auto text-left mb-10">
                @foreach(array_chunk($whyBullets, max(1, $halfBullets)) as $colBullets)
                <ul class="space-y-3 text-sm sm:text-[15px] text-gray-700 font-normal">
                    @foreach($colBullets as $b)
                    <li class="flex items-start gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-gray-600 shrink-0 mt-2"></span><span>{{ is_array($b) ? ($b['text'] ?? '') : $b }}</span></li>
                    @endforeach
                </ul>
                @endforeach
            </div>
            @endif

            @if(!empty($sWhyUse['outro_text']))
            <p class="text-xs sm:text-[13px] text-gray-500 max-w-3xl mx-auto mb-8 leading-relaxed">
                {{ $sWhyUse['outro_text'] }}
            </p>
            @endif

            @if(!empty($sWhyUse['button_text']))
            <a href="{{ ($sWhyUse['button_link'] ?? '') ?: '#proposal-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-medium text-xs sm:text-sm px-10 py-3.5 rounded-xl shadow-md uppercase tracking-wider transition-all duration-200">
                {{ $sWhyUse['button_text'] }}
            </a>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 10: WHY CHOOSE COREUNITY AS YOUR DIGITAL AGENCY  -->
    <!-- ======================================================== -->
    @if($sWhyChoose['is_active'] ?? true)
    @include('partials.why_choose_coreunity', [
        'heading' => $sWhyChoose['heading'] ?? '',
        'subtitle' => $sWhyChoose['subtitle'] ?? '',
        'description' => nl2br(e($sWhyChoose['description'] ?? '')),
        'cards' => $sWhyChoose['cards'] ?? [],
        'buttonText' => $sWhyChoose['button_text'] ?? '',
        'buttonLink' => $sWhyChoose['button_link'] ?? '#proposal-form',
    ])
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 11: EDITORIAL SEO CONTENT                        -->
    <!-- ======================================================== -->
    @if($sLong['is_active'] ?? true)
    @include('partials.editorial_seo_section', [
        'longContentSection' => (object) [
            'is_active' => true,
            'content_html' => $sLong['content'] ?? '',
        ],
    ])
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 12: DIGITAL STRATEGY DEVELOPMENT FAQS            -->
    <!-- ======================================================== -->
    @if($sFaqs['is_active'] ?? true)
    @include('partials.digital_strategy_faqs', [
        'faqSection' => (object) [
            'is_active' => true,
            'title' => $sFaqs['title'] ?? '',
            'description' => $sFaqs['description'] ?? '',
            'items' => $sFaqs['items'] ?? [],
        ],
    ])
    @endif

</div>

<!-- FAQ Toggle Script -->
<script>
    function toggleFaqRow(button) {
        const row = button.closest('.faq-row');
        const answer = row.querySelector('.faq-answer');
        const indicator = row.querySelector('.faq-indicator');
        const isHidden = answer.classList.contains('hidden');

        if (isHidden) {
            answer.classList.remove('hidden');
            indicator.textContent = '−';
            indicator.classList.add('text-[#BE1C2A]');
        } else {
            answer.classList.add('hidden');
            indicator.textContent = '+';
            indicator.classList.remove('text-[#BE1C2A]');
        }
    }
</script>
@endsection
