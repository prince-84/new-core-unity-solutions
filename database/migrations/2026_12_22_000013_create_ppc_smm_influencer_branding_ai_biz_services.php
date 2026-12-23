<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('services') || ! Schema::hasColumn('services', 'detail_sections')) {
            return;
        }

        $now = now();
        $toUl = fn (array $items): string => '<ul>' . implode('', array_map(fn ($i) => '<li>' . e($i['text']) . '</li>', $items)) . '</ul>';
        $toItems = fn (array $texts): array => array_map(fn (string $t): array => ['text' => $t], $texts);

        $upsertService = function (string $title, string $slug, string $metaTitle, string $metaDesc, array $sections, int $sortOrder) use ($now): void {
            $payload = [
                'title' => $title,
                'slug' => $slug,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDesc,
                'detail_sections' => json_encode($sections),
                'is_published' => true,
                'updated_at' => $now,
            ];

            $existing = DB::table('services')->whereNull('deleted_at')->where('slug', $slug)->first();
            if ($existing) {
                DB::table('services')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('services')->insert(array_merge($payload, ['sort_order' => $sortOrder, 'created_at' => $now]));
            }
        };

        // ============================================================
        // 1. PPC Campaign Management (/services/ppc-campaign-management)
        // ============================================================
        $ppcLeft = $toItems([
            'Reach your target audience',
            'Generate qualified business leads',
            'Improve advertising conversions',
            'Reduce customer acquisition costs',
            'Increase return on ad spend',
            'Strengthen brand awareness',
            'Improve audience targeting',
            'Optimize advertising budgets',
            'Increase website traffic',
            'Improve campaign performance',
            'Track advertising results',
            'Reach high-intent customers',
            'Discover new growth opportunities',
        ]);
        $ppcRight = $toItems([
            'Identify relevant target audiences',
            'Research profitable keywords',
            'Control advertising expenditure',
            'Create compelling ad creatives',
            'Improve landing page performance',
            'Track campaign conversions',
            'Optimize bidding strategies',
            'Reduce wasted ad spend',
            'Monitor advertising performance',
            'Analyze competitor campaigns',
            'Improve audience segmentation',
            'Generate qualified leads',
            'Measure advertising ROI',
            'Scale successful campaigns',
        ]);
        $ppcLong = <<<'HTML'
<h2>Ask a business owner why their ads aren't working</h2>
<p>And they'll usually blame bidding strategy, or the platform, or the agency they hired before. The accounts that underperform almost always fail for the same three reasons: the conversion tracking is broken, the landing page doesn't match the ad, or nobody's looking at search terms.</p>
<p>None of those are exciting problems, which is why most agencies don't talk about them. They're the unglamorous half of PPC campaign management, and they're where most of the wasted budget lives.</p>
<p>PPC campaign management starts with a diagnostic, not a campaign build. Before we touch a bid or write an ad, we audit what's already running. Done properly, PPC campaign management is less about launching campaigns and more about stopping the ones that can't work.</p>

<h3>What a PPC Audit Actually Surfaces</h3>
<p>A proper PPC audit covers four areas, and most accounts fail at least two of them.</p>
<h4>Conversion Tracking</h4>
<p>Whether the pixels fire correctly, whether form submissions and calls are being recorded, and whether the attribution window matches your sales cycle. An account running on broken tracking is optimising toward the wrong signal, and every bid adjustment after that makes it worse.</p>
<h4>Search Term Quality</h4>
<p>Which queries are triggering your ads, which ones are converting, and which ones are burning budget on clicks from people who will never buy. Most accounts we audit have a 20 to 40 percent waste rate on search terms alone.</p>
<h4>Landing Page Alignment</h4>
<p>Whether the page a user lands on delivers on the promise the ad made. Mismatched expectations are the single most common cause of high bounce rates on paid traffic.</p>
<h4>Account Structure</h4>
<p>Whether the campaign, ad group, and keyword organisation supports how the business actually sells. A single-campaign account trying to sell five different services will never bid intelligently on any of them.</p>
<p>An affordable PPC services engagement that skips the audit and jumps straight to campaign build is skipping the part that determines whether the rest will work. That's why every PPC campaign management engagement we run starts with the audit, not the proposal.</p>

<h3>Why Google and Meta Need Different Approaches</h3>
<p>Google captures demand that already exists. Someone types a query because they want a solution. The work is about matching intent precisely, using the right match types, and making sure the landing page answers the question the searcher actually asked.</p>
<p>Meta creates demand. Someone scrolling through their feed isn't looking for your product. The work is about interrupting attention with creative that earns a click, then warming the audience through retargeting before asking for a conversion.</p>
<p>A paid media agency that treats the two platforms identically will underperform on both. And a Meta ads agency that runs the same creative that works as their Google Ads management services will find it doesn't translate. As a Google Ads agency Dubai and Meta-certified team, we run them as separate disciplines within one strategy. That separation is what separates real PPC campaign management from running ads.</p>

<h3>Google Ads Management Services: What Actually Matters</h3>
<p>Google Ads management services is a broad term. Here's what the work involves at the level that moves performance.</p>
<p>Bid strategy comes last, not first. Before touching bids, we build the account structure:</p>
<ul>
    <li>Campaigns separated by intent</li>
    <li>Ad groups tight enough that ad copy can match the query</li>
    <li>Negative keyword lists that keep waste under control</li>
</ul>
<p>Match types and negatives are where most of the budget is saved. Broad match without a disciplined negative list will spend your budget on queries that have nothing to do with your business. A weekly search terms review is non-negotiable, and it's the first thing to disappear when an agency gets busy.</p>
<p>Google PPC management also means understanding which campaigns are serving which stage of the funnel. Brand campaigns, competitor campaigns, and non-brand discovery campaigns each have different benchmarks. Judging them all on the same target CPA is a mistake.</p>
<p>If you're comparing paid search agency providers, ask how often they review search terms. If the answer is monthly, that's the wrong cadence.</p>

<h3>Where the Landing Pages Fit</h3>
<p>Most of the conversion loss in a PPC account happens on the page, not in the ad.</p>
<p>A PPC agency Dubai clients hire often inherits a landing page that was designed for organic traffic. Organic visitors arrive with context from the search results. Paid visitors arrive from a specific ad that made a specific promise, and the page needs to deliver on that promise in the first screen. That means one offer per page, one action, and no navigation distractions.</p>
<p>We build landing pages as part of every engagement because we know the page determines the conversion rate. A Google advertising agency that hands off the page to a separate team usually loses the specific context that made the ads work. That's what makes PPC campaign management a full-funnel discipline, not just a campaign build.</p>

<h3>Campaign Optimization Is a Weekly Discipline</h3>
<p>PPC optimization is where most of the value in a long-term engagement sits. The initial campaign build matters, but the account that's profitable in month six is the account that's been tested every week since launch.</p>
<p>That means:</p>
<ul>
    <li>A/B tests on ad copy and creative</li>
    <li>Bid adjustments based on day-of-week and device performance</li>
    <li>Budget reallocation toward the campaigns hitting their targets and away from the ones that aren't</li>
    <li>Regular checks on the search terms report to catch new waste before it compounds</li>
</ul>

<h3>Working Across Dubai and the USA</h3>
<p>Our team is based in Dubai, and most regional clients come to us after comparing a PPC agency for startups or enterprise provider and finding the same thing: an agency that promises results without showing how they'd measure them.</p>
<p>For early-stage businesses, PPC management for small business budgets has to work differently from enterprise campaigns. The priority is finding one channel that works before spreading spend.</p>
<p>For clients outside the UAE, we run the same process with overlapping hours. Our Facebook ads agency USA engagements follow the same standards as everything we deliver regionally, with market-specific platform adjustments where the US landscape differs.</p>
<p>If you're comparing an affordable PPC services provider against a full-service agency, the question worth asking is what happens in month two if the first channel doesn't work.</p>

<h3>How We Measure Success</h3>
<p>Every engagement starts with a baseline across cost per lead, return on ad spend, and conversion rate, and we report against those figures weekly.</p>
<p>If a campaign has a high click-through rate but no measurable lift in pipeline, it hasn't worked.</p>
<p>That's the standard we hold our PPC campaign management work to. It's also why every PPC audit services engagement starts with tracking validation rather than a proposal.</p>

