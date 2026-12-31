@php
    $currentPath = request()->path();
    $navFooter = \App\Models\FooterSection::current();
    $menuSection = \App\Models\MenuSection::current();
    $isSolidNav = request()->is('privacy-policy') || request()->is('terms-and-conditions');

    $rawLinks = ($menuSection && is_array($menuSection->nav_links) && !empty($menuSection->nav_links))
        ? $menuSection->nav_links
        : \App\Models\MenuSection::defaultNavLinks();

    $navLinks = array_values(array_filter($rawLinks, fn ($l) => is_array($l) && ($l['is_active'] ?? true) && !empty($l['name'])));

    $rawMegaCats = ($menuSection && is_array($menuSection->mega_menu_categories) && !empty($menuSection->mega_menu_categories))
        ? $menuSection->mega_menu_categories
        : \App\Models\MenuSection::defaultMegaMenuCategories();

    $megaColumns = [1 => [], 2 => [], 3 => [], 4 => []];
    foreach ($rawMegaCats as $cat) {
        if (! is_array($cat) || ! ($cat['is_active'] ?? true) || empty($cat['title'])) {
            continue;
        }
        $col = (int) ($cat['column'] ?? 1);
        if ($col < 1 || $col > 4) {
            $col = 1;
        }
        $cat['items'] = array_values(array_filter(
            (array) ($cat['items'] ?? []),
            fn ($item) => is_array($item) && ($item['is_active'] ?? true) && !empty($item['label'])
        ));
        $megaColumns[$col][] = $cat;
    }

    $logoUrl = $menuSection?->logo_url ?? ($navFooter?->navbar_logo_url ?? asset('logo.png'));
    $ctaText = ($menuSection?->cta_text ?? '') ?: 'Speak to an expert';
    $ctaLink = trim((string) ($menuSection?->cta_link ?? '#expert-modal'));
    $useExpertModal = ($ctaLink === '' || $ctaLink === '#expert-modal');
    $whatsappUrl = ($menuSection?->whatsapp_url ?? '') ?: 'https://wa.me/17869924808';
    $phoneUrl = ($menuSection?->phone_url ?? '') ?: 'tel:+17869924808';
@endphp

