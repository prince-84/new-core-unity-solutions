@php
    $testimonial = $testimonialSection ?? \App\Models\TestimonialSection::current();
    $cards = array_values($testimonial?->resolved_cards ?? \App\Models\TestimonialSection::defaultCards());
@endphp

@if(!isset($testimonial?->is_active) || $testimonial->is_active)
<section class="relative w-full h-auto min-h-[420px] sm:min-h-[553px] py-12 sm:py-20 flex items-center justify-center bg-white text-black px-4 sm:px-6 overflow-hidden font-sans border-t border-gray-100">
    <div class="absolute inset-0 z-0 opacity-100 pointer-events-none"
        style="background-image: url('{{ $testimonial?->light_bg_image_url ?? asset('white_bg.png') }}'); background-size: cover; background-position: center center;">
    </div>

    <div class="max-w-[1000px] w-full mx-auto relative z-10" data-testimonial-slider>
        <div class="grid">
            @foreach($cards as $i => $card)
            <div data-testimonial-card @if($i > 0) aria-hidden="true" @endif
                 class="flex flex-col items-center justify-between text-center h-full"
                 style="grid-area: 1 / 1; opacity: {{ $i === 0 ? '1' : '0' }}; transform: translateY({{ $i === 0 ? '0' : '14px' }}); transition: opacity .7s ease, transform .7s ease; pointer-events: {{ $i === 0 ? 'auto' : 'none' }};">
                <div class="flex flex-col items-center w-full">
                    <p class="text-[12px] font-medium tracking-[0.1em] uppercase text-gray-500 mb-6 flex items-center justify-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#BE1C2A] shadow-[0_0_8px_3px_rgba(220,38,38,0.2)]"></span>
                        </span>
                        {{ $testimonial?->mini_title ?? 'Our Clients' }}
                    </p>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[40px] font-bold text-[#1f1f1f] tracking-tight leading-tight mb-3 sm:mb-4">
                        {!! nl2br(e($card['title'])) !!}
                    </h2>
                    <p class="text-gray-500 text-sm sm:text-base mb-4 min-h-[24px]">{{ $card['subtitle'] ?? '' }}</p>
                    <div class="text-[#BE1C2A] text-lg tracking-wider mb-5 min-h-[28px]">{{ ($card['rating'] ?? 0) > 0 ? str_repeat('★', min(5, (int) $card['rating'])) : '' }}</div>
                </div>
                <p class="text-gray-600 text-sm sm:text-base md:text-[19px] leading-relaxed mb-8 sm:mb-10 max-w-[900px] mx-auto font-light flex-1 flex items-center justify-center">
                    {!! nl2br(e($card['review'])) !!}
                </p>
                <div class="flex items-center gap-4 mt-auto min-h-[60px]">
                    <div class="relative rounded-full overflow-hidden border border-gray-200 shadow-md" style="width:56px;height:56px;min-width:56px;max-width:56px;flex:0 0 56px;">
                        <img src="{{ $card['photo_url'] ?? \App\Support\ImageUrl::resolve($card['photo'] ?? null, 'managingpart_image.png') }}" alt="{{ $card['name'] }}" style="width:100%;height:100%;object-fit:cover;object-position:center top;display:block;" />
                    </div>
                    <div class="flex flex-col items-start justify-center text-left">
                        <span class="text-[#1f1f1f] font-bold text-base sm:text-lg leading-tight mb-0.5">{{ $card['name'] }}</span>
                        <span class="text-gray-500 text-[11px] font-medium tracking-wide">{{ $card['role'] }}</span>
                        @if(!empty($card['location']))
                        <span class="text-gray-500 text-[11px] font-medium tracking-wide">{{ $card['location'] }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
(function () {
    // Testimonials auto-rotate: pehla card, phir har 4.5 second baad
    // animation (fade + halka sa uper slide) ke saath agla card.
    // Jitne bhi card CMS se add karo, sab bari bari chalte rahenge,
    // aakhir ke baad dobara pehla. Ek hi card ho to static rahega.
    // NOTE: purane code mein mouse section par rakhne se, touch karne se
    // aur Windows ki "reduced motion" setting se slider RUK jata tha,
    // is liye card change hota nazar nahi aata tha. Ab koi pause nahi hai,
    // hero logo ticker ki tarah hamesha chalta rahega.
    function initTestimonialSliders() {
        document.querySelectorAll('[data-testimonial-slider]').forEach(function (slider) {
            if (slider.dataset.sliderReady) return;
            var cards = Array.prototype.slice.call(slider.querySelectorAll('[data-testimonial-card]'));
            if (cards.length < 2) return;
            slider.dataset.sliderReady = '1';
            var index = 0;
            function show(next) {
                cards[index].style.opacity = '0';
                cards[index].style.transform = 'translateY(14px)';
                cards[index].style.pointerEvents = 'none';
                cards[index].setAttribute('aria-hidden', 'true');
                index = ((next % cards.length) + cards.length) % cards.length;
                cards[index].style.opacity = '1';
                cards[index].style.transform = 'translateY(0)';
                cards[index].style.pointerEvents = 'auto';
                cards[index].removeAttribute('aria-hidden');
            }
            setInterval(function () { show(index + 1); }, 4500);
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTestimonialSliders);
    } else {
        initTestimonialSliders();
    }
})();
</script>
@endif
