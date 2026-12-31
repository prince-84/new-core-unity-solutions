@extends('layouts.app')

@section('title', ($page->meta_title ?? 'Marketing Insights & Blog | Growth Tips | CoreUnity Solutions'))
@section('meta_description', ($page->meta_description ?? 'Practical guidance on SEO, AI search, reputation, social media, and web design from the digital strategists at CoreUnity Solutions.'))
@include('partials.page_schema', [
    'kind' => 'inner',
    'pageType' => 'WebPage',
    'title' => ($page->meta_title ?? 'Marketing Insights & Blog | Growth Tips | CoreUnity Solutions'),
    'crumbName' => 'Blog',
])

@section('content')
<div class="bg-white text-gray-900 font-sans relative flex flex-col min-h-screen">

    <!-- ======================================================== -->
    <!-- TOP NAVBAR HEADER BAND (MATCHING STANDARD NAVBAR HEIGHT) -->
    <!-- ======================================================== -->
    <div class="w-full bg-black relative z-10 h-[76px] md:h-[80px] overflow-hidden"
         style="background: radial-gradient(ellipse 65% 90% at 50% 25%, rgba(150, 20, 30, 0.45) 0%, rgba(40, 5, 10, 0.3) 50%, #000000 85%), #000000;">
    </div>

    <!-- ======================================================== -->
    <!-- SECTION 1: BLOG HERO & INTRO HEADER                      -->
    <!-- ======================================================== -->
    <section class="w-full pt-10 sm:pt-14 md:pt-16 pb-12 sm:pb-16 px-6 md:px-12 bg-white relative z-10">
        <div class="max-w-[1300px] mx-auto">
            
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs sm:text-sm font-medium text-gray-500 mb-6">
                <a href="{{ url('/') }}" class="hover:text-black transition-colors">Home</a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-700">Insights</span>
            </div>

            <!-- Main Headline -->
            <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-black tracking-tight leading-[1.2] mb-4">
                Insights That Drive<br>
                <span class="text-[#BE1C2A]">Business Growth</span>
            </h1>

            <!-- Subtitle / Intro Narrative -->
            <p class="text-xs sm:text-sm text-gray-500 max-w-2xl leading-relaxed mb-10">
                Practical guidance on SEO, AI search, paid ads and web design from the CoreUnity strategists. New articles every week.
            </p>

            <!-- ==================================================== -->
            <!-- FEATURED ARTICLE CARD                                -->
            <!-- ==================================================== -->
            @php
                $featuredBlogUrl = \App\Models\Post::where('slug', 'seo-dubai-2027-how-uae-businesses-can-rank-on-google')->where('is_published', true)->exists()
                    ? url('/blog/seo-dubai-2027-how-uae-businesses-can-rank-on-google')
                    : url('/blog/detail');
            @endphp
            <div class="w-full bg-white border border-gray-200/90 rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    
                    <!-- Left: Featured Card Image -->
                    <div class="lg:col-span-6 bg-gray-100 relative min-h-[300px] sm:min-h-[380px] lg:min-h-[440px]">
                        <img src="{{ asset('images/blog/seo-dubai-2027.jpg') }}" 
                             alt="SEO Dubai 2027: How UAE Businesses Can Rank on Google" 
                             class="w-full h-full object-cover block">
                    </div>

                    <!-- Right: Featured Card Content -->
                    <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
                        <!-- Category Badge -->
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#BE1C2A]">
                                Featured · CoreUnity Solutions
                            </span>
                        </div>

                        <!-- Card Title -->
                        <h2 class="text-xl sm:text-2xl lg:text-[26px] font-semibold text-black tracking-tight leading-snug mb-4">
                            SEO Dubai 2027: How UAE Businesses Can Rank on Google
                        </h2>

                        <!-- Card Summary -->
                        <p class="text-[13px] sm:text-[15px] text-gray-600 leading-relaxed mb-6 max-w-xl">
                            Explore SEO Dubai strategies for 2027, from keyword research and local SEO to AI search, Arabic content and costs, to help UAE businesses rank higher on Google and attract more customers.
                        </p>

                        <!-- Card Author & Date -->
                        <div class="text-xs sm:text-sm text-gray-500 font-medium mb-6">
                            <span>CoreUnity</span>
                            <span class="mx-2">•</span>
                            <span>Dec 2, 2026</span>
                        </div>

                        <!-- Read Link -->
                        <div>
                            <a href="{{ $featuredBlogUrl }}" 
                               class="inline-block text-black font-semibold text-sm sm:text-base underline underline-offset-4 decoration-2 decoration-black hover:text-[#BE1C2A] hover:decoration-[#BE1C2A] transition-colors">
                                Read the article
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- ======================================================== -->
    <!-- SECTION 2: EDITOR'S PICKS (3x2 GRID OF 6 CARDS)           -->
    <!-- ======================================================== -->
    <section class="w-full py-12 sm:py-16 px-6 md:px-12 bg-white relative z-10 border-t border-gray-100">
        <div class="max-w-[1300px] mx-auto">
            
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-10">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-black tracking-tight leading-tight">
                    Editor's picks
                </h2>
                <p class="text-sm text-gray-500 font-medium">
                    Most useful reads right now
                </p>
            </div>

            <!-- 6 Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 sm:gap-8">
                
                @php
                    $cmsPosts = \App\Models\Post::query()
                        ->where('is_published', true)
                        ->orderByDesc('published_at')
                        ->orderByDesc('id')
                        ->get();

                    $editorPicks = $cmsPosts->take(6)->map(function ($p) {
                        $dateSource = $p->published_at ?? $p->created_at ?? $p->updated_at;
                        return [
                            'img' => \App\Support\ImageUrl::resolve($p->detail_sections['hero']['bg_image'] ?? $p->featured_image ?? $p->hero_banner, 'blog_image.png'),
                            'category' => $p->category ?: 'General',
                            'date' => $dateSource ? $dateSource->format('M d, Y') : '',
                            'title' => $p->title,
                            'slug' => $p->slug,
                        ];
                    })->all();
                @endphp

                @foreach($editorPicks as $card)
                <div class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden flex flex-col justify-between hover:shadow-lg transition-all duration-300 group">
                    <div>
                        <!-- Card Image -->
                        <a href="{{ url('/blog/' . $card['slug']) }}" class="block overflow-hidden relative aspect-[16/9] bg-gray-100">
                            <img src="{{ $card['img'] }}" 
                                 alt="{{ $card['title'] }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>

                        <!-- Card Meta & Title -->
                        <div class="p-6 pb-4">
                            <div class="text-[11px] sm:text-xs text-gray-500 font-medium mb-2 flex items-center gap-1.5">
                                <span>•</span>
                                <span>{{ $card['category'] }}</span>
                                <span>•</span>
                                <span>{{ $card['date'] }}</span>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-black tracking-tight leading-snug group-hover:text-[#BE1C2A] transition-colors line-clamp-2">
                                <a href="{{ url('/blog/' . $card['slug']) }}">
                                    {{ $card['title'] }}
                                </a>
                            </h3>
                        </div>
                    </div>

                    <!-- Card Footer Pill Bar -->
                    <div class="p-6 pt-0">
                        <div class="w-full bg-[#f4f5f7] border border-gray-200/60 rounded-xl overflow-hidden flex items-center justify-between pl-4 pr-1.5 py-1.5">
                            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                EDITOR'S PICKS
                            </span>
                            <a href="{{ url('/blog/' . $card['slug']) }}" 
                               class="w-8 h-8 rounded-lg bg-[#BE1C2A] hover:bg-red-700 text-white flex items-center justify-center transition-colors shrink-0 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>

        </div>
    </section>

    <!-- ======================================================== -->
    <!-- SECTION 3: GET THE WEEKLY BRIEFING (NEWSLETTER BANNER)   -->
    <!-- ======================================================== -->
    <section class="w-full py-8 sm:py-12 px-6 md:px-12 bg-white relative z-10">
        <div class="max-w-[1300px] mx-auto">
            <div class="bg-[#BE1C2A] rounded-3xl p-8 sm:p-12 lg:p-14 text-white shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Left Column -->
                <div class="lg:col-span-7">
                    <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-white tracking-tight leading-tight mb-3">
                        Get The Weekly Briefing
                    </h2>
                    <p class="text-white/90 text-xs sm:text-sm md:text-[15px] leading-relaxed max-w-xl">
                        One Email A Week With New Articles And What Changed In Search, Reviews And Advertising. Join Thousands Of Subscribers.
                    </p>
                </div>

                <!-- Right Column: Form -->
                <div class="lg:col-span-5">
                    <form action="{{ route('newsletter.submit') }}" method="POST" class="flex flex-col gap-2">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input type="email" 
                                   name="email" 
                                   required 
                                   placeholder="Work Email" 
                                   class="w-full sm:flex-1 bg-white text-gray-900 placeholder-gray-400 px-5 py-3.5 rounded-xl text-sm font-medium outline-none shadow-sm focus:ring-2 focus:ring-black/20">
                            <button type="submit" 
                                    class="bg-white hover:bg-gray-100 text-black font-semibold text-sm px-7 py-3.5 rounded-xl transition-all shadow-sm shrink-0 cursor-pointer">
                                Subscribe
                            </button>
                        </div>
                        <p class="text-white/80 text-[11px] sm:text-xs font-medium pl-1">
                            No Spam. Unsubscribe Anytime.
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- ======================================================== -->
    <!-- SECTION 4: LATEST ARTICLES (FILTERABLE LIST & SEARCH)     -->
    <!-- ======================================================== -->
    <section class="w-full py-12 sm:py-16 px-6 md:px-12 bg-white relative z-10">
        <div class="max-w-[1300px] mx-auto">
            
            <!-- Section Header -->
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-semibold text-black tracking-tight leading-tight">
                    Latest Articles
                </h2>
                <span id="articlesCount" class="text-xs sm:text-sm font-semibold text-gray-400">
                    20 Articles
                </span>
            </div>

            <!-- Categories Tabs & Search Bar Row -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                
                <!-- Category Pills -->
                <div class="flex items-center flex-wrap gap-1.5 sm:gap-2 text-xs sm:text-sm font-medium" id="blogCategoryTabs">
                    <button type="button" 
                            data-category="All"
                            onclick="filterBlogCategory('All', this)"
                            class="blog-cat-tab px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full bg-[#BE1C2A] text-white font-bold shadow-sm transition-all cursor-pointer whitespace-nowrap">
                        All
                    </button>
                    <button type="button" 
                            data-category="SEO"
                            onclick="filterBlogCategory('SEO', this)"
                            class="blog-cat-tab px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition-colors font-medium cursor-pointer whitespace-nowrap">
                        SEO
                    </button>
                    <button type="button" 
                            data-category="Reputation"
                            onclick="filterBlogCategory('Reputation', this)"
                            class="blog-cat-tab px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition-colors font-medium cursor-pointer whitespace-nowrap">
                        Reputation
                    </button>
                    <button type="button" 
                            data-category="Paid Media"
                            onclick="filterBlogCategory('Paid Media', this)"
                            class="blog-cat-tab px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition-colors font-medium cursor-pointer whitespace-nowrap">
                        Paid Media
                    </button>
                    <button type="button" 
                            data-category="Content"
                            onclick="filterBlogCategory('Content', this)"
                            class="blog-cat-tab px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition-colors font-medium cursor-pointer whitespace-nowrap">
                        Content
                    </button>
                    <button type="button" 
                            data-category="Web Design"
                            onclick="filterBlogCategory('Web Design', this)"
                            class="blog-cat-tab px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition-colors font-medium cursor-pointer whitespace-nowrap">
                        Web Design
                    </button>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-72">
                    <input type="text" 
                           id="blogSearchInput"
                           oninput="filterBlogArticles()"
                           placeholder="Search Articles" 
                           class="w-full bg-white border border-gray-200/90 rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-[#BE1C2A] focus:ring-1 focus:ring-[#BE1C2A] transition-all">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

            </div>

            <!-- Single Outer Bordered Container for Article Rows (Horizontal Slider on Mobile, Vertical List on sm+) -->
            <div id="articlesListContainer" class="w-full flex overflow-x-auto snap-x snap-mandatory scroll-smooth gap-4 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:block sm:bg-white sm:border sm:border-gray-200/90 sm:rounded-3xl sm:overflow-hidden sm:shadow-sm sm:divide-y sm:divide-gray-100 sm:pb-0">
                
                @php
                    $latestArticles = $cmsPosts->map(function ($p) {
                        $dateSource = $p->published_at ?? $p->created_at ?? $p->updated_at;
                        return [
                            'cat' => $p->category ?: 'General',
                            'img' => \App\Support\ImageUrl::resolve($p->detail_sections['hero']['bg_image'] ?? $p->featured_image ?? $p->hero_banner, 'blog_image.png'),
                            'title' => $p->title,
                            'author' => $p->author_name ?: 'CoreUnity Team',
                            'date' => $dateSource ? $dateSource->format('M d, Y') : '',
                            'slug' => $p->slug,
                        ];
                    })->all();
                @endphp

                @foreach($latestArticles as $article)
                <div class="blog-article-row w-[88%] shrink-0 snap-center bg-white border border-gray-200/90 rounded-2xl shadow-sm sm:w-auto sm:shrink sm:bg-transparent sm:border-0 sm:rounded-none sm:shadow-none p-4 sm:p-6 lg:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-5 hover:bg-gray-50/80 transition-colors group"
                     data-category="{{ $article['cat'] }}"
                     data-title="{{ strtolower($article['title']) }}"
                     data-author="{{ strtolower($article['author']) }}">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3.5 sm:gap-6">
                        <!-- Thumbnail -->
                        <a href="{{ url('/blog/' . $article['slug']) }}" class="w-full sm:w-32 lg:w-36 aspect-[16/9] sm:aspect-[16/10] rounded-xl overflow-hidden bg-gray-100 shrink-0 block">
                            <img src="{{ $article['img'] }}" 
                                 alt="{{ $article['title'] }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </a>

                        <!-- Text Info -->
                        <div>
                            <span class="text-[11px] sm:text-xs font-bold text-gray-500 uppercase tracking-wider block mb-1">
                                {{ $article['cat'] }}
                            </span>
                            <h3 class="text-base sm:text-base lg:text-lg font-bold text-black tracking-tight leading-snug group-hover:text-[#BE1C2A] transition-colors">
                                <a href="{{ url('/blog/' . $article['slug']) }}">
                                    {{ $article['title'] }}
                                </a>
                            </h3>
                        </div>
                    </div>

                    <!-- Date on Right -->
                    <div class="text-xs sm:text-sm text-gray-400 font-medium shrink-0">
                        {{ $article['date'] }}
                    </div>
                </div>
                @endforeach

                <!-- Empty State Message (Shown when no articles match filter or search) -->
                <div id="noArticlesState" class="hidden p-12 sm:p-16 flex-col items-center justify-center text-center">
                    <div class="w-14 h-14 rounded-full bg-red-50 text-[#BE1C2A] flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-base sm:text-lg font-bold text-gray-900 mb-1">No articles found</h4>
                    <p class="text-xs sm:text-sm text-gray-500 mb-5 max-w-sm">No articles matched your selected category or search keyword. Try another keyword or clear the filter.</p>
                    <button type="button" onclick="resetBlogFilters()" class="inline-flex items-center gap-1.5 bg-[#BE1C2A] hover:bg-red-700 text-white font-bold text-xs px-5 py-2.5 rounded-full transition-all shadow-sm cursor-pointer">
                        <span>Reset Filters</span>
                    </button>
                </div>

            </div>

            <!-- Mobile Slider Pagination Dots -->
            <div id="blogSliderDots" class="flex sm:hidden items-center justify-center gap-2 mt-4"></div>

            <!-- Centered Show More Articles Button -->
            <div class="mt-10 flex justify-center" id="showMoreContainer">
                <button type="button" 
                        id="showMoreArticlesBtn"
                        onclick="toggleShowAllArticles()"
                        class="bg-[#BE1C2A] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm px-8 py-3.5 rounded-xl shadow-sm transition-all hover:shadow-md cursor-pointer">
                    Show More Articles
                </button>
            </div>

        </div>
    </section>

    <!-- ======================================================== -->
    <!-- SECTION 5: COREUNITY BLOG FAQS                           -->
    <!-- ======================================================== -->
    @php
        $blogFaqSection = (object) [
            'is_active' => true,
            'title' => 'CoreUnity Blog FAQs',
            'description' => 'Answers to the most common questions about the CoreUnity blog, from what we publish and how often to finding articles, subscribing to the Weekly Briefing, and getting help putting our advice into practice.',
            'items' => [
                ['question' => 'How often do you publish new articles?', 'answer' => 'We publish new articles every week. Each one covers a practical question we hear from business owners, so there\'s always something fresh to read. The date on every card shows when it went live.'],
                ['question' => 'What topics does the CoreUnity blog cover?', 'answer' => 'We write about SEO, local search and Google Maps, paid advertising on Google and Meta, AI search and automation, web design and development, content and social media. We also publish guides shaped around specific industries, including real estate, healthcare, education, hospitality, legal, government and fintech.'],
                ['question' => 'Who writes the articles?', 'answer' => 'The CoreUnity team writes them. The advice comes from the work we do for clients every day, so you\'ll find specific steps and examples rather than general theory.'],
                ['question' => 'Are the articles only for businesses in Dubai?', 'answer' => 'No. Most of our advice applies to any business that wants more customers online. When a topic is specific to the UAE, such as Arabic search habits or local costs, the article says so clearly.'],
                ['question' => 'How do I find articles on a specific topic?', 'answer' => 'Use the category filters above the article list: SEO, Paid Media, Business Growth, Content or Web Design. You can also type a keyword into the search bar to jump straight to the article you need.'],
                ['question' => 'What is the Weekly Briefing and how do I subscribe?', 'answer' => 'It\'s one short email a week with our newest articles and the most important changes in search, AI and advertising. Enter your work email in the newsletter banner and click Subscribe. You can unsubscribe at any time with one click.'],
                ['question' => 'Is the blog free to read?', 'answer' => 'Yes, every article is free to read, and you don\'t need to sign up or give us your details. The newsletter is optional, and you can come back to the blog whenever you like.'],
                ['question' => 'Can I share or republish your articles?', 'answer' => 'You\'re welcome to share article links anywhere you like. If you\'d like to republish an article or use our images on your own site, please contact us first and credit CoreUnity with a link back to the original.'],
                ['question' => 'Can I suggest a topic or ask a question for a future article?', 'answer' => 'Yes. We choose many of our topics from real questions readers send us, so tell us what you\'re struggling with through our contact page. If it\'s useful to other businesses, we may turn it into an article.'],
                ['question' => 'Can you help me apply what I read to my own business?', 'answer' => 'Absolutely. If an article gives you ideas but you\'d like help putting them into practice, request a free demo and our team will review your situation. We can turn the advice into a plan that fits your goals and budget.'],
            ],
        ];
    @endphp
    @include('partials.digital_strategy_faqs', ['faqSection' => $blogFaqSection])

</div>

<!-- FAQ Accordion & Blog Filter Script -->
<script>
    function toggleFaqRow(button) {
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

    // Interactive Category Filter & Search for Latest Articles
    let currentBlogCategory = 'All';
    let isShowingAll = false;
    const INITIAL_LIMIT = 6;

    function filterBlogCategory(category, button) {
        currentBlogCategory = category;
        isShowingAll = false;

        // Reset & activate tabs
        document.querySelectorAll('.blog-cat-tab').forEach(tab => {
            tab.className = 'blog-cat-tab px-5 py-2 rounded-full text-gray-600 hover:text-black hover:bg-gray-100 transition-colors font-medium cursor-pointer';
        });

        button.className = 'blog-cat-tab px-5 py-2 rounded-full bg-[#BE1C2A] text-white font-bold shadow-sm transition-all cursor-pointer';

        filterBlogArticles();
    }

    function filterBlogArticles() {
        const searchInput = document.getElementById('blogSearchInput');
        const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const rows = document.querySelectorAll('.blog-article-row');
        const emptyState = document.getElementById('noArticlesState');
        const countEl = document.getElementById('articlesCount');
        const showMoreContainer = document.getElementById('showMoreContainer');
        const showMoreBtn = document.getElementById('showMoreArticlesBtn');

        let matchedRows = [];

        rows.forEach(row => {
            const rowCategory = (row.getAttribute('data-category') || '').trim();
            const rowTitle = (row.getAttribute('data-title') || '').toLowerCase();
            const rowAuthor = (row.getAttribute('data-author') || '').toLowerCase();

            const matchesCategory = (currentBlogCategory === 'All') || (rowCategory.toLowerCase() === currentBlogCategory.toLowerCase());
            const matchesSearch = !query || rowTitle.includes(query) || rowCategory.toLowerCase().includes(query) || rowAuthor.includes(query);

            if (matchesCategory && matchesSearch) {
                matchedRows.push(row);
            } else {
                row.classList.add('hidden');
            }
        });

        const totalMatched = matchedRows.length;

        // Display count
        if (countEl) {
            countEl.textContent = `${totalMatched} ${totalMatched === 1 ? 'Article' : 'Articles'}`;
        }

        // Handle empty state
        if (emptyState) {
            if (totalMatched === 0) {
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
            } else {
                emptyState.classList.add('hidden');
                emptyState.classList.remove('flex');
            }
        }

        // Handle show / hide of matched rows based on limit
        const shouldLimit = (currentBlogCategory === 'All' && !query && !isShowingAll && totalMatched > INITIAL_LIMIT);

        matchedRows.forEach((row, idx) => {
            if (shouldLimit && idx >= INITIAL_LIMIT) {
                row.classList.add('hidden');
            } else {
                row.classList.remove('hidden');
            }
        });

        // Show More Button visibility & text
        if (showMoreContainer && showMoreBtn) {
            if (currentBlogCategory === 'All' && !query && totalMatched > INITIAL_LIMIT) {
                showMoreContainer.classList.remove('hidden');
                showMoreBtn.textContent = isShowingAll ? 'Show Less Articles' : 'Show More Articles';
            } else {
                showMoreContainer.classList.add('hidden');
            }
        }

        // Sync Mobile Slider Dots & Auto-Slide
        const listContainer = document.getElementById('articlesListContainer');
        if (listContainer) {
            listContainer.scrollTo({ left: 0, behavior: 'auto' });
        }
        blogSliderActiveIndex = 0;
        renderBlogSliderDots();
        restartBlogSliderAuto();
    }

    var blogSliderAutoTimer = null;
    var blogSliderActiveIndex = 0;

    function getVisibleBlogCards() {
        return Array.from(document.querySelectorAll('#articlesListContainer .blog-article-row:not(.hidden)'));
    }

    function renderBlogSliderDots() {
        const dotsWrap = document.getElementById('blogSliderDots');
        const cards = getVisibleBlogCards();
        if (!dotsWrap) return;

        dotsWrap.innerHTML = '';
        if (cards.length <= 1) {
            dotsWrap.classList.add('hidden');
            return;
        }
        dotsWrap.classList.remove('hidden');

        cards.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Article ' + (idx + 1));
            dot.className = idx === blogSliderActiveIndex
                ? 'h-2 w-6 rounded-full bg-[#BE1C2A] transition-all duration-300 cursor-pointer'
                : 'h-2 w-2 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300 cursor-pointer';
            dot.onclick = () => goToBlogSlide(idx, false);
            dotsWrap.appendChild(dot);
        });
    }

    function updateBlogSliderDotsActive(index) {
        blogSliderActiveIndex = index;
        const dotsWrap = document.getElementById('blogSliderDots');
        if (!dotsWrap) return;
        Array.from(dotsWrap.children).forEach((dot, idx) => {
            dot.className = idx === index
                ? 'h-2 w-6 rounded-full bg-[#BE1C2A] transition-all duration-300 cursor-pointer'
                : 'h-2 w-2 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300 cursor-pointer';
        });
    }

    function goToBlogSlide(index, isAuto = false) {
        const container = document.getElementById('articlesListContainer');
        const cards = getVisibleBlogCards();
        if (!container || cards.length <= 1) return;

        const targetIndex = ((index % cards.length) + cards.length) % cards.length;
        const cardWidth = cards[0].offsetWidth + 16;
        container.scrollTo({ left: targetIndex * cardWidth, behavior: 'smooth' });
        updateBlogSliderDotsActive(targetIndex);

        if (!isAuto) {
            restartBlogSliderAuto();
        }
    }

    function restartBlogSliderAuto() {
        if (blogSliderAutoTimer) {
            clearInterval(blogSliderAutoTimer);
            blogSliderAutoTimer = null;
        }
        if (window.innerWidth >= 640) return;
        if (getVisibleBlogCards().length <= 1) return;

        blogSliderAutoTimer = setInterval(() => {
            if (window.innerWidth < 640) {
                goToBlogSlide(blogSliderActiveIndex + 1, true);
            }
        }, 4000);
    }

    function initBlogSliderListeners() {
        const container = document.getElementById('articlesListContainer');
        if (!container || container.dataset.sliderInit) return;
        container.dataset.sliderInit = '1';

        let scrollTimeout = null;
        container.addEventListener('scroll', () => {
            if (window.innerWidth >= 640) return;
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                const cards = getVisibleBlogCards();
                if (cards.length <= 1) return;
                const cardWidth = cards[0].offsetWidth + 16;
                const idx = Math.min(cards.length - 1, Math.max(0, Math.round(container.scrollLeft / cardWidth)));
                updateBlogSliderDotsActive(idx);
            }, 80);
        }, { passive: true });

        container.addEventListener('touchstart', () => {
            if (blogSliderAutoTimer) clearInterval(blogSliderAutoTimer);
        }, { passive: true });
        container.addEventListener('touchend', () => {
            restartBlogSliderAuto();
        }, { passive: true });

        window.addEventListener('resize', restartBlogSliderAuto);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBlogSliderListeners);
    } else {
        initBlogSliderListeners();
    }

    function toggleShowAllArticles() {
        isShowingAll = !isShowingAll;
        filterBlogArticles();
    }

    function resetBlogFilters() {
        const searchInput = document.getElementById('blogSearchInput');
        if (searchInput) searchInput.value = '';
        const allBtn = document.querySelector('.blog-cat-tab[data-category="All"]');
        if (allBtn) {
            filterBlogCategory('All', allBtn);
        } else {
            currentBlogCategory = 'All';
            isShowingAll = false;
            filterBlogArticles();
        }
    }

    // Run initial filter on page load so initial limit is applied
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', filterBlogArticles);
    } else {
        filterBlogArticles();
    }
</script>
@endsection
