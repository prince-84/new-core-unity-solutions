<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $bodyHtml = <<<'HTML'
<p><img src="/images/blog/seo-dubai-2027.jpg" alt="SEO in Dubai 2027: How UAE Businesses Can Rank on Google" style="width: 100%; border-radius: 16px;"></p>
<p>Ranking on Google in this city comes down to three things: pages that answer real buyer questions, a website Google can read without a struggle, and proof that people trust you.</p>
<p>Everything else is just detail. The detail matters, though, and that's what this SEO Dubai guide is for.</p>
<p>It's written for founders, marketing managers and shop owners who want a working plan for 2027. You'll get the order of work, realistic budgets, the questions to ask before hiring anyone, and a 90-day schedule you can start on Monday.</p>

<h2>Why SEO Dubai matters in 2027</h2>
<p>The audience is already online. DataReportal's Digital 2027 report counts 11.5 million internet users in the UAE, about 99% of the population, and 91.4% of residents live in towns and cities. Google is where most of their searches happen: Statcounter put its share of desktop and mobile search at 96.25% in November 2026.</p>
<p>The results page has changed too. Google brought AI Overviews to the Middle East, with Arabic support, in May 2025, and AI Mode has followed. A searcher can now get a summary, a map, ads and organic links before scrolling very far.</p>
<p>Does that make organic search pointless? No. It makes lazy content pointless. Anyone shopping for SEO services UAE wide should understand that difference before spending a dirham.</p>

<h2>Step 1: Get your foundations in order</h2>
<p>Before any SEO Dubai work begins, set up Google Search Console and Google Analytics 4. Verify the whole domain, submit your XML sitemap, and record where you stand today: clicks, impressions, indexed pages and monthly leads from organic search.</p>
<p>Skip this and you'll spend six months arguing about whether anything improved.</p>
<p>Then decide what a lead is. A form submission? A WhatsApp tap? A phone call from your Maps listing? Track each one. Plenty of UAE buyers would rather send a message than fill in a form, so a report that only counts forms can miss a large part of your results.</p>

<h2>Step 2: Research keywords the way people here search</h2>
<p>Good keyword research for SEO Dubai starts away from the tools. Open your WhatsApp chats, sales emails and call notes. The phrases customers use there are often better than anything a database suggests.</p>
<p>Next, sort what you find by intent:</p>
<table class="table table-bordered">
<thead>
<tr><th>Intent</th><th>Example search</th><th>Page to build</th></tr>
</thead>
<tbody>
<tr><td>Ready to buy</td><td>AC repair Dubai Marina</td><td>Service or area page</td></tr>
<tr><td>Comparing</td><td>villa vs apartment maintenance contract</td><td>Comparison guide</td></tr>
<tr><td>Learning</td><td>why is my AC leaking water</td><td>Blog article</td></tr>
<tr><td>Looking for you</td><td>your brand name reviews</td><td>Reviews or about page</td></tr>
</tbody>
</table>
<p>Three local habits are worth checking. People search by community (JVC, Business Bay, Al Barsha), not only by city. Many add practical qualifiers such as "price", "near me", "free zone" or "same day". And Arabic, English and mixed-language queries can lead to quite different results pages.</p>
<p>Search each important term yourself. If the first page is full of directories and listicles, a thin service page will struggle. Match the format Google is already rewarding, then do it better.</p>

<h2>Step 3: Fix the technical problems that hold pages back</h2>
<p>Technical work is the least glamorous part of SEO Dubai, and often the quickest win. Check these first:</p>
<ul>
<li><strong>Indexing:</strong> important pages shouldn't carry a noindex tag or be blocked in robots.txt.</li>
<li><strong>Duplicates:</strong> pick one version of each URL and set canonical tags to match.</li>
<li><strong>Mobile layout:</strong> menus, buttons and forms must work comfortably with one thumb.</li>
<li><strong>Speed:</strong> aim for Core Web Vitals in the good range, meaning Largest Contentful Paint within 2.5 seconds, Interaction to Next Paint under 200 milliseconds and Cumulative Layout Shift under 0.1.</li>
<li><strong>Redirects:</strong> use 301s for pages that have moved for good, especially after a redesign.</li>
<li><strong>Language versions:</strong> give Arabic and English pages separate URLs, connect them with hreflang, and make sure the Arabic layout reads properly right to left.</li>
</ul>
<p>Fast networks can fool you. Your site may feel instant on office Wi-Fi and still drag on an older phone loaded with chat widgets, pop-ups and tracking scripts.</p>

