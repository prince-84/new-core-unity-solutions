<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $defaultTitle = 'Core Unity Solutions | Digital Marketing Agency & IT Solutions Dubai';
        $defaultDescription = 'Core Unity Solutions is a results-driven digital marketing agency in Dubai, combining creativity, data, and technology to help ambitious brands grow.';
        $resolvedTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: $defaultTitle;
        $resolvedDescription = html_entity_decode(trim($__env->yieldContent('meta_description')), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: $defaultDescription;
        $resolvedOgTitle = html_entity_decode(trim($__env->yieldContent('og_title')), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: $resolvedTitle;
        $resolvedOgDescription = html_entity_decode(trim($__env->yieldContent('og_description')), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: $resolvedDescription;
        $canonicalUrl = rtrim(trim($__env->yieldContent('canonical')) ?: url()->current(), '/');
    @endphp
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph & Twitter Meta Tags -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="CoreUnity Solutions">
    <meta property="og:title" content="{{ $resolvedOgTitle }}">
    <meta property="og:description" content="{{ $resolvedOgDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="@yield('og_image', url('/og-default.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'CoreUnity Solutions, Digital Marketing Company in Dubai')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedOgTitle }}">
    <meta name="twitter:description" content="{{ $resolvedOgDescription }}">
    <meta name="twitter:image" content="@yield('og_image', url('/og-default.png'))">
    <meta name="twitter:image:alt" content="@yield('og_image_alt', 'CoreUnity Solutions, Digital Marketing Company in Dubai')">
    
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
                        display: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            red: '#BE1C2A',
                            dark: '#030303',
                            gray: '#0f0f0f',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        html {
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #000000;
            color: #ffffff;
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
            position: relative;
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
        [class*="leading-[1.08]"] { line-height: 1.08 !important; }
        [class*="leading-[1.1]"] { line-height: 1.1 !important; }
        [class*="leading-[1.12]"] { line-height: 1.12 !important; }
        [class*="leading-[1.15]"] { line-height: 1.15 !important; }
        [class*="leading-[1.2]"] { line-height: 1.2 !important; }
        [class*="leading-[1.25]"] { line-height: 1.25 !important; }
        [class*="leading-[1.3]"] { line-height: 1.3 !important; }
        [class*="leading-[1.35]"] { line-height: 1.35 !important; }
        [class*="leading-[1.4]"] { line-height: 1.4 !important; }
        [class*="leading-[1.5]"] { line-height: 1.5 !important; }
        .grid-bg {
            background-image: 
                radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.05) 1px, transparent 0),
                radial-gradient(circle at 50% 50%, rgba(190, 28, 42, 0.04) 0%, transparent 60%);
            background-size: 40px 40px, 100% 100%;
        }
    </style>
    @stack('styles')
    @stack('head')
</head>
<body class="font-sans antialiased bg-black text-white min-h-screen flex flex-col justify-between w-full max-w-full overflow-x-clip">

    <!-- Top Navigation Bar -->
    @include('partials.navbar')

    <!-- Flash message -->
    @if(session('success'))
        <div class="fixed top-24 right-6 z-50 bg-emerald-600 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center gap-3">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Content Yield -->
    <div class="flex-grow w-full min-w-0 max-w-full overflow-x-clip">
        @yield('content')
    </div>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Speak to an Expert Modal (identical to Next.js SpeakExpertModal) -->
    @include('partials.speak_expert_modal')

    @include('partials.phone_flag_dropdown')

    @stack('scripts')

    <style>
        /* Global unified typography for all CMS Long Content sections (placed after Tailwind CDN) */
        .long-content {
            max-width: 100%;
            overflow-x: clip;
            overflow-y: visible;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 400 !important;
            font-size: 14px !important;
            line-height: 1.65 !important;
            color: #374151 !important;
            white-space: normal !important;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .long-content * {
            max-width: 100%;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif !important;
            white-space: normal !important;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .long-content h1, .long-content h2, .long-content h3,
        .long-content h4, .long-content h5, .long-content h6 {
            font-weight: 700 !important;
            color: #111827 !important;
            letter-spacing: -0.015em !important;
            line-height: 1.3 !important;
            display: block !important;
        }
        .long-content h1 { font-size: 24px !important; margin: 0 0 12px !important; }
        .long-content h2 { font-size: 20px !important; margin: 28px 0 10px !important; }
        .long-content h3 { font-size: 18px !important; margin: 24px 0 8px !important; }
        .long-content h4 { font-size: 16px !important; margin: 20px 0 8px !important; }
        .long-content h5 { font-size: 15px !important; margin: 16px 0 6px !important; }
        .long-content h6 { font-size: 14px !important; margin: 14px 0 6px !important; text-transform: uppercase; letter-spacing: 0.04em; }
        .long-content h1:first-child, .long-content h2:first-child, .long-content h3:first-child { margin-top: 0 !important; }
        .long-content p, .long-content ul, .long-content ol, .long-content li {
            font-size: 14px !important;
            font-weight: 400 !important;
            color: #374151 !important;
            line-height: 1.65 !important;
        }
        .long-content p { margin: 0 0 10px !important; }
        .long-content ul { list-style-type: disc !important; margin: 0 0 12px !important; padding-left: 22px !important; }
        .long-content ol { list-style-type: decimal !important; margin: 0 0 12px !important; padding-left: 22px !important; }
        .long-content li { display: list-item !important; margin-bottom: 4px !important; }
        .long-content strong, .long-content b {
            font-weight: 600 !important;
            color: #111827 !important;
        }
        .long-content a { color: #BE1C2A !important; text-decoration: underline !important; }
        .long-content blockquote { border-left: 4px solid #BE1C2A !important; padding: 4px 0 4px 18px !important; margin: 18px 0 !important; color: #4b5563 !important; font-style: italic; }
        .long-content pre { background: #111827 !important; color: #f9fafb !important; padding: 16px !important; border-radius: 10px !important; overflow-x: auto !important; margin: 18px 0 !important; font-size: 13px !important; line-height: 1.6 !important; white-space: pre !important; }
        .long-content table { border-collapse: collapse !important; width: 100% !important; table-layout: auto !important; margin: 18px 0 !important; font-size: 14px !important; }
        .long-content th, .long-content td { border: 1px solid #d1d5db !important; padding: 8px 12px !important; text-align: left !important; font-weight: 400 !important; word-break: normal !important; overflow-wrap: normal !important; }
        .long-content th { background: #f9fafb !important; font-weight: 600 !important; color: #111827 !important; }
        .long-content hr { border: 0; border-top: 1px solid #e5e7eb !important; margin: 24px 0 !important; }
        .long-content img { width: 100% !important; max-width: 100% !important; height: 420px !important; object-fit: cover !important; border-radius: 12px !important; margin: 14px 0 !important; display: block !important; }
        .long-content p:empty::before { content: "\00a0"; }
        @media (max-width: 640px) {
            .long-content h1 { font-size: 21px !important; margin: 0 0 10px !important; }
            .long-content h2 { font-size: 18px !important; margin: 22px 0 8px !important; }
            .long-content h3 { font-size: 16px !important; margin: 18px 0 8px !important; }
            .long-content h4 { font-size: 15px !important; margin: 14px 0 6px !important; }
            .long-content h5, .long-content h6 { font-size: 14px !important; margin: 12px 0 6px !important; }
            .long-content p, .long-content ul, .long-content ol, .long-content li { font-size: 13.5px !important; line-height: 1.6 !important; }
            .long-content p, .long-content ul, .long-content ol { margin: 0 0 10px !important; }
            .long-content img { height: 240px !important; }
            .long-content table { display: block !important; width: 100% !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch; font-size: 12.5px !important; }
            .long-content th, .long-content td { padding: 8px 10px !important; min-width: 110px !important; white-space: normal !important; word-break: normal !important; overflow-wrap: normal !important; }
        }
    </style>
</body>
</html>
