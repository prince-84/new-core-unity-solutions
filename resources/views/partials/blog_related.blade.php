@php
    $latestPosts = \App\Models\Post::query()
        ->where('is_published', true)
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->limit(3)
        ->get();
@endphp

@if($latestPosts->isNotEmpty())
<!-- Latest Blogs Section -->
<section class="pb-24 pt-12 px-6 sm:px-12 md:px-20 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latestPosts as $post)
                @php
                    $coverImg = \App\Support\ImageUrl::resolve(
                        $post->detail_sections['hero']['bg_image'] ?? $post->featured_image ?? $post->hero_banner,
                        'blog_image.png'
                    );
                    $pubDate = ($post->published_at ?? $post->updated_at ?? $post->created_at)?->format('F j, Y') ?? '';
                    $categoryLabel = filled($post->category) ? $post->category : 'Blog';
                    $rawBody = trim(str_replace(['&nbsp;', "\xC2\xA0"], ' ', strip_tags((string) ($post->detail_sections['content']['body'] ?? $post->excerpt ?? $post->content ?? ''))));
                    $excerptText = \Illuminate\Support\Str::limit($rawBody, 135);
                    $postUrl = url('/blog/' . ltrim((string) $post->slug, '/'));
                @endphp
                <a href="{{ $postUrl }}"
                   class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow duration-300 group no-underline text-inherit">
                    <!-- Image Container -->
                    <div class="relative w-full aspect-[4/3] sm:aspect-[16/10] overflow-hidden bg-black">
                        <img
                            src="{{ $coverImg }}"
                            alt="{{ $post->title }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        />

                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center z-10">
                            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-[#8c1c24]/90 flex items-center justify-center text-white text-center text-[13px] sm:text-[15px] font-medium leading-tight transform scale-75 group-hover:scale-100 transition-transform duration-300 shadow-xl">
                                View Full<br />Blog
                            </div>
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div class="p-6 md:p-8 flex flex-col flex-1">
                        <h3 class="font-bold text-gray-900 text-lg md:text-xl leading-tight mb-4 group-hover:text-red-600 transition-colors line-clamp-2 min-h-[2.5em]">
                            {{ $post->title }}
                        </h3>

                        <!-- Meta Info -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 sm:gap-6 mb-4 text-xs font-medium text-gray-500">
                            <div class="flex items-center gap-2 whitespace-nowrap">
                                <div class="relative w-[14px] h-[14px] opacity-70 shrink-0">
                                    <img src="{{ asset('calendar_image.png') }}" alt="Date" class="w-full h-full object-contain" />
                                </div>
                                <span>{{ $pubDate }}</span>
                            </div>
                            <div class="flex items-center gap-2 whitespace-nowrap">
                                <div class="relative w-[14px] h-[14px] opacity-70 shrink-0">
                                    <img src="{{ asset('file_image.png') }}" alt="Category" class="w-full h-full object-contain" />
                                </div>
                                <span>{{ $categoryLabel }}</span>
                            </div>
                        </div>

                        @if($excerptText !== '')
                        <p class="text-gray-400 text-sm leading-relaxed line-clamp-3">
                            {{ $excerptText }}
                        </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