@if($menuSection?->is_active ?? true)
<nav id="mainNav" class="fixed top-0 left-0 w-full flex items-center justify-between px-6 md:px-12 py-4 z-50 transition-all duration-300 border-none {{ $isSolidNav ? 'bg-black shadow-lg' : 'bg-transparent' }}">
    <!-- Logo -->
    <a href="{{ url('/') }}" class="flex items-center">
        <img src="{{ $logoUrl }}" alt="Core Unity Solutions" class="w-auto h-10 md:h-11 object-contain" />
    </a>

    <!-- Navigation Links -->
    <div class="hidden md:flex items-center gap-2 lg:gap-3 text-sm font-medium">
        @foreach($navLinks as $link)
            @php
                $href = \App\Models\MenuSection::resolveHref($link);
                $linkPath = trim((string) parse_url($href, PHP_URL_PATH), '/');
                $isActive = ($linkPath === '' && (request()->is('/') || request()->path() === '/'))
                    || ($linkPath !== '' && request()->is($linkPath . '*'));
                $hasMegaMenu = (bool) ($link['has_mega_menu'] ?? ($link['name'] === 'Services'));
            @endphp
            @if($hasMegaMenu)
                <!-- Services Menu with Mega Dropdown -->
                <div class="relative group/services py-2" id="servicesNavWrapper">
                    <a href="{{ $href }}"
                       class="px-4 py-2 rounded-full transition-all duration-200 flex items-center gap-1.5 {{ $isActive ? 'bg-[#BE1C2A] text-white font-semibold shadow-[0_0_15px_rgba(190, 28, 42,0.4)]' : 'text-gray-300 hover:text-white hover:bg-white/5' }}">
                        <span>{{ $link['name'] }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/services:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>

                    <!-- Mega Dropdown Menu (2 Columns: Services & Industries) -->
                    <div id="servicesMegaMenu"
                         class="fixed top-[66px] left-1/2 -translate-x-1/2 w-[95vw] max-w-3xl pt-3 opacity-0 invisible group-hover/services:opacity-100 group-hover/services:visible group-hover/services:pointer-events-auto pointer-events-none transition-all duration-200 ease-out z-[100]">
                        <div class="bg-white rounded-[28px] shadow-[0_25px_60px_-15px_rgba(0,0,0,0.3)] border border-gray-100 p-8 md:p-9 text-gray-900 max-h-[85vh] overflow-y-auto">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-7">
                                @foreach([1, 2] as $colIndex)
                                <div class="flex flex-col space-y-6">
                                    @foreach($megaColumns[$colIndex] as $cat)
                                    @php $catHref = \App\Models\MenuSection::resolveHref($cat); @endphp
                                    <div>
                                        @if($catHref === '#')
                                        <div class="bg-[#fef2f2] text-gray-900 px-3.5 py-1.5 rounded-lg inline-flex items-center gap-2 mb-3 font-bold text-[13.5px]">
                                            {!! \App\Models\MenuSection::categoryIconSvg($cat['icon'] ?? 'megaphone') !!}
                                            <span>{{ $cat['title'] }}</span>
                                        </div>
                                        @else
                                        <a href="{{ $catHref }}" class="bg-[#fef2f2] hover:bg-red-100 text-gray-900 px-3.5 py-1.5 rounded-lg inline-flex items-center gap-2 mb-3 font-bold text-[13.5px] transition-colors">
                                            {!! \App\Models\MenuSection::categoryIconSvg($cat['icon'] ?? 'megaphone') !!}
                                            <span>{{ $cat['title'] }}</span>
                                        </a>
                                        @endif
                                        @if(!empty($cat['items']))
                                        <ul class="space-y-1.5 pl-2 text-[12.5px] text-gray-600">
                                            @foreach($cat['items'] as $sub)
                                            @php $subHref = \App\Models\MenuSection::resolveHref($sub); @endphp
                                            <li>
                                                @if($subHref === '#')
                                                <span class="text-gray-600 flex items-start gap-1.5">
                                                    <span class="text-gray-400">â€¢</span>
                                                    <span>{{ $sub['label'] }}</span>
                                                </span>
                                                @else
                                                <a href="{{ $subHref }}" class="hover:text-[#BE1C2A] transition-colors flex items-start gap-1.5">
                                                    <span class="text-gray-400">â€¢</span>
                                                    <span>{{ $sub['label'] }}</span>
                                                </a>
                                                @endif
                                            </li>
                                            @endforeach
                                        </ul>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ $href }}"
                   class="px-4 py-2 rounded-full transition-all duration-200 {{ $isActive ? 'bg-[#BE1C2A] text-white font-semibold shadow-[0_0_15px_rgba(190, 28, 42,0.4)]' : 'text-gray-300 hover:text-white hover:bg-white/5' }}">
                   {{ $link['name'] }}
                </a>
            @endif
        @endforeach
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center gap-3">
        @if($useExpertModal)
        <button
            type="button"
            onclick="openExpertModal()"
            class="bg-[#BE1C2A] hover:bg-red-700 text-white text-sm font-semibold px-6 py-2.5 rounded-full transition-all shadow-[0_0_15px_rgba(190, 28, 42,0.4)] hover:shadow-[0_0_20px_rgba(190, 28, 42,0.6)] hidden sm:block cursor-pointer">
            {{ $ctaText }}
        </button>
        @else
        <a href="{{ str_starts_with($ctaLink, '#') || str_starts_with($ctaLink, 'http') ? $ctaLink : url('/' . ltrim($ctaLink, '/')) }}"
           class="bg-[#BE1C2A] hover:bg-red-700 text-white text-sm font-semibold px-6 py-2.5 rounded-full transition-all shadow-[0_0_15px_rgba(190, 28, 42,0.4)] hover:shadow-[0_0_20px_rgba(190, 28, 42,0.6)] hidden sm:block">
            {{ $ctaText }}
        </a>
        @endif
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-300 hover:text-white hover:border-gray-500 transition-colors" title="WhatsApp">
            <img src="{{ $navFooter?->whatsapp_icon_url ?? asset('whatsapp_logo.png') }}" alt="WhatsApp" width="18" height="18" class="w-[18px] h-[18px] object-contain" />
        </a>
        <a href="{{ $phoneUrl }}" class="w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-300 hover:text-white hover:border-gray-500 transition-colors hidden sm:flex" title="Phone">
            <img src="{{ $navFooter?->phone_icon_url ?? asset('phone_logo.png') }}" alt="Phone" class="w-[18px] h-[18px] object-contain brightness-0 invert" />
        </a>
        <!-- Hamburger / Close Button -->
        <button type="button" onclick="toggleMobileMenu()" id="mobileMenuBtn" class="md:hidden w-10 h-10 rounded-full border border-gray-700 flex items-center justify-center text-gray-300 hover:text-white hover:border-gray-500 transition-colors cursor-pointer" aria-label="Toggle Menu">
            <svg id="menuIconOpen" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 transition-transform duration-300">
                <line x1="4" x2="20" y1="6" y2="6"></line>
                <line x1="4" x2="20" y1="12" y2="12"></line>
                <line x1="4" x2="20" y1="18" y2="18"></line>
            </svg>
            <svg id="menuIconClose" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 hidden transition-transform duration-300">
                <path d="M18 6L6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</nav>

<!-- Mobile Menu Backdrop -->
<div id="mobileMenuBackdrop" class="fixed inset-0 z-40 bg-black/75 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out md:hidden" onclick="closeMobileMenu()"></div>

