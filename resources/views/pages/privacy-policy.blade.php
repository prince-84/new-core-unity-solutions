@extends('layouts.app')

@section('title', 'Privacy Policy | CoreUnity Solutions')
@section('meta_description', 'Read the CoreUnity Solutions privacy policy to learn how our digital marketing agency collects, uses and protects your personal data and cookies')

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
                Data Protection
            </span>
        </div>

        <h1 class="text-2xl sm:text-3xl md:text-[42px] font-semibold text-white tracking-tight leading-[1.15] max-w-3xl mx-auto mb-5">
            Privacy Policy
        </h1>

        <p class="text-gray-300 text-sm sm:text-base md:text-[17px] max-w-2xl mx-auto leading-relaxed font-light mb-6">
            Your Trust Is What Drives Us — Good marketing starts with understanding people, and that never means taking liberties with their information.
        </p>

        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs text-gray-300 font-light">
            Last Updated: December 2026
        </span>
    </main>

    <!-- Section 2: Main Content & Quick Navigation -->
    <section class="bg-white text-gray-800 py-14 sm:py-20 px-4 sm:px-8 md:px-12 relative z-20 rounded-t-[28px] sm:rounded-t-[40px]">
        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- Left Column: Privacy Sections -->
            <div class="lg:col-span-8 space-y-10 text-left">

                <div id="privacy-intro" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Overview</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Your Trust Is What Drives Us</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Good marketing starts with understanding people, and that never means taking liberties with their information. This policy explains, in plain language, what CoreUnity Solutions collects, why we collect it and the choices you have.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-4">
                        It applies to our forms, emails, calls, WhatsApp chats and social pages, and the services we provide to clients in the United Arab Emirates, Pakistan and elsewhere.
                    </p>
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2">Who we are</h3>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        CoreUnity Solutions is a digital growth and technology agency based in Dubai, UAE. We offer digital marketing, SEO, generative engine optimisation, paid advertising, social media and influencer marketing, branding, web and app development, and AI solutions.
                    </p>
                </div>

                <div id="privacy-1" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 01</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Information we collect</h2>
                    <h3 class="text-base font-semibold text-gray-900 mb-2">Information you give us</h3>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7] mb-4">
                        <li>Name, email address, phone or WhatsApp number and company name.</li>
                        <li>Your consultation topic, contact preference, project brief and messages.</li>
                        <li>Newsletter sign-up details.</li>
                        <li>If you become a client: billing details, contracts, brand assets, feedback and approvals.</li>
                        <li>Access to advertising, analytics, social, hosting or website accounts that you choose to share for a project.</li>
                    </ul>
                    <h3 class="text-base font-semibold text-gray-900 mb-2">Information collected automatically</h3>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-4">
                        When you browse our website, we and our tools may record your IP address, approximate location, device and browser type, referring page, pages viewed, clicks and visit times.
                    </p>
                    <h3 class="text-base font-semibold text-gray-900 mb-2">Information from others</h3>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        We may receive details from advertising, social media and analytics platforms, from referral partners, or from public business sources such as company websites and professional profiles.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Please do not send us sensitive information, such as health records, identity documents or financial account passwords, unless we have asked for it and agreed a secure way to receive it.
                    </p>
                </div>

                <div id="privacy-2" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 02</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">How we use your information</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">We use personal information to:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7]">
                        <li>Reply to enquiries, arrange consultations and prepare proposals.</li>
                        <li>Deliver, manage and report on our services.</li>
                        <li>Issue invoices, collect payments and keep business records.</li>
                        <li>Send service notices and, where you have opted in, marketing updates.</li>
                        <li>Measure and improve our website, content and campaigns.</li>
                        <li>Show relevant advertising, including to past website visitors.</li>
                        <li>Prevent fraud, protect our systems and enforce our agreements.</li>
                        <li>Meet legal, tax and regulatory duties.</li>
                    </ul>
                </div>

                <div id="privacy-3" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 03</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Our grounds for using it</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Depending on the situation, we rely on your consent, the steps needed to enter into or perform a contract, our legal obligations, or another basis permitted by applicable law. Where we rely on consent, you may withdraw it at any time. Withdrawal does not affect what was lawfully done beforehand.
                    </p>
                </div>

                <div id="privacy-4" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 04</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Cookies and tracking</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Cookies are small files stored on your device. We may use essential cookies to keep the site working, analytics cookies to learn what visitors find useful, and advertising pixels to measure campaigns and reach interested audiences.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        You can block or delete cookies in your browser settings, although parts of the site may then work less smoothly. Where the law requires consent for non-essential cookies, we will ask for it first.
                    </p>
                </div>

                <div id="privacy-5" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 05</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">When we work on behalf of clients</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        When we manage a client’s campaigns, leads, website or app, we often handle information about that client’s customers. In most cases, the client decides why and how it is used, and we act on their instructions.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        If your request concerns such information, please contact that business. We will help them respond where appropriate. Clients are responsible for having a lawful basis, and any necessary consent, for the data they share with us.
                    </p>
                </div>

                <div id="privacy-6" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 06</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Who we share information with</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">We do not sell, trade or rent your personal information. We share it only as needed with:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7] mb-3">
                        <li>Providers of hosting, email, CRM, analytics, payment, communication and AI tools.</li>
                        <li>Advertising and social platforms such as Google, Meta, LinkedIn and TikTok.</li>
                        <li>Team members, freelancers and partners bound by confidentiality duties.</li>
                        <li>Professional advisers, auditors and insurers.</li>
                        <li>Courts, regulators or law enforcement where the law requires it.</li>
                        <li>A buyer or successor if our business is reorganised or transferred.</li>
                    </ul>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Third-party platforms also process information under their own privacy policies.
                    </p>
                </div>

                <div id="privacy-7" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 07</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">AI tools</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        We may use AI-assisted tools for research, drafting, design, analysis and chat support. We limit the personal information entered into them, and people review important work. We do not make decisions with legal or similarly significant effects about you using automated processing alone.
                    </p>
                </div>

                <div id="privacy-8" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 08</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">International transfers</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Our team, clients and technology providers may be located in the UAE, Pakistan or other countries. Your information may therefore be processed outside your own country. Where required, we use contractual and other safeguards for these transfers.
                    </p>
                </div>

                <div id="privacy-9" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 09</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">How long we keep it</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">We keep information only as long as we have a good reason to:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7] mb-3">
                        <li>Enquiries that do not become projects: up to 24 months after our last contact.</li>
                        <li>Newsletter details: until you unsubscribe. We then keep a minimal record so we do not email you again.</li>
                        <li>Client, contract and financial records: generally seven years, or longer if the law or a dispute requires it.</li>
                    </ul>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        After that, we delete or anonymise the information.
                    </p>
                </div>

                <div id="privacy-10" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 10</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Security</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        We use reasonable technical and organisational safeguards, such as access controls, secure connections and limited permissions. No website or system is completely secure, so we cannot promise absolute protection. If a breach occurs, we will notify affected people and authorities where the law requires.
                    </p>
                </div>

                <div id="privacy-11" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 11</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Your choices and rights</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">Subject to applicable law, you may ask us to:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7] mb-3">
                        <li>Confirm what we hold and give you a copy.</li>
                        <li>Correct or delete your information.</li>
                        <li>Restrict or object to certain uses, including direct marketing.</li>
                        <li>Transfer information to you or another provider in a usable format.</li>
                    </ul>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Email us at <a href="mailto:contact@coreunitysolutions.com" class="text-[#BE1C2A] font-medium hover:underline">contact@coreunitysolutions.com</a> with the subject “Privacy Request”. We may need to verify your identity, and we aim to respond within 30 days.
                    </p>
                </div>

                <div id="privacy-12" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 12</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Legal framework</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        These include UAE Federal Decree-Law No. 45 of 2021 on the Protection of Personal Data and, where applicable in Pakistan, the Prevention of Electronic Crimes Act, 2016, as amended, together with relevant sector-specific laws, regulations and contractual obligations. We monitor developments in data protection legislation and update our practices as applicable requirements evolve.
                    </p>
                </div>

                <div id="privacy-13" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 13</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Children, links and changes</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Our website and services are intended for businesses and adults, not children under 18. We are not responsible for the privacy practices of websites we link to. We may update this policy, and will revise the date above. Significant changes will be clearly announced.
                    </p>
                </div>

                <div id="privacy-contact" class="scroll-mt-28">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Contact</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Contact us</h2>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7]">
                        <li>CoreUnity Solutions, Churchill Tower, Business Bay, Dubai, UAE</li>
                        <li>Email: <a href="mailto:contact@coreunitysolutions.com" class="text-[#BE1C2A] font-medium hover:underline">contact@coreunitysolutions.com</a></li>
                        <li>Phone and WhatsApp: <a href="tel:+971505559646" class="text-[#BE1C2A] font-medium hover:underline">+971 50 555 9646</a></li>
                    </ul>
                </div>

            </div>

            <!-- Right Column: Sticky Quick Contents & Support Card -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28 self-start">
                <div class="bg-[#fafafa] border border-gray-200/80 rounded-2xl p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-900 mb-4">Quick Contents</h3>
                    <nav class="flex flex-col gap-2 text-sm text-gray-600">
                        <a href="#privacy-intro" class="hover:text-[#BE1C2A] transition-colors">Overview &amp; Who we are</a>
                        <a href="#privacy-1" class="hover:text-[#BE1C2A] transition-colors">1. Information we collect</a>
                        <a href="#privacy-2" class="hover:text-[#BE1C2A] transition-colors">2. How we use your information</a>
                        <a href="#privacy-3" class="hover:text-[#BE1C2A] transition-colors">3. Our grounds for using it</a>
                        <a href="#privacy-4" class="hover:text-[#BE1C2A] transition-colors">4. Cookies and tracking</a>
                        <a href="#privacy-5" class="hover:text-[#BE1C2A] transition-colors">5. Working on behalf of clients</a>
                        <a href="#privacy-6" class="hover:text-[#BE1C2A] transition-colors">6. Who we share information with</a>
                        <a href="#privacy-7" class="hover:text-[#BE1C2A] transition-colors">7. AI tools</a>
                        <a href="#privacy-8" class="hover:text-[#BE1C2A] transition-colors">8. International transfers</a>
                        <a href="#privacy-9" class="hover:text-[#BE1C2A] transition-colors">9. How long we keep it</a>
                        <a href="#privacy-10" class="hover:text-[#BE1C2A] transition-colors">10. Security</a>
                        <a href="#privacy-11" class="hover:text-[#BE1C2A] transition-colors">11. Your choices and rights</a>
                        <a href="#privacy-12" class="hover:text-[#BE1C2A] transition-colors">12. Legal framework</a>
                        <a href="#privacy-13" class="hover:text-[#BE1C2A] transition-colors">13. Children, links and changes</a>
                        <a href="#privacy-contact" class="hover:text-[#BE1C2A] transition-colors">Contact us</a>
                    </nav>
                </div>

                <div class="bg-black text-white rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-[#BE1C2A]/30 blur-2xl rounded-full pointer-events-none"></div>
                    <h4 class="text-lg font-semibold mb-2 relative z-10">Questions About Your Data?</h4>
                    <p class="text-xs sm:text-sm text-gray-300 font-light leading-relaxed mb-5 relative z-10">
                        Want to update or remove your information, or ask about our security practices? Contact our team anytime.
                    </p>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center w-full bg-[#BE1C2A] hover:bg-red-700 text-white text-xs sm:text-sm font-medium py-3 px-5 rounded-xl transition-colors relative z-10">
                        Contact CoreUnity &rarr;
                    </a>
                </div>
            </aside>

        </div>
    </section>

    <!-- Section 3: Privacy FAQs -->
    @php
        $privacyFaqSection = (object) [
            'is_active' => true,
            'title' => 'Privacy FAQs',
            'description' => 'Answers to common questions about how CoreUnity Solutions handles your personal information and data security.',
            'items' => [
                ['question' => 'Do you sell my data?', 'answer' => 'No. We do not sell or rent personal information.'],
                ['question' => 'Why do you need my phone number?', 'answer' => 'To call or message you about your enquiry and project.'],
                ['question' => 'Can I unsubscribe from emails?', 'answer' => 'Yes. Use the unsubscribe link or email us.'],
                ['question' => 'Can I browse without cookies?', 'answer' => 'You can block them in your browser, though some features may suffer.'],
                ['question' => 'Can I ask you to delete my data?', 'answer' => 'Yes. Some records may need to be kept for legal reasons.'],
                ['question' => 'Who owns my advertising audience data?', 'answer' => 'Client data remains the client’s, subject to platform rules and our agreement.'],
                ['question' => 'Do you use AI tools?', 'answer' => 'Yes, where useful, with care over personal information and human review.'],
                ['question' => 'Is my data sent outside my country?', 'answer' => 'It may be, depending on our team and technology providers.'],
                ['question' => 'How should I share account passwords?', 'answer' => 'Prefer role-based access invitations. Never send passwords in ordinary chat or email.'],
                ['question' => 'Who do I contact about a concern?', 'answer' => 'Email contact@coreunitysolutions.com and we will look into it.'],
            ],
        ];
    @endphp
    @include('partials.digital_strategy_faqs', ['faqSection' => $privacyFaqSection])

</div>
@endsection
