@php
    $footer = $footerSection ?? \App\Models\FooterSection::current();
    $logoUrl = ($footer && $footer->logo && ! in_array($footer->logo, ['logo.png', 'logo2.png', 'formimage.png'], true)) ? $footer->logo_url : asset('logo1.png');
    $aboutText = $footer?->about_text ?? \App\Models\FooterSection::defaultAboutText();
    $callLabel = $footer?->call_label ?? 'CALL';
    $phone = $footer?->phone ?? '+971 50 555 9646';
    $fbUrl = $footer?->facebook_url ?? 'https://www.facebook.com/coreunitysolutions';
    $instaUrl = $footer?->instagram_url ?? 'https://www.instagram.com/coreunitysolutions/';
    $youtubeUrl = $footer?->youtube_url ?? 'https://www.youtube.com/@coreunitysolutions';
    $linkedinUrl = $footer?->linkedin_url ?? 'https://www.linkedin.com/company/coreunitysolutions';
    $tiktokUrl = $footer?->tiktok_url ?? 'https://www.tiktok.com/@coreunitysolutions?lang=en';
    $topLinks = $footer?->resolved_top_links ?? \App\Models\FooterSection::defaultTopLinks();
    $heading = $footer?->heading ?? 'Growing Businesses Since 2005';
    $cityColumns = $footer
        ? [$footer->resolved_city_col_1, $footer->resolved_city_col_2, $footer->resolved_city_col_3, $footer->resolved_city_col_4]
        : \App\Models\FooterSection::defaultCityColumns();
    $currentYear = date('Y');
    $copyright = $footer?->copyright_text;
    if (!$copyright || $copyright === '© 2026. CoreUnity Solutions') {
        $copyright = '© ' . $currentYear . ' - CoreUnity Solutions';
    } else {
        $copyright = str_replace('{year}', $currentYear, (string) $copyright);
        $copyright = preg_replace('/\b20\d{2}\b/', $currentYear, $copyright);
    }
    $bottomLinks = $footer?->resolved_bottom_links ?? \App\Models\FooterSection::defaultBottomLinks();
@endphp