<h2>Step 4: Publish content that only your business could write</h2>
<p>Google's guide to generative AI features says unique, useful, non-commodity content is likely to matter more over time than its other suggestions. In plain English: if a competitor could copy your article by swapping the logo, it isn't good enough.</p>
<p>So add what others can't. Show real project photos. Publish your price ranges. Explain which permits apply to your service. Say when a cheaper option is the smarter choice. Name the person who wrote or checked the page and why they know the subject.</p>
<p>Structure each core service as a small cluster. A pest control firm might have one main service page, separate pages for villas and restaurants, and articles on warning signs, safety around children and typical costs. Link them to one another with descriptive anchor text.</p>
<p>On every page, keep the basics tidy:</p>
<ul>
<li>One clear H1 and a title tag written to earn the click</li>
<li>Subheadings that answer follow-up questions</li>
<li>Short paragraphs, helpful images and honest alt text</li>
<li>An obvious next step, whether that's a call, a booking or a quote</li>
</ul>
<p>Your SEO Dubai content doesn't need to hit a magic word count. It needs to finish the job the reader came to do.</p>

<h2>Step 5: Win the map with local SEO Dubai tactics</h2>
<p>For clinics, salons, restaurants, garages and home services, the map results can matter more than the blue links. Google says local ranking rests mainly on relevance, distance and prominence. You can't move your customer, but you can influence the other two.</p>
<ol>
<li>Verify your Google Business Profile.</li>
<li>Choose the most accurate primary category.</li>
<li>Keep your address, phone number and hours correct, including Ramadan and holiday hours.</li>
<li>Add fresh photos of your premises, team and work.</li>
<li>Ask every happy customer for a review, and reply to the good and the bad.</li>
<li>Keep your business details consistent across UAE directories and social profiles.</li>
</ol>
<p>Don't buy reviews or stuff keywords into your business name. Both put the listing at risk.</p>
<p>Strong local SEO Dubai work also reaches your website. Create area pages only where you have something specific to say, such as response times, completed jobs or parking directions. Twenty copies of one page with the neighbourhood name swapped will do you no favours.</p>

<h2>Step 6: Prepare for AI Overviews and AI Mode</h2>
<p>You'll hear a lot about AEO and GEO. Google's own position is that optimising for its generative search features is still SEO. A page has to be indexed and eligible to show a snippet before it can appear in them, and your site must be included in those features in Search Console.</p>
<p>The same guide also lists things you can ignore for Google Search:</p>
<ul>
<li>llms.txt files</li>
<li>Special AI markup</li>
<li>Chopping content into tiny chunks</li>
<li>Rewriting pages just for machines</li>
</ul>
<p>What should an SEO Dubai team do instead? Keep facts current, answer questions plainly, bring first-hand experience and use the Search Console AI performance report to see where you show up.</p>

<h2>Step 7: Earn trust beyond your own website</h2>
<p>Links still help people and search engines find and judge you. The safest ones come from things you'd be proud to explain to a customer.</p>
<p>Try supplier and partner pages, chamber or trade association listings, local media commentary, event sponsorships and original data from your own business. A fit-out company that publishes a clear annual cost guide gives journalists and bloggers a reason to cite it.</p>
<p>Avoid bulk link packages. If a seller promises hundreds of links for a few hundred dirhams, your SEO Dubai investment is buying risk.</p>

