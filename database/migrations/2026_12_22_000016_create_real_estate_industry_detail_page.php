<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('industry_pages') || ! Schema::hasColumn('industry_pages', 'detail_sections')) {
            return;
        }

        $now = now();

        $longContent = <<<'HTML'
<h2>Most agencies treat real estate like any other B2C category</h2>
<p>Run some Google Ads, post property listings to social, build a website, and wait for enquiries. It rarely works, because property marketing operates on rules that don't apply elsewhere.</p>
<p>Buyers research for weeks or months before contacting anyone. The same property gets listed by multiple brokerages under different prices. A single deal is worth more than a year of most B2C transactions, which changes how lead quality should be measured. And the market moves in cycles that rewards whoever has the most accurate, freshest listings.</p>
<p>Real estate marketing that treats these realities as constraints to work around, rather than the foundation of the strategy, tends to disappoint. The right real estate marketing partner starts by understanding the market structure, not by proposing channels.</p>

<h3>What Real Estate Website Development Actually Involves</h3>
<p>A real estate website development company has different requirements than a general web agency.</p>
<ul>
    <li>Listings need to sync from your CRM or portal, which means the site is only as good as the integration behind it.</li>
    <li>Property pages need to load fast on mobile, because most enquiries start on a phone.</li>
    <li>Search and filtering need to handle structured data properly, because buyers search by bedrooms, price band, and location rather than by keyword.</li>
    <li>The site needs to be built for repeated visiting, not a one-time browse.</li>
</ul>
<p>A buyer looking for a two-bedroom in Dubai Marina will return to your site several times over a month. The experience has to reward that, with saved searches, alerts, and shortlists that persist between sessions.</p>
<p>We build listing sites around those behaviours rather than treating them as features to add later. A real estate website development company that ships a beautiful site without the underlying property data architecture is building for the pitch, not the market. It's also why real estate marketing and website development have to be planned together rather than handed to separate vendors.</p>

<h3>Real Estate SEO Is a Different Discipline</h3>
<p>Standard SEO advice doesn't fully apply to property search.</p>
<p>Most of the volume sits in long-tail queries: "apartments for sale in JLT under 1.5M," "villas with private pool in Arabian Ranches," "off-plan projects in Dubai Creek Harbour." Those queries convert far better than head terms, and they're winnable faster. Building for real estate SEO means owning hundreds of those narrow queries rather than fighting for position on "Dubai property."</p>
<p>Real estate content marketing supports that work. Market reports, area guides, price trend analysis, and buying guides all attract the kind of buyer who researches before enquiring. They also earn links from journalists and other sites in a way that listing pages never will.</p>
<p>And real estate digital marketing Dubai specific work has to account for the local landscape: portal dominance, the role of WhatsApp in enquiry handling, and the seasonal patterns of the market.</p>

<h3>Where Real Estate PPC Fits</h3>
<p>Real estate PPC campaigns need to be structured around buyer intent rather than keyword volume. "Apartments for sale in Downtown Dubai" is a different campaign than "Dubai property investment," and treating them as one wastes budget on research traffic that will never enquire.</p>
<p>Real estate Google Ads also need tight geographic and demographic controls, because a buyer looking in one community won't consider another fifteen minutes away. Radius targeting, location exclusions, and separate campaigns per community usually outperform a single broad campaign.</p>
<p>A real estate PPC agency that treats property like ecommerce will burn through budget on clicks from browsers. The work is more about narrowing than scaling, at least until the account has enough data to know which queries produce viewings. That discipline is what separates real estate marketing that pays for itself from campaigns that produce reports.</p>

<h3>Real Estate Lead Generation Is a Quality Problem</h3>
<p>Volume isn't the constraint. Most brokerages get plenty of leads. The problem is that a small fraction convert, and the rest consume time that would be better spent elsewhere.</p>
<p>Real estate lead generation Dubai work focuses on qualification rather than volume. That means forms that ask the questions agents actually need, chat and WhatsApp flows that filter out research traffic, and a scoring layer that flags which enquiries are worth calling first.</p>
<p>We also build the nurture side, because most property buyers aren't ready to transact in the first week. Automated follow-up sequences, market updates targeted to their search criteria, and reminders for open houses all keep the brand in front of a buyer who won't convert for months.</p>
<p>Real estate lead generation Dubai that only counts form fills is measuring the wrong thing, and it's why so much real estate marketing spend goes unreported.</p>

