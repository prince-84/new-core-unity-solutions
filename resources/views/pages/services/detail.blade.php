@extends('layouts.app')

@php
    $service = $service ?? \App\Models\Service::where('slug', 'detail')->first();
    $sec = fn (string $key): array => $service instanceof \App\Models\Service
        ? $service->detailSection($key)
        : (\App\Models\Service::defaultDetailSections()[$key] ?? ['is_active' => true]);

    $sHero = $sec('hero');
    $sIntro = $sec('intro');
    $sRoi = $sec('roi_social');
    $sSmm = $sec('smm_growth');
    $sWhy = $sec('why_strategy');
    $sProc = $sec('process');
    $sLong = $sec('long_content');
    $sFaqs = $sec('faqs');
@endphp
@include('partials.page_schema', [
    'kind' => 'service',
    'title' => ($service?->meta_title ?: ($sHero['title'] ?? $service?->title ?? 'Service')),
    'description' => ($service?->meta_description ?: ($sHero['subtitle'] ?? '')),
    'serviceName' => ($sHero['title'] ?? $service?->title ?? 'Service'),
])
@php

    $hasText = fn ($v): bool => is_string($v) && trim(str_replace(['&nbsp;', "\xC2\xA0"], ' ', strip_tags($v))) !== '';
    $anyText = function (array $s, array $keys) use ($hasText): bool {
        foreach ($keys as $k) {
            if ($hasText($s[$k] ?? null)) {
                return true;
            }
        }
        return false;
    };
    $nonEmpty = fn (array $items, array $keys): array => array_values(array_filter(
        $items,
        function ($item) use ($keys, $hasText): bool {
            if (! is_array($item)) {
                return false;
            }
            foreach ($keys as $k) {
                if ($hasText($item[$k] ?? null) || ! empty($item[$k])) {
                    return true;
                }
            }
            return false;
        }
    ));

    $accordions = $nonEmpty($sRoi['accordions'] ?? [], ['title', 'description']);
    $smmStats = $nonEmpty($sSmm['stats'] ?? [], ['number', 'label']);
    $leftItems = $nonEmpty($sWhy['left_items'] ?? [], ['text']);
    $rightItems = $nonEmpty($sWhy['right_items'] ?? [], ['text']);
    $procSteps = $nonEmpty($sProc['steps'] ?? [], ['title', 'description']);
    $faqItems = $nonEmpty($sFaqs['items'] ?? [], ['question', 'answer']);
@endphp

@section('title', filled($service?->meta_title) ? $service->meta_title : 'Digital Marketing Strategy Development | CoreUnity Solutions Dubai')
@section('meta_description', filled($service?->meta_description) ? $service->meta_description : 'Discover strategic digital marketing strategy development tailored to grow your brand with CoreUnity Solutions Dubai.')