<h2>Step 8: Measure what pays the bills</h2>
<p>Review your numbers monthly. Look at non-branded clicks, leads by landing page, calls and direction requests from your profile, and revenue from organic enquiries.</p>
<p>When a page gets plenty of impressions but few clicks, rewrite the title and description. When it sits at the bottom of page one, strengthen the content and add internal links. When traffic arrives but nobody enquires, the problem is probably the offer or the page itself.</p>
<p>Be patient with seasons. Summer, Ramadan, Eid and the year-end shopping period can shift demand sharply in some sectors, so compare year on year when you can.</p>

<h2>What SEO costs in Dubai</h2>
<p>Prices vary widely. These are some rough 2026 estimates:</p>
<table class="table table-bordered">
<thead>
<tr><th>Level</th><th>Monthly fee (AED)</th><th>Typical fit</th></tr>
</thead>
<tbody>
<tr><td>Basic or local</td><td>1,500 to 3,500</td><td>One location, light competition</td></tr>
<tr><td>SME growth</td><td>3,500 to 12,000</td><td>Several services or pages to grow</td></tr>
<tr><td>Enterprise or competitive</td><td>12,000 to 50,000+</td><td>Large, bilingual or crowded sectors</td></tr>
</tbody>
</table>
<p>Treat them as a starting point, not a rate card. The same source suggests three to six months for meaningful improvement, and six to nine in competitive fields such as real estate and healthcare.</p>

<h2>Agency, consultant or in-house?</h2>
<p>An SEO agency Dubai businesses hire usually brings writers, developers and outreach staff under one contract. An SEO consultant Dubai teams bring in is often better when you already have people to do the work and need direction. A digital marketing agency Dubai brands use for ads and social media can make sense if you want one team, provided it has real search specialists.</p>
<p>Whichever you choose, ask these before signing:</p>
<ul>
<li>What will you do in the first 90 days?</li>
<li>Who writes the content, and who checks the Arabic?</li>
<li>How do you earn links?</li>
<li>Which leads and revenue figures will appear in reports?</li>
<li>Do we keep our accounts, content and data if we leave?</li>
</ul>
<p>Comparing SEO services in Dubai on price alone is a mistake. Compare the deliverables, the people and the evidence. The best SEO agency Dubai has for a law firm may be the wrong one for an online perfume shop.</p>
<p>Be wary of any SEO company in Dubai that guarantees the number one spot. Nobody controls Google's rankings. A trustworthy SEO Dubai partner will explain what it can influence, what it can't and how long testing will take.</p>
<p>Also ask for examples close to your sector, and speak to a current client if possible. Good providers of SEO services UAE companies rely on should be comfortable showing how they work.</p>

<h2>SEO for small business Dubai owners: where to start</h2>
<p>Small budgets force good choices. You can't chase "Dubai real estate" against national portals, but you can own a narrow service in a defined area.</p>
<p>Our advice on SEO for small business Dubai companies is to spend the first month on your Business Profile, your three most profitable service pages and a simple review routine. After that, publish two genuinely useful articles a month. That beats ten rushed ones.</p>
<p>An SEO Dubai plan this small is easy to keep going, and consistency is where many owners fall down.</p>

<h2>Your 90-day SEO Dubai action plan</h2>
<ul>
<li><strong>Days 1 to 30: repair and measure.</strong> Set up tracking, fix indexing and mobile faults, complete your Business Profile and map keywords to pages.</li>
<li><strong>Days 31 to 60: build.</strong> Rewrite your main service pages, add internal links, create Arabic versions of priority pages and start asking for reviews.</li>
<li><strong>Days 61 to 90: expand and learn.</strong> Publish supporting articles, pitch two or three local link opportunities, then check which pages gained impressions and enquiries.</li>
</ul>
<p>Don't expect a finished result on day 90. Expect a clean site, a baseline you trust and early signs of which SEO Dubai efforts deserve more money.</p>