<h3>Apps and Software</h3>
<p>Not every brokerage needs a consumer app. Some benefit enormously from internal tools that make agents faster and managers better informed.</p>
<p>Real estate app development usually falls into two categories:</p>
<ul>
    <li>Consumer-facing apps for search and shortlists, which make sense for large agencies with a distinct brand and enough listings to justify the download.</li>
    <li>Internal tools: CRM extensions, agent performance dashboards, automated valuation models, and viewings scheduling systems.</li>
</ul>
<p>Real estate software development covers both, plus the integration work that connects portals, CRMs, and marketing systems into one stack. Most brokerages run four or five disconnected tools, and the cost of that fragmentation shows up in dropped leads and duplicated work.</p>
<p>Real estate technology solutions that actually deliver tend to focus on the operational side first. A tool that saves every agent thirty minutes a day is worth more than an app that gets downloaded twice and deleted. The best real estate marketing programs connect that operational layer to the acquisition side, so leads reach the right agent with the right context.</p>

<h3>Working With Agents, Brokerages, and Developers</h3>
<p>Digital marketing for real estate agents working independently usually focuses on:</p>
<ul>
    <li>Personal brand</li>
    <li>Sphere-of-influence marketing</li>
    <li>A tight PPC budget aimed at their specific community</li>
</ul>
<p>For brokerages, the priorities shift to:</p>
<ul>
    <li>Team-level lead distribution</li>
    <li>Brand consistency</li>
    <li>Reporting that shows which channels produce viewings rather than just enquiries</li>
</ul>
<p>Developers and off-plan projects need a different approach again, with launch campaigns, investor targeting, and content that supports a sales gallery rather than a listing page.</p>
<p>A real estate marketing consultant working across all three needs to scope accordingly, because the strategies don't transfer cleanly between them. Any real estate marketing engagement that applies the same playbook to an agent, a brokerage, and a developer is usually selling a package rather than a strategy.</p>

