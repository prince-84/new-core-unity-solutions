<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $homeTitle = filled($page?->meta_title) ? $page->meta_title : 'Digital Marketing Company in Dubai: CoreUnity Solutions';
        $homeDescription = filled($page?->meta_description) ? $page->meta_description : 'CoreUnity Solutions is a digital marketing company in Dubai delivering SEO, PPC, branding & web development globally. Book a free audit.';
        $homeCanonical = rtrim(url('/'), '/');
    @endphp
    <title>{{ $homeTitle }}</title>
    <meta name="description" content="{{ $homeDescription }}">
    <link rel="canonical" href="{{ $homeCanonical }}">

    <!-- Open Graph & Twitter Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CoreUnity Solutions">
    <meta property="og:title" content="{{ $homeTitle }}">
    <meta property="og:description" content="{{ $homeDescription }}">
    <meta property="og:url" content="{{ $homeCanonical }}">
    <meta property="og:image" content="{{ url('/og-default.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="CoreUnity Solutions, Digital Marketing Company in Dubai">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $homeTitle }}">
    <meta name="twitter:description" content="{{ $homeDescription }}">
    <meta name="twitter:image" content="{{ url('/og-default.png') }}">
    <meta name="twitter:image:alt" content="CoreUnity Solutions, Digital Marketing Company in Dubai">
    @include('partials.page_schema', ['kind' => 'home', 'inline' => true])
    @php
        $homeFaqItems = !empty($faqSection?->items) && is_array($faqSection->items)
            ? array_values($faqSection->items)
            : \App\Models\FaqSection::defaultItems();
        $homeFaqVisible = !isset($faqSection) || $faqSection === null || $faqSection->is_active !== false;
    @endphp
    @if($homeFaqVisible)
        @include('partials.faq_schema', ['items' => $homeFaqItems, 'inline' => true])
    @endif
    
    <!-- Global SEO Indexing Control -->
    @php
        $siteIndexingEnabled = \App\Models\GlobalSeoSetting::isIndexingEnabled();
    @endphp
    @if($siteIndexingEnabled)
        <meta name="robots" content="index, follow">
    @else
        <meta name="robots" content="noindex, nofollow">
    @endif

    @include('partials.head_tracking')
    
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '2' }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '2' }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : '2' }}">

    <!-- Poppins Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            red: '#BE1C2A',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        html, body {
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #000000;
            color: #ffffff;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        /* Ensure Tailwind leading classes take priority over font-size defaults, matching Tailwind v4 */
        .leading-none { line-height: 1 !important; }
        .leading-tight { line-height: 1.25 !important; }
        .leading-snug { line-height: 1.375 !important; }
        .leading-normal { line-height: 1.5 !important; }
        .leading-relaxed { line-height: 1.625 !important; }
        .leading-loose { line-height: 2 !important; }

        @keyframes globe-float {
            0% {
                transform: rotate(-7deg) translateY(0px);
            }
            50% {
                transform: rotate(7deg) translateY(-6px);
            }
            100% {
                transform: rotate(-7deg) translateY(0px);
            }
        }

        .animate-globe-float {
            animation: globe-float 16s ease-in-out infinite;
        }

        @keyframes scroll-x {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .animate-scroll-x {
            display: flex;
            width: max-content;
            animation: scroll-x 25s linear infinite;
        }

        .animate-scroll-x:hover {
            animation-play-state: paused;
        }

        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 45s linear infinite;
        }

        .animate-marquee:hover {
            animation-play-state: paused;
        }

        .mask-image-gradient {
            mask-image: linear-gradient(to bottom, black 50%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 50%, transparent 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-black overflow-x-hidden relative flex flex-col font-sans">

    <!-- Top Navigation Bar -->
    @include('partials.navbar')

    <!-- Flash message -->
    @if(session('success'))
        <div class="fixed top-24 right-6 z-50 bg-emerald-600 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center gap-3">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex-1 flex flex-col relative z-10 w-full pt-24 sm:pt-28">
        <!-- Subtle Starry background for the entire hero section -->
        <div 
            class="absolute inset-0 pointer-events-none opacity-20 z-0"
            style="background-image: 
                radial-gradient(1px 1px at 25% 10%, rgba(255,255,255,0.8), transparent),
                radial-gradient(1px 1px at 50% 25%, white, transparent),
                radial-gradient(1.5px 1.5px at 75% 15%, rgba(255,255,255,0.6), transparent),
                radial-gradient(1.5px 1.5px at 10% 60%, rgba(255,255,255,0.7), transparent),
                radial-gradient(1px 1px at 85% 55%, white, transparent),
                radial-gradient(2px 2px at 30% 85%, rgba(255,255,255,0.5), transparent),
                radial-gradient(1px 1px at 70% 80%, rgba(255,255,255,0.9), transparent);
                background-size: 180px 180px;"
        ></div>

        @if(!isset($hero?->is_active) || $hero->is_active)
        <!-- Hero Section -->
        <div class="flex flex-col items-center justify-center text-center mt-12 max-w-5xl mx-auto px-4 z-20 relative">
            <!-- Red shading behind text -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[250px] bg-red-600/20 blur-[120px] pointer-events-none rounded-[100%]"></div>
            
            <h1 class="text-2xl sm:text-3xl md:text-[38px] font-semibold text-white leading-[1.3] md:leading-[1.2] mb-8 z-10 relative">
                @php $heroTitle = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<br\s*\/?>/i', ' ', (string) ($hero?->title ?? 'We are a bold and innovative digital agency based in the UAE.'))))); @endphp
                {!! str_contains($heroTitle, 'agency based') ? e(str_replace('agency based', '', $heroTitle)) . '<br class="hidden md:block" />agency based' . e(substr($heroTitle, strpos($heroTitle, 'agency based') + strlen('agency based'))) : e($heroTitle) !!}
            </h1>
            
            <div class="relative flex items-center justify-center w-full max-w-sm mx-auto mt-2">
                <!-- Dotted horizontal line matching 3000 -->
                <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-0 border-t border-dashed border-gray-500/40 pointer-events-none" style="mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent);"></div>
                
                <!-- Button -->
                <button 
                    type="button"
                    onclick="openScheduleModal()"
                    class="relative z-10 bg-[#BE1C2A] hover:bg-red-700 text-white pl-4 pr-1.5 py-1.5 rounded-full font-medium text-xs md:text-sm flex items-center gap-3 transition-colors shadow-[0_0_15px_rgba(220,38,38,0.5)] cursor-pointer"
                >
                    <span>{{ $hero?->button_text ?? 'Schedule a call' }}</span>
                    <div class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-white flex items-center justify-center p-0.5 shadow-md overflow-hidden flex-shrink-0">
                        <img src="{{ $hero?->button_icon_url ?? asset('Core Unity Logo-05.svg') }}" alt="CoreUnity Icon" class="w-full h-full object-contain scale-110" />
                    </div>
                </button>
            </div>
        </div>

        <!-- Earth Globe -->
        <div class="relative flex justify-center mt-8 w-full h-[220px]">
            <div class="relative w-full h-full overflow-hidden">
                <!-- Gradient glow underneath earth -->
                <div class="absolute top-20 left-1/2 -translate-x-1/2 w-[300px] h-[300px] bg-red-600/30 blur-[100px] rounded-full pointer-events-none"></div>
                
                <!-- Centered container (isolated from animation transform) -->
                <div class="absolute -top-12 left-1/2 pointer-events-none z-10" style="transform: translateX(-50%);">
                    <div class="animate-globe-float flex justify-center">
                        <img 
                            src="{{ $hero?->globe_image_url ?? asset('earth_globe.png') }}" 
                            alt="Earth Globe" 
                            width="600" 
                            height="600"
                            style="width: 600px; height: 600px; min-width: 600px; min-height: 600px;"
                            class="rounded-full max-w-none opacity-100 brightness-110 contrast-105 [clip-path:circle(36%_at_50%_50%)] mask-image-gradient"
                        />
                    </div>
                </div>
            </div>
            
            <!-- Dark overlay gradient to fade bottom out (outside overflow-hidden on mobile to prevent 1px GPU seam) -->
            <div class="absolute -bottom-1 md:bottom-0 inset-x-0 h-36 md:h-32 pointer-events-none z-20" style="background: linear-gradient(to top, #000000 18%, rgba(0,0,0,0.85) 55%, transparent 100%);"></div>
        </div>

        <!-- Global Presence -->
        @php
            $locations = [];
            if (!empty($hero?->global_presence) && is_array($hero->global_presence)) {
                foreach ($hero->global_presence as $item) {
                    $locations[] = is_array($item) ? ($item['country'] ?? '') : (string)$item;
                }
            }
            if (empty(array_filter($locations))) {
                $locations = ['USA', 'UAE', 'Saudi Arabia', 'Pakistan'];
            }
        @endphp
        <div class="flex flex-col md:flex-row items-center justify-center gap-4 md:gap-8 mt-12 mb-8 z-20 relative w-full px-4 text-center">
            <span class="text-gray-400 text-sm">{{ $hero?->global_presence_label ?: 'Our Global Presence' }}</span>
            
            <!-- Divider - hidden on mobile, visible on md+ -->
            <div class="hidden md:block w-[1px] h-6 bg-gray-700"></div>
            
            <div class="flex flex-wrap items-center justify-center gap-4 md:gap-6">
                @foreach($locations as $country)
                    @if(trim($country))
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-600 shadow-[0_0_8px_rgba(220,38,38,0.8)]"></span>
                            <span class="text-gray-300 text-sm">{{ $country }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Media / Press Logos Ticker -->
        @php
            $rawLogos = $hero?->media_logos_list ?? [];
            if (empty($rawLogos)) {
                $rawLogos = [
                    ['image_url' => asset('al-jazeera.png'), 'title' => 'Al Jazeera', 'url' => null],
                    ['image_url' => asset('zaaya.png'), 'title' => 'Zaaya', 'url' => null],
                    ['image_url' => asset('gulf_logo.png'), 'title' => 'Gulf News', 'url' => null],
                    ['image_url' => asset('khaleej_logo.png'), 'title' => 'Khaleej Times', 'url' => null],
                    ['image_url' => asset('arabian_logo.png'), 'title' => 'Arabian Business', 'url' => null],
                ];
            }
            // Repeat to form continuous smooth ticker
            $displayTickerLogos = array_merge($rawLogos, $rawLogos, $rawLogos);
        @endphp
        <div class="w-full max-w-[1525.53px] mx-auto h-[50px] border-t border-gray-800 overflow-hidden py-2 z-20 relative bg-black flex items-center">
            <div class="flex whitespace-nowrap animate-scroll-x items-center w-full">
                @foreach($displayTickerLogos as $logo)
                    <div class="flex items-center justify-center min-w-[200px] mx-8 grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all cursor-pointer">
                        @if(!empty($logo['url']))
                            <a href="{{ $logo['url'] }}" target="_blank" rel="noopener" title="{{ $logo['title'] ?? 'Media Logo' }}" class="inline-flex items-center justify-center">
                                <img src="{{ $logo['image_url'] }}" alt="{{ $logo['title'] ?? 'Client Logo' }}" class="object-contain max-h-[40px] max-w-[120px]" />
                            </a>
                        @else
                            <img src="{{ $logo['image_url'] }}" alt="{{ $logo['title'] ?? 'Client Logo' }}" title="{{ $logo['title'] ?? 'Client Logo' }}" class="object-contain max-h-[40px] max-w-[120px]" />
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

        @endif
    <!-- Services Section -->
    @if(!isset($servicesSection?->is_active) || $servicesSection->is_active)
    <section class="relative w-full bg-white text-black py-20 md:py-28 px-6 md:px-12 overflow-hidden z-20 font-sans">
        <!-- Background Red Glow -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[120px] bg-red-100/50 blur-[90px] pointer-events-none rounded-full"></div>
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[160px] bg-red-100/40 blur-[100px] pointer-events-none rounded-full"></div>

        <div class="max-w-[1300px] mx-auto flex flex-col items-center z-10 relative">
            <div class="flex flex-col items-center text-center mb-16">
                <p class="text-xs font-bold tracking-[0.25em] uppercase text-gray-500 mb-4 flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[#BE1C2A] shadow-[0_0_10px_3px_rgba(190, 28, 42,0.5)]"></span>
                    </span>
                    {{ $servicesSection?->mini_title ?? 'Digital Marketing Services' }}
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-[#BE1C2A] tracking-tight">
                    {{ $servicesSection?->main_title ?? 'How We Help You Grow' }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full items-stretch">
                @foreach(($servicesSection?->orderedCards() ?? \App\Models\ServicesSection::defaultCards()) as $card)
                    @if(($card['design'] ?? '') === 'growth')
                        <div class="relative flex flex-col items-center justify-between rounded-3xl overflow-hidden pt-12 pb-12 px-8 shadow-2xl text-center min-h-[540px] border border-zinc-800 bg-black h-full">
                            <div class="absolute inset-0 z-0">
                                <img src="{{ \App\Support\ImageUrl::resolve($card['image'] ?? null, 'growth_bg.png') }}" alt="Growth Background" class="w-full h-full object-cover opacity-80" />
                                <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-black/45 to-black/60"></div>
                            </div>
                            <div class="relative z-10 flex flex-col items-center w-full h-full justify-start mt-2">
                                <div class="mb-8 text-2xl font-semibold uppercase tracking-widest text-white leading-tight">
                                    <span class="text-[#BE1C2A] block">{{ $card['title_highlight'] ?? 'GROWTH' }}</span>
                                    <span>{{ $card['title'] ?? 'STRATEGY' }}</span>
                                </div>
                                <div class="flex flex-col gap-3.5 w-full max-w-[280px]">
                                    @foreach(($card['links'] ?? []) as $linkItem)
                                        @php $link = is_array($linkItem) ? ($linkItem['label'] ?? '') : (string) $linkItem; @endphp
                                        @if(trim($link))
                                            <div class="bg-gradient-to-r from-red-950/80 via-red-800 to-red-950/80 border border-red-500/40 text-white rounded-full py-3 px-6 text-sm font-semibold transition-all hover:scale-105 hover:shadow-[0_0_15px_rgba(190, 28, 42,0.4)] cursor-pointer">{{ $link }}</div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col items-center bg-white rounded-2xl border border-gray-200/80 pt-10 pb-8 px-8 shadow-[0_10px_40px_rgba(0,0,0,0.04)] overflow-hidden text-center h-full hover:shadow-[0_15px_50px_rgba(0,0,0,0.08)] transition-shadow">
                            <div class="flex flex-col items-center flex-grow w-full">
                                <div class="w-20 h-20 mb-6 relative flex items-center justify-center">
                                    <img src="{{ \App\Support\ImageUrl::resolve($card['icon'] ?? null, ($card['design'] ?? '') === 'digital' ? 'digi_logo.png' : 'webnbrand_logo.png') }}" alt="Card Icon" onerror="this.style.display='none'" class="w-full h-full object-contain" />
                                </div>
                                <h3 class="text-2xl font-semibold mb-3 uppercase tracking-tight text-gray-900 leading-tight">{!! nl2br(e($card['title'] ?? '')) !!}</h3>
                                <p class="text-gray-500 text-sm leading-relaxed {{ ($card['design'] ?? '') === 'digital' ? 'mb-6' : 'mb-8' }} max-w-xs">{{ $card['description'] ?? '' }}</p>
                            </div>
                            <div class="w-full relative px-2 mt-auto {{ ($card['design'] ?? '') === 'digital' ? 'flex flex-col items-center' : '' }}">
                                @if(($card['design'] ?? '') === 'digital')
                                    <div class="inline-flex items-center gap-1 px-3 py-1 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-gray-700 uppercase tracking-wider mb-2 shadow-sm">
                                        <span>{{ $card['badge_text'] ?: "Don't Settle For Slow Growth!" }}</span>
                                    </div>
                                @endif
                                <img src="{{ \App\Support\ImageUrl::resolve($card['image'] ?? null, ($card['design'] ?? '') === 'digital' ? 'laptop_chart.png' : 'digital_image.png') }}" alt="Mockup" onerror="this.style.display='none'" class="w-full h-auto object-contain drop-shadow-2xl" />
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Core Strengths Section -->
    @if(!isset($coreStrengths?->is_active) || $coreStrengths->is_active)
    @php
        $points = !empty($coreStrengths?->points) && is_array($coreStrengths->points) ? $coreStrengths->points : [
            ['number' => '01', 'title' => 'Results-Driven Approach', 'description' => 'We build strategies that deliver scalable, real wins.'],
            ['number' => '02', 'title' => 'Transparent Communication', 'description' => 'Clear updates. Honest timelines. No surprises.'],
            ['number' => '03', 'title' => 'Customized Solutions', 'description' => 'No templates. Every plan fits your goals, not ours.'],
            ['number' => '04', 'title' => 'Affordable & Scalable Services', 'description' => 'Cost-effective solutions that scale as fast as your business.'],
            ['number' => '05', 'title' => 'Full-Service Team', 'description' => 'From content to ads to SEO, one team handles it all, under one roof.'],
            ['number' => '06', 'title' => 'Client-Centric Mindset', 'description' => 'Your goals guide everything we do, we treat your brand as our own.'],
        ];
        $p1 = $points[0] ?? ['number' => '01', 'title' => 'Results-Driven Approach', 'description' => 'We build strategies that deliver scalable, real wins.'];
        $p2 = $points[1] ?? ['number' => '02', 'title' => 'Transparent Communication', 'description' => 'Clear updates. Honest timelines. No surprises.'];
        $p3 = $points[2] ?? ['number' => '03', 'title' => 'Customized Solutions', 'description' => 'No templates. Every plan fits your goals, not ours.'];
        $p4 = $points[3] ?? ['number' => '04', 'title' => 'Affordable & Scalable Services', 'description' => 'Cost-effective solutions that scale as fast as your business.'];
        $p5 = $points[4] ?? ['number' => '05', 'title' => 'Full-Service Team', 'description' => 'From content to ads to SEO, one team handles it all, under one roof.'];
        $p6 = $points[5] ?? ['number' => '06', 'title' => 'Client-Centric Mindset', 'description' => 'Your goals guide everything we do, we treat your brand as our own.'];
    @endphp
    <section class="relative w-full bg-[#0B0B0B] text-white py-24 px-8 overflow-hidden z-20">
        <!-- Right side background image & glow -->
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-[380px] sm:w-[520px] lg:w-[680px] h-[680px] lg:h-[820px] pointer-events-none mix-blend-lighten z-0">
            <img src="{{ $coreStrengths?->bg_image_url ?? asset('bg_image.png') }}" alt="Background Pattern" class="w-full h-full object-contain object-left -scale-x-100 opacity-45" />
        </div>
        <div class="absolute top-1/2 right-0 -translate-y-1/2 w-[500px] h-[500px] bg-red-900/20 blur-[150px] rounded-full pointer-events-none mix-blend-screen z-0"></div>
        <div class="absolute bottom-0 left-0 w-1/2 h-1/2 bg-red-900/10 blur-[150px] rounded-full pointer-events-none mix-blend-screen z-0"></div>

        <div class="max-w-[1300px] mx-auto flex flex-col items-center relative z-10">
            <!-- Header Area -->
            <div class="flex flex-col items-center text-center mb-20 w-full max-w-3xl">
                <p class="text-xs font-bold tracking-[0.2em] uppercase text-gray-400 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-600 shadow-[0_0_8px_3px_rgba(220,38,38,0.7)]"></span>
                    {{ $coreStrengths?->mini_title ?? 'Our Core Strengths' }}
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-white tracking-tight leading-tight">
                    {{ $coreStrengths?->main_title ?? 'What Makes Our Digital Marketing Agency Special' }}
                </h2>
            </div>

            <!-- 3-Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] gap-4 lg:gap-8 w-full items-stretch">
                <!-- Left Column (01, 02, 03) -->
                <div class="flex flex-col w-full px-4 lg:px-0 mt-8">
                    <!-- 01 (Even -> shift right towards images) -->
                    <div class="relative w-[90%] sm:w-[80%] lg:w-[90%] mb-12 lg:mb-16 lg:ml-auto lg:mr-0 mx-auto">
                        <div class="absolute text-8xl font-bold text-white/20 select-none pointer-events-none font-sans z-0 -top-12 right-0 lg:-right-4">{{ $p1['number'] ?? '01' }}</div>
                        <div class="relative z-10 bg-[#161616] rounded-2xl p-6 border border-white/5 flex flex-col items-start gap-4 shadow-xl backdrop-blur-sm">
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-14 h-14 rounded-xl bg-red-600/90 flex items-center justify-center shrink-0 shadow-lg text-white">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                </div>
                                <h3 class="text-white font-bold text-lg leading-snug w-[140px]">{{ $p1['title'] ?? 'Results-Driven Approach' }}</h3>
                            </div>
                            <p class="text-gray-400 text-[15px] leading-relaxed mt-2 w-full max-w-[260px] pr-2">{{ $p1['description'] ?? 'We focus on strategies that deliver scalable outcomes.' }}</p>
                        </div>
                    </div>

                    <!-- 02 (Odd -> shift left) -->
                    <div class="relative w-[90%] sm:w-[80%] lg:w-[90%] mb-12 lg:mb-16 lg:mr-auto lg:ml-0 mx-auto">
                        <div class="absolute text-8xl font-bold text-white/20 select-none pointer-events-none font-sans z-0 -top-12 right-0 lg:-right-4">{{ $p2['number'] ?? '02' }}</div>
                        <div class="relative z-10 bg-[#161616] rounded-2xl p-6 border border-white/5 flex flex-col items-start gap-4 shadow-xl backdrop-blur-sm">
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-14 h-14 rounded-xl bg-red-600/90 flex items-center justify-center shrink-0 shadow-lg text-white">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/></svg>
                                </div>
                                <h3 class="text-white font-bold text-lg leading-snug w-[140px]">{{ $p2['title'] ?? 'Transparent Communication' }}</h3>
                            </div>
                            <p class="text-gray-400 text-[15px] leading-relaxed mt-2 w-full max-w-[260px] pr-2">{{ $p2['description'] ?? 'We keep everything clear, honest, and updated.' }}</p>
                        </div>
                    </div>

                    <!-- 03 (Even -> shift right towards images) -->
                    <div class="relative w-[90%] sm:w-[80%] lg:w-[90%] mb-12 lg:mb-16 lg:ml-auto lg:mr-0 mx-auto">
                        <div class="absolute text-8xl font-bold text-white/20 select-none pointer-events-none font-sans z-0 -top-12 right-0 lg:-right-4">{{ $p3['number'] ?? '03' }}</div>
                        <div class="relative z-10 bg-[#161616] rounded-2xl p-6 border border-white/5 flex flex-col items-start gap-4 shadow-xl backdrop-blur-sm">
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-14 h-14 rounded-xl bg-red-600/90 flex items-center justify-center shrink-0 shadow-lg text-white">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </div>
                                <h3 class="text-white font-bold text-lg leading-snug w-[140px]">{{ $p3['title'] ?? 'Customized Solutions' }}</h3>
                            </div>
                            <p class="text-gray-400 text-[15px] leading-relaxed mt-2 w-full max-w-[260px] pr-2">{{ $p3['description'] ?? 'We tailor every solution to fit your unique needs.' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Center Column (Collage) -->
                <div class="flex items-stretch justify-center w-full px-4 lg:px-2 py-8 lg:py-0 h-full">
                    <div class="grid grid-cols-2 gap-4 w-full max-w-md mx-auto h-full">
                        <!-- Left Column: 1, 2, 3 -->
                        <div class="flex flex-col gap-4 h-full">
                            <img src="{{ $coreStrengths?->collage_image_1_url ?? asset('clip_1_group.png') }}" alt="Marketing Funnels Collage" class="w-full flex-1 rounded-2xl shadow-[0_0_15px_rgba(220,38,38,0.1)] border border-white/10 object-cover hover:scale-[1.02] transition-transform" />
                            <img src="{{ $coreStrengths?->collage_image_2_url ?? asset('clip_2_group.png') }}" alt="Summer Collection Collage" class="w-full flex-1 rounded-2xl shadow-[0_0_15px_rgba(220,38,38,0.1)] border border-white/10 object-cover hover:scale-[1.02] transition-transform" />
                            <img src="{{ $coreStrengths?->collage_image_3_url ?? asset('clip_3_group.png') }}" alt="Team Banner Collage" class="w-full h-[70px] flex-none rounded-2xl shadow-[0_0_15px_rgba(220,38,38,0.1)] border border-white/10 object-cover hover:scale-[1.02] transition-transform" />
                        </div>

                        <!-- Right Column: 4, 5, 6 -->
                        <div class="flex flex-col gap-4 h-full">
                            <img src="{{ $coreStrengths?->collage_image_4_url ?? asset('clip_4_group.png') }}" alt="Business Woman Collage" class="w-full h-[70px] flex-none rounded-2xl shadow-[0_0_15px_rgba(220,38,38,0.1)] border border-white/10 object-cover hover:scale-[1.02] transition-transform" />
                            <img src="{{ $coreStrengths?->collage_image_5_url ?? asset('clip_5_group.png') }}" alt="Tech Products Collage" class="w-full flex-1 rounded-2xl shadow-[0_0_15px_rgba(220,38,38,0.1)] border border-white/10 object-cover hover:scale-[1.02] transition-transform" />
                            <img src="{{ $coreStrengths?->collage_image_6_url ?? asset('clip_6_group.png') }}" alt="Fitness Marketing Collage" class="w-full flex-1 rounded-2xl shadow-[0_0_15px_rgba(220,38,38,0.1)] border border-white/10 object-cover hover:scale-[1.02] transition-transform" />
                        </div>
                    </div>
                </div>

                <!-- Right Column (04, 05, 06) -->
                <div class="flex flex-col w-full px-4 lg:px-0 lg:pt-16">
                    <!-- 04 (Even -> shift left towards images) -->
                    <div class="relative w-[90%] sm:w-[80%] lg:w-[90%] mb-12 lg:mb-16 lg:mr-auto lg:ml-0 mx-auto">
                        <div class="absolute text-8xl font-bold text-white/20 select-none pointer-events-none font-sans z-0 -top-12 right-0 lg:-left-6 lg:right-auto">{{ $p4['number'] ?? '04' }}</div>
                        <div class="relative z-10 bg-[#161616] rounded-2xl p-6 border border-white/5 flex flex-col items-start gap-4 shadow-xl backdrop-blur-sm">
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-14 h-14 rounded-xl bg-red-600/90 flex items-center justify-center shrink-0 shadow-lg text-white">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                </div>
                                <h3 class="text-white font-bold text-lg leading-snug w-[140px]">{{ $p4['title'] ?? 'Affordable & Scalable Services' }}</h3>
                            </div>
                            <p class="text-gray-400 text-[15px] leading-relaxed mt-2 w-full max-w-[260px] pr-2">{{ $p4['description'] ?? 'We provide cost-effective solutions that grow with your business.' }}</p>
                        </div>
                    </div>

                    <!-- 05 (Odd -> shift right) -->
                    <div class="relative w-[90%] sm:w-[80%] lg:w-[90%] mb-12 lg:mb-16 lg:ml-auto lg:mr-0 mx-auto">
                        <div class="absolute text-8xl font-bold text-white/20 select-none pointer-events-none font-sans z-0 -top-12 right-0 lg:-left-6 lg:right-auto">{{ $p5['number'] ?? '05' }}</div>
                        <div class="relative z-10 bg-[#161616] rounded-2xl p-6 border border-white/5 flex flex-col items-start gap-4 shadow-xl backdrop-blur-sm">
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-14 h-14 rounded-xl bg-red-600/90 flex items-center justify-center shrink-0 shadow-lg text-white">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                                </div>
                                <h3 class="text-white font-bold text-lg leading-snug w-[140px]">{{ $p5['title'] ?? 'Full-Service Team' }}</h3>
                            </div>
                            <p class="text-gray-400 text-[15px] leading-relaxed mt-2 w-full max-w-[260px] pr-2">{{ $p5['description'] ?? 'We handle everything from content creation to ads to seo under one roof.' }}</p>
                        </div>
                    </div>

                    <!-- 06 (Even -> shift left towards images) -->
                    <div class="relative w-[90%] sm:w-[80%] lg:w-[90%] mb-12 lg:mb-16 lg:mr-auto lg:ml-0 mx-auto">
                        <div class="absolute text-8xl font-bold text-white/20 select-none pointer-events-none font-sans z-0 -top-12 right-0 lg:-left-6 lg:right-auto">{{ $p6['number'] ?? '06' }}</div>
                        <div class="relative z-10 bg-[#161616] rounded-2xl p-6 border border-white/5 flex flex-col items-start gap-4 shadow-xl backdrop-blur-sm">
                            <div class="flex items-center gap-4 w-full">
                                <div class="w-14 h-14 rounded-xl bg-red-600/90 flex items-center justify-center shrink-0 shadow-lg text-white">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                                </div>
                                <h3 class="text-white font-bold text-lg leading-snug w-[140px]">{{ $p6['title'] ?? 'Client-Centric Mindset' }}</h3>
                            </div>
                            <p class="text-gray-400 text-[15px] leading-relaxed mt-2 w-full max-w-[260px] pr-2">{{ $p6['description'] ?? 'Your goals guide everything we do, we treat your brand as our own.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Our Work Section -->
    @include('partials.our_work')

    <!-- Our Clients Section -->
    @include('partials.our_clients')

    <!-- Passionate Team Section -->
    @include('partials.team')

    <!-- Testimonial Section (Global: Testimonials cards, auto-rotate) -->
    @include('partials.testimonial_dark', ['testimonialSection' => $testimonialSection ?? null])

    <!-- Blog Section (Shared Global Component) -->
    @include('partials.blog_section', ['blogSection' => $blogSection])

    <!-- Off-Plan Properties in Dubai Section (Shared Global Component) -->
    @include('partials.editorial_seo_section', ['longContentSection' => $longContentSection ?? null])

    <!-- Digital Strategy Development FAQs Section (Shared Global Component) -->
    @include('partials.digital_strategy_faqs', ['faqSection' => $faqSection ?? null, 'skipSchema' => true])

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




    <!-- Footer -->
    @include('partials.footer', ['footerSection' => $footerSection])

    <!-- Schedule Call Modal (identical to Next.js ScheduleCallModal) -->
    <div id="scheduleCallModal" class="hidden fixed inset-0 z-[9999] overflow-y-auto overscroll-contain">
        <div class="fixed inset-0 bg-black/95 backdrop-blur-xl transition-opacity duration-300" onclick="closeScheduleModal()"></div>
        <div class="min-h-full flex justify-center items-center p-3 sm:p-4 py-6 sm:py-10 pointer-events-none" onclick="if(event.target === this) closeScheduleModal()">
            <div class="relative bg-white border border-zinc-200 rounded-2xl sm:rounded-3xl p-5 sm:p-8 max-w-lg w-full shadow-[0_20px_60px_rgba(0,0,0,0.3)] z-10 overflow-hidden my-auto pointer-events-auto">
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-500 to-rose-600"></div>
                <button onclick="closeScheduleModal()" class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 border border-zinc-200 p-1.5 sm:p-2 rounded-full transition-colors cursor-pointer z-20" aria-label="Close modal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <div class="mb-4 sm:mb-6 pr-8 sm:pr-0">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 border border-red-200/50 rounded-full text-[11px] font-semibold text-red-600 uppercase tracking-wider mb-2 sm:mb-3">
                        Direct Consultation
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-zinc-900 mt-1">Schedule a Call</h3>
                    <p class="text-xs sm:text-sm text-zinc-500 mt-1">Let's talk about your project and build something amazing together.</p>
                </div>
                <form action="{{ url('/lead') }}" method="POST" class="space-y-3 sm:space-y-4">
                    @csrf
                    <input type="hidden" name="form_type" value="Schedule Call Modal">
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1 sm:mb-1.5">Full Name</label>
                        <input type="text" name="name" required class="w-full bg-zinc-50 border border-zinc-200 rounded-xl px-4 py-2.5 sm:py-3 text-zinc-900 text-sm focus:outline-none focus:border-red-600/80 focus:ring-1 focus:ring-red-600/25 transition-all placeholder-zinc-400" placeholder="e.g. John Doe">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1 sm:mb-1.5">Email Address</label>
                            <input type="email" name="email" required class="w-full bg-zinc-50 border border-zinc-200 rounded-xl px-4 py-2.5 sm:py-3 text-zinc-900 text-sm focus:outline-none focus:border-red-600/80 focus:ring-1 focus:ring-red-600/25 transition-all placeholder-zinc-400" placeholder="name@company.com">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1 sm:mb-1.5">Phone Number</label>
                            <input type="tel" name="phone" required class="w-full bg-zinc-50 border border-zinc-200 rounded-xl px-4 py-2.5 sm:py-3 text-zinc-900 text-sm focus:outline-none focus:border-red-600/80 focus:ring-1 focus:ring-red-600/25 transition-all placeholder-zinc-400" placeholder="+971 50 000 0000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1 sm:mb-1.5">Interested Service</label>
                        <select name="service" class="w-full bg-zinc-50 border border-zinc-200 rounded-xl px-4 py-2.5 sm:py-3 text-sm focus:outline-none focus:border-red-600/80 focus:ring-1 focus:ring-red-600/25 transition-all cursor-pointer text-zinc-900">
                            <option value="Web App & Core Development">Web App & Core Development</option>
                            <option value="Mobile Applications">Mobile Applications</option>
                            <option value="UI/UX Product Design">UI/UX Product Design</option>
                            <option value="Growth & Performance Marketing">Growth & Performance Marketing</option>
                            <option value="Search Engine Optimization">Search Engine Optimization (SEO)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] sm:text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1 sm:mb-1.5">Brief Message</label>
                        <textarea name="message" rows="2" class="w-full bg-zinc-50 border border-zinc-200 rounded-xl px-4 py-2.5 sm:py-3 text-zinc-900 text-sm focus:outline-none focus:border-red-600/80 focus:ring-1 focus:ring-red-600/25 transition-all resize-none placeholder-zinc-400 sm:rows-3" placeholder="Describe your project, timeline, or objectives..."></textarea>
                    </div>
                    <button type="submit" class="w-full flex items-center justify-center py-3 sm:py-3.5 bg-red-600 hover:bg-red-700 active:scale-95 text-white font-semibold rounded-xl transition-all shadow-lg cursor-pointer text-sm">
                        Book Call Now
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Speak to an Expert Modal (identical to Next.js SpeakExpertModal) -->
    @include('partials.speak_expert_modal')

    <script>
        function openScheduleModal() {
            const m = document.getElementById('scheduleCallModal');
            if (m) {
                m.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                m.scrollTop = 0;
            }
        }
        function closeScheduleModal() {
            const m = document.getElementById('scheduleCallModal');
            if (m) {
                m.classList.add('hidden');
                document.body.style.overflow = 'unset';
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeScheduleModal();
                if (typeof closeExpertModal === 'function') closeExpertModal();
            }
        });
    </script>

    @include('partials.phone_flag_dropdown')
</body>
</html>