@section('content')
<div class="bg-black text-white relative flex flex-col font-sans overflow-hidden">

    <!-- ======================================================== -->
    <!-- SECTION 1: HERO SECTION                                  -->
    <!-- ======================================================== -->
    @if(($sHero['is_active'] ?? true) && $anyText($sHero, ['title', 'subtitle', 'button_text']))
    <section class="relative min-h-[500px] md:min-h-[540px] flex flex-col items-center justify-center text-center px-6 pt-28 pb-16 overflow-hidden"
             style="background: radial-gradient(ellipse 70% 50% at 50% 20%, rgba(130, 20, 30, 0.35) 0%, rgba(70, 10, 16, 0.22) 35%, rgba(15, 2, 4, 0.6) 70%, #000000 95%), #000000;">
        <div class="max-w-4xl mx-auto flex flex-col items-center relative z-10">
            @if(!empty($sHero['title']))
            <div class="mb-4">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold tracking-tight text-white">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#BE1C2A] shadow-[0_0_10px_rgba(190,28,42,0.8)] align-middle mr-2 -mt-0.5"></span>{{ $sHero['title'] }}
                </h1>
            </div>
            @endif

            @if(!empty($sHero['subtitle']))
            <p class="text-gray-300 text-sm sm:text-base md:text-lg lg:text-[19px] max-w-3xl mx-auto leading-relaxed font-light">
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
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 2: INTRO STRATEGY SECTION                        -->
    <!-- ======================================================== -->
    @if(($sIntro['is_active'] ?? true) && ($anyText($sIntro, ['badge', 'title', 'subtitle', 'content', 'bottom_heading', 'bottom_content']) || !empty($sIntro['image'])))
    <section class="bg-white text-gray-900 py-16 md:py-20 px-6 md:px-12 font-sans relative z-10">
        <div class="max-w-[1300px] mx-auto">
            @if($anyText($sIntro, ['badge', 'title', 'subtitle', 'content']) || !empty($sIntro['image']))
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start mb-12">
                <div class="lg:col-span-6 flex flex-col items-start">
                    @if(!empty($sIntro['badge']))
                    <div class="inline-flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#BE1C2A]"></span>
                        <span class="text-xs sm:text-sm font-medium text-[#BE1C2A]">{{ $sIntro['badge'] }}</span>
                    </div>
                    @endif

                    @if(!empty($sIntro['title']) || !empty($sIntro['subtitle']))
                    <div class="mb-5">
                        @if(!empty($sIntro['title']))
                        <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-black tracking-tight leading-snug">
                            {!! nl2br(e($sIntro['title'])) !!}
                        </h2>
                        @endif
                        @if(!empty($sIntro['subtitle']))
                        <p class="text-sm sm:text-[15px] font-medium text-[#BE1C2A] mt-2">
                            {{ $sIntro['subtitle'] }}
                        </p>
                        @endif
                    </div>
                    @endif

                    @if($hasText($sIntro['content'] ?? null))
                    <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 text-gray-600 text-[13px] sm:text-[14px] leading-[1.8]">
                        {!! \App\Models\IndustryPage::richHtml($sIntro['content']) !!}
                    </div>
                    @endif
                </div>

                @if(!empty($sIntro['image']))
                <div class="lg:col-span-6 flex flex-col items-center lg:items-end">
                    <div class="w-full max-w-[540px] rounded-2xl overflow-hidden shadow-xl border border-gray-100 bg-gray-900 relative group">
                        <img src="{{ \App\Support\ImageUrl::resolve($sIntro['image']) }}"
                             alt="{{ $sIntro['badge'] ?? 'Our Strategy Approach' }}"
                             class="w-full h-auto object-cover block group-hover:scale-[1.02] transition-transform duration-500" />
                    </div>
                </div>
                @endif
            </div>
            @endif

            @if($anyText($sIntro, ['bottom_heading', 'bottom_content']))
            <div class="pt-4">
                @if(!empty($sIntro['bottom_heading']))
                <h3 class="text-sm sm:text-[15px] font-semibold text-black leading-snug mb-2">
                    {{ $sIntro['bottom_heading'] }}
                </h3>
                @endif
                @if($hasText($sIntro['bottom_content'] ?? null))
                <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 text-[13px] sm:text-[14px] text-gray-600 leading-[1.8] max-w-5xl">
                    {!! \App\Models\IndustryPage::richHtml($sIntro['bottom_content']) !!}
                </div>
                @endif
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 3: ROI DRIVEN SOCIAL MEDIA ADVERTISING           -->
    <!-- ======================================================== -->
    @if(($sRoi['is_active'] ?? true) && ($anyText($sRoi, ['title']) || !empty($accordions)))
    <section class="bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 font-sans relative z-10 overflow-hidden border-t border-gray-100">
        <div class="absolute inset-y-0 left-0 w-full lg:w-[48%] pointer-events-none z-0 overflow-hidden">
            <img src="{{ \App\Support\ImageUrl::resolve($sRoi['bg_image'] ?? null, 'sd-bg.png') }}" alt="" class="w-full h-full object-cover object-left opacity-90">
            <div class="absolute inset-y-0 right-0 w-32 bg-gradient-to-r from-transparent to-white hidden lg:block"></div>
        </div>

        <div class="max-w-[1300px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start relative z-10">
            <div class="lg:col-span-5 pt-3">
                @if(!empty($sRoi['title']))
                <h2 class="text-2xl sm:text-3xl md:text-[42px] font-semibold text-black tracking-tight leading-[1.15]">
                    {!! nl2br(e($sRoi['title'])) !!}
                </h2>
                @endif
            </div>

            @if(!empty($accordions))
            <div class="lg:col-span-7 space-y-4" id="sd-accordion-container">
                @foreach($accordions as $acc)
                @php $isOpen = $loop->first; @endphp
                <div class="sd-accordion-item" id="sd-acc-{{ $loop->iteration }}" data-open="{{ $isOpen ? 'true' : 'false' }}">
                    <div class="sd-acc-wrapper bg-[#f4f5f7] hover:bg-[#ecedf0] border border-gray-200/80 rounded-2xl px-6 py-5 transition-all">
                        <button type="button" onclick="toggleSdAccordion('sd-acc-{{ $loop->iteration }}')" class="sd-acc-header w-full flex items-center justify-between text-left cursor-pointer">
                            <span class="sd-acc-title font-bold text-gray-900 text-base sm:text-lg">
                                {{ $acc['title'] ?? '' }}
                            </span>
                            <span class="sd-acc-icon w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 text-base font-normal shrink-0 bg-white shadow-xs">
                                {{ $isOpen ? '−' : '+' }}
                            </span>
                        </button>
                        <div class="sd-acc-body {{ $isOpen ? '' : 'hidden' }} pt-3">
                            @if(!empty($acc['description']))
                            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-relaxed max-w-2xl mb-4">
                                {{ $acc['description'] }}
                            </p>
                            @endif
                            @if(!empty($acc['button_text']))
                            <a href="{{ ($acc['button_link'] ?? '') ?: '#proposal-form' }}" class="bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs px-6 py-2.5 rounded-full inline-block shadow-sm transition-all">
                                {{ $acc['button_text'] }}
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 4: OUR WORK (CASE STUDIES - UNIFIED GLOBAL)      -->
    <!-- ======================================================== -->
    @include('partials.our_work', ['cardsPerCategory' => 4])

    <!-- ======================================================== -->
    <!-- SECTION 5: EXPERIENCE GROWTH WITH LEADING SMM            -->
    <!-- ======================================================== -->
    @if(($sSmm['is_active'] ?? true) && ($anyText($sSmm, ['title', 'description']) || !empty($smmStats)))
    <section class="text-white py-20 md:py-28 px-6 md:px-12 font-sans relative z-10 overflow-hidden"
             style="background: radial-gradient(circle at 78% 32%, rgba(135, 15, 25, 0.48) 0%, rgba(30, 5, 8, 0.35) 45%, #050505 85%), #050505;">
        <div class="max-w-[1300px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6">
                @if(!empty($sSmm['title']))
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-white tracking-tight leading-[1.15] mb-5">
                    {!! nl2br(e($sSmm['title'])) !!}
                </h2>
                @endif
                @if(!empty($sSmm['description']))
                <p class="text-gray-300 text-sm md:text-base leading-relaxed max-w-lg">
                    {{ $sSmm['description'] }}
                </p>
                @endif
            </div>

            @if(!empty($smmStats))
            <div class="lg:col-span-6 grid grid-cols-2 gap-4 sm:gap-5 max-w-lg lg:ml-auto w-full">
                @foreach($smmStats as $stat)
                @php $isLight = ($loop->index % 4) >= 2; @endphp
                @if($isLight)
                <div class="bg-white rounded-2xl p-6 sm:p-8 text-center flex flex-col items-center justify-center shadow-xl border border-white">
                    <div class="text-3xl sm:text-4xl font-semibold text-[#BE1C2A] tracking-tight mb-1">{{ $stat['number'] ?? '' }}</div>
                    <div class="text-xs sm:text-sm text-gray-900 font-bold">{{ $stat['label'] ?? '' }}</div>
                </div>
                @else
                <div class="bg-[#18181b] border border-white/10 rounded-2xl p-6 sm:p-8 text-center flex flex-col items-center justify-center shadow-lg">
                    <div class="text-3xl sm:text-4xl font-semibold text-white tracking-tight mb-1">{{ $stat['number'] ?? '' }}</div>
                    <div class="text-xs sm:text-sm text-gray-400 font-medium">{{ $stat['label'] ?? '' }}</div>
                </div>
                @endif
                @endforeach
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 6: WHY YOU NEED TO START WITH STRATEGY           -->
    <!-- ======================================================== -->
    @if(($sWhy['is_active'] ?? true) && ($anyText($sWhy, ['title', 'subtitle', 'intro_content', 'left_title', 'left_content', 'right_title', 'right_content', 'outro_text']) || !empty($leftItems) || !empty($rightItems)))
    <style>
        .sd-why-list ul { list-style: none; padding-left: 0; margin: 0; }
        .sd-why-list li { display: flex; align-items: flex-start; gap: 0.625rem; margin-bottom: 0.625rem; font-size: 0.84375rem; color: #1f2937; }
        .sd-why-list li:last-child { margin-bottom: 0; }
        .sd-why-green li::before { content: '✓'; color: #16a34a; font-weight: 700; flex-shrink: 0; }
        .sd-why-red li::before { content: 'X'; color: #BE1C2A; font-weight: 700; flex-shrink: 0; }
    </style>
    <section class="bg-white text-gray-900 py-16 md:py-20 px-6 md:px-12 font-sans relative z-10">
        <div class="max-w-[1300px] mx-auto">
            @if(!empty($sWhy['title']) || !empty($sWhy['subtitle']))
            <div class="text-center max-w-3xl mx-auto mb-10">
                @if(!empty($sWhy['title']))
                <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-gray-950 tracking-tight leading-tight mb-2">
                    {{ $sWhy['title'] }}
                </h2>
                @endif
                @if(!empty($sWhy['subtitle']))
                <p class="text-base sm:text-[18px] font-normal text-gray-700">
                    {{ $sWhy['subtitle'] }}
                </p>
                @endif
            </div>
            @endif

            @if($hasText($sWhy['intro_content'] ?? null))
            <div class="max-w-[1160px] mx-auto [&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 text-gray-600 text-[13px] sm:text-[13.5px] leading-[1.8] mb-12">
                {!! \App\Models\IndustryPage::richHtml($sWhy['intro_content']) !!}
            </div>
            @endif

            @if(!empty($sWhy['left_title']) || $hasText($sWhy['left_content'] ?? null) || !empty($leftItems) || !empty($sWhy['right_title']) || $hasText($sWhy['right_content'] ?? null) || !empty($rightItems))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                @if(!empty($sWhy['left_title']) || $hasText($sWhy['left_content'] ?? null) || !empty($leftItems))
                <div class="bg-[#f0fdf4] border border-green-200 rounded-3xl p-7 sm:p-9 shadow-sm flex flex-col justify-between">
                    <div>
                        @if(!empty($sWhy['left_title']))
                        <div class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-1.5 rounded-full text-xs font-bold mb-6">
                            <span>✔</span>
                            <span>{{ $sWhy['left_title'] }}</span>
                        </div>
                        @endif
                        @if($hasText($sWhy['left_content'] ?? null))
                        <div class="sd-why-list sd-why-green text-xs sm:text-[13.5px] text-gray-800 [&_p]:m-0">
                            {!! \App\Models\IndustryPage::richHtml($sWhy['left_content']) !!}
                        </div>
                        @elseif(!empty($leftItems))
                        <ul class="space-y-2.5 text-xs sm:text-[13.5px] text-gray-800">
                            @foreach($leftItems as $item)
                            <li class="flex items-start gap-2.5"><span class="text-green-600 font-bold">✓</span><span>{{ is_array($item) ? ($item['text'] ?? '') : $item }}</span></li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
                @endif

                @if(!empty($sWhy['right_title']) || $hasText($sWhy['right_content'] ?? null) || !empty($rightItems))
                <div class="bg-[#fef2f2] border border-red-200 rounded-3xl p-7 sm:p-9 shadow-sm flex flex-col justify-between">
                    <div>
                        @if(!empty($sWhy['right_title']))
                        <div class="inline-flex items-center gap-2 bg-[#BE1C2A] text-white px-4 py-1.5 rounded-full text-xs font-bold mb-6">
                            <span>✖</span>
                            <span>{{ $sWhy['right_title'] }}</span>
                        </div>
                        @endif
                        @if($hasText($sWhy['right_content'] ?? null))
                        <div class="sd-why-list sd-why-red text-xs sm:text-[13.5px] text-gray-800 [&_p]:m-0">
                            {!! \App\Models\IndustryPage::richHtml($sWhy['right_content']) !!}
                        </div>
                        @elseif(!empty($rightItems))
                        <ul class="space-y-2.5 text-xs sm:text-[13.5px] text-gray-800">
                            @foreach($rightItems as $item)
                            <li class="flex items-start gap-2.5"><span class="text-[#BE1C2A] font-bold">X</span><span>{{ is_array($item) ? ($item['text'] ?? '') : $item }}</span></li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
                @endif
            </div>
            @endif

            @if(!empty($sWhy['outro_text']))
            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-[1.8] text-left">
                {{ $sWhy['outro_text'] }}
            </p>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 8: PROPOSAL FORM (GLOBAL SHARED COMPONENT)       -->
    <!-- ======================================================== -->
    @include('partials.get_free_proposal_form')

    <!-- ======================================================== -->
    <!-- SECTION 9: OUR PROCESS (4 CARDS)                         -->
    <!-- ======================================================== -->
    @if(($sProc['is_active'] ?? true) && ($anyText($sProc, ['badge', 'title']) || !empty($procSteps)))
    <section class="w-full bg-white text-black py-24 px-6 md:px-12 lg:px-24 font-sans">
        <div class="max-w-[1300px] mx-auto flex flex-col items-center">
            @if(!empty($sProc['badge']))
            <div class="flex items-center gap-3 mb-6">
                <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full shadow-[0_0_12px_2px_rgba(190, 28, 42,0.6)]"></div>
                <h3 class="text-xs sm:text-sm font-bold tracking-[0.15em] text-gray-500 uppercase">{{ $sProc['badge'] }}</h3>
            </div>
            @endif

            @if(!empty($sProc['title']))
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-center mb-16 tracking-tight text-[#1f1f1f]">
                {{ $sProc['title'] }}
            </h2>
            @endif

            @if(!empty($procSteps))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 w-full max-w-[1200px] mx-auto">
                @foreach($procSteps as $step)
                <div class="flex flex-col bg-[#f8f9fa] hover:bg-[#BE1C2A] transition-colors duration-300 rounded-[20px] p-8 border border-gray-100 hover:border-transparent group cursor-pointer">
                    <div class="w-12 h-12 bg-[#3f3f46] rounded-[14px] flex items-center justify-center mb-8">
                        <span class="text-white text-base font-semibold">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h4 class="text-[18px] sm:text-[20px] font-semibold text-[#1f1f1f] group-hover:text-white transition-colors duration-300 mb-2.5 leading-snug">{{ $step['title'] ?? '' }}</h4>
                    <p class="text-gray-600 group-hover:text-white/90 transition-colors duration-300 text-[13.5px] sm:text-[14px] leading-relaxed">{{ $step['description'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 10: 5-STAR RATED, WORKS WITH COREUNITY (GLOBAL)  -->
    <!-- ======================================================== -->
    @include('partials.our_clients')

    <!-- ======================================================== -->
    <!-- SECTION 11: EDITORIAL SEO CONTENT                        -->
    <!-- ======================================================== -->
    @if(($sLong['is_active'] ?? true) && $hasText($sLong['content'] ?? null))
    @include('partials.editorial_seo_section', [
        'longContentSection' => (object) [
            'is_active' => true,
            'content_html' => $sLong['content'],
        ],
    ])
    @endif

    <!-- ======================================================== -->
    <!-- SECTION 12: DIGITAL STRATEGY DEVELOPMENT FAQS            -->
    <!-- ======================================================== -->
    @if(($sFaqs['is_active'] ?? true) && ($anyText($sFaqs, ['title', 'description']) || !empty($faqItems)))
    @include('partials.digital_strategy_faqs', [
        'faqSection' => (object) [
            'is_active' => true,
            'title' => $sFaqs['title'] ?? '',
            'description' => $sFaqs['description'] ?? '',
            'items' => $faqItems,
        ],
    ])
    @endif

</div>

<!-- Accordion Toggle Script -->
<script>
    function toggleSdAccordion(id) {
        const items = document.querySelectorAll('.sd-accordion-item');
        items.forEach(item => {
            const body = item.querySelector('.sd-acc-body');
            const icon = item.querySelector('.sd-acc-icon');

            if (item.id === id) {
                const isOpen = item.getAttribute('data-open') === 'true';
                if (isOpen) {
                    item.setAttribute('data-open', 'false');
                    if (body) body.classList.add('hidden');
                    if (icon) icon.textContent = '+';
                } else {
                    item.setAttribute('data-open', 'true');
                    if (body) body.classList.remove('hidden');
                    if (icon) icon.textContent = '−';
                }
            } else {
                item.setAttribute('data-open', 'false');
                if (body) body.classList.add('hidden');
                if (icon) icon.textContent = '+';
            }
        });
    }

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