<h2>Final thoughts</h2>
<p>The businesses that do well in search next year probably won't be the ones publishing the most. They'll be the ones that are clear, accurate, easy to contact and obviously good at what they do.</p>
<p>Start small. Pick your most profitable service, make its page the most helpful one you can, and ask your last five happy customers for a review. That's a real SEO Dubai strategy in motion, and you can begin this week.</p>
HTML;

        $detailSections = [
            'hero' => [
                'is_active' => true,
                'badge' => 'SEO · CoreUnity Solutions',
                'title' => 'SEO in Dubai 2027: How UAE Businesses Can Rank on Google',
                'subtitle' => 'Explore SEO Dubai strategies for 2027, from keyword research and local SEO to AI search, Arabic content and costs, to help UAE businesses rank higher on Google.',
                'bg_image' => 'images/blog/seo-dubai-2027.jpg',
            ],
            'content' => [
                'is_active' => true,
                'article_title' => 'SEO in Dubai 2027: How UAE Businesses Can Rank on Google',
                'body' => $bodyHtml,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Frequently asked questions',
                'description' => 'Answers to common questions about SEO Dubai, timelines, costs, Arabic content and choosing the right strategy for 2027.',
                'items' => [
                    ['question' => 'What is SEO Dubai?', 'answer' => 'It\'s the work of helping a website and business listing appear in Google when people in Dubai search for relevant products or services.'],
                    ['question' => 'How long does SEO take?', 'answer' => 'Often three to six months for meaningful movement. Competitive sectors can take longer.'],
                    ['question' => 'How much should I budget for SEO Dubai?', 'answer' => 'Published local packages start around AED 1,500 a month. Larger, bilingual campaigns cost far more.'],
                    ['question' => 'Is SEO worth it for a small business?', 'answer' => 'Usually, if customers search for your service and you focus on a narrow, profitable niche.'],
                    ['question' => 'Do I need Arabic content for SEO Dubai?', 'answer' => 'You do if your buyers search in Arabic. Have a fluent writer create or edit it.'],
                    ['question' => 'Should I hire an SEO agency Dubai firm or an SEO consultant Dubai specialist?', 'answer' => 'Choose an agency for hands-on delivery. Choose a consultant if your team can carry out the plan.'],
                    ['question' => 'How do I pick the best SEO agency Dubai offers for my business?', 'answer' => 'Check relevant work, clear deliverables, honest timelines and reporting tied to leads.'],
                    ['question' => 'Can an SEO company in Dubai guarantee rankings?', 'answer' => 'No. Treat any guaranteed position as a warning sign.'],
                    ['question' => 'What\'s the difference between SEO services in Dubai and a digital marketing agency Dubai package?', 'answer' => 'SEO focuses on unpaid search visibility. A wider package may also include ads, social media and email.'],
                    ['question' => 'Does FAQ schema still add dropdowns on Google?', 'answer' => 'No. Google stopped showing FAQ rich results on May 7, 2026. Clear FAQs can still help readers.'],
                ],
            ],
        ];

        $payload = [
            'title' => 'SEO in Dubai 2027: How UAE Businesses Can Rank on Google',
            'slug' => 'seo-dubai-2027-how-uae-businesses-can-rank-on-google',
            'badge' => 'SEO · CoreUnity Solutions',
            'category' => 'SEO',
            'author_name' => 'CoreUnity',
            'excerpt' => 'Explore SEO Dubai strategies for 2027, from keyword research and local SEO to AI search, Arabic content and costs, to help UAE businesses rank higher on Google and attract more customers.',
            'featured_image' => 'images/blog/seo-dubai-2027.jpg',
            'hero_banner' => 'images/blog/seo-dubai-2027.jpg',
            'content' => $bodyHtml,
            'meta_title' => 'SEO Dubai 2027: How UAE Businesses Can Rank on Google',
            'meta_description' => 'SEO Dubai guide for 2027: keywords, local rankings, Arabic content, AI search and costs, so your UAE business can get found on Google.',
            'detail_sections' => json_encode($detailSections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'is_published' => true,
            'published_at' => '2026-12-02 00:00:00',
            'updated_at' => $now,
        ];

        $existing = DB::table('posts')
            ->where('slug', 'detail')
            ->orWhere('slug', 'seo-dubai-2027-how-uae-businesses-can-rank-on-google')
            ->first();

        if ($existing) {
            DB::table('posts')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = $now;
            DB::table('posts')->insert($payload);
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