@if($footer?->is_active ?? true)
<footer class="w-full flex flex-col font-sans overflow-hidden">

    <!-- Pre-Footer Branding & Social Strip (Matching Figma Exactly - Pure White Background & Half Watermark Dome) -->
    <div class="w-full bg-white py-20 md:py-28 px-6 md:px-12 lg:px-24 relative overflow-hidden">
        <!-- Left Watermark Concentric Circles (Touching Left Border Matching Image 1 Exactly) -->
        <div class="absolute -left-20 sm:-left-28 md:-left-36 lg:-left-40 bottom-0 translate-y-1/2 w-[620px] sm:w-[680px] md:w-[720px] h-[620px] sm:h-[680px] md:h-[720px] pointer-events-none select-none opacity-90">
            <img src="{{ $footer?->watermark_image_url ?? asset('bg-footer.png') }}" alt="Watermark" class="w-full h-full object-contain" style="filter: contrast(280%) brightness(95%);" />
        </div>

        <div class="max-w-[1300px] mx-auto flex flex-col lg:flex-row items-center justify-between gap-12 relative z-10">
            <!-- Left: Brand Logo (Black & Red) & Mission Copy -->
            <div class="flex flex-col items-start max-w-lg">
                <a href="{{ url('/') }}" class="inline-block mb-4">
                    <img src="{{ $logoUrl }}" alt="Core Unity Solutions" class="h-12 sm:h-14 md:h-16 w-auto object-contain" />
                </a>
                <p class="text-gray-500 text-xs sm:text-[13px] leading-relaxed max-w-md">
                    {{ $aboutText }}
                </p>
            </div>

            <!-- Right: Red Filled Social Icons & Contact Info -->
            <div class="flex flex-col items-start lg:items-end gap-3.5">
                <!-- 5 Red Social Icons -->
                <div class="flex items-center gap-2.5 sm:gap-3">
                    @if($fbUrl)
                    <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-lg bg-[#BE1C2A] hover:bg-red-700 flex items-center justify-center text-white transition-transform hover:scale-110 shadow-sm" title="Facebook">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if($instaUrl)
                    <a href="{{ $instaUrl }}" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-lg bg-[#BE1C2A] hover:bg-red-700 flex items-center justify-center text-white transition-transform hover:scale-110 shadow-sm" title="Instagram">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    @endif
                    @if($youtubeUrl)
                    <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-lg bg-[#BE1C2A] hover:bg-red-700 flex items-center justify-center text-white transition-transform hover:scale-110 shadow-sm" title="YouTube">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    @endif
                    @if($linkedinUrl)
                    <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-lg bg-[#BE1C2A] hover:bg-red-700 flex items-center justify-center text-white transition-transform hover:scale-110 shadow-sm" title="LinkedIn">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    @endif
                    @if($tiktokUrl)
                    <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-lg bg-[#BE1C2A] hover:bg-red-700 flex items-center justify-center text-white transition-transform hover:scale-110 shadow-sm" title="TikTok">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.85.12V9.3a6.33 6.33 0 0 0-1-.08A6.26 6.26 0 0 0 3 15.48a6.26 6.26 0 0 0 10.7 4.41c.23-.23.44-.48.62-.75V12a8.28 8.28 0 0 0 5.27 1.85v-3.72a4.83 4.83 0 0 1-3.77-1.48v-2h3.77v.03z"/></svg>
                    </a>
                    @endif
                </div>

                <!-- Contact & Links Matching Figma Exactly -->
                <div class="text-xs sm:text-[13px] text-gray-600 font-normal uppercase tracking-wider mt-2.5">
                    <span>{{ $callLabel }} {{ $phone }}</span>
                </div>
                <div class="flex items-center gap-4 text-xs sm:text-[13px] font-medium text-gray-800 mt-0.5">
                    @foreach($topLinks as $link)
                    <a href="{{ url($link['url']) }}" class="hover:text-[#BE1C2A] transition-colors flex items-center gap-1">{{ $link['label'] }} <span>&rsaquo;</span></a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Directory (Black with Red Radial Glow - Matching Figma Exactly - Tall Height) -->
    <div class="w-full bg-black text-white pt-16 md:pt-20 pb-10 md:pb-12 px-6 md:px-12 lg:px-24 relative overflow-hidden">
        <!-- Center Bottom Ambient Glow -->
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[750px] h-[320px] bg-red-900/25 blur-[140px] rounded-full pointer-events-none"></div>

        <!-- Right Side Concentric Rings Watermark (Using public/bg-footer.png Matching Figma) -->
        <div class="absolute -right-20 md:-right-24 -bottom-28 w-[650px] md:w-[720px] h-[650px] md:h-[720px] pointer-events-none select-none">
            <img src="{{ $footer?->watermark_image_url ?? asset('bg-footer.png') }}" alt="Footer Pattern" class="w-full h-full object-contain" style="filter: brightness(450%) contrast(200%);" />
        </div>

        <div class="max-w-[1300px] mx-auto relative z-10">
            <!-- Large Centered Heading Matching Figma Exactly ("Growing Businesses Since 2005") -->
            <h3 class="text-2xl sm:text-3xl md:text-[34px] font-normal text-white text-center mb-12 md:mb-14 tracking-tight">
                {{ $heading }}
            </h3>

            <!-- 4 Columns Locations Matrix Matching Figma -->
            <div class="max-w-[1050px] mx-auto grid grid-cols-2 sm:grid-cols-4 gap-8 md:gap-12 text-center text-[11px] sm:text-[12px] tracking-[0.14em] text-gray-300 uppercase font-light mb-12 md:mb-14">
                @foreach($cityColumns as $column)
                <div class="flex flex-col gap-3">
                    @foreach($column as $city)
                        <a href="{{ url($city['url']) }}" class="hover:text-[#BE1C2A] transition-colors cursor-pointer">{{ $city['label'] }}</a>
                    @endforeach
                </div>
                @endforeach
            </div>

            <!-- Bottom Copyright Bar Matching Screenshot (Left Copyright, Right Pipe-Separated Links, Light Weight) -->
            <div class="border-t border-white/10 pt-6 md:pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-[13px] font-light text-gray-400">
                <span>{{ $copyright }}</span>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                    @foreach($bottomLinks as $link)
                        @if(!$loop->first)
                            <span class="text-gray-600 select-none">|</span>
                        @endif
                        <a href="{{ url($link['url']) }}" class="hover:text-white transition-colors">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</footer>
@endif