@extends('layouts.app')

@php
    $page = $page ?? \App\Models\Page::where('slug', 'industries')->first();
    $indSec = fn (string $key): array => $page instanceof \App\Models\Page
        ? $page->industriesSection($key)
        : (\App\Models\Page::defaultIndustriesSections()[$key] ?? []);

    $indHero = $indSec('hero');
    $indSoftware = $indSec('software');
    $indRep = $indSec('reputation');
    $indSteps = $indSec('steps');
    $indServices = $indSec('marketing_services');
    $indAffordable = $indSec('affordable');
    $indWhy = $indSec('why_choose');
    $indLong = $indSec('long_content');
    $indFaqs = $indSec('faqs');

    $repIcons = [
        ['color' => 'text-blue-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>'],
        ['color' => 'text-teal-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zm-4 0h-2v2h2V9z" clip-rule="evenodd"/>'],
        ['color' => 'text-emerald-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm11 1H6v8l4-2 4 2V6z" clip-rule="evenodd"/>'],
        ['color' => 'text-green-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>'],
        ['color' => 'text-teal-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v8a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm1 2v6h12V6H4zm2 9a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>'],
        ['color' => 'text-amber-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>'],
        ['color' => 'text-orange-600', 'viewBox' => '0 0 20 20', 'path' => '<path d="M14 6a4 4 0 01-4 4V8a2 2 0 10-2-2v2a4 4 0 014 4H8a4 4 0 01-4-4V6a4 4 0 014-4h2a4 4 0 014 4z"/>'],
        ['color' => 'text-blue-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm4 0h2v2h-2V5zm-4 4h2v2H7V9zm4 0h2v2h-2V9z" clip-rule="evenodd"/>'],
        ['color' => 'text-blue-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 011.314.437l1.5 3a1 1 0 01-.437 1.314l-1.599.8.441 4.195a1 1 0 01-.89 1.101l-7.382.738a1 1 0 01-1.098-.89L8.459 10.6 6.86 9.8a1 1 0 01-.437-1.314l1.5-3a1 1 0 011.314-.437l1.599.8L9 3a1 1 0 011-1z" clip-rule="evenodd"/>'],
        ['color' => 'text-teal-600', 'viewBox' => '0 0 20 20', 'path' => '<path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>'],
        ['color' => 'text-emerald-600', 'viewBox' => '0 0 24 24', 'path' => '<path d="M12 2C6.48 2 2 6.48 2 12c0 2.85 1.2 5.42 3.12 7.24l1.42-1.42C5.02 16.34 4 14.28 4 12c0-4.41 3.59-8 8-8s8 3.59 8 8c0 2.28-1.02 4.34-2.54 5.82l1.42 1.42C20.8 17.42 22 14.85 22 12c0-5.52-4.48-10-10-10zm-1 6v5.27l4.15 2.49.75-1.23-3.4-2.03V8h-1.5z"/>'],
        ['color' => 'text-teal-600', 'viewBox' => '0 0 20 20', 'path' => '<path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>'],
    ];

    $stepIcons = [
        '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
        '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h4l4 4 4-4h4c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-5.17 10.75L12 11.04l-2.83 1.71.75-3.22-2.5-2.16 3.3-.28L12 4.05l1.28 3.04 3.3.28-2.5 2.16.75 3.22z"/></svg>',
    ];

    $mktIcons = [
        '<path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm4 0h2v2h-2V5zm-4 4h2v2H7V9zm4 0h2v2h-2V9z" clip-rule="evenodd"/>',
        '<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>',
        '<path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>',
        '<path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>',
        '<path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>',
        '<path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zm-4 0h-2v2h2V9z" clip-rule="evenodd"/>',
        '<path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>',
        '<path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2zm0 6a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z" clip-rule="evenodd"/>',
        '<path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>',
    ];

    $affIcons = [
        '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>',
        '<rect x="3" y="4" width="18" height="14" rx="2"/><line x1="3" y1="8" x2="21" y2="8"/><circle cx="15" cy="13" r="2.5"/><path d="m17 15 2 2"/>',
        '<path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2h0a3.13 3.13 0 0 1 3 3.88Z"/>',
    ];
@endphp

