@extends('layouts.app')

@section('title', 'Terms & Conditions - CoreUnity Solutions')
@section('meta_description', 'Terms and Conditions for using CoreUnity Solutions website and digital services.')

@section('content')
<div class="bg-black text-white relative flex flex-col font-sans min-h-screen overflow-x-clip">

    <!-- Atmospheric Red Radial Glow for Hero -->
    <div
        class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[520px] pointer-events-none z-0"
        style="background: radial-gradient(circle at top center, rgba(160, 20, 25, 0.45) 0%, transparent 65%); filter: blur(55px);">
    </div>

    <!-- Section 1: Dark Hero Section -->
    <main class="flex flex-col items-center justify-center relative z-10 px-4 pt-36 md:pt-44 pb-20 md:pb-24 text-center">
        <div class="flex items-center justify-center gap-2.5 mb-5">
            <div class="relative flex items-center justify-center">
                <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full"></div>
                <div class="absolute w-2.5 h-2.5 bg-[#BE1C2A] rounded-full animate-ping opacity-75"></div>
            </div>
            <span class="text-xs sm:text-sm font-medium tracking-[0.2em] uppercase text-white/90">
                Legal &amp; Compliance
            </span>
        </div>

        <h1 class="text-2xl sm:text-3xl md:text-[42px] font-semibold text-white tracking-tight leading-[1.15] max-w-3xl mx-auto mb-5">
            Terms &amp; Conditions
        </h1>

        <p class="text-gray-300 text-sm sm:text-base md:text-[17px] max-w-2xl mx-auto leading-relaxed font-light mb-6">
            Please read these terms carefully before accessing or using CoreUnity Solutions websites, software platforms, and digital marketing services.
        </p>

        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs text-gray-300 font-light">
            Last Updated: December 2026
        </span>
    </main>

    <!-- Section 2: Main Content & Quick Navigation -->
    <section class="bg-white text-gray-800 py-14 sm:py-20 px-4 sm:px-8 md:px-12 relative z-20 rounded-t-[28px] sm:rounded-t-[40px]">
        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- Left Column: Terms Sections -->
            <div class="lg:col-span-8 space-y-10 text-left">

                <div id="term-1" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 01</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Agreement to Terms</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        By accessing or using the CoreUnity Solutions website, client portals, or digital marketing services, you agree to be legally bound by these Terms &amp; Conditions and our Privacy Policy.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        If you are entering into these terms on behalf of a company or legal entity, you represent that you have the authority to bind that organization. If you do not agree with any part of these terms, please discontinue use immediately.
                    </p>
                </div>

                <div id="term-2" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 02</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Scope of Services</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        CoreUnity Solutions provides digital strategy, search engine optimization (SEO), paid media management (PPC), web &amp; mobile app development, branding, and reputation management software solutions.
                    </p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7]">
                        <li>All project deliverables, timelines, and milestones are governed by individual Statements of Work (SOW) or service agreements.</li>
                        <li>Client cooperation, timely feedback, and accurate asset delivery are essential for meeting agreed launch schedules.</li>
                        <li>We reserve the right to modify or enhance platform features to maintain security, compliance, and service quality.</li>
                    </ul>
                </div>

                <div id="term-3" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 03</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Intellectual Property Rights</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        All content, brand trademarks, UI/UX frameworks, graphics, copy, and proprietary software hosted on this website remain the exclusive property of CoreUnity Solutions unless explicitly transferred in writing upon full project settlement.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        You may not reproduce, redistribute, reverse-engineer, or commercially exploit any portion of our website or proprietary tooling without prior written authorization.
                    </p>
                </div>

                <div id="term-4" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 04</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Acceptable Use Policy</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">When accessing our digital properties, you agree not to:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7]">
                        <li>Use the website for any unlawful, fraudulent, or unauthorized commercial purpose.</li>
                        <li>Attempt to probe, scan, or test system vulnerabilities or bypass authentication controls.</li>
                        <li>Transmit malware, automated scraping bots, or disruptive payloads that impair website availability.</li>
                    </ul>
                </div>

                <div id="term-5" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 05</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Payments &amp; Billing</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Fees for agency retainers, software subscriptions, and custom builds are invoiced according to the schedule outlined in your signed proposal. Late payments may result in temporary suspension of active campaigns or staging environments until balances are cleared.
                    </p>
                </div>

                <div id="term-6" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 06</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Limitation of Liability</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        To the fullest extent permitted by law, CoreUnity Solutions shall not be liable for any indirect, incidental, special, or consequential damages — including loss of profits, data, or business interruption — resulting from your use of our website or third-party advertising platforms.
                    </p>
                </div>

                <div id="term-7" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 07</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Governing Law &amp; Jurisdiction</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        These Terms &amp; Conditions are governed by and construed in accordance with the laws of the United Arab Emirates (UAE). Any disputes arising under these terms shall be subject to the exclusive jurisdiction of the competent courts in Dubai, UAE.
                    </p>
                </div>

                <div id="term-8" class="scroll-mt-28">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 08</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Contact Information</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        For questions or clarifications regarding these Terms &amp; Conditions, please contact our team at
                        <a href="mailto:contact@coreunitysolutions.com" class="text-[#BE1C2A] font-medium hover:underline">contact@coreunitysolutions.com</a>
                        or visit our <a href="{{ url('/contact') }}" class="text-[#BE1C2A] font-medium hover:underline">Contact Us</a> page.
                    </p>
                </div>

            </div>

            <!-- Right Column: Sticky Quick Contents & Support Card -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28 self-start">
                <div class="bg-[#fafafa] border border-gray-200/80 rounded-2xl p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-900 mb-4">Quick Contents</h3>
                    <nav class="flex flex-col gap-2.5 text-sm text-gray-600">
                        <a href="#term-1" class="hover:text-[#BE1C2A] transition-colors">1. Agreement to Terms</a>
                        <a href="#term-2" class="hover:text-[#BE1C2A] transition-colors">2. Scope of Services</a>
                        <a href="#term-3" class="hover:text-[#BE1C2A] transition-colors">3. Intellectual Property Rights</a>
                        <a href="#term-4" class="hover:text-[#BE1C2A] transition-colors">4. Acceptable Use Policy</a>
                        <a href="#term-5" class="hover:text-[#BE1C2A] transition-colors">5. Payments &amp; Billing</a>
                        <a href="#term-6" class="hover:text-[#BE1C2A] transition-colors">6. Limitation of Liability</a>
                        <a href="#term-7" class="hover:text-[#BE1C2A] transition-colors">7. Governing Law</a>
                        <a href="#term-8" class="hover:text-[#BE1C2A] transition-colors">8. Contact Information</a>
                    </nav>
                </div>

                <div class="bg-black text-white rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-[#BE1C2A]/30 blur-2xl rounded-full pointer-events-none"></div>
                    <h4 class="text-lg font-semibold mb-2 relative z-10">Need Legal Clarification?</h4>
                    <p class="text-xs sm:text-sm text-gray-300 font-light leading-relaxed mb-5 relative z-10">
                        Have questions about our service agreements or compliance policies? Reach out directly to our team.
                    </p>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center w-full bg-[#BE1C2A] hover:bg-red-700 text-white text-xs sm:text-sm font-medium py-3 px-5 rounded-xl transition-colors relative z-10">
                        Contact CoreUnity &rarr;
                    </a>
                </div>
            </aside>

        </div>
    </section>

</div>
@endsection
