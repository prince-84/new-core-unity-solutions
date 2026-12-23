@php
    $ourWorkModel = $ourWork ?? \App\Models\OurWorkSection::where('is_active', true)->latest('updated_at')->first() ?? \App\Models\OurWorkSection::first();
    $displayBadge = $ourWorkBadge ?? ($ourWorkModel?->mini_title ?? 'OUR WORK');
    $displayTitle = $ourWorkTitle ?? ($ourWorkModel?->main_title ?? '10+ yrs of expertise in providing innovative solutions');

    $workCategories = $ourWorkModel?->resolvedCategories() ?? \App\Models\OurWorkSection::defaultCategories();
    $validCategoryKeys = ['website', 'mobile-app', 'smm', 'ppc', 'print', 'seo', 'branding'];
    $workCards = \App\Models\CaseStudy::query()
        ->where('is_published', true)
        ->orderByDesc('id')
        ->get()
        ->map(function ($cs) use ($validCategoryKeys) {
            $card = $cs->detailSection('card', []);
            $rawCat = strtolower(trim((string) ($cs->category ?? 'website')));
            $cat = in_array($rawCat, $validCategoryKeys, true) ? $rawCat : 'website';
            $img = trim((string) ($card['image'] ?? $cs->featured_image ?? ''));

            return [
                'category' => $cat,
                'title' => $cs->title ?: ($cs->project_title ?: 'Case Study'),
                'stat_number' => trim((string) ($card['percentage'] ?? '')),
                'stat_desc' => trim((string) ($card['tagline'] ?? '')),
                'button_text' => 'View Case Study',
                'link' => url('/case-study/' . ltrim((string) $cs->slug, '/')),
                'image_url' => $img !== '' ? \App\Support\ImageUrl::resolve($img, 'cs_image.png') : asset('cs_image.png'),
                'bg_image_url' => asset('white_bg.png'),
                'aspect' => in_array($cat, ['mobile-app', 'ppc', 'seo'], true) ? 'aspect-[4/3]' : 'aspect-[3/4]',
                'max_w' => in_array($cat, ['mobile-app', 'ppc', 'seo'], true) ? 'max-w-[190px]' : 'max-w-[170px]',
            ];
        })
        ->all();
@endphp