@section('title', filled($page?->meta_title) ? $page->meta_title : 'Industries & Software Solutions | CoreUnity Solutions')
@section('meta_description', filled($page?->meta_description) ? $page->meta_description : 'Pay-for-performance software and digital marketing solutions for local businesses across every industry. No contracts needed, 100% done-for-you lead generation.')

@section('content')
<main class="w-full flex flex-col font-sans overflow-hidden bg-black text-white">

    <!-- 1. Hero Section -->
    @if($indHero['is_active'] ?? true)
    <section class="w-full text-white pt-32 sm:pt-36 md:pt-40 pb-16 md:pb-24 px-6 md:px-12 lg:px-20 relative overflow-hidden text-center"
             style="background: radial-gradient(ellipse 70% 50% at 50% 22%, rgba(130, 20, 30, 0.35) 0%, rgba(70, 10, 16, 0.22) 35%, rgba(15, 2, 4, 0.6) 70%, #000000 95%), #000000;">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[720px] h-[380px] bg-red-600/18 blur-[130px] rounded-full pointer-events-none"></div>
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[480px] h-[240px] bg-[#BE1C2A]/20 blur-[90px] rounded-full pointer-events-none"></div>

        <div class="max-w-[1000px] mx-auto relative z-10 flex flex-col items-center">
            <h1 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold text-white tracking-tight mb-2 drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
                {{ $indHero['title'] ?? '' }}
            </h1>
            <h2 class="text-xl sm:text-2xl md:text-[30px] lg:text-[32px] font-normal text-white tracking-tight mb-4 drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
                {{ $indHero['subtitle'] ?? '' }}
            </h2>
            <p class="text-xs sm:text-[13.5px] text-gray-300 max-w-[520px] mx-auto leading-relaxed mb-8">
                {{ $indHero['description'] ?? '' }}
            </p>
            @if(!empty($indHero['button_text']))
            <a href="{{ ($indHero['button_link'] ?? '') ?: '#proposal-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-medium text-xs sm:text-sm px-9 py-3.5 rounded-xl uppercase tracking-wider transition-all duration-200 shadow-[0_0_20px_rgba(190, 28, 42,0.4)] hover:scale-105">
                {{ $indHero['button_text'] }}
            </a>
            @endif
        </div>
    </section>

    <!-- 2. Breadcrumb Banner -->
    @if(!empty($indHero['banner_text']))
    <div class="w-full bg-[#BE1C2A] text-white py-3.5 px-6 text-center text-xs sm:text-sm font-semibold tracking-wide">
        {{ $indHero['banner_text'] }}
    </div>
    @endif
    @endif

    <!-- 3. Get My FREE Digital Marketing Proposal Form -->
    @include('partials.get_free_proposal_form')

    <!-- 4. All-in-One Software Solution for Local Businesses -->
    @if($indSoftware['is_active'] ?? true)
    <style>
        .industries-software-content p { font-size: 13px; color: #374151; line-height: 1.7; margin-bottom: 14px; }
        .industries-software-content ul { list-style: none; padding-left: 0; margin: 14px 0 18px; }
        .industries-software-content ol { list-style: decimal; padding-left: 1.25rem; margin: 14px 0 18px; }
        .industries-software-content li { font-size: 13px; color: #1f2937; font-weight: 500; margin-bottom: 9px; }
        .industries-software-content ul li { position: relative; padding-left: 22px; }
        .industries-software-content ul li::before { content: ''; position: absolute; left: 0; top: 3px; width: 13px; height: 13px; background: url("{{ asset('icon.png') }}") center/contain no-repeat; }
        .industries-software-content ol li::marker { color: #BE1C2A; }
    </style>
    <section class="w-full bg-white text-gray-900 py-14 sm:py-16 md:py-20 px-6 md:px-12 lg:px-20 font-sans">
        <div class="max-w-[1300px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col items-start text-left">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-gray-950 mb-5 leading-tight tracking-tight">
                    {!! \App\Models\CityPage::inlineHtml($indSoftware['title'] ?? '') !!}
                </h2>

                <div class="industries-software-content w-full mb-4">
                    {!! $indSoftware['content'] ?? '' !!}
                </div>

                @if(!empty($indSoftware['button_text']))
                <a href="{{ ($indSoftware['button_link'] ?? '') ?: '#proposal-form' }}"
                   class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-7 py-3 rounded-md uppercase tracking-wider transition-all duration-200 shadow-sm">
                    {{ $indSoftware['button_text'] }}
                </a>
                @endif
            </div>

            <div class="lg:col-span-6 flex justify-center items-center">
                <div class="relative w-full max-w-[620px] lg:max-w-[680px]">
                    <img src="{{ \App\Support\ImageUrl::resolve($indSoftware['image'] ?? null, 'mobile_image.png') }}" alt="Local Business Software" class="w-full h-auto object-contain select-none pointer-events-none scale-100 sm:scale-105 lg:scale-110" />
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 5. Testimonials (Global Section > Testimonials) -->
    @include('partials.testimonial_dark')

    <!-- 6. All-in-One Online Reputation Management Software -->
    @if($indRep['is_active'] ?? true)
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto text-center">
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-gray-950 tracking-tight mb-2">
                {{ $indRep['title'] ?? '' }}
            </h2>
            <p class="text-sm sm:text-[15px] italic font-normal text-[#BE1C2A] tracking-wide mb-12">
                {{ $indRep['subtitle'] ?? '' }}
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-[1240px] mx-auto text-left mb-12">
                @foreach($indRep['cards'] ?? [] as $card)
                @php $icon = $repIcons[$loop->index % count($repIcons)]; @endphp
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 min-h-[260px] sm:min-h-[290px] flex flex-col items-start justify-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm {{ $icon['color'] }} flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 fill-current" viewBox="{{ $icon['viewBox'] }}">{!! $icon['path'] !!}</svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-bold text-gray-950">{{ $card['title'] ?? '' }}</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] text-gray-600 leading-[1.8]">
                        {{ $card['description'] ?? '' }}
                    </p>
                </div>
                @endforeach
            </div>

            @if(!empty($indRep['button_text']))
            <a href="{{ ($indRep['button_link'] ?? '') ?: '#proposal-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md">
                {{ $indRep['button_text'] }}
            </a>
            @endif
        </div>
    </section>
    @endif

    <!-- 7. Get Started in 3 Easy Steps -->
    @if($indSteps['is_active'] ?? true)
    <section class="w-full bg-[#fbfbfb] text-gray-900 py-16 md:py-20 px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1100px] mx-auto text-center">
            <h3 class="text-2xl sm:text-3xl font-semibold text-gray-950 tracking-tight mb-2">
                {{ $indSteps['title'] ?? '' }}
            </h3>
            <p class="text-sm sm:text-[15px] italic text-gray-500 max-w-2xl mx-auto leading-relaxed mb-12">
                {{ $indSteps['subtitle'] ?? '' }}
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 text-left items-end">
                @foreach($indSteps['items'] ?? [] as $step)
                <div class="flex items-end gap-3.5">
                    <div class="flex flex-col items-center shrink-0">
                        <span class="text-lg font-bold text-[#BE1C2A] leading-none">{{ $loop->iteration }}</span>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-gray-800 mt-0.5 mb-2">STEP</span>
                        <div class="w-16 h-16 rounded-full bg-[#BE1C2A] text-white flex items-center justify-center shadow-sm overflow-hidden">
                            @if(!empty($step['icon']))
                                @php $isDefaultStepSvg = str_contains((string) $step['icon'], 'images/industries/step-'); @endphp
                                <img src="{{ \App\Support\ImageUrl::resolve($step['icon']) }}" alt="Step {{ $loop->iteration }}" class="{{ $isDefaultStepSvg ? 'w-full h-full object-cover' : 'w-9 h-9 object-contain' }}" />
                            @else
                                {!! $stepIcons[$loop->index % count($stepIcons)] !!}
                            @endif
                        </div>
                    </div>
                    <div class="flex-1 bg-[#e8e8e8] rounded-md px-5 py-4 min-h-[64px] flex items-center text-xs sm:text-[13px] font-normal text-gray-800 leading-snug">
                        {{ $step['description'] ?? '' }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 8. Thrive Local's Pay-for-Performance Software & Small Business Marketing Services -->
    @if($indServices['is_active'] ?? true)
    <section class="w-full bg-white text-gray-900 py-16 md:py-24 px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto text-center">
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-gray-950 tracking-tight mb-2 max-w-4xl mx-auto leading-tight">
                {!! nl2br(e($indServices['title'] ?? '')) !!}
            </h2>
            <p class="text-sm sm:text-[15px] italic font-normal text-[#BE1C2A] tracking-wide mb-12">
                {{ $indServices['subtitle'] ?? '' }}
            </p>

            @php $mktCount = count($indServices['cards'] ?? []); @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left mb-12">
                @foreach($indServices['cards'] ?? [] as $card)
                @php $isCenteredLast = ($mktCount % 3 === 1 && $loop->last); @endphp
                <div class="bg-red-50/40 border border-red-200/60 rounded-xl p-6 shadow-sm flex flex-col justify-between {{ $isCenteredLast ? 'md:col-start-1 lg:col-start-2' : '' }}">
                    <div>
                        <h4 class="text-sm sm:text-base font-bold text-[#BE1C2A] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 20 20">{!! $mktIcons[$loop->index % count($mktIcons)] !!}</svg>
                            <span>{{ $card['title'] ?? '' }}</span>
                        </h4>
                        <p class="text-xs sm:text-[13px] text-gray-700 leading-relaxed">
                            {{ $card['description'] ?? '' }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            @if(!empty($indServices['button_text']))
            <a href="{{ ($indServices['button_link'] ?? '') ?: '#proposal-form' }}"
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-md uppercase tracking-wider transition-all duration-200 shadow-md">
                {{ $indServices['button_text'] }}
            </a>
            @endif
        </div>
    </section>
    @endif

    <!-- 9. Affordable Marketing Services for Small Business -->
    @if($indAffordable['is_active'] ?? true)
    <section class="w-full bg-white text-gray-900 py-20 px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto text-center">
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-gray-950 tracking-tight mb-2">
                {{ $indAffordable['title'] ?? '' }}
            </h2>
            <p class="text-sm sm:text-[15px] italic font-normal text-[#BE1C2A] mb-3">
                {{ $indAffordable['subtitle'] ?? '' }}
            </p>
            <p class="text-xs sm:text-[13.5px] text-gray-500 max-w-5xl mx-auto leading-relaxed mb-12">
                {!! nl2br(e($indAffordable['description'] ?? '')) !!}
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-[1140px] mx-auto text-left">
                @foreach($indAffordable['cards'] ?? [] as $card)
                <div class="bg-[#f6f6f6] border border-gray-200/70 rounded-xl p-6 sm:p-8 flex flex-col">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-10 h-10 rounded-full bg-white shadow-sm text-[#BE1C2A] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $affIcons[$loop->index % count($affIcons)] !!}</svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">{{ $card['title'] ?? '' }}</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] text-gray-600 leading-[1.8]">
                        {{ $card['description'] ?? '' }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 10. Why Choose Thrive Local -->
    @if($indWhy['is_active'] ?? true)
    @include('partials.why_choose_coreunity', [
        'heading' => $indWhy['heading'] ?? '',
        'subtitle' => $indWhy['subtitle'] ?? '',
        'subtitleItalic' => true,
        'description' => nl2br(e($indWhy['description'] ?? '')),
        'closingLine' => $indWhy['closing_line'] ?? '',
        'cards' => $indWhy['cards'] ?? [],
        'buttonText' => $indWhy['button_text'] ?? 'BUILD MY DIGITAL SUCCESS',
        'buttonLink' => $indWhy['button_link'] ?? '#proposal-form',
    ])
    @endif

    <!-- 11. Editorial SEO Content Section -->
    @include('partials.editorial_seo_section', [
        'longContentSection' => (object) [
            'is_active' => $indLong['is_active'] ?? true,
            'content_html' => $indLong['content'] ?? \App\Models\LongContentSection::defaultContentHtml(),
        ],
    ])

    <!-- 12. Digital Strategy Development FAQs Section -->
    @include('partials.digital_strategy_faqs', [
        'faqSection' => (object) [
            'is_active' => $indFaqs['is_active'] ?? true,
            'title' => $indFaqs['title'] ?? null,
            'description' => $indFaqs['description'] ?? null,
            'items' => $indFaqs['items'] ?? [],
        ],
    ])

</main>
@endsection