<h3>Let's Talk About What Your Ad Spend Is Returning</h3>
<p>Not every business needs a full account rebuild. Some need the tracking fixed. Some need the search terms cleaned up. And some need to understand whether their current agency is actually performing.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a retainer you don't need. Book a free audit and we'll look at your account. That's what serious PPC campaign management should offer before asking for a signature.</p>
<p><strong>Book Your Free PPC Audit</strong></p>
HTML;

        $upsertService(
            'PPC Campaign Management',
            'ppc-campaign-management',
            'PPC Campaign Management Agency: CoreUnity Solutions',
            'Looking for PPC campaign management? CoreUnity Solutions delivers advertising strategies that improve conversions and maximize ROI.',
            [
                'hero' => ['is_active' => true, 'title' => 'PPC Campaign Management', 'subtitle' => 'Turn More Clicks Into Customers With Performance-Driven Advertising', 'button_text' => 'CONTACT US NOW', 'button_link' => '#proposal-form'],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Pay Per Click Advertising Strategy',
                    'title' => 'Your Business Needs More Than Just Paid Website Traffic',
                    'subtitle' => 'It Needs PPC Campaigns That Generate Leads and Maximize ROI.',
                    'content' => '<p>Running advertisements without a clear strategy can waste your budget and attract visitors who never convert. Successful advertising requires precise targeting, compelling creatives, and continuous campaign optimization to turn clicks into customers.</p>'
                        . '<p>Are your advertisements reaching the right audience? Are your campaigns generating qualified leads? Is your advertising budget delivering measurable returns?</p>'
                        . '<p>At CoreUnity Solutions, our PPC campaign management combines audience research, strategic bidding, and conversion tracking. As an experienced paid media agency, we develop advertising campaigns that improve performance, reduce wasted spending, and support business growth.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need Google Ads management services, social media advertising, or a complete paid search strategy, our team develops solutions around your business objectives.',
                    'bottom_content' => '<p>Grow your business with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Custom PPC\nSolutions & Campaign\nOptimization",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'Google Ads Management & Optimization', 'description' => 'At CoreUnity Solutions, we create targeted search and display campaigns that reach customers actively looking for your products and services. Our Google Ads management services and Google PPC management strategies improve targeting, control advertising costs, and generate qualified leads.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Paid Social Media Advertising', 'description' => 'At CoreUnity Solutions, we develop engaging advertising campaigns across Facebook and Instagram to reach relevant audiences and drive conversions. As a Meta ads agency, we combine creative development, audience targeting, and PPC optimization to improve advertising performance.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'PPC Strategy & Campaign Management', 'description' => 'At CoreUnity Solutions, we build customized advertising strategies around your audience, industry, and business goals. Our paid search agency approach and PPC audit services identify opportunities, improve campaign performance, and maximize advertising returns.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with Expert\nPPC Campaign Management",
                    'description' => 'At CoreUnity Solutions, maximize your advertising potential with strategic PPC campaign management. As a results-driven Google advertising agency, we build targeted campaigns that improve conversions, reduce acquisition costs, and support sustainable business growth.',
                    'stats' => [
                        ['number' => '300+', 'label' => 'Ad Campaigns Managed'],
                        ['number' => '60%', 'label' => 'Average ROAS Boost'],
                        ['number' => '15+', 'label' => 'Years of Innovation'],
                        ['number' => '24/7', 'label' => 'Monitoring & Optimization'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Maximize Advertising Performance and Generate Qualified Leads',
                    'intro_content' => '<p>Investing in paid advertising without a clear strategy can waste your budget, attract irrelevant traffic, and prevent your business from reaching potential customers.</p>'
                        . "<p>Today's customers discover products and services through search engines and social media platforms. Successful advertising requires relevant keywords, audience targeting, compelling creatives, and accurate conversion tracking.</p>"
                        . '<p>Whether you need a PPC agency for startups or PPC management for small business, the right approach helps establish a strong advertising foundation. Our affordable PPC services also help growing businesses reach relevant audiences while maintaining control over advertising expenditure. At CoreUnity Solutions, we develop campaigns for different industries and markets, including businesses searching for a Google Ads agency Dubai, a Facebook ads agency USA, or a reliable PPC agency Dubai. Our PPC campaign management strategies combine Google advertising, Meta campaigns, and performance tracking to improve advertising efficiency and support measurable business objectives.</p>',
                    'left_title' => 'A Professional PPC Strategy Allows You To:',
                    'left_content' => $toUl($ppcLeft),
                    'left_items' => $ppcLeft,
                    'right_title' => 'Without A Well-Defined PPC Strategy, You Fail To:',
                    'right_content' => $toUl($ppcRight),
                    'right_items' => $ppcRight,
                    'outro_text' => 'Investing in advertising without a structured approach can limit your results and waste valuable resources. Our PPC campaign management focuses on identifying opportunities, improving campaign performance, and maximizing returns through continuous optimization.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Pay-Per-Click Advertising Process',
                    'steps' => [
                        ['title' => 'Discovery & Strategy', 'description' => 'We understand your business, target audience, competitors, and advertising objectives before developing your PPC campaign management strategy.'],
                        ['title' => 'Campaign Setup & Targeting', 'description' => 'We build advertising campaigns, configure conversion tracking, research keywords, and establish precise audience targeting.'],
                        ['title' => 'Creative & Landing Pages', 'description' => 'We develop compelling ad copy, creative assets, and optimized landing pages designed to improve engagement and conversions.'],
                        ['title' => 'Optimization & Scaling', 'description' => 'We monitor campaign performance, adjust bidding strategies, and continuously improve advertising results to maximize ROI.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $ppcLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'PPC Advertising FAQs',
                    'description' => 'Find Answers To Common Questions About PPC Campaign Management, Google Ads, Paid Social Advertising, Campaign Optimization, And Choosing The Right PPC Partner.',
                    'items' => [
                        ['question' => 'What Is PPC Campaign Management?', 'answer' => 'PPC campaign management involves planning, launching, monitoring, and optimizing paid advertising campaigns. Our PPC campaign management strategies help businesses improve conversions, control advertising costs, and generate qualified leads.'],
                        ['question' => 'What Are Google Ads Management Services?', 'answer' => 'Google Ads management services involve creating and optimizing search, display, shopping, and other Google advertising campaigns. Our Google Ads management services help businesses reach relevant customers and improve advertising performance.'],
                        ['question' => 'What Does a Paid Media Agency Do?', 'answer' => 'A paid media agency manages advertising campaigns across platforms such as Google, Facebook, and Instagram. Our paid media agency strategies focus on audience targeting, campaign performance, and measurable returns.'],
                        ['question' => 'What Is a Paid Search Agency?', 'answer' => 'A paid search agency manages search engine advertising campaigns to reach customers actively searching for products and services. Our paid search agency strategies focus on keyword targeting, bidding, and conversion optimization.'],
                        ['question' => 'What Is a PPC Audit?', 'answer' => 'A PPC audit evaluates existing advertising campaigns to identify wasted spending, targeting issues, and optimization opportunities. Our PPC audit helps businesses understand campaign performance and improve advertising efficiency.'],
                        ['question' => 'Why Choose a Google Advertising Agency?', 'answer' => 'A Google advertising agency helps businesses create targeted campaigns, manage advertising budgets, and improve conversions. Our Google advertising agency approach combines strategic bidding, keyword research, and performance tracking.'],
                        ['question' => 'What Is Google PPC Management?', 'answer' => 'Google PPC management involves managing paid search campaigns, selecting relevant keywords, adjusting bids, and monitoring conversions. Our Google PPC management strategies help businesses improve advertising performance and maximize ROI.'],
                        ['question' => 'What Does a Meta Ads Agency Provide?', 'answer' => 'A Meta ads agency develops Facebook and Instagram advertising campaigns through audience research, creative development, and conversion tracking. Our Meta ads agency strategies help businesses reach potential customers and generate leads.'],
                        ['question' => 'What Is PPC Optimization?', 'answer' => 'PPC optimization involves improving campaign targeting, ad creatives, bidding strategies, and landing pages to increase advertising efficiency. Our PPC optimization process focuses on reducing wasted spending and improving conversions.'],
                        ['question' => 'What Are PPC Audit Services?', 'answer' => 'PPC audit services analyze advertising accounts to identify campaign weaknesses, tracking issues, and budget inefficiencies. Our PPC audit services provide actionable recommendations to improve campaign performance.'],
                    ],
                ],
            ],
            12
        );

        // ============================================================
        // 2. Social Media Marketing (/services/social-media-marketing-agency-dubai)
        // ============================================================
        $smmLeft = $toItems([
            'Reach your target audience',
            'Increase brand awareness',
            'Generate qualified business leads',
            'Improve audience engagement',
            'Build customer relationships',
            'Strengthen brand identity',
            'Drive website traffic',
            'Increase social media followers',
            'Promote products and services',
            'Improve content performance',
            'Track marketing results',
            'Reach potential customers',
            'Discover new growth opportunities',
        ]);
        $smmRight = $toItems([
            'Identify your target audience',
            'Develop engaging content',
            'Maintain consistent posting',
            'Build brand awareness',
            'Improve audience engagement',
            'Create effective campaigns',
            'Manage social media platforms',
            'Analyze performance metrics',
            'Strengthen customer relationships',
            'Improve content reach',
            'Generate qualified leads',
            'Measure campaign results',
            'Grow your online presence',
        ]);
        $smmLong = <<<'HTML'
<h2>Social media has a follow-through problem</h2>
<p>Most businesses post consistently, produce work they're happy with, and still watch follower counts drift sideways. The accounts that grow and the accounts that stall usually post at the same cadence. What separates them isn't effort, it's what happens after the post goes live.</p>
<p>The problem is rarely consistency. It's that most brands treat social as a broadcast channel rather than a conversation. They publish, they don't reply, and they measure the wrong things. A social media marketing agency Dubai businesses hire should be able to tell you which of those three is broken before proposing a content calendar.</p>
<p>Being a social media marketing agency Dubai clients actually stay with means measuring what changes in the business, not what changes in the follower count. A serious social media marketing agency Dubai partner will say so before proposing a retainer.</p>

<h3>What a Social Strategy Actually Involves</h3>
<p>The term gets used loosely, so it's worth being specific about what the work includes. It starts with an audit of what's already running:</p>
<ul>
    <li>Which platforms you're on</li>
    <li>Which content is actually performing</li>
    <li>Which posts are being seen by the right people</li>
    <li>Where engagement is coming from</li>
</ul>
<p>Most businesses skip this and start by hiring a content producer, which is why new accounts often perform worse than the ones they replaced.</p>
<p>From there, the work falls into three categories:</p>
<ul>
    <li>Content production across the formats each platform rewards</li>
    <li>Community management, which means replying to comments and DMs within hours rather than days</li>
    <li>Paid amplification, because organic reach alone rarely builds an audience fast enough to matter commercially</li>
</ul>
<p>A social media management agency Dubai worth hiring should be able to tell you which of those three you actually need. A full-service engagement that tries to sell all three to every client is selling a package rather than a strategy. And a social media management Dubai program that skips the audit step is usually starting in the wrong place.</p>

<h3>Where Content Actually Fails</h3>
<p>Most content underperforms for one of three reasons, and none of them are about production quality. Each platform rewards different formats, and cross-posting the same asset everywhere is the fastest way to be ignored on all of them.</p>
<p>The content doesn't have a job. Brand awareness posts, product education, and direct-response content all look different and are measured differently. Accounts that try to do all three in every post do none of them well.</p>
<p>It stops at the post. Content earns attention; community management converts it. Any social media marketing agency Dubai worth hiring will tell you the comments section matters as much as the caption, because that's where the real conversations happen. Our social media consultant team treats replies as the second half of every piece of content, not an afterthought.</p>

<h3>Paid Social Changes What's Possible</h3>
<p>Organic reach on most platforms has been declining for years. A post that would have reached 10,000 followers in 2018 might reach 800 today. That's not a reason to abandon organic, but it is a reason to add paid amplification to the mix.</p>
<p>Social media advertising services take the posts that already work organically and put budget behind them. That's a different approach from running cold campaigns from scratch. The content has already proven it resonates with the audience that saw it, and paid simply expands the reach.</p>
<p>Social media advertising agency Dubai engagements typically start with retargeting existing website visitors and building lookalike audiences from your best customers. That's where the first predictable returns come from, and it usually happens within the first month.</p>
<p>For clients working with a Facebook marketing agency Dubai partner, the priority is usually the same: use paid to amplify proven organic content rather than launching cold campaigns and hoping the algorithm finds buyers.</p>

<h3>Platform Differences That Matter</h3>
<p>Running the same strategy across every platform is a common mistake, and one we see constantly.</p>
<p>Instagram rewards short-form video, strong thumbnails, and a consistent visual identity. It's a discovery platform, which means new accounts can grow quickly if the content works.</p>
<p>Facebook rewards conversation and community. It's where existing customers engage with brands they already follow, which makes it a retention channel more than an acquisition one.</p>
<p>LinkedIn rewards expertise and specificity. Text-heavy posts with a point of view perform better than polished visual campaigns, and long-form content earns more engagement than short.</p>
<p>X rewards speed and conversation. It's the wrong platform for most consumer brands and the right one for a specific kind of audience.</p>
<p>As an Instagram marketing agency and Meta-certified team, we build a separate strategy for each platform rather than adapting one plan across all four.</p>

<h3>Working With Small Businesses and Enterprise Brands</h3>
<p>Social media marketing services for small businesses typically focus on one or two platforms:</p>
<ul>
    <li>A manageable content cadence</li>
    <li>The specific formats that produce enquiries</li>
</ul>
<p>A small business owner doesn't need to be on five platforms; they need to be excellent on the two where their customers actually spend time.</p>
<p>Affordable social media marketing means narrowing scope rather than lowering standards. Fewer platforms, tighter creative briefs, and reporting that shows which content is driving enquiries rather than just engagement. What it shouldn't mean is cutting the strategy work, because that's what determines whether the rest produces anything. That's why we offer social media management packages and social media marketing packages at different scopes, so clients can start where they are and expand once the first channel works. Every one of those social media management packages starts with an audit rather than a calendar.</p>
<p>For larger brands, the work shifts toward platform-wide consistency, always-on community management, and paid campaigns that tie back to pipeline rather than engagement.</p>

<h3>How We Measure Success</h3>
<p>The numbers that matter depend on the goal:</p>
<ul>
    <li>Follower growth and reach for awareness campaigns</li>
    <li>Direct enquiries and site clicks for conversion-focused work</li>
    <li>Retention for community-led accounts</li>
</ul>
<p>Every engagement starts with a baseline across engagement rate, reach, follower growth, and clicks to site, and we report against those figures weekly. If an account has high engagement but no measurable lift in enquiries, it hasn't worked. That's the standard we hold our social media marketing agency Dubai work to, and it's why every content brief includes a conversion goal alongside the creative direction. A social media marketing agency Dubai partner that can't explain the link between the two isn't measuring the right thing.</p>
<p><strong>Book a Free Social Media Audit</strong></p>
HTML;

        $upsertService(
            'Social Media Marketing Agency Dubai',
            'social-media-marketing-agency-dubai',
            'Social Media Marketing Agency Dubai: CoreUnity Solutions',
            'Social Media Marketing Agency Dubai helping brands grow with engaging content, targeted campaigns, and social media strategies that drive results.',
            [
                'hero' => ['is_active' => true, 'title' => 'Social Media Marketing Agency Dubai', 'subtitle' => 'Turn Your Social Media Into a Growth Engine', 'button_text' => 'CONTACT US NOW', 'button_link' => '#proposal-form'],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Social Media Marketing Strategy',
                    'title' => 'Your Business Needs More Than Just Social Media Posts',
                    'subtitle' => 'It Needs Content That Builds Engagement and Drives Growth',
                    'content' => '<p>Posting without a clear strategy can limit your reach and fail to attract customers. Successful social media marketing requires creative content, audience targeting, and consistent engagement to turn followers into customers.</p>'
                        . '<p>Are you reaching the right audience? Is your content generating engagement? Are your social platforms helping your business grow?</p>'
                        . '<p>At CoreUnity Solutions, our Social Media Marketing Agency Dubai team combines creative strategy, content planning, and audience engagement to strengthen your online presence. We build social media strategies that connect brands with customers and support measurable growth.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need social media advertising services, content creation, or complete social media management, we develop solutions around your business objectives.',
                    'bottom_content' => '<p>Grow your brand with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Custom Social\nMedia Solutions &\nGrowth Strategies",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'Social Media Strategy & Management', 'description' => 'At CoreUnity Solutions, we plan and manage social media content that strengthens your brand identity and connects with your target audience. Our social media management Dubai strategies improve consistency, engagement, and brand visibility across platforms.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Social Media Advertising', 'description' => 'At CoreUnity Solutions, we create targeted campaigns across Facebook and Instagram to reach relevant audiences and generate leads. Our social media advertising agency Dubai combines compelling creatives, audience targeting, and campaign optimization to improve performance.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Content Creation & Social Media Growth', 'description' => 'At CoreUnity Solutions, we develop engaging content and customized marketing strategies to help your business grow. Our social media management agency Dubai focuses on creative storytelling, audience insights, and consistent brand communication.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with Expert\nSocial Media Marketing",
                    'description' => 'At CoreUnity Solutions, grow your brand with a results-driven Social Media Marketing Agency Dubai approach. We develop strategies that improve engagement, strengthen brand awareness, attract new customers, and support sustainable business growth.',
                    'stats' => [
                        ['number' => '180%', 'label' => 'Follower Growth'],
                        ['number' => '10M+', 'label' => 'Monthly Video Views'],
                        ['number' => '15+', 'label' => 'Years of Innovation'],
                        ['number' => '24/7', 'label' => 'Monitoring & Optimization'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Build Brand Awareness and Engage Your Target Audience',
                    'intro_content' => '<p>Managing social media without a clear strategy can limit your reach, reduce engagement, and make it harder to turn followers into customers.</p>'
                        . "<p>Today's customers discover and evaluate businesses through social platforms. Effective marketing requires engaging content, audience research, consistent posting, and performance tracking.</p>"
                        . '<p>Whether you need social media marketing services for small businesses or a complete brand growth strategy, the right approach helps establish a strong digital presence. Our affordable social media marketing solutions help businesses build awareness, connect with customers, and grow within their marketing budgets. At CoreUnity Solutions, we create campaigns for different industries and markets, including businesses looking for an Instagram marketing agency, Facebook marketing agency Dubai, or an experienced social media consultant. Our Social Media Marketing Agency Dubai strategies combine content creation, social media management, paid advertising, and analytics to improve engagement and achieve measurable business goals.</p>',
                    'left_title' => 'A Professional Social Media Strategy Allows You To:',
                    'left_content' => $toUl($smmLeft),
                    'left_items' => $smmLeft,
                    'right_title' => 'Without A Well-Defined Social Media Strategy, You Fail To:',
                    'right_content' => $toUl($smmRight),
                    'right_items' => $smmRight,
                    'outro_text' => 'Investing in social media without a structured approach can limit your results and waste valuable resources. Our Social Media Marketing Agency Dubai team focuses on creative planning, audience engagement, and consistent optimization to help your brand grow.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Social Media Marketing',
                    'steps' => [
                        ['title' => 'Discovery & Strategy', 'description' => 'We understand your business, target audience, industry, and goals before developing your social media marketing strategy.'],
                        ['title' => 'Content Planning & Creation', 'description' => 'We plan content calendars, develop creative posts, and create engaging social media content aligned with your brand.'],
                        ['title' => 'Campaign Launch & Engagement', 'description' => 'We publish content, manage campaigns, engage with your audience, and strengthen your brand presence across social platforms.'],
                        ['title' => 'Performance & Optimization', 'description' => 'We monitor engagement, analyze content performance, and continuously refine strategies to improve reach, conversions, and growth.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $smmLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Social Media Marketing FAQs',
                    'description' => 'Find Answers To Common Questions About Social Media Marketing, Content Creation, Social Media Management, Advertising, And Choosing The Right Marketing Partner.',
                    'items' => [
                        ['question' => 'What Does a Social Media Marketing Agency Do?', 'answer' => 'A social media marketing agency creates and manages strategies to help businesses grow their online presence. Our Social Media Marketing Agency Dubai services include content creation, social media management, advertising, and performance analysis to build brand awareness and engagement.'],
                        ['question' => 'What Are Social Media Marketing Packages?', 'answer' => 'Social media marketing packages typically include content creation, account management, posting schedules, engagement, and reporting. Our social media marketing packages are designed around your business goals, platform requirements, and marketing budget.'],
                        ['question' => 'What Are Social Media Advertising Services?', 'answer' => 'Social media advertising services help businesses reach targeted audiences through paid campaigns on platforms such as Facebook and Instagram. Our social media advertising services focus on relevant targeting, creative ads, and campaign optimization.'],
                        ['question' => 'Do You Offer Social Media Marketing Services for Small Businesses?', 'answer' => 'Yes, we provide social media marketing services for small businesses looking to build awareness, attract customers, and improve engagement. Our social media marketing services for small businesses are tailored to their goals, resources, and audience.'],
                        ['question' => 'Why Hire a Social Media Consultant?', 'answer' => 'A social media consultant helps businesses develop strategies, improve content, and identify growth opportunities. Our social media consultant support provides insights into audience behavior, campaign planning, and social media performance.'],
                        ['question' => 'What Does an Instagram Marketing Agency Do?', 'answer' => 'An Instagram marketing agency helps brands grow through creative content, Reels, audience engagement, and paid advertising. Our Instagram marketing agency strategies help businesses improve visibility and connect with potential customers.'],
                        ['question' => 'Do You Offer Affordable Social Media Marketing?', 'answer' => 'Yes, we provide affordable social media marketing solutions designed to help businesses grow within their budgets. Our affordable social media marketing plans prioritize content quality, audience engagement, and measurable results.'],
                        ['question' => 'What Does Social Media Management Dubai Include?', 'answer' => 'Social media management Dubai services include content planning, publishing, account management, community engagement, and performance tracking. Our social media management Dubai solutions help brands maintain consistent communication and improve their online presence.'],
                        ['question' => 'What Are Social Media Management Packages?', 'answer' => 'Social media management packages may include content calendars, graphic design, captions, posting, engagement, and monthly reporting. Our social media management packages are tailored to your platforms, content needs, and growth objectives.'],
                        ['question' => 'How Do I Choose a Social Media Advertising Agency Dubai?', 'answer' => 'Choose an agency with experience, a clear strategy, creative capabilities, transparent reporting, and measurable goals. Our social media advertising agency Dubai approach focuses on targeted campaigns, performance optimization, and meaningful business results.'],
                    ],
                ],
            ],
            13
        );

        // ============================================================
        // 3. Influencer Marketing Consultant (/services/influencer-marketing-consultant)
        // ============================================================
        $infLeft = $toItems([
            'Reach relevant target audiences',
            'Build brand awareness and trust',
            'Generate qualified business leads',
            'Increase audience engagement',
            'Strengthen brand credibility',
            'Promote products and services',
            'Create authentic brand content',
            'Improve campaign performance',
            'Drive website traffic',
            'Reach new customer segments',
            'Track campaign results',
            'Improve marketing ROI',
            'Discover new growth opportunities',
        ]);
        $infRight = $toItems([
            'Identify relevant influencers',
            'Evaluate creator engagement',
            'Understand audience demographics',
            'Establish campaign objectives',
            'Develop creative campaign briefs',
            'Manage creator partnerships',
            'Coordinate content delivery',
            'Track campaign performance',
            'Measure influencer ROI',
            'Maintain brand consistency',
            'Improve audience targeting',
            'Generate qualified leads',
            'Build long-term partnerships',
        ]);
        $infLong = <<<'HTML'
<h2>A brand books five creators, the posts go live, engagement spikes for seventy-two hours, and then the campaign quietly ends</h2>
<p>The client looks at the numbers, sees reach and impressions, and asks the obvious question: what did it actually sell?</p>
<p>That gap between visibility and revenue is where most influencer budgets get written off. It happens for one reason more than any other: the campaign was built around creators rather than around an outcome. An influencer marketing consultant worth hiring starts with the decision the campaign is supposed to drive: a launch, a new market, a seasonal push, or content you want reused for paid. Everything else follows from that. An influencer marketing consultant who starts with a creator list is selling reach, not results.</p>

<h3>What An Influencer Marketing Campaign Actually Involves</h3>
<p>An influencer marketing campaign covers a wide range of work, and the scope changes depending on what the client needs.</p>
<p>At the smallest end, it means finding two or three creators, negotiating rates, and reviewing content before it goes live. At the largest end, it means running a twelve-month creator program across multiple platforms with tiered budgets and recurring reviews.</p>
<p>Most clients fall in the middle. They need a small roster, a clear brief, help with negotiation, and reporting that shows whether the campaign was worth repeating. That's the shape of most influencer management engagements we run, and it's usually enough to establish whether the channel works before committing to a longer program.</p>
<p>Every project moves through the same four phases in influencer marketing agency Dubai: discovery, briefing, execution, and reporting. An influencer marketing consultant team should be able to tell you which phases you actually need before quoting.</p>

<h3>Vetting Is Where Most Campaigns Are Won or Lost</h3>
<p>Follower count is the least useful metric for choosing a creator. It's the easiest to inflate and the least correlated with whether the partnership will drive sales.</p>
<p>What matters is audience fit, engagement quality, and past brand work.</p>
<ul>
    <li>Audience fit means their followers look like your customers.</li>
    <li>Engagement quality means the comments read like real conversations, not emoji strings.</li>
    <li>Past brand work means the creator has delivered on a brief before, on time, without revisions spiraling.</li>
</ul>
<p>That's why we work with a micro influencer agency model for most campaigns. Micro creators, typically between 10,000 and 100,000 followers, tend to have higher engagement rates, stronger audience trust, and lower rates than the accounts at the top. For most businesses, three micro creators outperform one large one at comparable cost. The tradeoff is reach, so if the goal is awareness at scale, larger creators still make sense. An influencer marketing consultant who understands that distinction is usually the difference between a campaign that converts and one that just gets seen.</p>

<h3>TikTok and YouTube Reward Different Things</h3>
<p>Running the same creator strategy across TikTok and YouTube is one of the most common mistakes we see.</p>
<p>TikTok rewards speed, native formatting, and short-form video that doesn't look produced. Audiences expect content that fits the platform, and a brand-produced ad read usually underperforms a casual recommendation. Working with a TikTok influencer marketing agency is mostly about respecting those conventions rather than fighting them.</p>
<p>YouTube works differently. Audiences arrive with more context, watch for longer, and tolerate a slower build. A creator who can speak about a product in detail over several minutes often drives more conversions than a shorter TikTok spot with comparable reach. YouTube influencer marketing tends to deliver the strongest return for products that need explanation and for higher-priced purchases where trust matters more than impulse. That's also why a YouTube influencer marketing agency and a TikTok partner often need different rosters, different briefs, and different metrics.</p>

<h3>UGC Is the Format Most Brands Underinvest In</h3>
<p>UGC influencer marketing is the practice of partnering with creators to produce content the brand can reuse across paid, organic, and lifecycle channels. It's the highest-leverage format in the category and the one most businesses skip.</p>
<p>A creator produces one piece of content for one post, which expires in a few days. But if the brand owns the content and the usage rights, the same asset runs as a paid ad, sits on the product page, appears in email, and gets reused for months. The cost per use drops dramatically once creator content is treated as an asset rather than a post.</p>
<p>That's why usage rights are one of the first things we negotiate. A single-post fee is usually much lower than the fee for content the brand can reuse for twelve months across paid channels. Getting the rights as part of the original negotiation is almost always cheaper than coming back for them later. An influencer marketing consultant who doesn't raise usage rights in the first conversation is leaving money on the table.</p>

<h3>Small Business and Startup Campaigns Look Different</h3>
<p>Early-stage businesses rarely benefit from the same approach as established brands.</p>
<p>Influencer marketing for startups usually means starting with one platform, three to five micro creators, and a tight focus on a single product or message. The goal isn't broad awareness; it's proving the channel produces a return at all. Once one creator or one format works, the campaign can expand from there.</p>
<p>Influencer marketing for small business budgets has the same constraint. A five-figure budget spread across ten creators produces nothing measurable. The same budget focused on three creators, with proper briefing and reporting, usually shows a clear result within one campaign cycle.</p>

<h3>Working Across Dubai and the USA</h3>
<p>Our team is based in Dubai, and most regional clients come to us after searching for influencer marketing Dubai and finding a shortlist of agencies that don't operate locally. For brands targeting UAE audiences, understanding local creator culture matters more than most agencies admit. The formats that work in the Emirates are not the same ones that work in the US or UK, and importing a strategy from another market usually underperforms.</p>
<p>Our influencer marketing Dubai engagements cover the UAE and wider Gulf region, with local creator networks built over years rather than pulled from a platform database. For North American clients, we run the same process with overlapping hours. The vetting and reporting standards don't change, only the creator pool does.</p>

<h3>How We Measure Success</h3>
<p>Reach and impressions are the easiest metrics to report and the least useful for deciding what to do next. The numbers that matter are engagement rate per creator, cost per engagement, click-through to site, and where attribution allows, revenue driven.</p>
<p>Every engagement starts with a baseline and a target, and we report per creator rather than per campaign. That's the difference between knowing the campaign worked and knowing which creator to book again. If a post gets strong engagement but no measurable lift in site traffic or sales, it hasn't worked. That's the standard we hold our influencer marketing consultant work to, and it's why every brief includes a conversion goal alongside the creative direction.</p>
<p><strong>Book a Free Influencer Strategy Call</strong></p>
HTML;

        $upsertService(
            'Influencer Marketing Consultant',
            'influencer-marketing-consultant',
            'Influencer Marketing Consultant | CoreUnity Solutions',
            'Hire an Influencer Marketing Consultant to connect with creators, launch impactful campaigns, and grow your brand with measurable results.',
            [
                'hero' => ['is_active' => true, 'title' => 'Influencer Marketing Consultant', 'subtitle' => 'Turn Creator Partnerships Into Business Growth', 'button_text' => 'CONTACT US NOW', 'button_link' => '#proposal-form'],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Influencer Marketing Strategy',
                    'title' => 'Your Business Needs More Than Just Influencer Collaborations',
                    'subtitle' => 'It Needs Campaigns That Build Trust and Drive Results.',
                    'content' => '<p>Partnering with influencers without a clear strategy can waste your budget and attract audiences that never convert. Successful influencer marketing requires the right creators, authentic content, and measurable campaign goals to turn influence into business growth.</p>'
                        . '<p>Are you working with the right influencers? Are your campaigns reaching potential customers? Are creator partnerships generating measurable results?</p>'
                        . '<p>At CoreUnity Solutions, our Influencer Marketing Consultant team combines creator research, campaign planning, and performance tracking. We help brands connect with authentic influencers, strengthen credibility, and reach audiences that matter.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need influencer management, content collaborations, or a complete creator marketing strategy, we develop campaigns around your business objectives.',
                    'bottom_content' => '<p>Grow your brand with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Influencer\nSolutions & Campaign\nStrategies",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'Influencer Discovery & Management', 'description' => 'At CoreUnity Solutions, we identify creators who align with your brand, audience, and campaign goals. Our influencer management strategies cover creator vetting, communication, coordination, and performance tracking to build successful partnerships.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Influencer Campaigns & Content Creation', 'description' => 'At CoreUnity Solutions, we develop engaging collaborations that connect brands with relevant audiences. Our influencer marketing campaign strategies combine creative briefs, content direction, creator partnerships, and campaign optimization to improve engagement and reach.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Creator Marketing & Audience Growth', 'description' => 'At CoreUnity Solutions, we build customized creator strategies for businesses seeking authentic brand exposure. Our Influencer Marketing Consultant approach focuses on audience relevance, campaign planning, and measurable growth across digital platforms.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with Expert\nInfluencer Marketing",
                    'description' => 'At CoreUnity Solutions, amplify your brand with an experienced Influencer Marketing Consultant. We create creator partnerships that strengthen credibility, increase awareness, reach relevant audiences, and support sustainable business growth.',
                    'stats' => [
                        ['number' => '500+', 'label' => 'Vetted Creators Network'],
                        ['number' => '25M+', 'label' => 'GCC Campaign Reach'],
                        ['number' => '3.8x', 'label' => 'Average Earned Media Value'],
                        ['number' => '100%', 'label' => 'Contract Compliant'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Reach Relevant Audiences and Build Brand Credibility',
                    'intro_content' => '<p>Influencer collaborations without a clear strategy can waste marketing budgets, deliver irrelevant engagement, and fail to generate meaningful results.</p>'
                        . "<p>Today's customers rely on creators, reviews, and authentic recommendations when discovering brands. Successful influencer marketing requires audience research, creator selection, compelling content, and performance measurement.</p>"
                        . '<p>Whether you need influencer marketing for startups or influencer marketing for an established business, the right approach helps you build awareness and reach potential customers. Our campaigns support brands looking for influencer marketing for small business growth through strategic collaborations and cost-effective creator partnerships. At CoreUnity Solutions, we develop campaigns for different industries and markets, including businesses searching for a micro influencer agency, a TikTok influencer marketing agency, or a team experienced in YouTube influencer marketing. Our Influencer Marketing Consultant strategies combine creator research, content collaboration, campaign management, and analytics to improve performance and achieve measurable business objectives.</p>',
                    'left_title' => 'A Professional Influencer Marketing Strategy Allows You To:',
                    'left_content' => $toUl($infLeft),
                    'left_items' => $infLeft,
                    'right_title' => 'Without A Well-Defined Influencer Strategy, You Fail To:',
                    'right_content' => $toUl($infRight),
                    'right_items' => $infRight,
                    'outro_text' => 'Investing in influencer marketing without a structured approach can limit results and waste valuable resources. Our Influencer Marketing Consultant services focus on strategic creator selection, authentic content, and ongoing campaign optimization to help your brand grow.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Influencer Management Process',
                    'steps' => [
                        ['title' => 'Discovery & Strategy', 'description' => 'We understand your business, audience, industry, and campaign goals before developing your influencer marketing strategy.'],
                        ['title' => 'Influencer Research & Selection', 'description' => 'We identify, vet, and shortlist creators based on niche relevance, audience quality, engagement, and brand alignment.'],
                        ['title' => 'Campaign Execution & Content', 'description' => 'We coordinate creator briefs, collaborations, content approvals, contracts, and campaign delivery to maintain brand consistency.'],
                        ['title' => 'Performance & Optimization', 'description' => 'We monitor campaign performance, analyze reach and engagement, and optimize creator partnerships to improve results and maximize ROI.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $infLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Influencer Marketing FAQs',
                    'description' => 'Find Answers To Common Questions About Influencer Marketing, Creator Partnerships, Campaign Management, Content Collaborations, And Choosing The Right Influencer Marketing Partner.',
                    'items' => [
                        ['question' => 'What Does an Influencer Marketing Consultant Do?', 'answer' => 'An influencer marketing consultant helps businesses develop strategies, find suitable creators, and manage collaborations. Our Influencer Marketing Consultant services focus on creator selection, campaign planning, brand alignment, and measurable results.'],
                        ['question' => 'What Is Influencer Marketing for Startups?', 'answer' => 'Influencer marketing for startups helps new businesses build brand awareness and reach potential customers through creator collaborations. Our influencer marketing for startups strategies focus on relevant audiences, authentic content, and budget-conscious campaigns.'],
                        ['question' => 'What Is Influencer Management?', 'answer' => 'Influencer management involves identifying creators, coordinating partnerships, managing communication, reviewing content, and tracking campaign performance. Our influencer management services help brands maintain organized, effective, and productive creator relationships.'],
                        ['question' => 'How Does an Influencer Marketing Campaign Work?', 'answer' => 'An influencer marketing campaign involves defining objectives, selecting creators, developing content, publishing collaborations, and measuring results. Our influencer marketing campaign strategies help businesses reach relevant audiences and improve brand engagement.'],
                        ['question' => 'Do You Offer Influencer Marketing for Small Business?', 'answer' => 'Yes, we create influencer marketing for small business strategies that help brands increase awareness and connect with relevant customers. Our influencer marketing for small business campaigns focus on suitable creators, authentic collaborations, and cost-effective growth.'],
                        ['question' => 'What Does a Micro Influencer Agency Do?', 'answer' => 'A micro influencer agency connects brands with niche creators who have engaged, relevant audiences. Our micro influencer agency approach focuses on authentic partnerships, community trust, and targeted campaign performance.'],
                        ['question' => 'What Does a TikTok Influencer Marketing Agency Provide?', 'answer' => 'A TikTok influencer marketing agency develops creator-led video campaigns to increase awareness, engagement, and reach. Our TikTok influencer marketing agency strategies include creator selection, content coordination, campaign planning, and performance analysis.'],
                        ['question' => 'What Is YouTube Influencer Marketing?', 'answer' => 'YouTube influencer marketing involves collaborating with creators through video reviews, product demonstrations, sponsored content, and brand integrations. Our YouTube influencer marketing strategies help brands build credibility, engage viewers, and reach relevant audiences.'],
                        ['question' => 'Why Hire a YouTube Influencer Marketing Agency?', 'answer' => 'A YouTube influencer marketing agency helps brands identify creators, develop video collaborations, manage sponsored content, and measure campaign results. Our YouTube influencer marketing agency services focus on creator alignment, audience relevance, and effective campaign delivery.'],
                        ['question' => 'Do You Offer Influencer Marketing Agency Dubai Services?', 'answer' => 'Yes, our influencer marketing agency Dubai services connect brands with relevant creators and audiences across the UAE and regional markets. Our influencer marketing agency Dubai approach focuses on creator vetting, campaign coordination, and measurable performance.'],
                    ],
                ],
            ],
            14
        );

        // ============================================================
        // 4. Branding And Creative Design (/services/creative-design-agency-in-dubai)
        // ============================================================
        $brandLeft = $toItems([
            'Build brand recognition',
            'Attract target audiences',
            'Strengthen customer trust',
            'Create consistent visuals',
            'Improve brand positioning',
            'Communicate brand values',
            'Increase customer loyalty',
            'Establish brand credibility',
            'Develop a unique identity',
            'Improve audience engagement',
            'Create memorable experiences',
            'Support business growth',
            'Strengthen market presence',
        ]);
        $brandRight = $toItems([
            'Differentiate from competitors',
            'Establish brand identity',
            'Connect with customers',
            'Maintain brand consistency',
            'Communicate your value',
            'Build market recognition',
            'Create lasting impressions',
            'Develop customer trust',
            'Attract ideal audiences',
            'Define brand positioning',
            'Convey brand personality',
            'Build customer loyalty',
            'Create a competitive advantage',
        ]);
        $brandLong = <<<'HTML'
<h2>A business hires a designer, gets a new logo, updates the website, and six months later nothing has changed</h2>
<p>Same customers, same positioning, same sales conversations. The visual work was fine. The strategy underneath it was missing.</p>
<p>That's the problem with agencies that sell design as a deliverable rather than a decision. A new identity is easier to invoice than a positioning session, and clients rarely question it because the results look tangible.</p>
<p>We work the other way. As a creative design agency in Dubai, we start with the decision, then build the visual language around it. That's what separates a creative design agency in Dubai that produces logos from one that builds recognition. Every engagement begins with the same question: what should your brand stand for?</p>

<h3>What a Brand Identity Engagement Covers</h3>
<p>The term gets used loosely, so it's worth understanding what brand identity services actually include.</p>
<p>The work starts with research into:</p>
<ul>
    <li>Your vision and goals</li>
    <li>Your customers</li>
    <li>Your competitors</li>
    <li>Your market positioning</li>
</ul>
<p>This produces a strategy document, not just a mood board.</p>
<p>From there, we develop the visual identity:</p>
<ul>
    <li>Logo system</li>
    <li>Colour palette</li>
    <li>Typography</li>
    <li>Layout rules</li>
</ul>
<p>Then we document everything. Brand identity design services deliver guidelines covering logo usage, spacing, typography, and file formats your team can apply independently. Our brand identity services help maintain consistency across every touchpoint.</p>
<p>A brand strategy services engagement that skips research often produces something attractive that doesn't hold up in the market. Any creative design agency in Dubai worth hiring will tell you that before proposing a scope.</p>

<h3>Where Positioning Comes From</h3>
<p>Positioning is often the part clients want to skip, but it determines everything else.</p>
<p>Our brand positioning services start with three questions:</p>
<ul>
    <li>What do your customers actually value?</li>
    <li>What can you credibly offer that competitors can't?</li>
    <li>Where do you want to sit in the market: premium, accessible, or specialist?</li>
</ul>
<p>We answer these through customer interviews, competitor analysis, and an honest assessment of your strengths. The process often reveals a gap between how a brand sees itself and how customers perceive it.</p>
<p>We treat positioning as the foundation. A creative design agency in Dubai that starts with visuals is designing before the business has made its key decisions.</p>

<h3>Branding for Startups Is a Different Brief</h3>
<p>Branding for startups needs to build credibility with early customers while remaining flexible as the product evolves. That means avoiding trend-heavy identities that lock a company into a visual direction too soon.</p>
<p>A branding agency for startups focuses on a core identity, practical guidelines, and a tighter scope. Our branding agency for startups approach gives new businesses a foundation they can grow without overcomplicating the process.</p>

<h3>Small Business Branding Needs Different Scoping</h3>
<p>Most small businesses need clear positioning, a distinctive identity, and guidelines for their website, social media, signage, and print. A focused scope can deliver most of the value without unnecessary complexity.</p>
<p>A small business branding agency should prioritize value over oversized packages. Our branding agency for small business engagements focus on positioning, identity, and practical templates.</p>
<p>A good small business branding agency also understands that small companies evolve quickly. Their identity needs to adapt to new products, changing markets, and growth.</p>

<h3>Rebranding Is More Than a Refresh</h3>
<p>Rebranding sits between creating a new identity and improving an existing one.</p>
<p>Most rebranding services engagements begin with an audit of what's working and what's not. Sometimes the positioning is right, but the visuals are outdated. Other times, the business has changed and the brand needs a complete rebuild.</p>
<p>We don't assume every problem requires a new logo. Our rebranding services start by identifying what's actually broken before recommending a solution.</p>

<h3>Creative Design Services Beyond the Logo</h3>
<p>A brand isn't complete when the logo is finished. Businesses need ongoing design support for campaigns, products, and marketing channels.</p>
<p>Our creative design services cover:</p>
<ul>
    <li>Marketing collateral</li>
    <li>Campaign assets</li>
    <li>Presentation decks</li>
    <li>Packaging</li>
    <li>Digital design aligned with your identity</li>
</ul>
<p>Clients often continue working with us after their identity engagement. A creative digital marketing agency in Dubai can extend that foundation into campaigns and ongoing marketing, keeping everything consistent. Our creative digital marketing agency in Dubai connects brand identity with the marketing your business runs every day.</p>

<h3>How We Measure Whether Branding Worked</h3>
<p>Branding isn't measured by impressions alone. It's measured by recognition, recall, and whether customers understand what you do and who you serve.</p>
<p>We track whether the identity remains effective over time, whether sales teams use the materials, and whether the business attracts better-fit customers. If the visuals look great but sales conversations haven't improved, the work hasn't delivered.</p>
<p>That's the standard we hold our creative design agency in Dubai work to. Every creative design agency in Dubai engagement starts with the decision, not just the deliverable.</p>
<p><strong>Book a Free Brand Audit</strong></p>
HTML;

        $upsertService(
            'Creative Design Agency in Dubai',
            'creative-design-agency-in-dubai',
            'Creative design agency in Dubai: CoreUnity Solutions',
            'Creative design agency in Dubai delivering brand identity, strategic branding, and creative solutions that help businesses stand out and grow.',
            [
                'hero' => ['is_active' => true, 'title' => 'Creative Design Agency in Dubai', 'subtitle' => 'Build a Brand That Makes You Impossible to Ignore', 'button_text' => 'CONTACT US NOW', 'button_link' => '#proposal-form'],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Branding & Creative Design Strategy',
                    'title' => 'Your Business Needs More Than Just a Logo',
                    'subtitle' => 'It Needs a Brand Identity That Makes People Remember You.',
                    'content' => '<p>A brand without a clear identity can struggle to stand out, connect with customers, and build recognition. Successful branding requires strategy, distinctive visuals, and consistent communication to turn your business into a brand people trust.</p>'
                        . '<p>Does your brand stand out? Does your identity communicate your values? Are your visuals creating the right impression?</p>'
                        . '<p>At CoreUnity Solutions, our creative design agency in Dubai combines brand strategy, visual storytelling, and creative direction. We develop distinctive identities that help businesses stand out, build trust, and create lasting customer connections.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need brand identity design services, a complete rebrand, or creative design services, our team builds solutions around your business goals.',
                    'bottom_content' => '<p>Build your brand with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Branding & Creative\nDesign Solutions",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'Brand Identity & Visual Design', 'description' => 'At CoreUnity Solutions, we create logos, color palettes, typography, and brand assets that reflect your business personality. Our brand identity design services help establish a recognizable visual presence and maintain consistency across every customer touchpoint.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Brand Strategy & Positioning', 'description' => 'At CoreUnity Solutions, we define your brand values, audience, messaging, and market position to create a meaningful identity. Our brand positioning services help your business differentiate itself, communicate its value, and connect with the right customers.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Creative Design & Rebranding', 'description' => 'At CoreUnity Solutions, we develop creative concepts that strengthen your brand identity. Our rebranding services refresh outdated visuals, refine brand communication, and create a more consistent experience. We deliver creative design services that help your business stand out.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with Expert\nBranding & Creative Design",
                    'description' => 'At CoreUnity Solutions, build a stronger brand with a strategic creative design agency in Dubai approach. We combine positioning, creativity, and visual consistency to help businesses increase recognition, establish trust, and grow in competitive markets.',
                    'stats' => [
                        ['number' => '100+', 'label' => 'Brand Identities Built'],
                        ['number' => '85%', 'label' => 'Avg Recognition Boost'],
                        ['number' => '15+', 'label' => 'Years of Innovation'],
                        ['number' => '360°', 'label' => 'Strategic Positioning'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Build Recognition, Trust, and a Strong Brand Identity',
                    'intro_content' => '<p>Without a clear branding strategy, businesses struggle to stand out, build trust, and connect with the right audience.</p>'
                        . '<p>Strong branding requires market research, clear positioning, consistent visuals, and messaging that reflects your business values.</p>'
                        . '<p>Whether you\'re a startup or an established business, our branding agency for small business creates identities that help you compete. We provide branding services for small business, brand strategy services, and branding for startups to build a recognizable presence. At CoreUnity Solutions, we deliver brand identity services through strategic design and creative direction. From a small business branding agency to a branding agency for startups, we help brands communicate their value and stand out. Our creative design agency in Dubai combines brand positioning services and creative design services to build consistent brand experiences. As a creative digital marketing agency in Dubai, we align your branding with your marketing goals.</p>',
                    'left_title' => 'A Professional Branding Strategy Allows You To:',
                    'left_content' => $toUl($brandLeft),
                    'left_items' => $brandLeft,
                    'right_title' => 'Without A Well-Defined Branding Strategy, You Fail To:',
                    'right_content' => $toUl($brandRight),
                    'right_items' => $brandRight,
                    'outro_text' => 'Our creative design agency in Dubai helps businesses strengthen their identity through strategic branding, consistent visuals, and creative direction.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Branding And Creative Design Process',
                    'steps' => [
                        ['title' => 'Discovery & Strategy', 'description' => 'We understand your business, audience, industry, and vision before defining your brand direction and strategic positioning.'],
                        ['title' => 'Concept & Creative Direction', 'description' => 'We explore creative concepts, visual styles, brand messaging, and design directions that reflect your brand personality.'],
                        ['title' => 'Identity Design & Development', 'description' => 'We develop your logo, color palette, typography, visual assets, and brand identity elements for consistent application.'],
                        ['title' => 'Brand Guidelines & Delivery', 'description' => 'We deliver your final creative assets and comprehensive brand guidelines to ensure your identity remains consistent across every touchpoint.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $brandLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Branding & Creative Design FAQs',
                    'description' => 'Find Answers To Common Questions About Branding, Brand Identity, Creative Design, Rebranding, Brand Strategy, And Choosing The Right Creative Partner.',
                    'items' => [
                        ['question' => 'What Does a Creative Design Agency in Dubai Do?', 'answer' => 'A creative design agency develops visual identities, branding strategies, marketing creatives, and design assets that help businesses communicate effectively. Our creative design agency in dubai services help brands build recognition, strengthen their visual presence, and connect with their audiences.'],
                        ['question' => 'What Are Brand Identity Design Services?', 'answer' => 'Brand identity design services include logo design, typography, colors, visual assets, and guidelines that define how a brand looks. Our brand identity design services create distinctive and consistent identities that reflect your business values and personality.'],
                        ['question' => 'Do You Offer Branding for Small Businesses?', 'answer' => "Yes, we help small businesses establish professional identities, communicate their value, and stand out from competitors. As a branding agency for small business, we tailor branding solutions to each company's goals, audience, and budget. Our small business branding agency approach helps new and growing companies build credibility."],
                        ['question' => 'What Are Brand Identity Services?', 'answer' => 'Brand identity services establish the visual and communication elements that make a business recognizable. Our brand identity services include logo development, visual systems, typography, colors, and brand guidelines to maintain consistency.'],
                        ['question' => 'What Are Branding Services for Small Business?', 'answer' => 'Branding services for small business help companies develop their identity, messaging, and visual presence. Our branding services for small business solutions focus on building recognition, credibility, and a consistent customer experience.'],
                        ['question' => 'What Do Rebranding Services Include?', 'answer' => "Rebranding services include updating a company's logo, visual identity, messaging, and brand positioning to better reflect its goals and audience. Our rebranding services help businesses modernize their identity, improve brand consistency, and stay competitive."],
                        ['question' => 'What Does a Branding Agency for Startups Provide?', 'answer' => 'A branding agency for startups helps new businesses establish their identity, positioning, messaging, and visual direction. Our branding agency for startups and branding for startups solutions create a strong foundation for launch, recognition, and growth.'],
                        ['question' => 'What Are Creative Design Services?', 'answer' => 'Creative design services include logo development, marketing graphics, brand visuals, digital assets, and promotional materials. Our creative design services help businesses communicate clearly, capture attention, and maintain a consistent brand identity.'],
                        ['question' => 'What Are Brand Positioning and Brand Strategy Services?', 'answer' => 'Brand positioning services define how your business is perceived in the market and what makes it different from competitors. Our brand positioning services and brand strategy services help businesses communicate their value, connect with customers, and build a distinct market presence.'],
                        ['question' => 'What Does a Creative Digital Marketing Agency in Dubai Offer?', 'answer' => 'A creative digital marketing agency in Dubai combines branding, visual design, content, and digital campaigns to strengthen online presence and attract customers. Our creative digital marketing agency in Dubai integrates creative direction with marketing strategy to support business growth.'],
                    ],
                ],
            ],
            15
        );

        // ============================================================
        // 5. AI Development / AI Business Solutions (/services/ai-business-solutions)
        // ============================================================
        $aiBizLeft = $toItems([
            'Automate repetitive tasks',
            'Improve operational efficiency',
            'Enhance customer experiences',
            'Reduce manual workload',
            'Increase productivity',
            'Make data-driven decisions',
            'Streamline operations',
            'Improve workflow accuracy',
            'Develop intelligent applications',
            'Integrate AI into existing systems',
            'Optimize resources',
            'Scale business operations',
            'Discover growth opportunities',
        ]);
        $aiBizRight = $toItems([
            'Identify AI opportunities',
            'Select suitable technologies',
            'Automate workflows',
            'Integrate existing systems',
            'Improve efficiency',
            'Reduce repetitive tasks',
            'Analyze business data',
            'Develop scalable solutions',
            'Optimize processes',
            'Enhance customer experiences',
            'Measure AI performance',
            'Improve decision-making',
            'Achieve business goals',
        ]);
        $aiBizLong = <<<'HTML'
<h2>Most AI projects fail somewhere between the pilot and production</h2>
<p>The model works, the demo lands well, and then nothing ships. Somewhere in the gap between a notebook and a live system, the project quietly loses its sponsor, its budget, or its reason to exist.</p>
<p>That's rarely a technology failure. It's a scoping failure. Projects stall when they start with the tool instead of the question, and the gap between an AI demo and an AI system in production is where most budgets quietly disappear.</p>
<p>AI business solutions start with a different question: what decision are you trying to make faster, cheaper, or more accurately? If AI is the answer, we build it. If a spreadsheet and a better process would solve it, we say so. That sequence is what separates real AI business solutions from a platform subscription with a strategy deck attached.</p>

<h3>What Custom AI Development Actually Covers</h3>
<p>The term gets used loosely, so it's worth being specific about what custom AI development includes. A full engagement covers:</p>
<ul>
    <li>Data assessment</li>
    <li>Model selection or training</li>
    <li>Integration with your existing systems</li>
    <li>Deployment</li>
    <li>Monitoring</li>
    <li>Retraining as your data changes</li>
</ul>
<p>Every project moves through those stages, though not every client needs the same depth in each one. Some arrive with a clear use case and want help with production. Others want help finding the use case first.</p>
<p>Custom AI solutions usually earn their cost when your data doesn't look like everyone else's. A model trained on public retail data won't understand your customers. A generic fraud detector won't know which transactions are normal for your business. That's where building around your specific inputs beats licensing something off the shelf, and it's the difference between AI business solutions that fit your operation and ones that fit a template.</p>

<h3>Where Automation Pays Off First</h3>
<p>Most businesses have processes consuming hours every week:</p>
<ul>
    <li>Invoice processing</li>
    <li>Lead qualification</li>
    <li>Document review</li>
    <li>Data entry between systems</li>
</ul>
<p>These are the areas where AI automation services deliver quick returns, because a relatively simple model removes most of the manual work.</p>
<p>We've found that clients who start here build the internal confidence to tackle harder problems later. Clients who start with the ambitious project often spend six months proving it won't work. Any AI automation company worth hiring will tell you which of those two paths you're actually on. That's the difference between AI business solutions that pay for themselves and ones that become a research project.</p>

<h3>Integration Makes or Breaks an AI Project</h3>
<p>A model living in isolation is a science experiment. A model running inside your CRM, your ERP, or your customer-facing product is a business tool, and the gap between those two states is where most projects die.</p>
<p>As an AI integration company, we treat that layer as part of the engagement. Our AI integration services cover API design, data pipelines, monitoring, and the fallback logic that keeps systems running when a model returns something unexpected. A model that can't be deployed safely isn't worth building, and a system that fails silently is worse than no system at all.</p>

<h3>Consulting Comes Before Code</h3>
<p>Not every business arrives with a defined problem. Some know AI should be part of their strategy but don't know where to start. That's where the consulting phase earns its place.</p>
<p>AI consulting for small business engagements typically focus on three things: identifying where AI would genuinely help, ruling out where it wouldn't, and building a roadmap the business can execute against. Most small businesses don't need a data science team. They need a clear decision about which two or three use cases are worth pursuing.</p>
<p>Our AI consulting services cover the same ground for larger organizations, with more emphasis on integration planning and change management. An AI consultant Dubai engagement usually runs four to eight weeks, and it produces a document the client can act on whether or not they work with us afterward.</p>

<h3>What AI Development Services Actually Involve</h3>
<p>AI development services is a broad term. Here's what the work looks like at the level that moves a business.</p>
<p>Discovery and scoping come first, then data assessment, then a decision on whether to build, buy, or defer. If we build, the work runs through model selection, training, evaluation, and integration. If we buy, the work shifts to configuration, integration, and monitoring.</p>
<p>AI software development services apply the same process to custom applications where AI is one component of a larger system. A quoting tool that predicts demand, a dashboard that flags at-risk accounts, a support tool that routes tickets: these are all AI software projects where the model matters less than how it connects to everything else. Done properly, they're AI business solutions in the practical sense of the term.</p>

<h3>Working Across Dubai and the USA</h3>
<p>Our team is based in Dubai, and most regional clients come to us as an AI development company Dubai businesses rely on for projects serving the Gulf market. That means working within local data residency requirements, integrating with regional systems, and understanding how businesses here actually operate.</p>
<p>For North American clients, our AI development company USA engagements run on the same process with overlapping hours. The signals that drive successful AI deployment are consistent across markets. What changes is the compliance landscape and the systems we're connecting to.</p>
<p>If you're comparing a regional AI development company Dubai option against an overseas provider, the question worth asking is who maintains the model after launch. Deployment is the visible phase. Maintenance is where the value sits. It's also where most AI business solutions engagements either succeed or quietly stall.</p>

<h3>How We Measure Whether AI Worked</h3>
<p>We don't report model accuracy and call it done. The numbers that matter are the ones on your P&amp;L: hours saved, decisions improved, revenue protected, cost removed.</p>
<p>Every engagement starts with a baseline, and we track against those figures after deployment. If a model is 94 percent accurate but doesn't change any business outcome, it hasn't worked. That's the standard we hold our AI business solutions work to. It's also why every AI development services Dubai engagement starts with a business metric rather than a technical specification.</p>

<h3>Let's Talk About Where AI Actually Helps</h3>
<p>Not every business needs AI. Some need better data hygiene. Some need a reporting layer that gets used. Some need to automate three processes and stop there.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a platform you don't need. Book a free consultation and we'll look at your data and processes, identify where AI would genuinely help, and tell you where it wouldn't. That's what serious AI business solutions should offer before asking for a signature.</p>
<p><strong>Book a Free AI Consultation</strong></p>
HTML;

        $upsertService(
            'AI Development Company',
            'ai-business-solutions',
            'Leading AI Development Company: CoreUnity Solutions',
            'Our AI business solutions automate workflows, improve efficiency, and support growth through custom AI development, consulting, and integration.',
            [
                'hero' => ['is_active' => true, 'title' => 'AI Development Company', 'subtitle' => 'Turn AI Into Business Growth', 'button_text' => 'CONTACT US NOW', 'button_link' => '#proposal-form'],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'AI Business Strategy',
                    'title' => 'Your Business Needs More Than Just Artificial Intelligence',
                    'subtitle' => 'It Needs AI Solutions That Solve Problems and Drive Results.',
                    'content' => '<p>Implementing AI without a clear strategy can waste resources, create unnecessary complexity, and fail to deliver business value. Successful AI adoption requires the right technology, practical solutions, and integration with your business processes to improve efficiency and support growth.</p>'
                        . '<p>Are you using AI to improve productivity? Are your business processes ready for automation? Are you getting measurable value from your AI investments?</p>'
                        . '<p>At CoreUnity Solutions, we develop AI business solutions that streamline operations, improve decision-making, and support business growth. Our team combines technical expertise, business analysis, and innovative development to create intelligent solutions around your needs.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need AI consulting for small business or custom AI development, we help you identify opportunities, implement practical technologies, and improve business performance.',
                    'bottom_content' => '<p>Transform your business with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "AI Solutions &\nDevelopment\nServices",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'AI Consulting & Business Strategy', 'description' => 'At CoreUnity Solutions, we help businesses identify the right AI opportunities. Our AI consulting services focus on strategy, planning, and technology selection to support smarter business decisions.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Custom AI Development & Automation', 'description' => 'At CoreUnity Solutions, we build custom AI solutions that streamline workflows and reduce manual tasks. Our AI automation services improve efficiency through intelligent applications and tailored automation.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'AI Integration & Software Development', 'description' => 'At CoreUnity Solutions, we connect AI with your existing systems and applications. Our AI integration services and AI software development services help businesses improve workflows, simplify operations, and scale efficiently.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with\nExpert AI Development",
                    'description' => 'At CoreUnity Solutions, transform your business with reliable AI business solutions. We build intelligent solutions that automate workflows, improve productivity, streamline operations, and help businesses unlock new growth opportunities.',
                    'stats' => [
                        ['number' => '150+', 'label' => 'AI Solutions Delivered'],
                        ['number' => '80+', 'label' => 'Businesses Supported'],
                        ['number' => '45%', 'label' => 'Workflow Efficiency Improvement'],
                        ['number' => '98%', 'label' => 'Client Satisfaction Rate'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Improve Efficiency, Productivity, and Business Performance',
                    'intro_content' => '<p>Implementing AI without a strategy can lead to wasted resources, inefficient workflows, and solutions that fail to meet business goals.</p>'
                        . '<p>Businesses use AI to automate tasks, analyze data, improve customer experiences, and make smarter decisions. Successful implementation requires planning, custom development, and seamless integration.</p>'
                        . '<p>Whether you need an AI automation company or scalable AI solutions, the right strategy improves efficiency and competitiveness. Our AI development company USA capabilities support automation and digital growth. At CoreUnity Solutions, we create AI business solutions tailored to your needs. Our AI automation services streamline workflows, while custom AI solutions address operational challenges. Our AI development services combine consulting, development, and integration. As an AI integration company, we connect intelligent technologies with existing systems through AI software development services.</p>',
                    'left_title' => 'A Professional AI Strategy Allows You To:',
                    'left_content' => $toUl($aiBizLeft),
                    'left_items' => $aiBizLeft,
                    'right_title' => 'Without A Well-Defined AI Strategy, You Fail To:',
                    'right_content' => $toUl($aiBizRight),
                    'right_items' => $aiBizRight,
                    'outro_text' => 'Without a structured approach, AI investments can waste resources and limit results. Our AI consulting services help businesses plan, implement, and scale effective AI solutions. Businesses seeking an AI development company Dubai partner can explore intelligent applications and digital transformation. Our AI consultant Dubai approach aligns technology with business goals, while our AI development services Dubai support growth through custom AI development and AI integration services.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'AI Development Process',
                    'steps' => [
                        ['title' => 'Discovery & Strategy', 'description' => 'We understand your business, challenges, workflows, and objectives before developing an AI strategy aligned with your requirements.'],
                        ['title' => 'Planning & Solution Design', 'description' => 'We identify suitable AI technologies, define system requirements, and create a solution roadmap based on your goals, data, and existing infrastructure.'],
                        ['title' => 'AI Development & Integration', 'description' => 'We develop, test, and integrate custom AI solutions with your existing systems, applications, and workflows to ensure functionality and reliability.'],
                        ['title' => 'Testing & Optimization', 'description' => 'We evaluate solution performance, refine AI models and workflows, and optimize functionality to improve efficiency, accuracy, and scalability.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $aiBizLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'AI Development FAQs',
                    'description' => 'Find Answers To Common Questions About AI Business Solutions, Custom AI Development, Automation, AI Consulting, Integration Services, And Choosing The Right AI Development Partner.',
                    'items' => [
                        ['question' => 'What Does an AI Development Company Do?', 'answer' => 'An AI development company creates intelligent software, automated workflows, and AI-powered applications that help businesses improve efficiency and solve operational challenges. Our AI development services focus on custom solutions, automation, integration, and scalable technologies.'],
                        ['question' => 'What Are AI Business Solutions?', 'answer' => 'AI business solutions use artificial intelligence to automate tasks, analyze data, improve decision-making, and streamline operations. Our AI business solutions help businesses enhance productivity, optimize workflows, and improve overall performance.'],
                        ['question' => 'Do You Offer AI Consulting for Small Business?', 'answer' => 'Yes, our AI consulting for small business services help smaller organizations identify practical AI opportunities, automate repetitive tasks, and implement cost-effective technologies. We develop strategies around your business goals, resources, and operational needs.'],
                        ['question' => 'What Is Custom AI Development?', 'answer' => 'Custom AI development involves building AI-powered applications, tools, and systems tailored to specific business requirements. Our custom AI development services help businesses automate processes, improve efficiency, and solve unique challenges.'],
                        ['question' => 'What Are AI Automation Services?', 'answer' => 'AI automation services use artificial intelligence to streamline repetitive tasks, automate workflows, and reduce manual operations. Our AI automation services help businesses improve productivity, accuracy, and operational efficiency.'],
                        ['question' => 'What Are Custom AI Solutions?', 'answer' => 'Custom AI solutions are intelligent tools and applications developed to address specific business needs. Our custom AI solutions can support workflow automation, data analysis, customer support, intelligent search, and business process optimization.'],
                        ['question' => 'What Does an AI Integration Company Do?', 'answer' => 'An AI integration company connects artificial intelligence technologies with existing software, applications, platforms, and business systems. Our AI integration company helps businesses implement AI capabilities without disrupting their existing workflows.'],
                        ['question' => 'Why Hire an AI Automation Company?', 'answer' => 'An AI automation company helps businesses identify repetitive processes and implement intelligent automation to improve efficiency. Our AI automation company develops tailored workflows that reduce manual effort, save time, and support business growth.'],
                        ['question' => 'What AI Development Services Do You Provide?', 'answer' => 'Our AI development services include AI consulting, custom AI applications, intelligent automation, AI-powered software, system integration, and business process optimization. We tailor our AI development services to your technical and operational requirements.'],
                        ['question' => 'Do You Offer AI Integration Services?', 'answer' => 'Yes, our AI integration services help businesses connect AI tools and technologies with existing software, platforms, and workflows. We focus on seamless implementation, system compatibility, and practical business outcomes.'],
                    ],
                ],
            ],
            16
        );

        // ============================================================
        // 6. Link all 5 new services inside Menu Mega Menu
        // ============================================================
        if (Schema::hasTable('menu_sections') && Schema::hasColumn('menu_sections', 'mega_menu_categories')) {
            $addLink = function (array &$items, string $label, string $url): bool {
                if (collect($items)->contains(fn ($i) => ($i['internal_url'] ?? '') === $url)) {
                    return false;
                }
                $items[] = [
                    'label' => $label,
                    'link_type' => 'internal',
                    'internal_url' => $url,
                    'custom_url' => $url,
                    'is_active' => true,
                ];
                return true;
            };

            foreach (DB::table('menu_sections')->get() as $menu) {
                $categories = json_decode((string) ($menu->mega_menu_categories ?? ''), true);
                if (! is_array($categories)) {
                    continue;
                }

                $changed = false;
                foreach ($categories as &$cat) {
                    $title = $cat['title'] ?? '';
                    $items = is_array($cat['items'] ?? null) ? $cat['items'] : [];

                    if ($title === 'Pay Per Click (PPC) Marketing') {
                        if ($addLink($items, 'PPC Campaign Management', '/services/ppc-campaign-management')) {
                            $changed = true;
                        }
                    } elseif ($title === 'Social Media Marketing') {
                        if ($addLink($items, 'Social Media Marketing Agency Dubai', '/services/social-media-marketing-agency-dubai')) {
                            $changed = true;
                        }
                        if ($addLink($items, 'Influencer Marketing Consultant', '/services/influencer-marketing-consultant')) {
                            $changed = true;
                        }
                    } elseif ($title === 'Web Design & Development') {
                        if ($addLink($items, 'Creative Design Agency in Dubai', '/services/creative-design-agency-in-dubai')) {
                            $changed = true;
                        }
                        if ($addLink($items, 'AI Business Solutions', '/services/ai-business-solutions')) {
                            $changed = true;
                        }
                    }

                    $cat['items'] = $items;
                }
                unset($cat);

                if ($changed) {
                    DB::table('menu_sections')
                        ->where('id', $menu->id)
                        ->update([
                            'mega_menu_categories' => json_encode($categories),
                            'updated_at' => $now,
                        ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Non-destructive content & menu link migration.
    }
};

