    <!-- ======================================================== -->
    <!-- GLOBAL REUSABLE SECTION: DIGITAL STRATEGY DEVELOPMENT FAQS -->
    <!-- Home page: content comes from CMS (Pages > Home > FAQs). -->
    <!-- Other pages / no record: exact default texts from        -->
    <!-- FaqSection::defaultItems().                              -->
    <!-- ======================================================== -->
    @php
        $faqSection = $faqSection ?? null;
        $faqItems = !empty($faqSection?->items) && is_array($faqSection->items)
            ? array_values($faqSection->items)
            : \App\Models\FaqSection::defaultItems();
        $faqVisible = !isset($faqSection) || $faqSection === null || $faqSection->is_active !== false;
        $faqColumnSize = (int) ceil(count($faqItems) / 2);
        $faqColumns = $faqColumnSize > 0 ? array_chunk($faqItems, $faqColumnSize) : [];
    @endphp
    @if($faqVisible)
    <section class="w-full bg-white text-gray-900 py-12 sm:py-16 md:py-20 px-4 sm:px-6 md:px-12 font-sans border-t border-gray-100 relative z-10">
        <div class="max-w-[1300px] mx-auto">
            <!-- Header Area -->
            <div class="flex flex-col items-center text-center mb-8 sm:mb-12">
                <h2 class="text-xl sm:text-3xl lg:text-[34px] font-semibold text-[#BE1C2A] tracking-tight mb-2 sm:mb-3">
                    {{ $faqSection?->title ?: \App\Models\FaqSection::DEFAULT_TITLE }}
                </h2>
                <p class="text-[13px] sm:text-[13.5px] text-gray-500 max-w-[980px] mx-auto leading-relaxed">
                    {{ $faqSection?->description ?: \App\Models\FaqSection::DEFAULT_DESCRIPTION }}
                </p>
            </div>

            <!-- 2 Columns Minimal Underline FAQ Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 lg:gap-x-16 items-start text-left">
                @foreach($faqColumns as $faqColumn)
                <div class="flex flex-col">
                    @foreach($faqColumn as $faqItem)
                    <div class="faq-row border-b border-gray-200">
                        <button type="button" onclick="toggleGlobalFaqRow(this)" class="w-full py-4 flex items-center justify-between text-left gap-4 cursor-pointer select-none group">
                            <span class="text-sm sm:text-[15px] text-gray-800 font-medium group-hover:text-[#BE1C2A] transition-colors">
                                {{ $faqItem['question'] ?? '' }}
                            </span>
                            <span class="faq-indicator text-lg font-light text-gray-400 group-hover:text-[#BE1C2A] shrink-0 transition-transform duration-200">+</span>
                        </button>
                        <div class="faq-answer hidden pb-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $faqItem['answer'] ?? '' }}
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        if (typeof window.toggleGlobalFaqRow !== 'function') {
            window.toggleGlobalFaqRow = function(button) {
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
            };
        }
    </script>
    @if(empty($skipSchema))
        @include('partials.faq_schema', ['items' => $faqItems])
    @endif
    @endif
