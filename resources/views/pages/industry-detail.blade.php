@extends('layouts.app')

@php
    $indHero = $industryPage->section('hero');
    $indRoi = $industryPage->section('roi');
    $indCta = $industryPage->section('cta');
    $indStats = $industryPage->section('stats');
    $indProcess = $industryPage->section('process');

    $hasText = fn ($v): bool => is_string($v) && trim(str_replace(['&nbsp;', "\xC2\xA0"], ' ', strip_tags($v))) !== '';
@endphp

@section('title', filled($industryPage->meta_title) ? $industryPage->meta_title : ($industryPage->title . ' | CoreUnity Solutions'))
@section('meta_description', filled($industryPage->meta_description) ? $industryPage->meta_description : ('Expert ' . $industryPage->title . ' digital solutions by CoreUnity Solutions.'))

@section('content')
<div class="bg-[#050505] text-white relative flex flex-col font-sans min-h-screen w-full max-w-full overflow-x-hidden">

    <!-- Hero Section Container -->
    @if($indHero['is_active'] ?? true)
    <main class="flex-1 flex flex-col relative z-10 pt-32 pb-24 px-4 sm:px-6 lg:px-24 overflow-hidden w-full max-w-full">
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-[800px] h-[500px] pointer-events-none z-0"
            style="background: radial-gradient(circle at top center, rgba(160, 20, 25, 0.35) 0%, transparent 65%); filter: blur(50px);">
        </div>

        <div class="max-w-[1300px] mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-12 items-center relative z-10 mt-6 sm:mt-10">

            <!-- Left Content -->
            <div class="flex flex-col items-start max-w-[600px] w-full">
                @if($hasText($indHero['badge'] ?? null))
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full shadow-[0_0_12px_2px_rgba(190, 28, 42,0.6)]"></div>
                    <h1 class="text-base sm:text-lg md:text-[18px] font-medium tracking-wide text-white uppercase">{{ $indHero['badge'] }}</h1>
                </div>
                @endif

                @if($hasText($indHero['title'] ?? null))
                <h2 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold leading-[1.2] text-white mb-6 tracking-tight break-words">
                    {!! nl2br(e($indHero['title'])) !!}
                </h2>
                @endif

                @if($hasText($indHero['description'] ?? null))
                <p class="text-[#cccccc] text-base sm:text-lg leading-relaxed font-light mb-4">
                    {{ $indHero['description'] }}
                </p>
                @endif

                @if(!empty($indHero['bullets']))
                <ul class="text-[#cccccc] text-base sm:text-lg font-light space-y-2 list-none pl-0">
                    @foreach($indHero['bullets'] as $bullet)
                    @if($hasText($bullet['text'] ?? null))
                    <li class="flex items-center gap-2"><span class="text-[#BE1C2A]">✓</span> {{ $bullet['text'] }}</li>
                    @endif
                    @endforeach
                </ul>
                @endif
            </div>

            <!-- Right Content: Form (Static) -->
            <div class="flex justify-center lg:justify-end w-full">
                @include('partials.service_inquiry_form', ['pageName' => $industryPage->title . ' Industry'])
            </div>

        </div>
    </main>
    @endif

    <!-- ROI Driven Section & Red CTA Banner -->
    @if(($indRoi['is_active'] ?? true) || ($indCta['is_active'] ?? true))
    <section class="w-full bg-white text-black relative flex flex-col pt-24 overflow-hidden">
        <div
            class="absolute inset-0 z-0 opacity-100 pointer-events-none"
            style="background-image: url('{{ asset('white_bg.png') }}'); background-size: 50% 100%; background-position: left center; background-repeat: no-repeat;">
        </div>

        @if(($indRoi['is_active'] ?? true) && ($hasText($indRoi['title'] ?? null) || !empty($indRoi['accordions'])))
        <div class="max-w-[1300px] mx-auto w-full px-4 sm:px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-16 relative z-10 mb-24">

            <!-- Left Side: Heading -->
            <div class="flex flex-col pt-4">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-[#1f1f1f] leading-[1.2] tracking-tight">
                    {!! nl2br(e($indRoi['title'] ?? '')) !!}
                </h2>
            </div>

            <!-- Right Side: Accordions -->
            <div class="flex flex-col gap-3" id="accordionContainer">
                @foreach($indRoi['accordions'] ?? [] as $idx => $acc)
                <div class="accordion-item bg-[#f9f9f9] rounded-xl overflow-hidden transition-all duration-300" data-index="{{ $idx }}">
                    <button type="button" class="accordion-btn w-full flex items-center justify-between px-4 sm:px-6 md:px-8 py-4 sm:py-5 text-left cursor-pointer gap-3" onclick="toggleDetailAccordion({{ $idx }})">
                        <span class="text-base sm:text-lg md:text-[19px] text-gray-800 font-medium">{{ $acc['title'] ?? '' }}</span>
                        <div class="accordion-icon w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center flex-shrink-0 text-gray-500 font-light text-xl bg-white">{{ $idx === 0 ? '−' : '+' }}</div>
                    </button>
                    <div class="accordion-content transition-all duration-300 ease-in-out px-4 sm:px-6 md:px-8 {{ $idx === 0 ? 'pb-6 sm:pb-8 max-h-[1000px] opacity-100' : 'pb-0 max-h-0 opacity-0' }}">
                        <div class="text-gray-500 text-[14px] leading-relaxed mb-5">
                            {!! $acc['description'] ?? '' !!}
                        </div>
                        @if($hasText($acc['button_text'] ?? null))
                        <a href="{{ ($acc['button_link'] ?? '') ?: url('/contact') }}" class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white text-xs font-semibold px-6 py-2.5 rounded-full transition-colors">
                            {{ $acc['button_text'] }}
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Red Banner Bottom -->
        @if(($indCta['is_active'] ?? true) && ($hasText($indCta['title'] ?? null) || $hasText($indCta['subtitle'] ?? null)))
        <div class="w-full bg-[#BE1C2A] py-10 sm:py-14 px-4 sm:px-6 relative z-10 transition-all duration-300 hover:opacity-95 hover:shadow-inner cursor-pointer group">
            <div class="max-w-[1300px] mx-auto w-full flex flex-col md:flex-row items-start md:items-center justify-between gap-6 md:gap-8 transition-transform duration-300 group-hover:scale-[1.01]">
                <div class="flex flex-col">
                    <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-white mb-2 tracking-tight">
                        {{ $indCta['title'] ?? '' }}
                    </h2>
                    @if($hasText($indCta['subtitle'] ?? null))
                    <p class="text-red-100 text-base sm:text-[17px] font-light">
                        {{ $indCta['subtitle'] }}
                    </p>
                    @endif
                </div>
                @if($hasText($indCta['button_text'] ?? null))
                <a href="{{ ($indCta['button_link'] ?? '') ?: url('/contact') }}" class="bg-white hover:bg-gray-100 text-[#BE1C2A] font-bold text-sm px-6 sm:px-8 py-3.5 sm:py-4 rounded-lg transition-colors flex items-center gap-2 shadow-lg shrink-0">
                    {{ $indCta['button_text'] }} &rarr;
                </a>
                @endif
            </div>
        </div>
        @endif
    </section>
    @endif

    <!-- Our Work Case Studies Section (Global) -->
    @include('partials.our_work', ['maxRows' => 2])

    <!-- Stats Section -->
    @if(($indStats['is_active'] ?? true) && ($hasText($indStats['title'] ?? null) || !empty($indStats['cards'])))
    <section class="h-auto md:h-[428px] py-16 md:py-0 w-full bg-black relative flex items-center overflow-hidden shrink-0">
        <div class="absolute top-0 right-0 w-full h-full bg-[radial-gradient(circle_at_85%_50%,_rgba(220,20,30,0.85)_0%,_rgba(0,0,0,0)_65%)] pointer-events-none"></div>

        <div class="max-w-[1300px] w-full mx-auto px-4 sm:px-6 lg:px-12 relative z-10 flex flex-col md:flex-row items-center justify-between gap-10 md:gap-8">
            <div class="flex-1 text-white pr-0 md:pr-4 text-center md:text-left">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold mb-4 sm:mb-6 tracking-tight">
                    {!! nl2br(e($indStats['title'] ?? '')) !!}
                </h2>
                @if($hasText($indStats['description'] ?? null))
                <p class="text-base sm:text-[16px] md:text-[17px] text-gray-300 font-light leading-relaxed max-w-[480px] mx-auto md:mx-0">
                    {{ $indStats['description'] }}
                </p>
                @endif
            </div>

            <div class="flex-1 grid grid-cols-2 gap-3 sm:gap-4 max-w-[500px] w-full">
                @foreach($indStats['cards'] ?? [] as $statCard)
                @php $isLight = ($loop->index % 4 >= 2); @endphp
                <div class="{{ $isLight ? 'bg-white shadow-xl' : 'bg-[#1a1a1a] border border-white shadow-[0_0_15px_rgba(255,255,255,0.05)]' }} rounded-[14px] py-6 sm:py-9 px-3 sm:px-4 md:px-6 flex flex-col items-center justify-center text-center gap-1">
                    <h3 class="{{ $isLight ? 'text-[#BE1C2A]' : 'text-white' }} text-2xl sm:text-[32px] md:text-[38px] font-bold tracking-tight">{{ $statCard['number'] ?? '' }}</h3>
                    <p class="{{ $isLight ? 'text-[#1f1f1f]' : 'text-gray-300' }} text-[10px] sm:text-[11px] md:text-[12px] font-bold tracking-widest uppercase">{{ $statCard['label'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Our Process Section -->
    @if(($indProcess['is_active'] ?? true) && ($hasText($indProcess['title'] ?? null) || !empty($indProcess['cards'])))
    <section class="w-full bg-white text-black py-16 sm:py-24 px-4 sm:px-6 md:px-12 lg:px-24">
        <div class="max-w-[1300px] mx-auto flex flex-col items-center">
            @if($hasText($indProcess['badge'] ?? null))
            <div class="flex items-center gap-3 mb-4 sm:mb-6">
                <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full shadow-[0_0_12px_2px_rgba(190, 28, 42,0.6)]"></div>
                <h3 class="text-xs sm:text-sm md:text-[15px] font-bold tracking-[0.1em] text-gray-500 uppercase">{{ $indProcess['badge'] }}</h3>
            </div>
            @endif

            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-center mb-12 sm:mb-16 tracking-tight text-[#1f1f1f]">
                {{ $indProcess['title'] ?? '' }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 w-full max-w-[1200px] mx-auto">
                @foreach($indProcess['cards'] ?? [] as $procCard)
                <div class="flex flex-col bg-[#f8f9fa] hover:bg-[#BE1C2A] transition-colors duration-300 rounded-[20px] p-6 sm:p-8 border border-gray-100 hover:border-transparent group cursor-pointer">
                    <div class="w-12 h-12 bg-[#3f3f46] group-hover:bg-white/20 rounded-[14px] flex items-center justify-center mb-6 sm:mb-8 transition-colors">
                        <span class="text-white text-lg font-bold">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h4 class="text-xl sm:text-[22px] font-bold text-[#1f1f1f] group-hover:text-white transition-colors duration-300 mb-3">{{ $procCard['title'] ?? '' }}</h4>
                    <p class="text-gray-500 group-hover:text-white/90 transition-colors duration-300 text-sm sm:text-[15px] leading-relaxed">{{ $procCard['description'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Our Clients Section (Global) -->
    @include('partials.our_clients')

    <!-- Testimonial Section (Global) -->
    @include('partials.testimonial_light')

</div>
@endsection

@push('scripts')
<script>
    function toggleDetailAccordion(targetIdx) {
        const items = document.querySelectorAll('.accordion-item');
        items.forEach((item, idx) => {
            const content = item.querySelector('.accordion-content');
            const icon = item.querySelector('.accordion-icon');
            if (idx === targetIdx) {
                const isOpen = content.classList.contains('max-h-[1000px]');
                if (isOpen) {
                    content.classList.remove('max-h-[1000px]', 'opacity-100', 'pb-6', 'pb-8', 'sm:pb-8');
                    content.classList.add('max-h-0', 'opacity-0', 'pb-0');
                    icon.textContent = '+';
                } else {
                    content.classList.remove('max-h-0', 'opacity-0', 'pb-0');
                    content.classList.add('max-h-[1000px]', 'opacity-100', 'pb-6', 'sm:pb-8');
                    icon.textContent = '−';
                }
            } else {
                content.classList.remove('max-h-[1000px]', 'opacity-100', 'pb-6', 'pb-8', 'sm:pb-8');
                content.classList.add('max-h-0', 'opacity-0', 'pb-0');
                icon.textContent = '+';
            }
        });
    }
</script>
@endpush

