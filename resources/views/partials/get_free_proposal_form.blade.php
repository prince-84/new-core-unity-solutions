<!-- ======================================================== -->
<!-- GLOBAL REUSABLE SECTION: GET MY FREE PROPOSAL FORM       -->
<!-- ======================================================== -->
<section id="proposal-form" class="w-full bg-white py-12 sm:py-16 md:py-20 px-4 sm:px-6 md:px-10 lg:px-16 font-sans relative z-10">
    <!-- Rounded Black Card Container with White Borders Around -->
    <div class="max-w-[1240px] lg:max-w-[1300px] mx-auto bg-black text-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-14 lg:p-16 relative overflow-hidden shadow-2xl">
        <!-- Left Wave Background (public/bg-l.png) Inside Card -->
        <div class="absolute inset-0 z-0 pointer-events-none select-none bg-black">
            <img src="{{ asset('bg-l.png') }}" alt="Wave Left" class="w-full h-full object-cover object-left" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center relative z-10">
            <!-- Left Headline Area -->
            <div class="lg:col-span-5 flex flex-col items-start text-left">
                <span class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-4 block">
                    — START THE CONVERSATION
                </span>
                <h2 class="text-[21px] sm:text-4xl lg:text-5xl font-semibold text-white leading-[1.22] sm:leading-[1.12] tracking-tight mb-4 sm:mb-6">
                    Get<br class="hidden sm:inline">
                    My FREE<br>
                    <span class="text-[#BE1C2A]">Digital<br class="hidden sm:inline"> Marketing</span><br class="hidden sm:inline">
                    Proposal
                </h2>
                <p class="text-xs sm:text-sm text-gray-300 leading-relaxed max-w-sm">
                    Tell us where your business is today and what you want to achieve. We'll use the details to shape a focused starting point for your marketing plan.
                </p>
            </div>

            <!-- Right Form Fields -->
            <div class="lg:col-span-7 w-full text-left">
                @if(session('success'))
                    <div class="mb-4 p-3.5 rounded-xl bg-green-500/20 border border-green-500/40 text-green-200 text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                <div id="proposalSuccessBox" class="hidden mb-4 p-5 rounded-2xl bg-emerald-950/60 border border-emerald-500/50 text-white text-center space-y-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center mx-auto text-lg font-bold">✓</div>
                    <h4 class="text-lg font-bold">Proposal Request Received!</h4>
                    <p class="text-xs text-gray-300">Thank you! Our digital marketing specialists will contact you within 24 hours.</p>
                </div>

                <form id="globalProposalForm" action="{{ route('lead.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="form_type" value="Get Free Digital Marketing Proposal" />

                    <!-- Row 1: Name (First Name & Last Name) -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">Name</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="first_name" required placeholder="First Name*" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                            <input type="text" name="last_name" required placeholder="Last Name*" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                        </div>
                    </div>

                    <!-- Row 2: Email & Phone -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Email Address</label>
                            <input type="email" name="email" required placeholder="Email Address*" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Phone</label>
                            <input type="tel" name="phone" required placeholder="Phone*" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                        </div>
                    </div>

                    <!-- Row 3: Company & Website -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Company/Organization</label>
                            <input type="text" name="company" placeholder="Company/Organization" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Website</label>
                            <input type="text" name="website" placeholder="https://" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                        </div>
                    </div>

                    <!-- Row 4: Monthly Budget & Company Size -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Monthly Marketing Budget</label>
                            <select name="budget" class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] cursor-pointer">
                                <option value="" disabled selected>Select Budget</option>
                                <option value="$500 - $1,500">$500 - $1,500</option>
                                <option value="$1,500 - $3,000">$1,500 - $3,000</option>
                                <option value="$3,000 - $5,000">$3,000 - $5,000</option>
                                <option value="$5,000 - $10,000">$5,000 - $10,000</option>
                                <option value="$10,000+">$10,000+</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Company Size</label>
                            <input type="text" name="company_size" placeholder="Company Size" 
                                   class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                        </div>
                    </div>

                    <!-- Row 5: Message -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">Message</label>
                        <textarea name="message" rows="3" placeholder="Tell us about your goals, challenges, and priorities." 
                                  class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400 resize-none"></textarea>
                    </div>

                    <!-- Row 6: How did you hear about US -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">How did you hear about US?</label>
                        <input type="text" name="referral_source" placeholder="How did you hear about US?" 
                               class="w-full px-3.5 py-2.5 rounded-md bg-white text-gray-900 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#BE1C2A] placeholder-gray-400" />
                    </div>

                    <div id="proposalErrorBox" class="hidden text-xs text-red-400 bg-red-950/40 border border-red-800/50 p-3 rounded-lg text-center font-medium"></div>

                    <!-- Row 7: Submit Button & Disclaimer -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 pt-2">
                        <button type="submit" 
                                id="globalProposalBtn"
                                class="bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold px-8 py-3 rounded-md text-xs sm:text-sm tracking-wider uppercase transition-colors shadow-lg cursor-pointer shrink-0">
                            SUBMIT
                        </button>
                        <p class="text-[11px] text-gray-400 leading-normal">
                            By submitting your phone number, you agree to receiving texts from US.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
