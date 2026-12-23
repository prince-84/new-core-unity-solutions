@extends('layouts.app')

@php
    $industryPage = $industryPage ?? \App\Models\IndustryPage::where('slug', 'detail')->first();
    $sec = fn (string $key): array => $industryPage instanceof \App\Models\IndustryPage
        ? $industryPage->detailSection($key)
        : (\App\Models\IndustryPage::defaultDetailSections()[$key] ?? []);

    $dHero = $sec('hero');
    $dLocal = $sec('local_software');
    $dStrip = $sec('trust_strip');
    $dAll = $sec('all_in_one');
    $savedPlatformFeatures = is_array($industryPage?->detail_sections['platform_features'] ?? null)
        ? $industryPage->detail_sections['platform_features']
        : null;
    $dFeatures = $savedPlatformFeatures !== null
        ? array_merge(['is_active' => true], $savedPlatformFeatures)
        : (array_filter([
            'is_active' => $dAll['is_active'] ?? true,
            'title' => $dAll['features_title'] ?? null,
            'subtitle' => $dAll['features_subtitle'] ?? null,
            'features_list' => $dAll['features_list'] ?? null,
            'button_text' => $dAll['button_text'] ?? null,
            'button_link' => $dAll['button_link'] ?? null,
        ], fn ($v) => $v !== null) ?: $sec('platform_features'));
    $dRed = $sec('red_cta');
    $dWhy = $sec('why_needed');
    $dComp = $sec('comparison');
    $dSteps = $sec('feedback_steps');
    $dWhyChoose = $sec('why_choose');
    $dLong = $sec('long_content');
    $dFaqs = $sec('faqs');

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

    $dStripItems = $nonEmpty($dStrip['items'] ?? [], ['value', 'label']);
    $dAllFeatures = $nonEmpty($dFeatures['features_list'] ?? [], ['text']);
    $dWhyCards = $nonEmpty($dWhy['cards'] ?? [], ['title', 'description']);
    $dCompRows = $nonEmpty($dComp['rows'] ?? [], ['title', 'content', 'image']);
    $dFeedbackSteps = $nonEmpty($dSteps['steps'] ?? [], ['label', 'description']);
    $dWhyChooseCards = $nonEmpty($dWhyChoose['cards'] ?? [], ['title', 'description']);
    $dFaqItems = $nonEmpty($dFaqs['items'] ?? [], ['question', 'answer']);

    $whyIcons = [
        '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>',
        '<path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>',
        '<path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>',
        '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>',
    ];
@endphp

@section('title', filled($industryPage?->meta_title) ? $industryPage->meta_title : 'Reputation Management Software | CoreUnity Solutions')
@section('meta_description', filled($industryPage?->meta_description) ? $industryPage->meta_description : 'Gain actionable insights and enhance your customer experience with CoreUnity Local Reputation Management Software.')