@if(!isset($ourWorkModel?->is_active) || $ourWorkModel->is_active)
<!-- Our Work Section (Standardized Shared Component) -->
<section class="w-full bg-white text-black py-20 md:py-24">
    <div class="max-w-[1300px] mx-auto flex flex-col items-center">
        <!-- Header Area -->
        <div class="flex flex-col items-center text-center mb-12 w-full max-w-6xl px-4">
            <p class="text-xs font-semibold tracking-[0.4em] uppercase text-gray-600 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#BE1C2A] shadow-[0_0_8px_3px_rgba(220,38,38,0.7)]"></span>
                {{ $displayBadge }}
            </p>
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-[34px] font-semibold text-[#1f1f1f] tracking-tight leading-tight lg:whitespace-nowrap">
                {{ $displayTitle }}
            </h2>
        </div>
    </div>

    <!-- Categories Banner (Filter tabs with no reload) -->
    <div class="w-full bg-[#f8f9fa] border-y border-gray-100 py-4 mb-16 overflow-x-auto scrollbar-none">
        <div class="max-w-[1300px] mx-auto flex items-center justify-center gap-6 sm:gap-10 min-w-max px-6">
            @foreach($workCategories as $idx => $category)
                <button type="button" 
                        onclick="switchOurWorkCategory('{{ $category['id'] }}', this)" 
                        class="our-work-tab text-xs sm:text-sm font-semibold uppercase tracking-wider cursor-pointer transition-all {{ $loop->first ? 'text-[#BE1C2A] font-bold border-b-2 border-[#BE1C2A] pb-1' : 'text-gray-600 hover:text-[#BE1C2A]' }}"
                        data-category="{{ $category['id'] }}">
                    {{ $category['label'] }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="max-w-[1300px] mx-auto px-6 md:px-12">
        <div class="relative">
            <div class="flex overflow-x-auto snap-x snap-mandatory scroll-smooth gap-4 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:grid md:grid-cols-2 md:gap-8 lg:gap-10 md:overflow-visible md:pb-0" id="ourWorkCardsGrid">
            @foreach($workCards as $cIndex => $card)
                <div class="our-work-card {{ $card['category'] === 'website' ? '' : 'hidden' }} w-[88%] shrink-0 snap-center md:w-auto md:shrink bg-[#f8f9fa] rounded-[24px] p-6 sm:p-8 lg:p-10 flex flex-col sm:flex-row items-center justify-between gap-5 sm:gap-6 border border-gray-100 shadow-sm relative overflow-hidden group transition-all duration-300"
                     data-category="{{ $card['category'] }}">
                    <div class="absolute inset-0 z-0 opacity-100 pointer-events-none" style="background-image: url('{{ $card['bg_image_url'] ?? asset('white_bg.png') }}'); background-size: cover; background-position: center center;"></div>
                    
                    <div class="flex flex-col items-start z-10 w-full sm:w-1/2">
                        <h3 class="text-xl lg:text-[24px] font-bold text-gray-900 leading-tight mb-4 line-clamp-2 min-h-[2.6em]" title="{{ strip_tags($card['title']) }}">
                            {!! nl2br(e($card['title'])) !!}
                        </h3>
                        <div class="mb-2 sm:mb-6">
                            <span class="text-3xl lg:text-4xl font-semibold text-[#BE1C2A] block mb-1">
                                {{ $card['stat_number'] }}
                            </span>
                            <p class="text-gray-500 text-xs md:text-sm max-w-[220px]">
                                {{ $card['stat_desc'] }}
                            </p>
                        </div>
                        <a href="{{ $card['link'] }}" class="hidden sm:inline-block bg-[#BE1C2A] hover:bg-red-700 text-white px-6 py-2.5 rounded-full text-xs font-semibold transition-colors shadow-md">
                            {{ $card['button_text'] }}
                        </a>
                    </div>

                    <div class="w-full sm:w-1/2 flex justify-center sm:justify-end z-10">
                        <div class="relative w-full {{ $card['max_w'] }} {{ $card['aspect'] }}">
                            <img src="{{ $card['image_url'] ?? $card['image'] }}" alt="{{ strip_tags($card['title']) }}" class="absolute inset-0 w-full h-full object-contain drop-shadow-2xl rounded-xl transition-transform duration-500 group-hover:scale-105" />
                        </div>
                    </div>

                    <div class="w-full flex sm:hidden justify-center z-10 mt-2">
                        <a href="{{ $card['link'] }}" class="w-full text-center bg-[#BE1C2A] hover:bg-red-700 text-white px-6 py-3 rounded-full text-xs font-semibold transition-colors shadow-md inline-block">
                            {{ $card['button_text'] }}
                        </a>
                    </div>
                </div>
            @endforeach
            </div>
            <!-- Mobile Slider Pagination Dots -->
            <div id="ourWorkDots" class="flex md:hidden items-center justify-center gap-2 mt-4"></div>
        </div>
        @php
            $initialVisibleCount = collect($workCards)->where('category', 'website')->count();
        @endphp
        <div id="ourWorkEmptyState" class="{{ $initialVisibleCount > 0 ? 'hidden' : '' }} py-12 text-center text-sm text-gray-500">
            No case studies found in this category.
        </div>
    </div>

    <script>
        if (typeof switchOurWorkCategory === 'undefined') {
            var ourWorkAutoTimer = null;
            var ourWorkActiveIndex = 0;

            function getVisibleOurWorkCards() {
                return Array.from(document.querySelectorAll('#ourWorkCardsGrid .our-work-card:not(.hidden)'));
            }

            function renderOurWorkDots() {
                const dotsWrap = document.getElementById('ourWorkDots');
                const cards = getVisibleOurWorkCards();
                if (!dotsWrap) return;

                dotsWrap.innerHTML = '';
                if (cards.length <= 1) {
                    dotsWrap.classList.add('hidden');
                    return;
                }
                dotsWrap.classList.remove('hidden');

                cards.forEach((_, idx) => {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
                    dot.className = idx === ourWorkActiveIndex
                        ? 'h-2 w-6 rounded-full bg-[#BE1C2A] transition-all duration-300 cursor-pointer'
                        : 'h-2 w-2 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300 cursor-pointer';
                    dot.onclick = () => goToOurWorkSlide(idx, false);
                    dotsWrap.appendChild(dot);
                });
            }

            function updateOurWorkDotsActive(index) {
                ourWorkActiveIndex = index;
                const dotsWrap = document.getElementById('ourWorkDots');
                if (!dotsWrap) return;
                Array.from(dotsWrap.children).forEach((dot, idx) => {
                    dot.className = idx === index
                        ? 'h-2 w-6 rounded-full bg-[#BE1C2A] transition-all duration-300 cursor-pointer'
                        : 'h-2 w-2 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300 cursor-pointer';
                });
            }

            function goToOurWorkSlide(index, isAuto = false) {
                const grid = document.getElementById('ourWorkCardsGrid');
                const cards = getVisibleOurWorkCards();
                if (!grid || cards.length <= 1) return;

                const targetIndex = ((index % cards.length) + cards.length) % cards.length;
                const cardWidth = cards[0].offsetWidth + 16;
                grid.scrollTo({ left: targetIndex * cardWidth, behavior: 'smooth' });
                updateOurWorkDotsActive(targetIndex);

                if (!isAuto) {
                    restartOurWorkAutoSlide();
                }
            }

            function restartOurWorkAutoSlide() {
                if (ourWorkAutoTimer) {
                    clearInterval(ourWorkAutoTimer);
                    ourWorkAutoTimer = null;
                }
                if (window.innerWidth >= 768) return;
                if (getVisibleOurWorkCards().length <= 1) return;

                ourWorkAutoTimer = setInterval(() => {
                    if (window.innerWidth < 768) {
                        goToOurWorkSlide(ourWorkActiveIndex + 1, true);
                    }
                }, 4000);
            }

            function switchOurWorkCategory(categoryId, button) {
                // 1. Reset all tabs
                document.querySelectorAll('.our-work-tab').forEach(tab => {
                    tab.classList.remove('text-[#BE1C2A]', 'font-bold', 'border-b-2', 'border-[#BE1C2A]', 'pb-1');
                    tab.classList.add('text-gray-600');
                });
                // 2. Activate clicked tab
                button.classList.remove('text-gray-600');
                button.classList.add('text-[#BE1C2A]', 'font-bold', 'border-b-2', 'border-[#BE1C2A]', 'pb-1');

                // 3. Filter cards
                let visibleCount = 0;
                document.querySelectorAll('.our-work-card').forEach(card => {
                    if (card.getAttribute('data-category') === categoryId) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                const grid = document.getElementById('ourWorkCardsGrid');
                if (grid) {
                    grid.scrollTo({ left: 0, behavior: 'auto' });
                }

                const emptyState = document.getElementById('ourWorkEmptyState');
                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }

                ourWorkActiveIndex = 0;
                renderOurWorkDots();
                restartOurWorkAutoSlide();
            }

            document.addEventListener('DOMContentLoaded', () => {
                renderOurWorkDots();
                restartOurWorkAutoSlide();

                const grid = document.getElementById('ourWorkCardsGrid');
                if (grid) {
                    let scrollTimeout = null;
                    grid.addEventListener('scroll', () => {
                        if (window.innerWidth >= 768) return;
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(() => {
                            const cards = getVisibleOurWorkCards();
                            if (cards.length <= 1) return;
                            const cardWidth = cards[0].offsetWidth + 16;
                            const idx = Math.min(cards.length - 1, Math.max(0, Math.round(grid.scrollLeft / cardWidth)));
                            updateOurWorkDotsActive(idx);
                        }, 80);
                    }, { passive: true });

                    grid.addEventListener('touchstart', () => {
                        if (ourWorkAutoTimer) clearInterval(ourWorkAutoTimer);
                    }, { passive: true });
                    grid.addEventListener('touchend', () => {
                        restartOurWorkAutoSlide();
                    }, { passive: true });
                }
            });

            window.addEventListener('resize', () => {
                restartOurWorkAutoSlide();
            });
        }
    </script>
</section>
@endif
