@extends('layouts.app')

@section('title', ($page->meta_title ?? 'Case Studies | CoreUnity Solutions Dubai'))
@section('meta_description', ($page->meta_description ?? 'Stories of strategy, creativity, and measurable impact. Explore CoreUnity Solutions digital marketing case studies in Dubai and UAE.'))
@include('partials.page_schema', [
    'kind' => 'inner',
    'pageType' => 'WebPage',
    'title' => ($page->meta_title ?? 'Case Studies | CoreUnity Solutions Dubai'),
    'crumbName' => 'Case Studies',
])

@section('content')
<div class="bg-black text-white relative flex flex-col font-sans min-h-screen overflow-hidden">
    
    <!-- Atmospheric Red Radial Glow for Hero -->
    <div 
        class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[550px] pointer-events-none z-0"
        style="background: radial-gradient(circle at top center, rgba(160, 20, 25, 0.45) 0%, transparent 65%); filter: blur(55px);">
    </div>

    @if(!isset($caseStudyHero?->is_active) || $caseStudyHero->is_active)
    <!-- Section 1: Hero Section (Matching Figma Dicto) -->
    <main class="flex flex-col items-center justify-center relative z-10 px-4 pt-36 md:pt-44 pb-20 md:pb-28 text-center">
        
        <!-- Top Pill Badge -->
        <div class="flex items-center justify-center gap-2.5 mb-6">
            <div class="relative flex items-center justify-center">
                <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full"></div>
                <div class="absolute w-2.5 h-2.5 bg-[#BE1C2A] rounded-full animate-ping opacity-75"></div>
            </div>
            <h1 class="text-sm md:text-base font-medium tracking-wide text-white">
                {{ $caseStudyHero?->mini_title ?? 'Case Studies' }}
            </h1>
        </div>
        
        <!-- Main Heading -->
        <h2 class="text-2xl sm:text-3xl md:text-[38px] lg:text-[42px] font-semibold text-white tracking-tight leading-[1.2] max-w-4xl mx-auto mb-6">
            {!! nl2br(e($caseStudyHero?->main_title ?? "Stories of strategy,\ncreativity, and measurable impact.")) !!}
        </h2>

        <!-- Sub-description -->
        <p class="text-gray-300 text-sm sm:text-base md:text-lg lg:text-[19px] max-w-3xl mx-auto leading-relaxed font-light">
            {!! nl2br(e($caseStudyHero?->description ?? "Real brands, real challenges, real transformations. Explore how we help\nteams grow with design, data, and intelligent marketing.")) !!}
        </p>
        
    </main>
    @endif

    <!-- Section 2: OUR WORK & Innovation Cards Grid (Shared Global Partial) -->
    @include('partials.our_work', ['cardsPerCategory' => 6])

    <!-- Section 3: Get My FREE Digital Marketing Proposal Form (Global Shared Partial) -->
    @include('partials.get_free_proposal_form')

    <!-- Section 4: Digital Strategy Development FAQs -->
    @php
        $csFaqs = is_array($page?->sections['faqs'] ?? null) ? $page->sections['faqs'] : null;
        $csFaqsActive = !is_array($csFaqs) || (($csFaqs['is_active'] ?? true) !== false);
        $csFaqItems = is_array($csFaqs['items'] ?? null) ? array_values(array_filter($csFaqs['items'], fn ($i) => !empty($i['question']) || !empty($i['answer']))) : [];
        $csFaqModel = ($csFaqs && !empty($csFaqItems)) ? new \App\Models\FaqSection([
            'title' => $csFaqs['title'] ?? \App\Models\FaqSection::DEFAULT_TITLE,
            'description' => $csFaqs['subtitle'] ?? \App\Models\FaqSection::DEFAULT_DESCRIPTION,
            'items' => $csFaqItems,
            'is_active' => true,
        ]) : null;
    @endphp
    @if($csFaqsActive)
        @include('partials.digital_strategy_faqs', ['faqSection' => $csFaqModel])
    @endif

</div>
@endsection

@push('scripts')
<script>
    function togglePortfolioFaq(button) {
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
    }

    function filterPortfolioCategory(category, button) {
        document.querySelectorAll('.portfolio-tab').forEach(tab => {
            tab.classList.remove('text-[#BE1C2A]', 'font-bold', 'border-b-2', 'border-[#BE1C2A]', 'pb-1');
            tab.classList.add('text-gray-600');
        });
        button.classList.remove('text-gray-600');
        button.classList.add('text-[#BE1C2A]', 'font-bold', 'border-b-2', 'border-[#BE1C2A]', 'pb-1');
    }

    // Ajax Form Submission for Proposal Form
    const proposalForm = document.getElementById('globalProposalForm') || document.getElementById('portfolioProposalForm');
    proposalForm?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = this;
        const btn = document.getElementById('globalProposalBtn') || document.getElementById('proposalSubmitBtn');
        const err = document.getElementById('proposalErrorBox') || document.getElementById('proposalErrorMsg');
        const successBox = document.getElementById('proposalSuccessBox') || document.getElementById('proposalSuccessMsg');
        
        btn.disabled = true;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="inline-block animate-spin mr-2">⟳</span> SUBMITTING...';
        err.classList.add('hidden');

        try {
            const formData = new FormData(form);
            const firstName = formData.get('first_name') || '';
            const lastName = formData.get('last_name') || '';
            formData.set('name', (firstName + ' ' + lastName).trim() || 'Website Visitor');

            const businessNote = formData.get('message') || '';
            const company = formData.get('company') || '';
            const website = formData.get('website') || '';
            const budget = formData.get('budget') || '';
            const companySize = formData.get('company_size') || '';
            const source = formData.get('referral_source') || formData.get('hear_about_us') || '';
            
            let fullMessage = businessNote;
            const extraDetails = [];
            if (company) extraDetails.push(`Company: ${company}`);
            if (website) extraDetails.push(`Website: ${website}`);
            if (budget) extraDetails.push(`Budget: ${budget}`);
            if (companySize) extraDetails.push(`Company Size: ${companySize}`);
            if (source) extraDetails.push(`Source: ${source}`);
            if (extraDetails.length > 0) {
                fullMessage = (fullMessage ? fullMessage + "\n\n" : "") + "--- Proposal Lead Details ---\n" + extraDetails.join("\n");
            }
            formData.set('message', fullMessage);

            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            if (res.ok) {
                form.classList.add('hidden');
                successBox.classList.remove('hidden');
            } else {
                const data = await res.json().catch(() => ({}));
                err.textContent = data.message || 'Failed to submit proposal request. Please try again.';
                err.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        } catch (ex) {
            form.submit();
        }
    });
</script>
@endpush