@section('content')
<main class="w-full flex flex-col font-sans overflow-hidden bg-black text-white">

    <!-- 1. Hero Section -->
    @if(($dHero['is_active'] ?? true) && $anyText($dHero, ['title', 'subtitle', 'button_text', 'banner_text']))
    <section class="w-full text-white pt-32 sm:pt-36 md:pt-40 pb-16 md:pb-24 px-6 md:px-12 lg:px-20 relative overflow-hidden text-center"
             style="background: radial-gradient(ellipse 70% 50% at 50% 22%, rgba(130, 20, 30, 0.35) 0%, rgba(70, 10, 16, 0.22) 35%, rgba(15, 2, 4, 0.6) 70%, #000000 95%), #000000;">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[720px] h-[380px] bg-red-600/18 blur-[130px] rounded-full pointer-events-none"></div>
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[480px] h-[240px] bg-[#BE1C2A]/20 blur-[90px] rounded-full pointer-events-none"></div>

        <div class="max-w-[1000px] mx-auto relative z-10 flex flex-col items-center">
            <h1 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold text-white tracking-tight mb-3 drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
                {{ $dHero['title'] ?? '' }}
            </h1>
            <p class="text-gray-300 text-sm sm:text-base md:text-lg lg:text-[19px] max-w-lg mx-auto leading-relaxed mb-8 font-light">
                {!! nl2br(e($dHero['subtitle'] ?? '')) !!}
            </p>
            @if(!empty($dHero['button_text']))
            <a href="{{ ($dHero['button_link'] ?? '') ?: '#demo-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-medium text-xs sm:text-sm px-9 py-3.5 rounded-xl uppercase tracking-wider transition-all duration-200 shadow-[0_0_20px_rgba(190, 28, 42,0.4)] hover:scale-105">
                {{ $dHero['button_text'] }}
            </a>
            @endif
        </div>
    </section>

    <!-- 2. Breadcrumb Banner -->
    @if(!empty($dHero['banner_text']))
    <div class="w-full bg-[#BE1C2A] text-white py-3.5 px-6 text-center text-xs sm:text-sm font-semibold tracking-wide">
        {{ $dHero['banner_text'] }}
    </div>
    @endif
    @endif

    <!-- 3. Local Reputation Software Section -->
    @if(($dLocal['is_active'] ?? true) && ($anyText($dLocal, ['title', 'subtitle', 'content', 'button_text']) || !empty($dLocal['image'])))
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1240px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-7 flex flex-col items-start text-left">
                <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-gray-950 mb-2 leading-tight tracking-tight">
                    {!! \App\Models\CityPage::inlineHtml($dLocal['title'] ?? '') !!}
                </h2>
                @if(!empty($dLocal['subtitle']))
                <h3 class="text-sm sm:text-[15px] font-normal text-[#BE1C2A] mb-6 tracking-wide">
                    {{ $dLocal['subtitle'] }}
                </h3>
                @endif

                <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 text-xs sm:text-sm text-gray-700 leading-relaxed font-normal mb-8">
                    {!! \App\Models\IndustryPage::richHtml($dLocal['content'] ?? '') !!}
                </div>

                @if(!empty($dLocal['button_text']))
                <a href="{{ ($dLocal['button_link'] ?? '') ?: '#demo-form' }}"
                   class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md hover:scale-105">
                    {{ $dLocal['button_text'] }}
                </a>
                @endif
            </div>

            @if(!empty($dLocal['image']))
            <div class="lg:col-span-5 flex justify-center items-center">
                <div class="relative w-full max-w-[460px] rounded-2xl md:rounded-3xl overflow-hidden shadow-2xl bg-gray-100 border border-gray-200/80">
                    <img src="{{ \App\Support\ImageUrl::resolve($dLocal['image']) }}"
                         alt="{{ $dLocal['subtitle'] ?? 'Local Reputation Software' }}"
                         class="w-full h-auto object-cover object-center select-none" />
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 4. Review & Trust Badges Strip -->
    @if(($dStrip['is_active'] ?? true) && !empty($dStripItems))
    <section class="w-full bg-white border-t border-b border-gray-200/70 py-6 px-6">
        <div class="max-w-[1240px] mx-auto flex flex-wrap items-center justify-center sm:justify-around gap-6 text-xs sm:text-sm font-semibold text-gray-800">
            @foreach($dStripItems as $badge)
            <div class="flex items-center gap-2">
                @if(!empty($badge['show_stars']))
                <span class="text-[#BE1C2A] text-base leading-none">★★★★★</span>
                @endif
                <span class="text-gray-900 font-bold">{{ $badge['value'] ?? '' }}</span>
                <span class="text-gray-600">{{ $badge['label'] ?? '' }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 5. GET MY FREE PROPOSAL FORM (GLOBAL SHARED COMPONENT) -->
    <div id="demo-form">
        @include('partials.get_free_proposal_form')
    </div>

    <!-- 6. Your All-in-One Business Reputation Management Software -->
    @if(($dAll['is_active'] ?? true) && ($anyText($dAll, ['title', 'subtitle', 'content']) || !empty($dAll['image'])))
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1240px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                @if(!empty($dAll['image']))
                <div class="lg:col-span-5 flex justify-center items-center order-2 lg:order-1">
                    <div class="relative w-full max-w-[440px] rounded-2xl overflow-hidden shadow-2xl bg-gray-100 border border-gray-200/80">
                        <img src="{{ \App\Support\ImageUrl::resolve($dAll['image']) }}"
                             alt="All-in-One Business Reputation Management"
                             class="w-full h-auto object-cover object-center select-none" />
                    </div>
                </div>
                @endif

                <div class="lg:col-span-7 flex flex-col items-start text-left order-1 lg:order-2">
                    <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-gray-950 mb-2 leading-tight tracking-tight">
                        {!! \App\Models\CityPage::inlineHtml($dAll['title'] ?? '') !!}
                    </h2>
                    @if(!empty($dAll['subtitle']))
                    <h3 class="text-sm sm:text-[15px] font-normal text-[#BE1C2A] mb-6 tracking-wide">
                        {{ $dAll['subtitle'] }}
                    </h3>
                    @endif

                    <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 text-xs sm:text-sm text-gray-700 leading-relaxed font-normal">
                        {!! \App\Models\IndustryPage::richHtml($dAll['content'] ?? '') !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 6b. Platform Features Section -->
    @if(($dFeatures['is_active'] ?? true) && ($anyText($dFeatures, ['title', 'subtitle', 'button_text']) || !empty($dAllFeatures)))
    <section class="w-full bg-white text-gray-900 border-t border-gray-200/80 py-14 md:py-20 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1240px] mx-auto">
            @if(!empty($dFeatures['title']))
            <h3 class="text-xl sm:text-2xl font-semibold text-gray-950 mb-2 tracking-tight text-center">
                {{ $dFeatures['title'] }}
            </h3>
            @endif
            @if(!empty($dFeatures['subtitle']))
            <p class="text-xs sm:text-sm text-[#BE1C2A] mb-8 text-center">
                {{ $dFeatures['subtitle'] }}
            </p>
            @endif

            @if(!empty($dAllFeatures))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto mb-10">
                @foreach($dAllFeatures as $feat)
                <div class="flex items-center gap-3 bg-[#f8f9fa] border border-gray-200/70 rounded-lg px-4 py-3 text-xs sm:text-sm text-gray-800 font-medium">
                    <span class="text-[#BE1C2A] font-bold">✓</span>
                    <span>{{ is_array($feat) ? ($feat['text'] ?? '') : $feat }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if(!empty($dFeatures['button_text']))
            <div class="text-center">
                <a href="{{ ($dFeatures['button_link'] ?? '') ?: '#demo-form' }}"
                   class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md hover:scale-105">
                    {{ $dFeatures['button_text'] }}
                </a>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 7. Protect Your Online Identity (Red Banner) -->
    @if(($dRed['is_active'] ?? true) && ($anyText($dRed, ['title', 'content', 'button_text']) || !empty($dRed['bullets'])))
    <style>
        .detail-red-cta-content ul { list-style: disc; padding-left: 1.25rem; margin-bottom: 2rem; }
        .detail-red-cta-content ol { list-style: decimal; padding-left: 1.25rem; margin-bottom: 2rem; }
        .detail-red-cta-content li { font-size: 14px; line-height: 1.65; color: rgba(255,255,255,0.95); margin-bottom: 1.15rem; }
        .detail-red-cta-content p { font-size: 14px; line-height: 1.65; color: rgba(255,255,255,0.95); margin: 0; }
    </style>
    <section class="w-full bg-[#BE1C2A] text-white py-16 md:py-20 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1240px] mx-auto flex flex-col items-start text-left">
            <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold leading-tight tracking-tight mb-8">
                {!! nl2br(e($dRed['title'] ?? '')) !!}
            </h2>

            @if(!empty($dRed['content']))
            <div class="detail-red-cta-content w-full">
                {!! \App\Models\IndustryPage::richHtml($dRed['content']) !!}
            </div>
            @elseif(!empty($dRed['bullets']))
            <ul class="space-y-5 text-xs sm:text-sm text-white/95 leading-relaxed font-normal mb-8">
                @foreach($dRed['bullets'] as $b)
                <li class="flex items-start gap-3">
                    <span class="text-white text-base leading-none mt-0.5">•</span>
                    <span>{{ is_array($b) ? ($b['text'] ?? '') : $b }}</span>
                </li>
                @endforeach
            </ul>
            @endif

            @if(!empty($dRed['button_text']))
            <a href="{{ ($dRed['button_link'] ?? '') ?: '#demo-form' }}"
               class="inline-block bg-white hover:bg-gray-100 text-gray-900 font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-lg hover:scale-105">
                {{ $dRed['button_text'] }}
            </a>
            @endif
        </div>
    </section>
    @endif

    <!-- 8. Why Your Business Needs Reputation Management Platform -->
    @if(($dWhy['is_active'] ?? true) && ($anyText($dWhy, ['title', 'subtitle', 'description', 'button_text']) || !empty($dWhyCards)))
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1240px] mx-auto text-center">
            <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-gray-950 mb-2 tracking-tight">
                {{ $dWhy['title'] ?? '' }}
            </h2>
            @if(!empty($dWhy['subtitle']))
            <h3 class="text-sm sm:text-base font-normal text-[#BE1C2A] mb-4 tracking-wide">
                {{ $dWhy['subtitle'] }}
            </h3>
            @endif
            @if(!empty($dWhy['description']))
            <p class="text-xs sm:text-[13px] text-gray-500 max-w-[1080px] mx-auto leading-relaxed mb-10">
                {!! nl2br(e($dWhy['description'])) !!}
            </p>
            @endif

            @if(!empty($dWhyCards))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto mb-10 text-left">
                @foreach($dWhyCards as $card)
                <div class="bg-[#f8f9fa] border border-gray-200/80 rounded-2xl p-6 sm:p-8 flex flex-col items-start shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-lg bg-gray-200/70 flex items-center justify-center mb-4 text-[#BE1C2A]">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">{!! $whyIcons[$loop->index % count($whyIcons)] !!}</svg>
                    </div>
                    <h4 class="text-base sm:text-lg font-bold text-gray-950 mb-3">{{ $card['title'] ?? '' }}</h4>
                    <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed font-normal">
                        {{ $card['description'] ?? '' }}
                    </p>
                </div>
                @endforeach
            </div>
            @endif

            @if(!empty($dWhy['button_text']))
            <div class="text-center pt-2">
                <a href="{{ ($dWhy['button_link'] ?? '') ?: '#demo-form' }}"
                   class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md hover:scale-105">
                    {{ $dWhy['button_text'] }}
                </a>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 9. Why Our Reputation Management Software Is Better Than the Rest -->
    @if(($dComp['is_active'] ?? true) && ($anyText($dComp, ['title', 'subtitle', 'description', 'button_text']) || !empty($dCompRows)))
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1240px] mx-auto">
            <div class="max-w-[1040px] mx-auto text-center mb-16 md:mb-20">
                <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-semibold text-gray-950 mb-3 tracking-tight">
                    {!! nl2br(e($dComp['title'] ?? '')) !!}
                </h2>
                @if(!empty($dComp['subtitle']))
                <h3 class="text-sm sm:text-base font-normal text-gray-500 mb-6 tracking-wide">
                    {{ $dComp['subtitle'] }}
                </h3>
                @endif
                @if(!empty($dComp['description']))
                <div class="space-y-4 text-left text-xs sm:text-[13.5px] text-gray-500 leading-relaxed font-normal">
                    {!! nl2br(e($dComp['description'])) !!}
                </div>
                @endif
            </div>

            @if(!empty($dCompRows))
            <div class="space-y-16 md:space-y-24 mb-14">
                @foreach($dCompRows as $row)
                @php $imageLeft = ($loop->index % 2 === 1); @endphp
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                    <div class="lg:col-span-6 flex flex-col items-start text-left {{ $imageLeft ? 'lg:order-2' : '' }}">
                        @if(!empty($row['title']))
                        <span class="inline-block bg-[#FDECEE] text-[#BE1C2A] text-xs sm:text-[13px] font-medium px-4 py-1.5 rounded-md mb-4">
                            {{ $row['title'] }}
                        </span>
                        @endif
                        <div class="[&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:mt-3 [&_ul]:space-y-1.5 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:mt-3 [&_ol]:space-y-1.5 text-[13px] sm:text-sm text-gray-600 leading-relaxed font-normal">
                            {!! \App\Models\IndustryPage::richHtml($row['content'] ?? '') !!}
                        </div>
                    </div>
                    @if(!empty($row['image']))
                    <div class="lg:col-span-6 flex justify-center {{ $imageLeft ? 'lg:order-1' : '' }}">
                        <img src="{{ \App\Support\ImageUrl::resolve($row['image']) }}"
                             alt="{{ $row['title'] ?? 'Feature Mockup' }}"
                             class="w-full max-w-[520px] h-auto object-contain" />
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            @if(!empty($dComp['button_text']))
            <div class="text-center">
                <a href="{{ ($dComp['button_link'] ?? '') ?: '#demo-form' }}"
                   class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md hover:scale-105">
                    {{ $dComp['button_text'] }}
                </a>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 10. We Analyze and Manage Your Customer Feedback (4 Steps) -->
    @if(($dSteps['is_active'] ?? true) && ($anyText($dSteps, ['title', 'subtitle', 'intro_text', 'outro_text', 'button_text']) || !empty($dFeedbackSteps)))
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1060px] mx-auto text-center">
            @if(!empty($dSteps['title']))
            <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-bold text-gray-950 mb-3 leading-tight tracking-tight">
                {!! nl2br(e($dSteps['title'])) !!}
            </h2>
            @endif
            @if(!empty($dSteps['subtitle']))
            <p class="text-xs sm:text-sm text-gray-600 mb-10">
                {{ $dSteps['subtitle'] }}
            </p>
            @endif

            @if($hasText($dSteps['intro_text'] ?? null))
            <div class="text-left [&_p]:mb-3 [&_p:last-child]:mb-0 text-xs sm:text-[13px] text-gray-600 leading-relaxed mb-10">
                {!! \App\Models\IndustryPage::richHtml($dSteps['intro_text']) !!}
            </div>
            @endif

            @if(!empty($dFeedbackSteps))
            <div class="relative mb-10">
                <div class="hidden lg:block absolute top-6 left-[12.5%] right-[12.5%] h-1.5 bg-[#BE1C2A] z-0"></div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 relative z-10">
                    @foreach($dFeedbackSteps as $step)
                    @php $isRedStep = $loop->odd; @endphp
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full {{ $isRedStep ? 'bg-[#BE1C2A]' : 'bg-[#18181B]' }} text-white font-bold text-sm flex items-center justify-center mb-5 ring-4 ring-white shadow-sm">
                            0{{ $loop->iteration }}
                        </div>
                        <div class="w-full flex-1 bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm flex flex-col text-left">
                            <div class="{{ $isRedStep ? 'bg-[#BE1C2A]' : 'bg-[#18181B]' }} text-white font-bold text-xs sm:text-[13px] uppercase tracking-wider py-3 px-4 text-center">
                                {{ $step['label'] ?? '' }}
                            </div>
                            <div class="p-5 text-xs text-gray-600 leading-relaxed flex-1">
                                {!! nl2br(e($step['description'] ?? '')) !!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($hasText($dSteps['outro_text'] ?? null))
            <div class="text-left [&_p]:mb-3 [&_p:last-child]:mb-0 text-xs sm:text-[13px] text-gray-600 leading-relaxed mb-10">
                {!! \App\Models\IndustryPage::richHtml($dSteps['outro_text']) !!}
            </div>
            @endif

            @if(!empty($dSteps['button_text']))
            <a href="{{ ($dSteps['button_link'] ?? '') ?: '#demo-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md hover:scale-105">
                {{ $dSteps['button_text'] }}
            </a>
            @endif
        </div>
    </section>
    @endif

    <!-- 11. Why Choose CoreUnity -->
    @if(($dWhyChoose['is_active'] ?? true) && ($anyText($dWhyChoose, ['heading', 'subtitle', 'description', 'button_text']) || !empty($dWhyChooseCards)))
    @include('partials.why_choose_coreunity', [
        'heading' => $dWhyChoose['heading'] ?? '',
        'subtitle' => $dWhyChoose['subtitle'] ?? '',
        'description' => nl2br(e($dWhyChoose['description'] ?? '')),
        'cards' => $dWhyChooseCards,
        'buttonText' => $dWhyChoose['button_text'] ?? '',
        'buttonLink' => $dWhyChoose['button_link'] ?? '#proposal-form',
    ])
    @endif

    <!-- 12. Editorial SEO / Long Content Section -->
    @if(($dLong['is_active'] ?? true) && ($hasText($dLong['content'] ?? null) || ($industryPage?->slug ?? 'detail') === 'detail'))
    @include('partials.editorial_seo_section', [
        'longContentSection' => (object) [
            'is_active' => true,
            'content_html' => $hasText($dLong['content'] ?? null)
                ? $dLong['content']
                : \App\Models\LongContentSection::defaultContentHtml(),
        ],
    ])
    @endif

    <!-- 13. Digital Strategy Development FAQs Section -->
    @if(($dFaqs['is_active'] ?? true) && ($anyText($dFaqs, ['title', 'description']) || !empty($dFaqItems)))
    @include('partials.digital_strategy_faqs', [
        'faqSection' => (object) [
            'is_active' => $dFaqs['is_active'] ?? true,
            'title' => $dFaqs['title'] ?? '',
            'description' => $dFaqs['description'] ?? '',
            'items' => $dFaqItems,
        ],
    ])
    @endif

</main>
@endsection
