<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | CoreUnity Solutions</title>
    <meta name="robots" content="noindex, follow">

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
        html, body {
            background-color: #000000;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .grid-bg {
            background-image:
                radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.05) 1px, transparent 0),
                radial-gradient(circle at 50% 50%, rgba(190, 28, 42, 0.04) 0%, transparent 60%);
            background-size: 40px 40px, 100% 100%;
        }
    </style>
</head>
<body class="font-sans antialiased bg-black text-white min-h-screen flex flex-col w-full max-w-full overflow-x-clip grid-bg relative">

    @include('partials.navbar')

    <!-- Atmospheric Red Radial Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[560px] pointer-events-none z-0"
         style="background: radial-gradient(circle at top center, rgba(190, 28, 42, 0.35) 0%, transparent 65%); filter: blur(55px);">
    </div>

    <main class="flex-1 flex flex-col items-center justify-center text-center px-6 pt-32 pb-20 relative z-10">
        <div class="inline-flex items-center gap-2.5 mb-5">
            <span class="w-2.5 h-2.5 rounded-full bg-[#BE1C2A] shadow-[0_0_10px_rgba(190,28,42,0.85)]"></span>
            <span class="text-xs sm:text-sm font-semibold uppercase tracking-[0.2em] text-gray-300">Error 404</span>
        </div>

        <div class="text-[88px] sm:text-[130px] font-bold leading-none tracking-tight text-[#BE1C2A] drop-shadow-[0_0_30px_rgba(190,28,42,0.35)]">
            404
        </div>

        <h1 class="text-2xl sm:text-4xl font-semibold text-white tracking-tight mt-4">
            Page Not Found
        </h1>

        <p class="text-sm sm:text-base text-gray-300 max-w-lg mx-auto mt-4 mb-9 leading-relaxed font-normal">
            The page you are looking for does not exist or has been moved. Let us take you back to the right place.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3.5 sm:gap-4">
            <a href="{{ url('/') }}"
               class="bg-[#BE1C2A] hover:bg-red-700 text-white text-sm font-semibold px-7 py-3.5 rounded-full transition-all shadow-[0_0_20px_rgba(190,28,42,0.45)] hover:shadow-[0_0_26px_rgba(190,28,42,0.65)]">
                Go to Homepage
            </a>
            <a href="{{ url('/services') }}"
               class="border border-white/20 hover:border-[#BE1C2A] hover:text-white text-gray-200 text-sm font-semibold px-7 py-3.5 rounded-full transition-all bg-white/5 hover:bg-white/10">
                View Services
            </a>
            <a href="{{ url('/contact') }}"
               class="border border-white/20 hover:border-[#BE1C2A] hover:text-white text-gray-200 text-sm font-semibold px-7 py-3.5 rounded-full transition-all bg-white/5 hover:bg-white/10">
                Contact Us
            </a>
        </div>
    </main>

    @include('partials.speak_expert_modal')
    @include('partials.phone_flag_dropdown')
</body>
</html>
