<!-- Share Section (Matching Image 1 Exactly) -->
<div class="pt-8 border-t border-gray-100 flex items-center gap-4">
    <span class="font-bold text-sm text-gray-900">Share:</span>
    <div class="flex items-center gap-3">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener noreferrer" class="hover:scale-110 transition-transform">
            <img src="{{ asset('fb.png') }}" alt="Facebook" class="w-8 h-8 object-contain cursor-pointer">
        </a>
        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="hover:scale-110 transition-transform">
            <img src="{{ asset('insts.png') }}" alt="Instagram" class="w-8 h-8 object-contain cursor-pointer">
        </a>
        <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" class="hover:scale-110 transition-transform">
            <img src="{{ asset('yt.png') }}" alt="YouTube" class="w-8 h-8 object-contain cursor-pointer">
        </a>
        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener noreferrer" class="hover:scale-110 transition-transform">
            <img src="{{ asset('link.png') }}" alt="LinkedIn" class="w-8 h-8 object-contain cursor-pointer">
        </a>
        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center hover:scale-110 transition-transform cursor-pointer" title="X">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
        <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center hover:scale-110 transition-transform cursor-pointer" title="Copy Link">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
            </svg>
        </button>
    </div>
</div>
