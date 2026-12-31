@extends('layouts.app')

@section('title', ($page->meta_title ?? 'Contact Us | CoreUnity Solutions, Business Bay Dubai'))
@section('meta_description', ($page->meta_description ?? 'Contact CoreUnity Solutions, a Dubai digital marketing agency, for web development, SEO & branding services. Located in Business Bay, Dubai.'))
@include('partials.page_schema', [
    'kind' => 'inner',
    'pageType' => 'ContactPage',
    'title' => ($page->meta_title ?? 'Contact Us | CoreUnity Solutions, Business Bay Dubai'),
    'crumbName' => 'Contact Us',
])

@section('content')
<div class="bg-black text-white relative flex flex-col font-sans min-h-screen overflow-hidden">
    
    @if(!isset($contactHero?->is_active) || $contactHero->is_active)
    <!-- Background Red Radial Glow for Hero -->
    <div 
        class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[600px] pointer-events-none z-0"
        style="background: radial-gradient(circle at top center, rgba(153, 17, 17, 0.35) 0%, transparent 65%); filter: blur(45px);">
    </div>

    <!-- Section 1: Contact Hero Section -->
    <main class="flex-1 flex flex-col items-center justify-center relative z-10 px-4 min-h-[50vh] md:min-h-[60vh] pt-32 pb-16 md:py-0">
        <div class="flex flex-col items-center text-center">
            
            <div class="flex items-center gap-3 mb-6">
                <div class="relative">
                    <div class="absolute inset-0 bg-[#BE1C2A] blur-[4px] rounded-full scale-[2] opacity-70"></div>
                    <div class="w-2.5 h-2.5 bg-[#BE1C2A] rounded-full relative z-10"></div>
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-[36px] font-semibold tracking-wide text-white">
                    {{ $contactHero?->mini_title ?? 'Contact Us' }}
                </h1>
            </div>
            
            <h2 class="text-center text-xl sm:text-2xl md:text-[28px] lg:text-[32px] font-normal leading-snug text-gray-200 max-w-2xl mx-auto break-words">
                {!! nl2br(e($contactHero?->main_title ?? "Lets get in touch and build\nsomething great together")) !!}
            </h2>
            
        </div>
    </main>
    @endif

    @if(!isset($contactDetails?->is_active) || $contactDetails->is_active)
    <!-- Section 2: Contact Form & Info Section -->
    <section class="bg-white text-black py-16 md:py-20 px-4 sm:px-6 md:px-12 w-full relative z-20 -mt-10 md:-mt-20 overflow-hidden font-sans">
        <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-start">
            
            <!-- Left Side: Text and Contact Info -->
            <div class="flex flex-col justify-center">
                <h2 class="text-2xl sm:text-3xl lg:text-[42px] font-light text-[#1f1f1f] mb-4 tracking-tight leading-tight [&_p]:m-0">
                    @if(filled($contactDetails?->title_highlight) || filled($contactDetails?->title_suffix))
                        {{ $contactDetails?->title_prefix ?? 'Get' }} <span class="text-[#BE1C2A] font-bold">{{ $contactDetails?->title_highlight ?? 'with' }}</span> {{ $contactDetails?->title_suffix ?? 'us' }}
                    @else
                        {!! \App\Models\Page::inlineHtml($contactDetails?->title_prefix ?: 'Get <span class="text-[#BE1C2A] font-bold">with</span> us') !!}
                    @endif
                </h2>
                <p class="text-gray-500 text-[15px] md:text-[16px] leading-relaxed mb-8 md:mb-10 max-w-[500px]">
                    {{ $contactDetails?->description ?? "We'd love to hear from you! Our team is here to provide dedicated support, answer your questions, and help bring your next project to life. Feel free to reach out to us" }}
                </p>

                <div class="flex flex-col gap-5">
                    
                    <!-- Phone & Email Box -->
                    <div class="border border-gray-200 rounded-[20px] flex flex-col sm:flex-row items-center p-6 bg-[#fafafa] transition-all duration-300 hover:scale-[1.02] hover:shadow-lg hover:border-red-200 cursor-pointer group gap-6 sm:gap-0">
                        <!-- Phone -->
                        <div class="flex-1 flex flex-col items-center justify-center text-center px-4 w-full">
                            <div class="w-8 h-8 mb-3 flex items-center justify-center">
                                <img src="{{ asset('phone_logo.png') }}" alt="Phone" class="w-full h-full object-contain" />
                            </div>
                            <h4 class="font-bold text-[#1f1f1f] text-[15px] mb-1">Phone Number</h4>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactDetails?->phone ?? '+17869924808') }}" class="text-gray-400 hover:text-black transition-colors text-[13px]">
                                {{ $contactDetails?->phone ?? '+1 786 992 4808' }}
                            </a>
                        </div>
                        
                        <!-- Divider -->
                        <div class="hidden sm:block w-[1px] h-20 bg-gray-200 shrink-0"></div>
                        <div class="block sm:hidden w-full h-[1px] bg-gray-200"></div>
                        
                        <!-- Email -->
                        <div class="flex-1 flex flex-col items-center justify-center text-center px-4 w-full">
                            <div class="w-8 h-8 mb-3 flex items-center justify-center">
                                <img src="{{ asset('mail_logo.png') }}" alt="Email" class="w-full h-full object-contain" />
                            </div>
                            <h4 class="font-bold text-[#1f1f1f] text-[15px] mb-1">Email Address</h4>
                            <a href="mailto:{{ $contactDetails?->email ?? 'contact@coreunitysolutions.com' }}" class="text-gray-400 hover:text-black transition-colors text-[13px] break-all">
                                {{ $contactDetails?->email ?? 'contact@coreunitysolutions.com' }}
                            </a>
                        </div>
                    </div>

                    <!-- Address Box -->
                    <div class="border border-gray-200 rounded-[20px] flex items-center p-6 bg-[#fafafa] gap-5 sm:gap-6 transition-all duration-300 hover:scale-[1.02] hover:shadow-lg hover:border-red-200 cursor-pointer group">
                        <div class="w-10 h-10 shrink-0 ml-1 sm:ml-4 flex items-center justify-center">
                            <img src="{{ asset('loc_logo.png') }}" alt="Address" class="w-full h-full object-contain" />
                        </div>
                        <div class="flex flex-col">
                            <h4 class="font-bold text-[#1f1f1f] text-[15px] mb-1">Address</h4>
                            <p class="text-gray-400 text-[13px]">{{ $contactDetails?->address ?? 'Churchill Tower, Business Bay, Dubai, UAE' }}</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="bg-[#18181b] border border-white/10 rounded-[28px] p-6 sm:p-8 lg:p-9 shadow-2xl w-full">
                
                <div id="contactSuccessState" class="hidden bg-[#242427] border border-emerald-500/30 rounded-2xl p-8 text-center space-y-4">
                    <div class="w-14 h-14 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center mx-auto text-2xl font-bold">âœ“</div>
                    <h3 class="text-2xl font-bold text-white">Proposal Request Received!</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Thank you for reaching out to CoreUnity. Our team will review your business details and send your customized proposal within 24 hours.
                    </p>
                </div>

                <form id="contactPageForm" action="{{ route('lead.submit') }}" method="POST" class="flex flex-col gap-3.5">
                    @csrf
                    <input type="hidden" name="form_type" value="Contact Us Proposal Form" />
                    
                    <!-- Row 1: First Name & Last Name -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <input
                            type="text"
                            name="first_name"
                            required
                            placeholder="First Name*"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 transition-colors"
                        />
                        <input
                            type="text"
                            name="last_name"
                            placeholder="Last Name"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 transition-colors"
                        />
                    </div>

                    <!-- Row 2: Company / Organization & Website -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <input
                            type="text"
                            name="company"
                            required
                            placeholder="Company / Organization*"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 transition-colors"
                        />
                        <input
                            type="text"
                            name="website"
                            placeholder="Website"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 transition-colors"
                        />
                    </div>

                    <!-- Row 3: Email Address & Phone -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="Email Address*"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 transition-colors"
                        />
                        <input
                            type="tel"
                            name="phone"
                            required
                            placeholder="Phone Number*"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 transition-colors"
                        />
                    </div>

                    <!-- Row 4: Monthly Marketing Budget & Company Size -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="relative">
                            <select
                                name="budget"
                                required
                                class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-gray-300 outline-none appearance-none focus:border-white/25 cursor-pointer transition-colors pr-10"
                            >
                                <option value="" disabled selected class="text-gray-400 bg-[#242427]">Monthly Marketing Budget*</option>
                                <option value="1k-3k" class="text-white bg-[#1c1c1f]">$1,000 - $3,000 / mo</option>
                                <option value="3k-5k" class="text-white bg-[#1c1c1f]">$3,000 - $5,000 / mo</option>
                                <option value="5k-10k" class="text-white bg-[#1c1c1f]">$5,000 - $10,000 / mo</option>
                                <option value="10k-25k" class="text-white bg-[#1c1c1f]">$10,000 - $25,000 / mo</option>
                                <option value="25k-plus" class="text-white bg-[#1c1c1f]">$25,000+ / mo</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <div class="relative">
                            <select
                                name="company_size"
                                required
                                class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-gray-300 outline-none appearance-none focus:border-white/25 cursor-pointer transition-colors pr-10"
                            >
                                <option value="" disabled selected class="text-gray-400 bg-[#242427]">Company Size*</option>
                                <option value="1-10" class="text-white bg-[#1c1c1f]">1 - 10 employees</option>
                                <option value="11-50" class="text-white bg-[#1c1c1f]">11 - 50 employees</option>
                                <option value="51-200" class="text-white bg-[#1c1c1f]">51 - 200 employees</option>
                                <option value="200-plus" class="text-white bg-[#1c1c1f]">200+ employees</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: How did you hear about CoreUnity? -->
                    <div class="relative">
                        <select
                            name="hear_about_us"
                            class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-gray-300 outline-none appearance-none focus:border-white/25 cursor-pointer transition-colors pr-10"
                        >
                            <option value="" disabled selected class="text-gray-400 bg-[#242427]">How did you hear about CoreUnity?</option>
                            <option value="google" class="text-white bg-[#1c1c1f]">Google Search / Maps</option>
                            <option value="social-media" class="text-white bg-[#1c1c1f]">Social Media (LinkedIn, Instagram)</option>
                            <option value="referral" class="text-white bg-[#1c1c1f]">Recommendation / Referral</option>
                            <option value="clutch" class="text-white bg-[#1c1c1f]">Clutch / Directory</option>
                            <option value="other" class="text-white bg-[#1c1c1f]">Other</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Row 6: Tell us about your business -->
                    <textarea
                        name="message"
                        rows="2"
                        placeholder="Tell us about your business"
                        class="w-full bg-[#242427] border border-white/5 rounded-xl px-4 py-3 text-sm text-white placeholder:text-gray-400 outline-none focus:border-white/25 resize-none transition-colors"
                    ></textarea>

                    <!-- Row 7: Consent Checkbox -->
                    <label class="flex items-center gap-2.5 cursor-pointer select-none text-left pt-0.5">
                        <input
                            type="checkbox"
                            name="consent"
                            checked
                            class="w-4 h-4 rounded bg-[#242427] border-white/20 text-[#BE1C2A] focus:ring-0 focus:ring-offset-0 cursor-pointer accent-[#BE1C2A]"
                        />
                        <span class="text-[12.5px] text-gray-400 hover:text-gray-300 transition-colors">
                            I consent to receive notifications and promotional messages
                        </span>
                    </label>

                    <div id="contactErrorMsg" class="hidden text-xs text-red-400 bg-red-950/40 border border-red-800/50 p-3 rounded-lg text-center font-medium"></div>

                    <!-- Row 8: Submit Button -->
                    <button
                        type="submit"
                        id="contactSubmitBtn"
                        class="w-full bg-[#BE1C2A] hover:bg-[#b0222e] active:scale-[0.99] text-white font-bold py-3.5 rounded-xl transition-all duration-200 text-sm tracking-wide uppercase flex items-center justify-center gap-2 cursor-pointer shadow-lg mt-1"
                    >
                        SEND MY FREE PROPOSAL
                    </button>

                    <!-- Row 9: Urgent Call Footnote -->
                    <p class="text-center text-[12px] text-gray-400 pt-1">
                        In a hurry? Give us a call now at 
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactDetails?->phone ?? '+17869924808') }}" class="text-white hover:text-red-400 font-semibold underline decoration-white/30 underline-offset-2 transition-colors">
                            {{ $contactDetails?->phone ?? '+1 786 992 4808' }}
                        </a>
                    </p>
                </form>

            </div>

        </div>
    </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
    document.getElementById('contactPageForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = this;
        const btn = document.getElementById('contactSubmitBtn');
        const err = document.getElementById('contactErrorMsg');
        const successBox = document.getElementById('contactSuccessState');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="inline-block animate-spin mr-2">âŸ³</span> Sending...';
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
            const source = formData.get('hear_about_us') || '';
            
            let fullMessage = businessNote;
            const extraDetails = [];
            if (company) extraDetails.push(`Company: ${company}`);
            if (website) extraDetails.push(`Website: ${website}`);
            if (budget) extraDetails.push(`Budget: ${budget}`);
            if (companySize) extraDetails.push(`Company Size: ${companySize}`);
            if (source) extraDetails.push(`Source: ${source}`);
            if (extraDetails.length > 0) {
                fullMessage = (fullMessage ? fullMessage + "\n\n" : "") + "--- Lead Details ---\n" + extraDetails.join("\n");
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
                btn.textContent = 'SEND MY FREE PROPOSAL';
            }
        } catch (ex) {
            // Standard form fallback
            form.submit();
        }
    });
</script>
@endpush
