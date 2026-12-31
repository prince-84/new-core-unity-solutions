@extends('layouts.app')

@section('title', ($caseStudy?->meta_title ?: ($caseStudy?->title ?: 'Case Study Detail | CoreUnity Solutions Dubai')))
@section('meta_description', ($caseStudy?->meta_description ?: 'Stories of strategy, creativity, and measurable impact. Explore CoreUnity Solutions digital marketing case studies.'))
@include('partials.page_schema', [
    'kind' => 'inner',
    'pageType' => 'WebPage',
    'title' => ($caseStudy?->meta_title ?: ($caseStudy?->title ?: 'Case Study Detail | CoreUnity Solutions Dubai')),
    'breadcrumbs' => [
        ['name' => 'Home', 'item' => rtrim(url('/'), '/') . '/'],
        ['name' => 'Case Studies', 'item' => rtrim(url('/case-study'), '/')],
        ['name' => ($caseStudy?->title ?: 'Case Study'), 'item' => rtrim(url()->current(), '/')],
    ],
])

@section('content')
@php
    $hero = $caseStudy?->detailSection('hero', []) ?? [];
    $heroActive = ($hero['is_active'] ?? true) !== false;
    $heroBadge = trim((string) ($hero['badge'] ?? ''));
    $heroTitle = trim((string) ($hero['title'] ?? ''));
    $heroSubtitle = trim((string) ($hero['subtitle'] ?? ''));
    $hasHeroContent = $heroBadge !== '' || $heroTitle !== '' || $heroSubtitle !== '';

    $contentSec = $caseStudy?->detailSection('content', []) ?? [];
    $contentActive = ($contentSec['is_active'] ?? true) !== false;
    $contentImage = trim((string) ($contentSec['image'] ?? ''));
    $contentBody = trim((string) ($contentSec['body'] ?? ''));
    $hasContent = $contentImage !== '' || $contentBody !== '';

    $cta = $caseStudy?->detailSection('cta', []) ?? [];
    $ctaActive = ($cta['is_active'] ?? true) !== false;
    $ctaTitle = trim((string) ($cta['title'] ?? ''));
    $ctaSubtitle = trim((string) ($cta['subtitle'] ?? ''));
    $ctaButtonText = trim((string) ($cta['button_text'] ?? ''));
    $ctaButtonLink = trim((string) ($cta['button_link'] ?? '/contact'));
    $hasCta = $ctaTitle !== '' || $ctaSubtitle !== '' || $ctaButtonText !== '';

    $longContent = $caseStudy?->detailSection('long_content', []) ?? [];
    $longActive = ($longContent['is_active'] ?? true) !== false;
    $longTitle = trim((string) ($longContent['title'] ?? ''));
    $longBody = trim((string) ($longContent['content'] ?? ''));
    $hasLongContent = $longTitle !== '' || $longBody !== '';

    $faqs = $caseStudy?->detailSection('faqs', []) ?? [];
    $faqsActive = ($faqs['is_active'] ?? true) !== false;
    $faqsTitle = trim((string) ($faqs['title'] ?? ''));
    $faqsSubtitle = trim((string) ($faqs['subtitle'] ?? ''));
    $faqItems = array_values(array_filter(is_array($faqs['items'] ?? null) ? $faqs['items'] : [], fn ($i) => !empty($i['question']) || !empty($i['answer'])));
    $hasFaqs = !empty($faqItems);
    $faqColSize = $hasFaqs ? (int) ceil(count($faqItems) / 2) : 0;
    $faqCols = $faqColSize > 0 ? array_chunk($faqItems, $faqColSize) : [];
@endphp

