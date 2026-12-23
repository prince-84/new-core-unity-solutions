    <!-- ======================================================== -->
    <!-- GLOBAL REUSABLE SECTION: WHY CHOOSE COREUNITY (6 CARDS)  -->
    <!-- ======================================================== -->
    <section class="w-full bg-white text-gray-900 py-12 sm:py-20 px-4 sm:px-6 md:px-12 lg:px-20 font-sans border-t border-gray-100 relative z-10">
        <div class="max-w-[1300px] mx-auto text-center">
            <!-- Header -->
            <h2 class="text-xl sm:text-3xl lg:text-[34px] font-semibold text-[#1c1c1c] tracking-tight leading-snug mb-2">
                {!! nl2br(e($heading ?? 'Why Choose CoreUnity As Your Digital Marketing Agency')) !!}
            </h2>
            <p class="{{ !empty($subtitleItalic) ? 'text-xs sm:text-[15px] italic font-normal' : 'text-xs sm:text-base font-semibold' }} text-[#BE1C2A] tracking-wide mb-3 sm:mb-4">
                {{ $subtitle ?? 'Boost Your Revenue Growth Rate And Achieve Online Success' }}
            </p>
            <p class="text-[13px] sm:text-[14px] text-gray-600 font-normal max-w-5xl mx-auto leading-relaxed {{ !empty($closingLine) ? 'mb-4' : 'mb-8 sm:mb-12' }}">
                {!! $description ?? "CoreUnity Is An Award-Winning Internet Marketing Company Offering Goal-Oriented Website Marketing And Advertising Solutions. We Help Businesses Boost Client Retention And Maximize Conversions, With Full Commitment To Your Brand's Digital Success. Choose Our Inbound Marketing Services And Enjoy These Advantages (And More):" !!}
            </p>
            @if(!empty($closingLine))
                <p class="text-xs sm:text-[14px] text-gray-600 font-normal max-w-3xl mx-auto mb-12">
                    {{ $closingLine }}
                </p>
            @endif

            <!-- 6 Feature Cards Grid -->
            @if(!empty($cards) && is_array($cards))
            @php
                $whyIcons = [
                    ['color' => 'text-blue-600', 'path' => '<path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>'],
                    ['color' => 'text-teal-600', 'path' => '<path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>'],
                    ['color' => 'text-emerald-600', 'path' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>'],
                    ['color' => 'text-green-600', 'path' => '<path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>'],
                    ['color' => 'text-emerald-600', 'path' => '<path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm4 0h2v2h-2V5zm-4 4h2v2H7V9zm4 0h2v2h-2V9z" clip-rule="evenodd"/>'],
                    ['color' => 'text-amber-600', 'path' => '<path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>'],
                ];
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left mb-12">
                @foreach($cards as $whyCard)
                @php $whyIcon = $whyIcons[$loop->index % 6]; @endphp
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm {{ $whyIcon['color'] }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">{!! $whyIcon['path'] !!}</svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">{{ $whyCard['title'] ?? '' }}</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        {{ $whyCard['description'] ?? '' }}
                    </p>
                </div>
                @endforeach
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left mb-12">
                <!-- Card 1: Data-Driven Marketing Solutions -->
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/></svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">Data-Driven Marketing Solutions</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        Deliver The Right Message To Your Target Audience With Results-Oriented Digital Marketing Services. We Analyze Your Brand's Strengths, Weaknesses And Maximize Opportunities To Launch Digital Marketing Methods That Drive Measurable Performance.
                    </p>
                </div>

                <!-- Card 2: Industry Experts -->
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm text-teal-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">Industry Experts</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        Our Digital Marketing Professionals Boast Decades Of Industry Expertise. We Keep Track Of The Latest Digital Marketing Campaign Innovations, Develop Goal-Oriented Strategies And Ensure All Our Campaigns Meet Search Engine Guidelines.
                    </p>
                </div>

                <!-- Card 3: No Long-Term Commitment -->
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">No Long-Term Commitment</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        Our Custom Digital Marketing Services Are Flexible. Whether You Need To Scale Up During Peak Seasons, Shift Focus Toward Lead Generation Or Temporarily Reduce Digital Advertising Spend, Our Digital Campaign Experts Will Adapt Your Strategy Accordingly.
                    </p>
                </div>

                <!-- Card 4: Human-Driven AI -->
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm text-green-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">Human-Driven AI</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        Our Digital Marketing Expert Team Leverages AI-Driven Insights To Uncover Opportunities For Growth. However, Unlike Purely Automated Systems, Our Omnichannel Personalization Approach Remains Deeply Human, Guided By Experience And Strategic Thinking.
                    </p>
                </div>

                <!-- Card 5: Cross-Industry Expertise -->
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm4 0h2v2h-2V5zm-4 4h2v2H7V9zm4 0h2v2h-2V9z" clip-rule="evenodd"/></svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">Cross-Industry Expertise</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        Our Digital Marketing Company Partners With Businesses Of All Types, Sizes And Budgets. Our Broad Experience Across Multiple Industries Allows Us To Understand Unique Market Challenges And Deliver The Best Digital Marketing Services.
                    </p>
                </div>

                <!-- Card 6: Competitive Pricing -->
                <div class="bg-[#ededed] border border-gray-300/70 rounded-xl p-6 sm:p-8 flex flex-col items-start">
                    <div class="flex items-center gap-3.5 mb-5">
                        <div class="w-11 h-11 rounded-full bg-white shadow-sm text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                        </div>
                        <h4 class="text-base sm:text-[17px] font-semibold text-gray-900 leading-snug">Competitive Pricing</h4>
                    </div>
                    <p class="text-xs sm:text-[13.5px] font-normal text-gray-600 leading-[1.8]">
                        We Build Our Internet Marketing Services Based On Your Financial Capacity. This Ensures You Acquire The Online Attention You Need Without Incurring Significant Expenses. We Also Provide White Label Services That Offer Huge ROI For Your SEO Agency.
                    </p>
                </div>
            </div>
            @endif

            <!-- Bottom Red Button -->
            <a href="{{ ($buttonLink ?? '') ?: '#proposal-form' }}" 
               class="inline-block bg-[#BE1C2A] hover:bg-red-700 text-white font-bold text-xs sm:text-sm px-8 py-3.5 rounded-md shadow-md uppercase tracking-wider transition-all duration-200">
                {{ $buttonText ?? 'BUILD MY DIGITAL SUCCESS' }}
            </a>
        </div>
    </section>