<!-- Mobile Dropdown Menu -->
<div id="mobileMenu" class="fixed inset-x-0 top-[72px] z-40 bg-black border-b border-white/10 px-6 py-6 md:hidden transition-all duration-300 ease-in-out -translate-y-4 opacity-0 pointer-events-none invisible shadow-2xl max-w-full">
    <div class="flex flex-col space-y-3 text-base font-medium">
        @foreach($navLinks as $link)
            @php
                $href = \App\Models\MenuSection::resolveHref($link);
                $linkPath = trim((string) parse_url($href, PHP_URL_PATH), '/');
                $isActive = ($linkPath === '' && (request()->is('/') || request()->path() === '/'))
                    || ($linkPath !== '' && request()->is($linkPath . '*'));
            @endphp
            <a href="{{ $href }}"
               onclick="closeMobileMenu()"
               class="py-2 {{ $isActive ? 'text-[#BE1C2A] font-bold' : 'text-gray-300 hover:text-white' }}">
               {{ $link['name'] }}
            </a>
        @endforeach

        <div class="pt-4 border-t border-white/10">
            @if($useExpertModal)
            <button onclick="openExpertModal(); closeMobileMenu()"
                    class="w-full py-2.5 text-center text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-full cursor-pointer transition-colors shadow-lg">
                {{ $ctaText }}
            </button>
            @else
            <a href="{{ str_starts_with($ctaLink, '#') || str_starts_with($ctaLink, 'http') ? $ctaLink : url('/' . ltrim($ctaLink, '/')) }}"
               onclick="closeMobileMenu()"
               class="block w-full py-2.5 text-center text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-full transition-colors shadow-lg">
                {{ $ctaText }}
            </a>
            @endif
        </div>
    </div>
</div>
@endif

<script>
    let isMobileMenuOpen = false;

    function toggleMobileMenu() {
        if (isMobileMenuOpen) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    }

    function openMobileMenu() {
        isMobileMenuOpen = true;
        const menu = document.getElementById('mobileMenu');
        const backdrop = document.getElementById('mobileMenuBackdrop');
        const nav = document.getElementById('mainNav');
        const iconOpen = document.getElementById('menuIconOpen');
        const iconClose = document.getElementById('menuIconClose');

        if (menu) {
            menu.classList.remove('-translate-y-4', 'opacity-0', 'pointer-events-none', 'invisible');
            menu.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto', 'visible');
        }
        if (backdrop) {
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
        }
        if (nav) {
            nav.classList.add('bg-black');
            nav.classList.remove('bg-transparent');
        }
        if (iconOpen) iconOpen.classList.add('hidden');
        if (iconClose) iconClose.classList.remove('hidden');
    }

    function closeMobileMenu() {
        isMobileMenuOpen = false;
        const menu = document.getElementById('mobileMenu');
        const backdrop = document.getElementById('mobileMenuBackdrop');
        const nav = document.getElementById('mainNav');
        const iconOpen = document.getElementById('menuIconOpen');
        const iconClose = document.getElementById('menuIconClose');

        if (menu) {
            menu.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto', 'visible');
            menu.classList.add('-translate-y-4', 'opacity-0', 'pointer-events-none', 'invisible');
        }
        if (backdrop) {
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
        }
        if (nav) {
            const isSolidPage = {{ $isSolidNav ? 'true' : 'false' }};
            if (window.scrollY <= 20 && !isSolidPage) {
                nav.classList.remove('bg-black', 'shadow-lg');
                nav.classList.add('bg-transparent');
            }
        }
        if (iconOpen) iconOpen.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
    }

    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (!nav) return;
        const isSolidPage = {{ $isSolidNav ? 'true' : 'false' }};
        if (isMobileMenuOpen) {
            nav.classList.add('bg-black');
            nav.classList.remove('bg-transparent', 'bg-black/85', 'backdrop-blur-md');
        } else if (isSolidPage) {
            nav.classList.add('bg-black', 'shadow-lg');
            nav.classList.remove('bg-transparent', 'bg-black/85', 'backdrop-blur-md');
        } else if (window.scrollY > 20) {
            nav.classList.add('bg-black/85', 'backdrop-blur-md', 'shadow-lg');
            nav.classList.remove('bg-transparent', 'bg-black');
        } else {
            nav.classList.remove('bg-black', 'bg-black/85', 'backdrop-blur-md', 'shadow-lg');
            nav.classList.add('bg-transparent');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMobileMenuOpen) {
            closeMobileMenu();
        }
    });

    // Services Mega Dropdown Smooth Hover Control
    (function() {
        const servicesWrapper = document.getElementById('servicesNavWrapper');
        const servicesMega = document.getElementById('servicesMegaMenu');
        let megaTimeout = null;

        if (servicesWrapper && servicesMega) {
            const showMega = () => {
                clearTimeout(megaTimeout);
                servicesMega.classList.remove('opacity-0', 'invisible', 'pointer-events-none');
                servicesMega.classList.add('opacity-100', 'visible', 'pointer-events-auto');
            };
            const hideMega = () => {
                megaTimeout = setTimeout(() => {
                    servicesMega.classList.remove('opacity-100', 'visible', 'pointer-events-auto');
                    servicesMega.classList.add('opacity-0', 'invisible', 'pointer-events-none');
                }, 180);
            };

            servicesWrapper.addEventListener('mouseenter', showMega);
            servicesWrapper.addEventListener('mouseleave', hideMega);
            servicesMega.addEventListener('mouseenter', showMega);
            servicesMega.addEventListener('mouseleave', hideMega);
        }
    })();
</script>