<div class="bg-black text-white relative flex flex-col font-sans min-h-screen overflow-x-clip">

    <!-- Atmospheric Red Radial Glow for Hero -->
    <div
        class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[550px] pointer-events-none z-0"
        style="background: radial-gradient(circle at top center, rgba(160, 20, 25, 0.45) 0%, transparent 65%); filter: blur(55px);">
    </div>

    @if($heroActive && $hasHeroContent)
    <!-- Section 1: Hero Section -->
    <main class="flex flex-col items-center justify-center relative z-10 px-4 pt-36 md:pt-44 pb-20 md:pb-28 text-center">

        @if($heroBadge !== '')
        <!-- Top Pill Badge -->
        <div class="flex items-center justify-center gap-2.5 mb-6">
            <div class="relative flex items-center justify-center">
                <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full"></div>
                <div class="absolute w-2.5 h-2.5 bg-[#BE1C2A] rounded-full animate-ping opacity-75"></div>
            </div>
            <span class="text-sm md:text-base font-medium tracking-wide text-white">
                {{ $heroBadge }}
            </span>
        </div>
        @endif

        @if($heroTitle !== '')
        <!-- Main Heading -->
        <h1 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold text-white tracking-tight leading-[1.2] max-w-4xl mx-auto mb-6">
            {!! nl2br(e($heroTitle)) !!}
        </h1>
        @endif

        @if($heroSubtitle !== '')
        <!-- Sub-description -->
        <p class="text-gray-300 text-sm sm:text-base md:text-lg lg:text-[19px] max-w-3xl mx-auto leading-relaxed font-light">
            {!! nl2br(e($heroSubtitle)) !!}
        </p>
        @endif

    </main>
    @endif

    @if($contentActive && $hasContent)
    <!-- Section 2: Main Case Study Detail 2-Column Content -->
    <section class="bg-white text-black py-16 md:py-20 px-4 sm:px-8 md:px-12 lg:px-20 relative z-20 {{ ($heroActive && $hasHeroContent) ? '-mt-10' : 'pt-32' }} overflow-x-clip font-sans">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- Left Column: Case Study Details -->
            <div class="lg:col-span-2 space-y-10 text-left">

                @if($contentImage !== '')
                <!-- Featured Image -->
                <div class="w-full h-[300px] md:h-[400px] rounded-2xl overflow-hidden relative shadow-lg">
                    <img
                        src="{{ \App\Support\ImageUrl::resolve($contentImage, 'cs_image.png') }}"
                        alt="{{ $caseStudy?->title ?? 'Case Study Featured Image' }}"
                        class="w-full h-full object-cover"
                    />
                </div>
                @endif

                @if($contentBody !== '')
                <div class="long-content case-study-rich-body text-gray-600 leading-relaxed">
                    {!! \App\Models\CaseStudy::richHtml($contentBody) !!}
                </div>
                @endif

                @include('partials.case_study_share')

            </div>

            <!-- Right Column: Sidebar -->
            @include('partials.case_study_sidebar')

        </div>
    </section>
    @endif

    @if($ctaActive && $hasCta)
    <!-- Section 3: Red CTA Strip -->
    <div class="w-full bg-[#BE1C2A] py-10 sm:py-12 px-6 sm:px-12 md:px-16 lg:px-20 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl relative z-20">
        <div class="text-white text-center md:text-left">
            @if($ctaTitle !== '')
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-white tracking-tight leading-tight">{{ $ctaTitle }}</h2>
            @endif
            @if($ctaSubtitle !== '')
            <p class="text-white/90 text-sm sm:text-base font-normal mt-1.5">{{ $ctaSubtitle }}</p>
            @endif
        </div>

        @if($ctaButtonText !== '')
        <a href="{{ url($ctaButtonLink !== '' ? $ctaButtonLink : '/contact') }}" class="bg-white hover:bg-gray-50 text-[#BE1C2A] px-8 py-3.5 rounded-xl font-bold transition-all shadow-md flex items-center justify-center gap-2 whitespace-nowrap text-sm sm:text-[15px] no-underline cursor-pointer">
            <span>{{ $ctaButtonText }}</span>
            <span class="text-lg leading-none">&rarr;</span>
        </a>
        @endif
    </div>
    @endif

    <!-- Section 4: Amazing Software Services (Testimonial Dark - Global) -->
    @include('partials.testimonial_dark')

    @if($longActive && $longBody !== '')
    <!-- Section 5: Long Content -->
    <section class="w-full bg-white text-gray-900 py-12 sm:py-16 md:py-20 px-4 sm:px-6 md:px-12 font-sans relative z-10 border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto text-left">
            <div class="max-w-[920px] long-content">
                {!! \App\Models\CaseStudy::richHtml($longBody) !!}
            </div>
        </div>
    </section>
    @endif

    @if($faqsActive && $hasFaqs)
    @php
        $csFaqModel = new \App\Models\FaqSection([
            'title' => $faqsTitle,
            'description' => $faqsSubtitle,
            'items' => $faqItems,
            'is_active' => true,
        ]);
    @endphp
    @include('partials.digital_strategy_faqs', ['faqSection' => $csFaqModel])
    @endif

</div>
@endsection

@push('scripts')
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
@endpush