<h3>How We Measure Whether It Worked</h3>
<p>Enquiries and viewings, tracked back to the channel and campaign that produced them. Not impressions, not clicks, not form fills in isolation.</p>
<p>Every engagement starts with a baseline across cost per qualified lead, viewing-to-offer ratio, and channel mix. We report weekly, and if a campaign is producing enquiries but no viewings, it hasn't worked. That's the standard we hold our real estate marketing work to, and it's why every brief starts with the definition of a qualified lead rather than a keyword list.</p>
<p><strong>Book a Free Real Estate Marketing Audit</strong></p>
HTML;

        $sections = [
            'hero' => [
                'is_active' => true,
                'title' => 'Real Estate Marketing Services',
                'subtitle' => 'Generate Qualified Leads and Elevate Every Property Listing',
                'button_text' => 'GET MY FREE DEMO',
                'button_link' => '#demo-form',
                'banner_text' => 'Home / CoreUnity / Real Estate',
            ],
            'local_software' => [
                'is_active' => true,
                'title' => '<span style="color: #BE1C2A">CoreUnity</span> Real Estate Marketing Hub',
                'subtitle' => 'The Best Tool To Build a Winning Property Brand',
                'content' => "<p>Capitalize on today's proven real estate marketing strategies and strengthen buyer, seller and investor relationships through timely engagement and transparency. CoreUnity's easy-to-use, AI-powered real estate marketing platform helps agencies, brokers and developers showcase every listing and capture qualified enquiries more efficiently.</p>"
                    . '<p>With property portals crowded and buyer trust harder to earn, clients are constantly looking for authentic, transparent agents focused on genuine relationships. If you want to build lasting connections with buyers and investors and increase their lifetime value, you need digital marketing for real estate agents. This means staying attentive to every enquiry, viewing request and question.</p>'
                    . "<p>Take control of your property pipeline with a powerful all-in-one marketing partner. CoreUnity's real estate marketing services help you stay on top of every lead and foster robust partnerships for long-term online growth.</p>",
                'button_text' => 'GROW MY BUSINESS NOW',
                'button_link' => '#demo-form',
                'image' => 'id-1.png',
            ],
            'trust_strip' => [
                'is_active' => true,
                'items' => [
                    ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                    ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                    ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                ],
            ],
            'all_in_one' => [
                'is_active' => true,
                'title' => "Your All-in-One\n<span style=\"color: #BE1C2A\">Real Estate Marketing</span> Solutions Partner",
                'subtitle' => 'Many busy agents tackle everything from listings and viewings to follow-ups and marketing single-handedly.',
                'content' => '<p>A real estate marketing consultant and AI-powered tools streamline processes and help you win more clients faster.</p>'
                    . "<p>CoreUnity's advanced real estate marketing services are designed to assist agencies and developers in three major areas: lead generation, listing promotion and client follow-up.</p>"
                    . '<p>Take advantage of our marketing expertise and simplify complicated processes that consume most of your time and effort!</p>',
                'image' => 'id-2.png',
            ],
            'platform_features' => [
                'is_active' => true,
                'title' => 'What Are the Features of the Best Real Estate Marketing Strategy?',
                'subtitle' => 'Trusted real estate technology solutions and marketing agencies help you adapt to market changes, promote property transparency and compete on a crowded, fast-moving stage.',
                'features_list' => [
                    ['text' => 'Secure settings'],
                    ['text' => 'Personalized dashboard'],
                    ['text' => 'Customizable lead notifications'],
                    ['text' => 'Integrations with top customer relationship management (CRM) systems'],
                    ['text' => 'Real-time lead monitoring, reporting and analytics'],
                ],
                'button_text' => 'BUILD MY DIGITAL SUCCESS',
                'button_link' => '#demo-form',
            ],
            'red_cta' => [
                'is_active' => true,
                'title' => "Strengthen Your Brand\nWith Real Estate Marketing Experts",
                'content' => '<ul>'
                    . '<li>CoreUnity is one of the leading real estate marketing agencies in Dubai committed to helping property businesses of all sizes improve their overall client experience (CX) and connect with more buyers through real estate lead generation Dubai.</li>'
                    . '<li>As a real estate website development company, we provide platforms and best-in-class support for listing promotion and digital campaigns. We continuously develop our tools and real estate app development services to generate authentic, verified enquiries from your target buyers.</li>'
                    . '<li>Let us help you aggregate your property listings and enquiries from across portals and drive more leads and conversions for your digital properties. Get in touch with our real estate marketing consultant team today to get started.</li>'
                    . '</ul>',
                'button_text' => 'MANAGE MY PROPERTY LEADS EFFORTLESSLY',
                'button_link' => '#demo-form',
            ],
            'why_needed' => [
                'is_active' => true,
                'title' => 'Why Your Business Needs Real Estate Marketing Services',
                'subtitle' => 'Drive Sales Efficiency And Deliver Outstanding Results',
                'description' => "Whether you're pitching a listing or engaging with buyers, you have one chance to make a first impression. With the right real estate marketing, gaining control of your lead generation strategy becomes a breeze.\nThe Best Real Estate Marketing Partner Allows You To:",
                'cards' => [
                    ['title' => 'Earn Buyer Trust', 'description' => "Your brand's online presence plays a significant role in your perceived trustworthiness and client acquisition strategy. Today's buyers research neighborhoods, developers and agents online long before they ever make contact. What's more, most prospects are more likely to choose an agent with a strong, consistent digital footprint. Using expert digital marketing for real estate agents, you can easily and confidently showcase listings, share success stories and create positive word-of-mouth about your agency and brand across every channel."],
                    ['title' => 'Leverage Market Opportunities', 'description' => 'Every online interaction is an opportunity to market your listings, create positive experiences and win client loyalty. Agencies and developers increasingly find that most of their new business now begins with an online search. By leveraging real estate content marketing, you can spot market trends, understand buyer sentiment and determine the consistent questions prospects are asking. These practices allow you to create a clear direction for your real estate marketing and client engagement strategy and improve your overall bottom line.'],
                    ['title' => 'Grow Your Online Presence', 'description' => 'Strong search visibility simplifies lead acquisition and opens opportunities to lower your cost per lead and increase your online rankings. A property page that ranks high on relevant search results earns far more traffic than pages buried deep on page two. Invest in real estate SEO and real estate Google Ads to capture buyers at every stage of their property search, generate qualified enquiries and improve your search rankings in no time!'],
                    ['title' => 'Quickly Convert Hot Leads', 'description' => "Slow follow-up and weak visibility can quietly drive away a large share of your best prospects. Win more business with our real estate lead generation Dubai service, which captures enquiries and responds in real time. CoreUnity's real estate PPC and automation tools allow you to receive instant mobile lead alerts, make necessary adjustments to your campaigns and promptly reach out to interested buyers and sellers to book viewings and valuations."],
                ],
                'button_text' => 'BOOST MY PROPERTY SALES',
                'button_link' => '#demo-form',
            ],
            'comparison' => [
                'is_active' => true,
                'title' => "Why Our Real Estate Marketing\nIs Better Than the Rest",
                'subtitle' => 'Turn More Enquiries Into Signed Deals',
                'description' => "As one of the established digital partners in the industry, we know how hard it can be to attract more qualified enquiries, especially in competitive markets. Even if your listings are exceptional, it can still be difficult to capture attention and turn it into viewings and sales. That's where our experienced real estate marketing consultant team comes in.\nWe provide real estate software development and marketing support that solidifies your brand and delivers results. Our real estate app development and advertising services not only help you gain more enquiries across platforms but also help you make the most out of every listing by getting it seen by more people.\nDiscover what sets our real estate marketing apart from the competition:",
                'rows' => [
                    [
                        'title' => 'Intuitive Interface',
                        'content' => '<p>Running a business in this modern age means constantly juggling multiple property listings, clients and marketing tasks. As your dedicated real estate technology solutions provider, we understand your struggle. That is why we make it easier for you to quickly navigate our digital platforms with their:</p>'
                            . '<ul><li>User-friendly interface</li><li>Simple set-up process</li><li>Fast loading time</li><li>Easy navigation</li><li>Secure admin access</li><li>Full data encryption</li></ul>',
                        'image' => 'id-3.png',
                    ],
                    [
                        'title' => 'Personalized Dashboard',
                        'content' => "<p>You don't have to contact our real estate marketing consultant every time you need to track your campaign progress or perform lead monitoring. Our real estate marketing team gives you secure access to a fully customized dashboard that allows you to:</p>"
                            . '<ul><li>Track enquiries across multiple portals and locations</li><li>Monitor project-specific data</li><li>View your total leads, listing views and response rate</li><li>Review your lead results per channel</li></ul>',
                        'image' => 'id-4.png',
                    ],
                    [
                        'title' => 'Smart Analytics',
                        'content' => '<p>Collect and analyze enquiries from hundreds of property portals and channels in your specific market using our real estate technology solutions. Our lead tracking tool boasts innovative features that support:</p>'
                            . '<ul><li>Integrations with major property portals</li><li>CRM and ERP systems integrations</li><li>Selection of custom sources</li><li>Social sharing</li><li>Email and SMS marketing</li><li>Flexible targeting</li><li>Automatic lead monitoring</li></ul>',
                        'image' => 'id-6.png',
                    ],
                    [
                        'title' => 'Lead Triggers and Alerts',
                        'content' => '<p>Save yourself the hassle of opening your dashboard several times a day just to check for new enquiries. Our real estate PPC agency team sets up instant email and SMS alerts for any new lead that comes in. Using our platform, you can also:</p>'
                            . '<ul><li>Schedule email alerts</li><li>Track email and SMS click-through rates (CTRs)</li><li>Create custom lead follow-up templates</li><li>Monitor viewing requests</li></ul>',
                        'image' => 'id-5.png',
                    ],
                    [
                        'title' => 'Custom Lead Widget',
                        'content' => '<p>Once you sign up with our real estate website development company, you get a mobile-optimized property widget that you can place on your website and email signature to establish social proof and simplify lead capture. This widget comes with:</p>'
                            . '<ul><li>Custom design options</li><li>Multiple widget embedding functions</li><li>Easy navigation</li><li>Lead landing page template</li><li>Opt-in landing page template</li></ul>',
                        'image' => 'id-7.png',
                    ],
                    [
                        'title' => 'Scheduled Reports',
                        'content' => '<p>Stay up to date with your campaign progress and generate actionable insights using our reporting tools. Our real estate marketing team maximizes this platform to provide you with data-driven recommendations on increasing your enquiry volume, viewing bookings and lead quality. You get in-depth monthly reports that clearly include your:</p>'
                            . '<ul><li>Total leads</li><li>Cost per lead</li><li>Total prospects contacted</li><li>Leads by channel</li><li>Leads over time</li><li>Email and SMS conversions</li><li>Unique open rates</li><li>CSV downloads</li></ul>',
                        'image' => 'id-8.png',
                    ],
                ],
                'button_text' => 'GET THE BEST REAL ESTATE MARKETING TEAM',
                'button_link' => '#demo-form',
            ],
            'feedback_steps' => [
                'is_active' => true,
                'title' => 'Why Our Real Estate Marketing Process Delivers Better Results',
                'subtitle' => 'We Analyze and Manage Your Property Leads',
                'intro_text' => '<p>Our real estate marketing agency is committed to helping businesses build brand awareness and credibility by attracting qualified buyers and showcasing their best properties.</p><p>We know the value of your brand\'s online presence. That is why our real estate marketing consultant team works closely with you to make a difference. We strengthen your digital marketing strategy through these four easy steps:</p>',
                'steps' => [
                    ['label' => 'STUDY', 'description' => 'Our commitment to providing quality real estate marketing is reflected in our research and planning process. We keep an eye on local market trends, competitor activity and buyer behavior in your area, then formulate digital marketing strategies that let your target audience know you understand their needs and ensure no enquiry is left unnoticed.'],
                    ['label' => 'TARGET', 'description' => 'Standing out in a crowded market is one of the most difficult aspects of real estate marketing. A single weak campaign could waste months of hard-earned budget. Our real estate PPC specialists take a careful approach to ad creation, facing your toughest competitors head-on with sharp, high-converting campaigns.'],
                    ['label' => 'ACCELERATE', 'description' => 'We leverage the best real estate marketing tools to get fresh enquiries and viewings from your target buyers. The more visibility your listings have, the higher your chances of appearing on relevant local search results and securing top rankings. But not only that: You also gain valuable insights into creating long-term client relationships.'],
                    ['label' => 'STRATEGIZE', 'description' => 'Our real estate content marketing experts put together a thorough marketing plan to ensure your enquiries are managed properly. We develop custom marketing solutions that work best for your business. These include improving listing quality, boosting visibility and increasing your lead volume.'],
                ],
                'outro_text' => "<p>Still on the fence about our real estate marketing services? Don't wait until competitors capture buyers meant for your listings.</p><p><strong>Schedule a consultation</strong> with a real estate marketing consultant and weigh your options.</p><p>Once you're ready to commit, CoreUnity offers a free demo so you can explore our software solutions and ask questions before signing up.</p><p>Connect with us today and experience the difference of the best real estate marketing partner.</p>",
                'button_text' => 'OPTIMIZE MY REAL ESTATE MARKETING PLAN',
                'button_link' => '#demo-form',
            ],
            'why_choose' => [
                'is_active' => true,
                'heading' => 'Why Choose CoreUnity For Real Estate Marketing',
                'subtitle' => 'Boost Your Property Sales And Achieve Online Success',
                'description' => "CoreUnity is a results-driven real estate marketing company offering goal-oriented website, app and advertising solutions. We help businesses boost client retention and maximize conversions, with full commitment to your brand's digital success. Choose our marketing services and enjoy these advantages (and more):",
                'button_text' => 'BOOST YOUR ONLINE AUTHORITY',
                'button_link' => '#proposal-form',
                'cards' => [
                    ['title' => 'Data-Driven Marketing Solutions', 'description' => "Deliver the right message to your audience with results-oriented marketing services. We analyze your brand's strengths and weaknesses and maximize opportunities to launch real estate marketing methods that drive measurable performance."],
                    ['title' => 'Industry Experts', 'description' => 'Our real estate digital marketing Dubai specialists boast deep industry expertise. We keep track of the latest campaign innovations, develop goal-oriented strategies and ensure all our campaigns meet search engine guidelines.'],
                    ['title' => 'Flexible Engagement', 'description' => 'Our custom real estate digital marketing Dubai services are flexible. Whether you need to scale up during launches, shift focus toward lead generation or temporarily reduce advertising spend, our campaign experts will adapt your strategy accordingly.'],
                    ['title' => 'Human-Driven AI', 'description' => 'Our expert marketing team leverages AI-driven insights to uncover opportunities for growth. However, unlike purely automated systems, our omnichannel personalization approach remains deeply human, guided by local experience and strategic thinking.'],
                    ['title' => 'Dubai Market Expertise', 'description' => 'Our real estate marketing company partners with agencies and developers of all sizes and budgets. Our experience across the Dubai property market allows us to understand challenges and deliver best-in-class marketing services.'],
                    ['title' => 'Competitive Pricing', 'description' => 'We build marketing and real estate software development services based on your financial capacity. This ensures you acquire attention you need without incurring significant expenses. We provide white label services that offer ROI for agencies.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $longContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Frequently Asked Questions',
                'description' => 'Answers to common questions about real estate marketing, SEO, PPC, websites, software solutions, and lead generation in Dubai.',
                'items' => [
                    ['question' => 'What does real estate marketing actually involve?', 'answer' => "Websites, listings, SEO, PPC, virtual tours, and lead nurture. Real estate marketing covers the full acquisition journey, not just listings. The right strategy depends on whether you're selling off-plan, resale, or managing a portfolio."],
                    ['question' => "What's different about real estate marketing compared to general marketing?", 'answer' => 'Buyers research for weeks, the same property gets listed by multiple brokerages, and one deal outweighs a year of typical B2C transactions. Real estate marketing has to be built around lead quality and viewings rather than traffic and clicks.'],
                    ['question' => 'What do real estate software development and app development cover?', 'answer' => 'Listing platforms, CRM extensions, agent dashboards, and consumer apps for search and shortlists. Real estate software development also covers the integration work connecting portals, CRMs, and marketing systems into one stack.'],
                    ['question' => 'What is a real estate PPC agency actually optimising for?', 'answer' => 'Cost per qualified lead and cost per viewing, not clicks or impressions. A real estate PPC agency should be narrowing campaigns by community and buyer intent rather than scaling spend across broad keywords that produce research traffic.'],
                    ['question' => 'How does real estate SEO differ from standard SEO?', 'answer' => 'Most of the volume sits in long-tail queries like "apartments for sale in JLT under 1.5M." Real estate SEO means owning hundreds of narrow queries rather than fighting for position on head terms like "Dubai property."'],
                    ['question' => 'What does real estate content marketing include?', 'answer' => 'Market reports, area guides, price trend analysis, and buying guides. Real estate content marketing attracts buyers who research before enquiring, and it earns links from journalists and other sites in a way listing pages never will.'],
                    ['question' => 'How do real estate Google Ads campaigns work best?', 'answer' => 'Structured around buyer intent and tight geography. Real estate Google Ads work best when each community or buyer segment gets its own campaign, rather than one broad campaign trying to cover the whole market.'],
                    ['question' => "What does a real estate website development company build that a general agency doesn't?", 'answer' => 'Listing sync from your CRM, property search built around structured data, saved searches, and alerts that persist between visits. A real estate website development company also builds for repeat visits, since buyers return to the same site over weeks.'],
                    ['question' => 'What do real estate technology solutions cover beyond marketing?', 'answer' => 'Internal tools that make agents faster: CRM extensions, valuation models, viewing scheduling, and performance dashboards. Real estate technology solutions that work usually focus on the operational side first, since a tool saving every agent thirty minutes a day beats a consumer app nobody opens.'],
                    ['question' => 'How does real estate lead generation Dubai work in practice?', 'answer' => "Qualification rather than volume. Real estate lead generation Dubai work focuses on forms that ask what agents need, chat flows that filter research traffic, and a scoring layer that flags which enquiries are worth calling first. Most brokerages don't need more leads; they need better ones."],
                ],
            ],
        ];

        $payload = [
            'title' => 'Real Estate Marketing Services',
            'slug' => 'real-estate-marketing-services',
            'status' => 'public',
            'meta_title' => 'Real Estate Marketing Solutions: CoreUnity Solutions',
            'meta_description' => 'CoreUnity Solutions delivers real estate marketing, real estate SEO and real estate PPC agency services that generate more qualified leads in Dubai.',
            'detail_sections' => json_encode($sections),
            'updated_at' => $now,
        ];

        $existing = DB::table('industry_pages')->where('slug', 'real-estate-marketing-services')->first();
        if ($existing) {
            DB::table('industry_pages')->where('id', $existing->id)->update($payload);
        } else {
            DB::table('industry_pages')->insert(array_merge($payload, ['created_at' => $now]));
        }
    }

    public function down(): void
    {
        // Non-destructive industry detail page creation.
    }
};

