@extends('layouts.app')

@section('title', 'Terms and Conditions | CoreUnity Solutions')
@section('meta_description', 'Read the CoreUnity Solutions terms and conditions for using our website and our digital marketing, web development and branding services.')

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
            Great partnerships run on clear expectations. These Terms explain how you may use our website and how we work together.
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

                <div id="term-intro" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Overview</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Great partnerships run on clear expectations.</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        These Terms explain how you may use our website and how we work together. By using coreunitysolutions.com or engaging CoreUnity Solutions you agree to them. If you act for a business, you confirm that you have authority to bind it.
                    </p>
                </div>

                <div id="term-1" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 01</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Definitions and order of priority</h2>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7] mb-3">
                        <li>“CoreUnity Solutions” or “we” means the legal entity operating under the CoreUnity Solutions name and providing the services described in the applicable Proposal.</li>
                        <li>“Client” means a person or business buying our services. “Proposal” means a written quotation, proposal, statement of work or service agreement accepted by the Client. “Deliverables” means the work we create under it.</li>
                    </ul>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        If a signed agreement or Proposal conflicts with these Terms, that document takes priority.
                    </p>
                </div>

                <div id="term-2" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 02</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Our services</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Our services include digital marketing, SEO, generative engine optimization, pay-per-click advertising, social media and influencer marketing, branding, creative design, web, ecommerce and app development, chatbots, AI, and virtual and augmented reality.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        The scope, timeline, fees and inclusions for each project are set out in its Proposal. Website content is general information and is not a binding offer.
                    </p>
                </div>

                <div id="term-3" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 03</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Getting started</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        A project begins once the Proposal is accepted in writing and any required advance payment is received. Electronic acceptance, including by email, is valid to the extent permitted by law.
                    </p>
                </div>

                <div id="term-4" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 04</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Changes and approvals</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Ideas evolve, and we welcome that. Requests outside the agreed scope may change the price or timeline, and we will confirm these in writing before starting the extra work. Unless the Proposal specifies otherwise, the number of included revision rounds will be confirmed before work begins.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Please check Deliverables carefully before approving them, especially prices, offers, claims, spellings and legal notices. Approved work may be published as approved.
                    </p>
                </div>

                <div id="term-5" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 05</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Your responsibilities</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">You agree to:</p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7] mb-3">
                        <li>Provide accurate information, materials, access and feedback on time.</li>
                        <li>Own or have permission to use everything you supply.</li>
                        <li>Make sure your products, offers and claims are truthful and lawful.</li>
                        <li>Hold the licences and approvals your business and advertising require.</li>
                        <li>Obtain any consent needed for customer lists or marketing messages.</li>
                        <li>Keep your accounts and backups secure unless we have agreed to manage them.</li>
                    </ul>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Delays in any of these may move our delivery dates.
                    </p>
                </div>

                <div id="term-6" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 06</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Fees and payment</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Fees, currency and payment dates appear in the Proposal or invoice. Unless stated otherwise, invoices are due within seven days. Taxes, including UAE VAT or applicable Pakistani taxes, are added where required.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Advertising budgets, influencer fees, software, domains, hosting, stock media and other third-party costs are separate unless expressly included. If an invoice is overdue, we may pause work after written notice until it is paid.
                    </p>
                </div>

                <div id="term-7" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 07</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Cancellation and refunds</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Either party may end a monthly retainer with 30 days’ written notice, subject to any minimum term in the Proposal. Project cancellations must also be in writing.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        You pay for work completed and non-cancellable costs committed up to the end date. Any unused advance beyond those amounts will be refunded. Spent advertising budgets and third-party fees are refundable only if the supplier refunds them. Nothing here limits rights that the law does not allow us to exclude.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Either party may terminate immediately for a serious breach that is not fixed within 14 days of notice, or at once for unlawful conduct or insolvency.
                    </p>
                </div>

                <div id="term-8" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 08</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Marketing results</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        We commit to skill, care and honest reporting. We cannot guarantee rankings, AI search mentions, traffic, leads, sales, followers or return on advertising spend. These depend on competition, budget, market conditions, your product and platform algorithms.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Examples and case studies show past work and do not promise the same outcome.
                    </p>
                </div>

                <div id="term-9" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 09</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Third-party platforms and influencers</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        Search engines, social networks, app stores, hosts and payment providers set their own rules. They may reject advertisements, change features, suspend accounts or suffer outages. We will help where we reasonably can, but we do not control their decisions.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Influencer campaigns must include appropriate disclosures. Creators and advertisers must hold any permits required where the content is produced or promoted.
                    </p>
                </div>

                <div id="term-10" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 10</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Acceptable content</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        We may decline or stop work that is unlawful, misleading, defamatory, hateful, infringing, harmful or contrary to public morals or platform rules in a relevant market. We may also refuse fake reviews, bought engagement and spam.
                    </p>
                </div>

                <div id="term-11" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 11</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Intellectual property</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        You keep ownership of the materials you supply and allow us to use them to deliver your project. Once you have paid in full, ownership of the final Deliverables created specifically for you transfers to you, unless the Proposal states otherwise.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        We retain our pre-existing tools, code libraries, templates, methods and know-how, and grant you a non-exclusive licence to use any that are built into your Deliverables. Third-party and open-source items remain subject to their own licences. Unused concepts stay with us.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        We may show non-confidential work in our portfolio unless you ask us in writing not to.
                    </p>
                </div>

                <div id="term-12" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 12</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Confidentiality and data</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Each party will protect the other’s non-public business information and use it only for the engagement, unless disclosure is required by law. Our Privacy Policy explains how we handle personal information. Where our services involve processing personal data on a client's behalf, the parties will enter into an appropriate data processing agreement setting out their respective responsibilities, in accordance with applicable data protection laws.
                    </p>
                </div>

                <div id="term-13" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 13</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Website use</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Do not misuse our website, attempt unauthorized access, introduce malicious code, scrape it in a disruptive way or copy our content for commercial use without permission. We do not guarantee that the site will always be available or error-free.
                    </p>
                </div>

                <div id="term-14" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 14</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Liability and indemnity</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        To the fullest extent permitted by law, we are not liable for indirect or consequential loss, or loss of profit, goodwill or data. Our total liability for a claim relating to services is limited to the service fees paid to us for those services in the three months before the event giving rise to it.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-3">
                        These limits do not cover liability that cannot legally be limited.
                    </p>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        You agree to cover reasonable losses and costs from third-party claims caused by your materials, products, claims, unlawful instructions or breach of these Terms.
                    </p>
                </div>

                <div id="term-15" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 15</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Events beyond control</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Neither party is liable for delay caused by events reasonably beyond its control, such as natural disasters, government action, internet or power failures, cyberattacks or major platform outages. This does not cancel payment for work already performed.
                    </p>
                </div>

                <div id="term-16" class="scroll-mt-28 pb-8 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 16</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">Disputes and governing law</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal">
                        Please talk to us first. Both parties will try to resolve a dispute in good faith within 30 days of written notice. These Terms are governed by the laws of the Emirate of Dubai and the applicable federal laws of the UAE. The courts of Dubai have jurisdiction, subject to any mandatory rights or rules that apply in Pakistan or elsewhere.
                    </p>
                </div>

                <div id="term-17" class="scroll-mt-28">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#BE1C2A] block mb-2">Section 17</span>
                    <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mb-3 tracking-tight">General terms and contact</h2>
                    <p class="text-sm sm:text-[15px] text-gray-600 leading-[1.75] font-normal mb-4">
                        If one provision is unenforceable, the others remain in effect. A delay in enforcing a right does not waive it. We may update these Terms; changes will not alter an accepted Proposal without written agreement.
                    </p>
                    <ul class="list-disc pl-5 space-y-2 text-sm sm:text-[15px] text-gray-600 leading-[1.7]">
                        <li>Email: <a href="mailto:contact@coreunitysolutions.com" class="text-[#BE1C2A] font-medium hover:underline">contact@coreunitysolutions.com</a></li>
                        <li>Phone: <a href="tel:+971505559646" class="text-[#BE1C2A] font-medium hover:underline">+971 50 555 9646</a></li>
                        <li>Address: Churchill Tower, Business Bay, Dubai, UAE</li>
                    </ul>
                </div>

            </div>

            <!-- Right Column: Sticky Quick Contents & Support Card -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28 self-start">
                <div class="bg-[#fafafa] border border-gray-200/80 rounded-2xl p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-900 mb-4">Quick Contents</h3>
                    <nav class="flex flex-col gap-2 text-sm text-gray-600">
                        <a href="#term-intro" class="hover:text-[#BE1C2A] transition-colors">Overview</a>
                        <a href="#term-1" class="hover:text-[#BE1C2A] transition-colors">1. Definitions and priority</a>
                        <a href="#term-2" class="hover:text-[#BE1C2A] transition-colors">2. Our services</a>
                        <a href="#term-3" class="hover:text-[#BE1C2A] transition-colors">3. Getting started</a>
                        <a href="#term-4" class="hover:text-[#BE1C2A] transition-colors">4. Changes and approvals</a>
                        <a href="#term-5" class="hover:text-[#BE1C2A] transition-colors">5. Your responsibilities</a>
                        <a href="#term-6" class="hover:text-[#BE1C2A] transition-colors">6. Fees and payment</a>
                        <a href="#term-7" class="hover:text-[#BE1C2A] transition-colors">7. Cancellation and refunds</a>
                        <a href="#term-8" class="hover:text-[#BE1C2A] transition-colors">8. Marketing results</a>
                        <a href="#term-9" class="hover:text-[#BE1C2A] transition-colors">9. Third-party platforms</a>
                        <a href="#term-10" class="hover:text-[#BE1C2A] transition-colors">10. Acceptable content</a>
                        <a href="#term-11" class="hover:text-[#BE1C2A] transition-colors">11. Intellectual property</a>
                        <a href="#term-12" class="hover:text-[#BE1C2A] transition-colors">12. Confidentiality and data</a>
                        <a href="#term-13" class="hover:text-[#BE1C2A] transition-colors">13. Website use</a>
                        <a href="#term-14" class="hover:text-[#BE1C2A] transition-colors">14. Liability and indemnity</a>
                        <a href="#term-15" class="hover:text-[#BE1C2A] transition-colors">15. Events beyond control</a>
                        <a href="#term-16" class="hover:text-[#BE1C2A] transition-colors">16. Disputes and governing law</a>
                        <a href="#term-17" class="hover:text-[#BE1C2A] transition-colors">17. General terms &amp; contact</a>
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

    <!-- Section 3: Terms & Conditions FAQs -->
    @php
        $termsFaqSection = (object) [
            'is_active' => true,
            'title' => 'Terms and Conditions FAQs',
            'description' => 'Quick answers to common questions about project proposals, revisions, cancellations, refunds and ownership.',
            'items' => [
                ['question' => 'Do you guarantee first-page rankings?', 'answer' => 'No. We promise careful work and honest reporting, not rankings.'],
                ['question' => 'Is ad spend included in your fee?', 'answer' => 'Only if your Proposal expressly says so.'],
                ['question' => 'How many revisions do I get?', 'answer' => 'Limited per item, depending on your Proposal.'],
                ['question' => 'Can I cancel a monthly retainer?', 'answer' => 'Yes, with 30 days’ written notice, subject to any minimum term.'],
                ['question' => 'Will I get a refund?', 'answer' => 'Unused advances are refundable after completed work and committed costs.'],
                ['question' => 'Who owns my website or designs?', 'answer' => 'You own custom final Deliverables after full payment, subject to section 11.'],
                ['question' => 'Can my project scope change?', 'answer' => 'Yes. We confirm any new cost and timeline first.'],
                ['question' => 'What if a platform suspends my account?', 'answer' => 'We will help where possible, but the platform makes the decision.'],
                ['question' => 'Can you work with clients in Pakistan?', 'answer' => 'Yes. Mandatory Pakistani rules continue to apply where relevant.'],
                ['question' => 'How do I raise a complaint?', 'answer' => 'Email us with your project name and concern so we can resolve it.'],
            ],
        ];
    @endphp
    @include('partials.digital_strategy_faqs', ['faqSection' => $termsFaqSection])

</div>
@endsection
