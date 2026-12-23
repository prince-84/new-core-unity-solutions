<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('city_pages')) {
            return;
        }

        $now = now();

        $cities = [
            // 1. Las Vegas
            [
                'title' => 'Las Vegas',
                'slug' => 'las-vegas-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Las Vegas: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Las Vegas businesses trust for SEO services, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Las Vegas',
                    'short_content' => '<p>Las Vegas businesses do not compete the way most cities do. The market runs on tourism cycles, convention schedules, and a visitor base that changes weekly. Whether you run a restaurant near the Strip or a firm in Summerlin, customers research before they book. As a digital marketing company Las Vegas team, CoreUnity Solutions builds systems that convert them.</p>',
                    'long_content' => '<p>Need an SEO company Las Vegas you can rely on? An SEO agency Las Vegas partner? A PPC agency Las Vegas team that ships on time? We scale to match.</p>'
                        . '<p>The city spans hospitality, gaming, entertainment, healthcare, construction, real estate, and professional services, alongside landmarks like the Strip, Fremont Street, Red Rock Canyon, and the Hoover Dam.</p>'
                        . '<p>That range means strategy has to fit the neighborhood, the season, and the audience. From Summerlin to Henderson, our digital marketing services Las Vegas practice brings 15+ years across all of it, with capabilities spanning search, paid media, social, branding, and custom platforms.</p>'
                        . '<p>What separates us from larger agencies is not a longer service list. It is that you get the same data-driven approach and technical depth without the enterprise price tag or the rigid contract structure.</p>'
                        . '<p>When priorities shift, the plan moves with them. Start with one channel or a full program. Either way, the work scales as the business does.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>94%</strong> client retention<br><strong>4x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search in Las Vegas</p>',
                ],
                'cta' => [
                    'is_active' => true,
                    'badge' => 'FREE PROPOSAL',
                    'title' => 'Ready to elevate your business?',
                    'description' => "Get a free proposal for <strong>CoreUnity's</strong> marketing services.",
                    'button_text' => 'GET ACTIONABLE INSIGHTS',
                    'button_link' => '#proposal-form',
                    'phone_text' => 'Call +971 50 555 9646',
                    'pattern_image' => 'bg-footer.png',
                ],
                'review_strip' => [
                    'is_active' => true,
                    'items' => [
                        ['value' => '135+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '115+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '510+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Agency Las Vegas Campaign',
                    'subtitle' => 'Making Seasonal Marketing Measurable, Not Just Visible',
                    'description' => 'Campaign data shouldn\'t live in reports nobody reads. As a digital marketing company Las Vegas businesses rely on, CoreUnity keeps metrics connected to the campaigns they came from, so decisions get made on evidence.',
                    'advantage_label' => 'The CoreUnity advantage',
                    'heading' => 'Four systems. <span style="color: #BE1C2A">One clearer</span> view.',
                    'side_text' => 'From seasonal audits to convention-week reporting, AI visibility, and neighborhood campaigns, the CoreUnity suite turns Las Vegas data into clear next steps.',
                    'cards' => [
                        ['label' => 'SCOPE', 'title' => 'CoreUnity Scope', 'description' => 'A marketing health assessment from our SEO company Las Vegas team. Scores your site across 140+ checkpoints, flags gaps, ranks fixes by impact.', 'footer_text' => 'Spot the biggest gaps'],
                        ['label' => 'PULSE', 'title' => 'CoreUnity Pulse', 'description' => 'One reporting view that pulls campaign data from every Las Vegas market. Updates as they happen, with results in plain language.', 'footer_text' => 'Every channel, one place'],
                        ['label' => 'VISION', 'title' => 'CoreUnity Vision', 'description' => 'Built by our SEO agency Las Vegas team. Tracks how your brand appears across ChatGPT, Gemini, and AI Overviews, and flags sources likely to earn citations.', 'footer_text' => 'Earn AI answers'],
                        ['label' => 'REACH', 'title' => 'CoreUnity Reach', 'description' => 'Performance-based software covering reputation, local SEO, SMS, and listings. Built by our digital marketing services Las Vegas team for neighborhood reach.', 'footer_text' => 'Grow every neighborhood'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Las Vegas Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads, Revenue, and Market Share in a Tourism-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Tourists plan Vegas trips weeks in advance, while locals search the day they need a service. As a Search Engine Optimization partner serving businesses in Las Vegas, CoreUnity builds for both search patterns at once, not just one.'],
                        ['title' => 'Web Design and Development', 'description' => 'Convention weeks can triple site traffic overnight, and slow pages lose bookings you already paid to attract. Our Web Design and Development team works with companies in Las Vegas on architecture that holds up under peak load.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Vegas runs on visual content more than almost any city, which raises the creative bar here. Our Social Media Marketing practice focuses on audiences in Las Vegas through short-form video, photo, and platform-native formats rather than recycled campaigns.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Casino and tourism advertisers push local CPCs above national averages, so efficiency matters more than reach. As a Pay-Per-Click agency for businesses in Las Vegas, CoreUnity tightens targeting by neighborhood and cuts spend on searches that never convert.'],
                        ['title' => 'Online Reputation Management', 'description' => 'A single bad review can cost a Vegas hospitality business an entire weekend of bookings. Online Reputation Management work for operations in Las Vegas means monitoring Google, TripAdvisor, and Yelp daily, and generating new reviews consistently.'],
                        ['title' => 'Content Writing', 'description' => 'Vegas audiences split between visitors planning trips and locals deciding where to eat tonight, and each needs different content. Content Writing for businesses in Las Vegas speaks to both audiences separately so the message lands.'],
                        ['title' => 'Video Production', 'description' => 'Vegas visitors scroll through hundreds of clips before booking a show or a table. Our Video Production team supports venues in Las Vegas with short-form content, testimonials, and event recaps built to stop the scroll.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Many Vegas bookings happen the same day as the visit, leaving no room for slow checkout flows. Conversion Rate Optimization for businesses in Las Vegas streamlines every step between search and reservation so momentum is not lost.'],
                        ['title' => 'AI SEO in Las Vegas', 'description' => 'Visitors ask AI tools which restaurants, shows, and hotels to book, and Vegas businesses need to appear in those answers. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Las Vegas.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                    'subtitle' => 'Turn Seasonal Swings Into Steady Growth',
                    'description' => '<strong>CoreUnity</strong> is a full-service digital marketing company Las Vegas businesses rely on for measurable growth. We help operators across the valley increase bookings, improve conversion rates, and cut wasted ad spend, with every digital marketing company Las Vegas engagement starting with diagnosis.',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Convention Cycle Fluency', 'description' => 'Vegas demand swings harder than almost any market in the country. A PPC agency Las Vegas practice that doesn\'t adjust bids between convention weeks and quiet ones is leaving money on the table every month.'],
                        ['title' => 'Strip to Suburb Range', 'description' => 'We\'ve run campaigns for venues near the Strip and single-location businesses in Summerlin and Henderson. A social media marketing agency Las Vegas partner with that spread reads audiences correctly.'],
                        ['title' => 'Month-to-Month Terms', 'description' => 'Every engagement runs month-to-month. Scale up before a major event week, reduce spend during slow periods, or shift focus when a channel underperforms. Our SEO agency Las Vegas clients stay because the work performs.'],
                        ['title' => 'Human Judgment on Top', 'description' => 'AI handles the reporting volume and testing speed. Our team makes the calls. A SEO services Las Vegas practice that skips the second step ships campaigns that look strong in dashboards and underperform in market.'],
                        ['title' => 'Local Operator Mindset', 'description' => 'Most Vegas businesses don\'t compete the way national chains do. A branding company Las Vegas partner that understands how locals and visitors search differently will build positioning that works for both.'],
                        ['title' => 'Rates Built for the Market', 'description' => 'Pricing is set around your goals and capacity, not a fixed retainer sheet. Whether you need digital marketing services Las Vegas for one channel or SEO company Las Vegas support across the full program, the work scales with you.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Las Vegas: What Actually Works</h2>
<p>Las Vegas is not one market. It is a visitor economy and a local economy running side by side, and they rarely respond to the same message. A casino advertiser competes with national budgets on the Strip, while a dentist in Henderson competes with three practices on the next block.</p>
<p>CoreUnity Solutions works with both as a digital marketing company Las Vegas businesses rely on for growth. We handle search, paid media, web development, and branding, with one rule guiding every engagement: if the numbers don't move, the work hasn't worked.</p>
<h3>Two Economies, One City</h3>
<p>Most national agencies treat Las Vegas like any other metro. They run the same campaign across four seasons and wonder why results swing so wildly quarter to quarter.</p>
<p>The reality is that Vegas demand runs on a calendar most marketers ignore. Convention weeks triple hotel occupancy and restaurant bookings. Concert weekends spike rideshare and nightclub traffic. The week between Christmas and New Year is either the busiest or the quietest depending on the business.</p>
<p>A digital marketing company Las Vegas partner that doesn't adjust bids, creative, and budget around that calendar wastes money every month.</p>
<h3>The Convention Calendar Changes Everything</h3>
<p>Convention weeks justify higher bids and broader targeting. Volume is there and conversion rates follow. This is when a PPC agency Las Vegas practice should scale spend rather than throttle it.</p>
<ul>
<li>Slow weeks require tighter targeting, lower bids, and content that targets locals rather than tourists. Most agencies leave campaigns untouched and burn budget at the same rate year-round.</li>
<li>Event weekends demand different creative than a standard weekend. A social media marketing agency Las Vegas partner that runs the same content every Friday misses the spikes that drive half the year's revenue.</li>
<li>Summer and holiday periods shift the audience entirely. Locals go on vacation, visitors surge, and the messaging has to change with them.</li>
</ul>
<p>A digital marketing company Las Vegas team that plans once a year will miss every one of those shifts.</p>
<h3>Where Vegas Campaigns Are Won</h3>
<p>Three things matter most in this market.</p>
<ul>
<li><strong>Calendar-aware campaigns.</strong> Not campaigns that run the same every month, but ones that shift spend and creative based on the convention schedule. An SEO company Las Vegas practice and an SEO agency Las Vegas team should both build content around seasonal queries rather than year-round head terms.</li>
<li><strong>Local SEO that separates visitor intent from local intent.</strong> Tourists search "best restaurant near the Strip." Locals search "Italian restaurant open late Summerlin." Those are different queries that need different pages and different content.</li>
<li><strong>Reviews treated as a live channel.</strong> A single bad review can cost a Vegas hospitality business an entire weekend of bookings. A branding company Las Vegas partner that treats reviews as a set-and-forget asset is missing the channel that drives half the discovery here. That's a mistake most digital marketing company Las Vegas teams make when they scale too quickly.</li>
</ul>
<h3>Where Local Agencies Lose Money</h3>
<p>The same mistakes repeat across the valley.</p>
<ul>
<li>Treating visitors and locals as one audience. They search differently, respond to different creative, and convert on different timelines.</li>
<li>Running flat campaigns across a seasonal market. The calendar here is more volatile than almost any other city in the country.</li>
<li>Underinvesting in reviews. Vegas runs on reputation more than most markets.</li>
<li>Skipping the season-by-season audit. A strategy built once and run for twelve months misses most of the opportunity.</li>
</ul>
<p>A digital marketing company Las Vegas partner worth hiring will flag all four before proposing a retainer. An SEO services Las Vegas practice should do the same before touching a keyword list.</p>
<h3>Qualifying Questions Worth Asking</h3>
<ul>
<li>What changes in your campaigns during convention weeks versus quiet weeks?</li>
<li>How do you target locals separately from visitors?</li>
<li>Can you show a client whose numbers I can verify?</li>
</ul>
<p>A digital marketing company Las Vegas partner with real answers responds without hesitation. So does a digital marketing services Las Vegas team that has actually run campaigns here.</p>
<h3>Where the Work Starts</h3>
<p>If you're exploring what's possible, the next step is a conversation, not a pitch. We'll review your current campaigns, identify where the seasonal gaps sit, and tell you what we'd change first. Book a free marketing audit and we'll show you where the gaps are. That's what working with a digital marketing company Las Vegas team should look like from the first call.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Everything You Need to Know About CoreUnity Solutions',
                    'description' => 'Answers to the questions we hear most from Las Vegas businesses exploring a digital marketing partner, from how engagements work to what to measure, how long results take, and what to check before signing.',
                    'items' => [
                        ['question' => 'What does a digital marketing company Las Vegas actually do?', 'answer' => 'A digital marketing company Las Vegas businesses hire handles search, paid media, web development, and branding, often as one integrated strategy. That covers SEO, PPC, social, content, and site builds, measured against bookings and revenue rather than impressions.'],
                        ['question' => 'How do I choose the right SEO company Las Vegas?', 'answer' => 'Ask how they handle the convention calendar. A strong SEO company Las Vegas provider builds content around seasonal queries rather than year-round terms, because the search behavior here shifts by the month. Vague answers mean they have not run campaigns in this market.'],
                        ['question' => 'What does an SEO services Las Vegas engagement include?', 'answer' => 'Technical fixes, local page architecture, review platform optimization, and content built around the searches visitors and locals actually make. SEO services Las Vegas work best when visitor intent and local intent are treated as separate audiences.'],
                        ['question' => 'How do I tell an SEO agency Las Vegas from a generalist one?', 'answer' => 'Ask what changes in their campaigns during convention weeks. An SEO agency Las Vegas partner adjusts strategy around event calendars and slow periods. A generalist runs the same playbook year-round and wonders why quarterly results swing so hard.'],
                        ['question' => 'What should a PPC agency Las Vegas be doing differently?', 'answer' => 'Adjusting bids around convention weeks, cutting spend during slow periods, and targeting locals separately from visitors. A PPC agency Las Vegas practice that treats every month the same wastes budget during the quiet weeks that make up half the year.'],
                        ['question' => 'What are digital marketing services Las Vegas businesses actually buy?', 'answer' => 'Most start with one channel, then expand. Digital marketing services Las Vegas engagements usually include search visibility, paid campaigns, and reputation management first, with web development and branding added once the core channels are producing measurable results.'],
                        ['question' => 'Do I need a social media marketing agency Las Vegas if I already post?', 'answer' => 'Posting is not a strategy. A social media marketing agency Las Vegas partner builds platform-specific content, runs paid amplification on posts that perform, and manages creator partnerships. Most businesses that post without a strategy plateau within a few months.'],
                        ['question' => 'What does a branding company Las Vegas deliver beyond a logo?', 'answer' => 'A branding company Las Vegas practice delivers positioning, messaging, visual identity, and guidelines built for a market where visitors and locals respond to different signals. Without clear positioning, the design has nothing to anchor to.'],
                        ['question' => 'How long before I see results from a digital marketing company Las Vegas?', 'answer' => 'Paid campaigns generate bookings within weeks. SEO typically shows traction in three to six months, with compounding returns after that. Reputation management shows results within the first quarter if reviews are actively managed. Timelines depend on how established your current presence is.'],
                        ['question' => 'Do you work with businesses outside Las Vegas?', 'answer' => 'Yes. Our digital marketing company Las Vegas team operates alongside regional teams across the UAE, the wider Gulf, and the USA, with overlapping hours. The process stays the same. What changes is the competitive landscape and the platforms that matter most in each market.'],
                    ],
                ],
            ],

            // 2. California
            [
                'title' => 'California',
                'slug' => 'california-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company California: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company California businesses trust for SEO, PPC, web development, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'California Digital Marketing Company',
                    'short_content' => '<p>California businesses compete in a market that runs from Silicon Valley to the Inland Empire, and every region has its own buyer behavior. Whether you run a startup in San Jose or a hospitality brand near Santa Monica, customers research before they call. As a digital marketing company California teams bring in for growth, CoreUnity Solutions builds systems that reach those buyers and convert them.</p>',
                    'long_content' => '<p>Need an SEO agency California you can rely on? A PPC agency California partner? A web development company California team that ships on time? We scale to match.</p>'
                        . '<p>The state spans tech, entertainment, agriculture, tourism, aerospace, biotech, and professional services, alongside landmarks like the Golden Gate Bridge, Yosemite, Hollywood, and Lake Tahoe.</p>'
                        . '<p>That range means strategy has to fit the region, the vertical, and the buyer. Our digital agency California practice brings 15+ years across all of it, with capabilities spanning search, paid media, social, branding, and custom software development.</p>'
                        . '<p>What separates us from larger agencies isn\'t a longer service list. It\'s that you get the same data-driven approach and technical depth without the enterprise price tag or the rigid contract structure.</p>'
                        . '<p>When priorities shift, the plan moves with them. Start with one channel or a full program. Either way, the work scales as the business does.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>96%</strong> client retention<br><strong>6x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search in California</p>',
                ],
                'cta' => [
                    'is_active' => true,
                    'badge' => 'FREE PROPOSAL',
                    'title' => 'Ready to elevate your business?',
                    'description' => "Get a free proposal for <strong>CoreUnity's</strong> marketing services.",
                    'button_text' => 'GET ACTIONABLE INSIGHTS',
                    'button_link' => '#proposal-form',
                    'phone_text' => 'Call +971 50 555 9646',
                    'pattern_image' => 'bg-footer.png',
                ],
                'review_strip' => [
                    'is_active' => true,
                    'items' => [
                        ['value' => '165+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '110+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '620+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Agency California Campaign',
                    'subtitle' => 'Making Statewide Marketing Measurable, Not Just Visible',
                    'description' => 'CoreUnity\'s internal systems give clients across the state a clearer view of campaign performance. As a digital marketing company California businesses rely on, we keep data connected to live campaigns, so decisions come from evidence.',
                    'advantage_label' => 'The CoreUnity advantage',
                    'heading' => 'Four systems. <span style="color: #BE1C2A">One clearer</span> view.',
                    'side_text' => 'From regional audits to multi-market reporting, AI visibility, and metro-level campaigns, the CoreUnity suite turns California data into clear next steps.',
                    'cards' => [
                        ['label' => 'ASSESS', 'title' => 'CoreUnity Audit', 'description' => 'A full marketing health assessment from our SEO agency California team. Scores your site across 140+ checkpoints, flags traffic gaps, and prioritises fixes by impact.', 'footer_text' => 'Know what to fix first'],
                        ['label' => 'TRACK', 'title' => 'CoreUnity Dashboard', 'description' => 'One reporting view that pulls campaign data from every California market into a live dashboard. Updates as they happen, with results in plain language.', 'footer_text' => 'Every market, one view'],
                        ['label' => 'OPTIMIZE', 'title' => 'CoreUnity Intelligence', 'description' => 'Built by our software development company California team. Tracks how your brand appears across ChatGPT, Gemini, and AI Overviews, and flags sources likely to earn citations.', 'footer_text' => 'Build AI citations'],
                        ['label' => 'GROW LOCAL', 'title' => 'CoreUnity Local', 'description' => 'Performance-based software covering reputation, local SEO, SMS follow-up, and listings. Built by our web development company California team for statewide coverage.', 'footer_text' => 'Own your California metro'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'California Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Strategies That Move Leads, Revenue, and Market Share',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'A Bay Area buyer and a San Diego buyer search the same service differently. As a Search Engine Optimization partner for businesses in California, CoreUnity maps those regional patterns first, then builds content around the terms each market actually uses.'],
                        ['title' => 'Web Design and Development', 'description' => 'California\'s privacy rules shape what tracking you can rely on. Our Web Design and Development team builds for businesses in California with first-party data collection, clean consent flows, and architecture that holds up under CCPA.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Los Angeles runs on creator content. The Bay Area runs on thought leadership. Our Social Media Marketing team builds a separate strategy for each audience in California, so both get content that fits their platform and market.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'California CPCs run higher than almost any other state, which means wasted clicks cost more. As a Pay-Per-Click agency for businesses in California, CoreUnity tightens targeting by metro and cuts the search terms quietly draining budget.'],
                        ['title' => 'Online Reputation Management', 'description' => 'California buyers check reviews in two languages, and most businesses only manage one. Online Reputation Management for a business in California means monitoring English and Spanish platforms, responding across both, and building review volume where it matters.'],
                        ['title' => 'Content Writing', 'description' => 'Content written for a national audience reads flat to buyers in California. Content Writing for businesses in the state adjusts tone, references, and examples by region, so the copy sounds local rather than imported from somewhere else.'],
                        ['title' => 'Video Production', 'description' => 'Audiences in California have seen more video than any other market, which raises the bar for what holds attention. Our Video Production team builds for that standard, from scripting through to editing and distribution.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Buyers in California research on phones, then convert on desktops, and most funnels ignore that split. Conversion Rate Optimization closes the gap by tracking the full path, not just the device where the enquiry happens.'],
                        ['title' => 'AI SEO', 'description' => 'Businesses in California adopt new tools faster than most, which means AI search is already shaping how buyers find services here. AI SEO makes sure your brand shows up when ChatGPT and Gemini answer a query about your category.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                    'subtitle' => 'Raise Your Revenue Ceiling and Own Your Market',
                    'description' => '<strong>CoreUnity</strong> is a full-service digital marketing company California businesses rely on for measurable growth. We help brands across the state increase leads, improve conversions, and cut wasted spend, with the work tracked against outcomes. Every digital marketing company California engagement starts with diagnosis.',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Regional Intelligence', 'description' => 'Every California market behaves differently. Bay Area buyers research more before contact. Los Angeles responds to creative faster. As an SEO agency California partner, we diagnose each region before proposing a channel mix.'],
                        ['title' => 'Sector Range', 'description' => 'Tech, entertainment, agriculture, biotech, tourism. Each sector searches for services its own way, and we\'ve worked across all of them. A PPC agency California practice with sector range recognises patterns a single-vertical shop would miss.'],
                        ['title' => 'Month-to-Month Terms', 'description' => 'Every engagement runs month-to-month. Scale up before a product launch, shift budget when a channel underperforms, or pause spend during a slow quarter. Our digital agency California clients stay because the work performs.'],
                        ['title' => 'Human Oversight', 'description' => 'AI handles the reporting volume. Our team handles the judgment calls. A web development company California practice that lets the first replace the second ships campaigns that look optimized in a dashboard and underperform in market.'],
                        ['title' => 'Statewide Range', 'description' => 'We\'ve built programs for single-location shops in Sacramento and multi-market brands running campaigns across four metros. A branding agency California partner with that span sees patterns a single-industry agency would miss.'],
                        ['title' => 'Rates That Scale', 'description' => 'Pricing is set around your goals and capacity, not a fixed retainer sheet. Whether you need a software development company California team for a platform build or a web development company California partner for one site, the work scales as you grow.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in California: What Actually Works</h2>
<p>California is not one market. It is a dozen regional economies stitched into a single state, each with its own buyer behavior, competitive density, and search patterns. A strategy built for Los Angeles rarely translates to Sacramento. What works in Silicon Valley usually falls flat in Fresno.</p>
<p>CoreUnity Solutions works with businesses across the state as a digital marketing company California teams rely on for measurable growth. We handle search, paid media, web development, and branding, with one rule guiding every engagement: if the numbers don't move, the work hasn't worked. Every digital marketing company California engagement starts with diagnosis, not a proposal.</p>
<h3>Why California Breaks Standard Playbooks</h3>
<p>Most national agencies treat California as one market and run the same campaign from San Diego to Redding. That approach misses how people actually search and buy here.</p>
<p>Bay Area buyers research longer before contacting anyone. LA buyers respond to creative and social proof faster. Central Valley buyers rely on local referrals and review platforms in ways coastal markets don't. A digital agency California practice that ignores those differences usually underperforms within the first quarter.</p>
<h3>What Changes by Region</h3>
<ul>
<li>The Bay Area pushes CPCs well above national averages, which makes wasted spend more costly. A PPC agency California practice has to tighten targeting by metro and cut search terms aggressively.</li>
<li>Los Angeles runs on creative and content velocity. A branding agency California partner with LA experience knows how to build identity for a market that sees thousands of brands a week.</li>
<li>San Diego and Orange County sit between the two. Buyers research more than LA, convert faster than the Bay Area, and respond to content that feels regional.</li>
<li>The Central Valley operates on lower competition and higher local trust. A digital marketing company California team that treats Fresno like San Francisco will misread the market entirely.</li>
</ul>
<h3>What Actually Moves the Needle</h3>
<ul>
<li><strong>Technical foundations that hold up under privacy rules.</strong> California's CCPA and CPRA shape what tracking you can rely on. A web development company California team that builds with first-party data and clean consent flows will outperform one working from older assumptions.</li>
<li><strong>Search visibility by metro, not by state.</strong> A SEO agency California engagement that ranks for "near me" queries and region-specific terms will outperform one chasing statewide head terms.</li>
<li><strong>Content that sounds local.</strong> Content written for a national audience reads flat to California buyers. A software development company California team can help here by building the content infrastructure that lets regional versions of pages exist without duplicating each other.</li>
</ul>
<h3>What Most Agencies Get Wrong</h3>
<ul>
<li>Treating California as one market. Targeting, messaging, and review platforms all differ by region.</li>
<li>Building for desktop when buyers research on mobile. Most California research starts on a phone, even when the final conversion happens on a laptop.</li>
<li>Running paid and organic on different terms. When they don't align, the budget fights itself.</li>
<li>Skipping compliance work. Privacy rules aren't optional here, and retrofitting them costs more than building for them from the start.</li>
</ul>
<h3>Getting Started</h3>
<p>If you're exploring what's possible, the next step is a conversation, not a pitch. We'll review your current setup, identify where the biggest opportunity sits, and tell you what we'd change first. Book a free marketing audit and we'll show you where the gaps are.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Everything You Need to Know About CoreUnity Solutions',
                    'description' => 'Answers to the questions we hear most from California businesses exploring a digital marketing partner, from how engagements work to what to measure, how long results take, and what to check before you commit.',
                    'items' => [
                        ['question' => 'What does a digital marketing company California actually do?', 'answer' => 'A digital marketing company California businesses hire handles search, paid media, web design, and branding across multiple regions. That includes SEO, PPC, social, content, and site builds, all measured against leads and revenue rather than impressions.'],
                        ['question' => 'How do I choose the right SEO agency California?', 'answer' => 'Ask how they\'d handle a business operating across multiple California metros. A strong SEO agency California provider builds separate strategies by region, not one campaign for the whole state. Vague answers mean they\'ve never run statewide work.'],
                        ['question' => 'What\'s the difference between a digital agency in California and a national agency?', 'answer' => 'A digital agency California partner understands how regional buyer behavior differs within the state. A national agency often treats California as one market and applies the same playbook from San Diego to Sacramento, which rarely works.'],
                        ['question' => 'How much should a PPC agency California charge?', 'answer' => 'Most PPC agency California engagements sit between a few thousand and several thousand dollars monthly, plus ad spend. California CPCs run higher than most states, so budget efficiency matters more here. We quote after an audit, not before.'],
                        ['question' => 'When does a business need a software development company in California?', 'answer' => 'When marketing needs a custom platform, booking system, or CRM integration. A software development company California team builds the systems that sit underneath campaigns. For most clients that means integrations, not a full product build from scratch.'],
                        ['question' => 'What does a web development company California handle under CCPA?', 'answer' => 'First-party data collection, consent flows, privacy-compliant analytics, and clean architecture that holds up under state rules. A web development company California team that builds on third-party cookies is building for a market that\'s already shifted.'],
                        ['question' => 'What does a branding agency California deliver?', 'answer' => 'A branding agency California practice delivers positioning, messaging, logo systems, colour palettes, typography, and guidelines. Strategy comes first. Without clear positioning, the design has nothing to express and tends to date within two years.'],
                        ['question' => 'How long before I see results from a digital marketing company California?', 'answer' => 'Paid campaigns generate leads within weeks. SEO typically shows traction in three to six months, with compounding returns after that. Statewide programs take longer than single-metro ones because each region needs its own ranking work.'],
                        ['question' => 'What\'s different about marketing in California versus other states?', 'answer' => 'California has more distinct regional markets than any other state, and higher CPCs than almost anywhere. Buyers also research more on mobile before converting. A digital agency California practice has to account for all three, not just one.'],
                        ['question' => 'Do you work with businesses outside California?', 'answer' => 'Yes. Our digital marketing company California and regional teams follow the same process with overlapping hours. The signals that drive growth are consistent across markets. What changes is the competitive landscape and the platforms that matter most regionally.'],
                    ],
                ],
            ],

            // 3. Chicago
            [
                'title' => 'Chicago',
                'slug' => 'chicago-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Chicago: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Chicago businesses trust for SEO, PPC, web development, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Chicago',
                    'short_content' => '<p>Chicago businesses face a different rhythm than most markets do. Traffic follows convention calendars, lakefront seasons, and neighborhoods that draw uneven local audiences. Whether you operate a café in Wicker Park or a consultancy downtown, buyers carefully compare options before contacting you. As a digital marketing company Chicago team, CoreUnity Solutions creates conversion funnels that turn research into booked calls.</p>',
                    'long_content' => '<p>Need an SEO agency Chicago you can trust? A digital agency Chicago partner for integrated work? A PPC agency Chicago team that delivers on schedule? We scale to fit goals.</p>'
                        . '<p>The city spans finance, manufacturing, logistics, healthcare, technology, hospitality, real estate, and professional services, alongside major landmarks like the Loop, Magnificent Mile, Navy Pier, and Wrigley Field.</p>'
                        . '<p>That range means strategy must fit each neighborhood, season, and audience. From Lincoln Park to Hyde Park, our digital marketing services Chicago practice brings 15+ years across all of it, with capabilities spanning branding agency Chicago, software development company Chicago, and custom platforms.</p>'
                        . '<p>What separates us from larger agencies is not a longer service list. It is the same data-driven approach and technical depth without the enterprise price tag or rigid contracts, plus web development company Chicago.</p>'
                        . '<p>When priorities shift, the plan moves with them. Start with one channel or a full program via web development agency Chicago. Either way, work scales.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>92%</strong> client retention<br><strong>5x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search for Chicago firms</p>',
                ],
                'cta' => [
                    'is_active' => true,
                    'badge' => 'FREE PROPOSAL',
                    'title' => 'Ready to elevate your business?',
                    'description' => "Get a free proposal for <strong>CoreUnity's</strong> marketing services.",
                    'button_text' => 'GET ACTIONABLE INSIGHTS',
                    'button_link' => '#proposal-form',
                    'phone_text' => 'Call +971 50 555 9646',
                    'pattern_image' => 'bg-footer.png',
                ],
                'review_strip' => [
                    'is_active' => true,
                    'items' => [
                        ['value' => '180+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '120+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,200+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Chicago Campaign',
                    'subtitle' => 'Built so every campaign proves its value, not just its presence',
                    'description' => 'CoreUnity gives Chicago clients a clearer line of sight into how campaigns actually perform. As a digital marketing company Chicago businesses trust, we connect live data directly to active work, so every decision rests on evidence instead of assumption.',
                    'advantage_label' => 'The CoreUnity advantage',
                    'heading' => 'Four systems. <span style="color: #BE1C2A">One clearer</span> picture of growth.',
                    'side_text' => 'From the opening audit through ongoing reporting, AI visibility, and neighborhood-level marketing, the CoreUnity suite converts disconnected signals into practical next steps.',
                    'cards' => [
                        ['label' => 'ASSESS', 'title' => 'CoreUnity Site Review', 'description' => 'A deep-dive audit that scores your site against 140+ checkpoints, exposes the gaps siphoning traffic from Loop and neighborhood searches, and ranks fixes by impact rather than ease of implementation.', 'footer_text' => 'See which neighborhood pages to fix first'],
                        ['label' => 'VISUALIZE', 'title' => 'CoreUnity Reporting Hub', 'description' => 'One reporting hub that collects data from every channel into a real-time dashboard, so Chicago multi-location teams see which neighborhoods convert during convention weeks and which stay quiet, all in plain language.', 'footer_text' => 'Every Chicago location, one screen'],
                        ['label' => 'AMPLIFY', 'title' => 'CoreUnity AI Tracker', 'description' => 'An AI-focused toolkit that monitors how your brand appears in ChatGPT, Gemini, and AI Overviews when Chicago buyers ask for vendors, then flags the pages most likely to earn citations.', 'footer_text' => 'Show up when Chicago buyers ask AI'],
                        ['label' => 'EXPAND LOCAL', 'title' => 'CoreUnity Local Suite', 'description' => 'Pay-for-performance software covering reputation, local SEO, SMS follow-up, and listings, built for Chicago businesses that need to hold their map pack across all 77 community areas.', 'footer_text' => 'Own the map pack in every neighborhood'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Chicago Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Neighborhood-Driven B2B Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Chicago buyers search by neighborhood, not by city. As a Search Engine Optimization partner serving businesses in Chicago, CoreUnity builds pages for each area and suburb separately; a city page cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'Chicago\'s B2B buyers move through sales cycles; a slow site loses credibility before the first call. Our Web Design and Development team works with companies in Chicago on architecture that supports gated assets, CRM integrations, and review paths.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Chicago\'s professional audience is not scrolling for entertainment. They are scanning for credibility. Our Social Media Marketing practice focuses on audiences in Chicago through LinkedIn-led thought leadership, short-form explainers, and platform-native formats that reach operations, finance, and procurement buyers.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Chicago CPCs run above national averages, so efficiency matters more than reach. As a Pay-Per-Click agency for businesses in Chicago, CoreUnity separates manufacturing, logistics, and professional-services campaigns, shifting budget toward suburb and neighborhood terms that produce qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'Chicago B2B firms check reputation on Google, LinkedIn, and industry review platforms before a proposal. Online Reputation Management work for operations in Chicago means monitoring surfaces daily, generating reviews, and responding before negative results shape shortlists.'],
                        ['title' => 'Content Writing', 'description' => 'Chicago buyers split between procurement teams researching vendors and neighborhood customers comparing local providers, and each needs very different content. Content Writing for businesses in Chicago builds neighborhood-primary pages and industry-specific pages for suburban clusters.'],
                        ['title' => 'Video Production', 'description' => 'Chicago\'s B2B buyers rarely read a case study before requesting a call. Our Video Production team supports firms in Chicago with short-form explainers, testimonials, and process recaps built to earn the seconds before demo request.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Chicago\'s professional-services buyers move from search to form, leaving no room for a slow intake flow. Conversion Rate Optimization for businesses in Chicago streamlines every step between local neighborhood search and the qualified enquiry, keeping momentum intact.'],
                        ['title' => 'AI SEO in Chicago', 'description' => 'Procurement teams ask AI tools which Chicago firms to shortlist. AI answers one set of names. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Chicago, with structured data engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                    'subtitle' => 'Accelerate Revenue and Dominate Your Market',
                    'description' => '<strong>CoreUnity</strong> serves as a complete digital marketing company Chicago brands trust for tangible ROI. We focus on generating qualified leads, boosting conversions, and eliminating wasted budget, tracking all efforts against real revenue. Explore the advantages of our Chicago team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Diagnosis Drives Strategy', 'description' => 'Every move is based on actual market data, competitor gaps, and consumer behavior. As your SEO agency Chicago partner, we map out a strategy only after a thorough audit, letting evidence dictate the channel mix.'],
                        ['title' => 'Deep Industry Expertise', 'description' => 'From manufacturing and finance to healthcare and hospitality, we know the local landscape. A PPC agency Chicago practice that grasps your specific sector consistently beats a generic agency using a one-size-fits-all template.'],
                        ['title' => 'Flexible Contracts', 'description' => 'We operate on strict month-to-month terms. Ramp up for peak business cycles, pivot strategy instantly, or pause campaigns when needed. Our digital agency Chicago clients stay because of results, never because a contract binds them.'],
                        ['title' => 'AI Enhanced by Experts', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency Chicago team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert real customers.'],
                        ['title' => 'Versatile Experience', 'description' => 'We have driven growth for neighborhood startups and large multi-market enterprises alike. A branding agency Chicago partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across sectors.'],
                        ['title' => 'Scalable Pricing', 'description' => 'Our rates are built around your specific budget and objectives, avoiding rigid retainers. Whether hiring a web development company Chicago for a single site or a software development company Chicago for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Chicago: What Actually Works</h2>
<p>Chicago is not a single market. It is a patchwork of 77 distinct neighborhoods and sprawling corporate hubs running side by side, and they rarely respond to the same message. A B2B firm in the Loop competes with national giants, while a restaurant in Wicker Park competes with three spots on the next block.</p>
<p>CoreUnity Solutions works with both as a digital marketing company Chicago businesses rely on for growth. We handle search, paid media, web development, and branding, with one rule guiding every engagement: if the numbers don't move, the work hasn't worked.</p>
<h3>A City of Neighborhoods and Industry Clusters</h3>
<p>Most national agencies treat Chicago like any other metro. They run the same generic campaign across the entire city and wonder why results swing so wildly from the North Side to the South Side. The reality is that Chicago demand runs on hyperlocal behavior. Winter months drastically alter foot traffic and consumer habits, while summer festival weekends spike hospitality and retail traffic.</p>
<h3>The Seasonal and Convention Calendar Changes Everything</h3>
<p>Major events at McCormick Place or the United Center justify higher bids and broader targeting. Volume is there and conversion rates follow. This is when a PPC agency Chicago practice should scale spend rather than throttle it.</p>
<p>Slow weeks in January and February require tighter targeting, lower bids, and content that targets hyperlocal residents rather than downtown commuters.</p>
<h3>Where Chicago Campaigns Are Won</h3>
<ul>
<li><strong>Hyperlocal SEO:</strong> Tourists search "best deep dish near me." Locals search "Italian restaurant open late Lincoln Park." An SEO agency Chicago practice must build distinct pages to capture both local and visitor intent without diluting the message.</li>
<li><strong>Industry-specific technical builds:</strong> Chicago is a massive hub for finance, logistics, and manufacturing. A software development company Chicago team is often required to build custom portals, B2B integrations, and scalable platforms.</li>
<li><strong>Calendar-aware campaigns:</strong> A PPC agency Chicago team needs to shift budget dynamically based on convention traffic and local events.</li>
<li><strong>Reputation treated as a live channel:</strong> A single bad review can cost a Chicago hospitality or professional services business an entire week of bookings.</li>
</ul>
<h3>Where Local Agencies Lose Money</h3>
<ul>
<li>Treating the Loop and the outer neighborhoods as one single audience. They search differently, respond to different creative, and convert on entirely different timelines.</li>
<li>Running flat campaigns across a volatile seasonal market. Skipping the season-by-season audit means missing most of the opportunity.</li>
</ul>
<h3>Where the Work Starts</h3>
<p>If you're exploring what's possible, the next step is a conversation, not a pitch. We'll review your current campaigns, identify where the seasonal and neighborhood gaps sit, and tell you what we'd change first. Book a free marketing audit and we'll show you where the gaps are.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Chicago businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Chicago approach a city with 77 different neighborhoods?', 'answer' => 'A top digital marketing company Chicago partner knows that the Loop and the outer neighborhoods behave completely differently. We build hyperlocal targeting and distinct messaging for each community area rather than relying on a generic, city-wide campaign.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency Chicago?', 'answer' => 'A reliable SEO agency Chicago must separate visitor intent from local intent. Tourists search "best deep dish near the Loop," while locals search "Italian restaurant open late Lincoln Park." Capturing both requires distinct page architectures, often supported by a specialized web development agency Chicago to ensure the site can handle the traffic.'],
                        ['question' => 'How does a PPC agency Chicago adjust for Chicago weather and seasons?', 'answer' => 'A results-driven PPC agency Chicago team knows that freezing January weeks require tighter targeting and lower bids. Conversely, major summer festivals and convention weeks at McCormick Place justify scaling spend to capture the surge in volume.'],
                        ['question' => 'What role does a software development company Chicago play in digital marketing?', 'answer' => 'When a business needs custom B2B portals, complex CRM integrations, or scalable platforms to handle high lead volumes, a software development company Chicago partner ensures your technical backend actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company Chicago for a total site redesign?', 'answer' => 'Yes. A slow or poorly structured site kills conversions. A professional web development company Chicago will ensure your architecture is mobile-first, fast, and capable of handling traffic spikes without crashing.'],
                        ['question' => 'How does a branding agency Chicago protect our online reputation?', 'answer' => 'A proactive branding agency Chicago partner treats reviews as a live channel. We monitor Google and Yelp daily to ensure a single negative review doesn\'t cost your business an entire week of bookings, turning public feedback into a trust signal.'],
                        ['question' => 'When should a business partner with a digital agency Chicago?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency Chicago that builds month-to-month strategies based on real evidence and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company Chicago prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company Chicago will tie all reporting directly to booked appointments, qualified leads, and revenue. We operate on the rule that if the numbers don\'t move, the work hasn\'t worked.'],
                        ['question' => 'What makes CoreUnity the best digital marketing company Chicago for B2B firms?', 'answer' => 'As a specialized B2B digital marketing company Chicago, we understand the long sales cycles and complex procurement paths of local industries like finance and logistics. We tailor campaigns to reach decision-makers rather than just chasing vanity metrics.'],
                        ['question' => 'How do I start working with a digital marketing company Chicago?', 'answer' => 'The best digital marketing company Chicago will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the seasonal and neighborhood gaps sit, and tell you exactly what we\'d change first.'],
                    ],
                ],
            ],

            // 4. Miami
            [
                'title' => 'Miami',
                'slug' => 'miami-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Miami: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Miami businesses trust for SEO, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Miami',
                    'short_content' => '<p>Miami businesses face a different rhythm than most markets do. Traffic follows global tourism cycles, peak winter seasons, and neighborhoods that draw diverse audiences. Whether you operate a café in Wynwood or a consultancy in Brickell, buyers carefully compare options before contacting you. As a digital marketing company Miami team, CoreUnity Solutions creates funnels that turn research into booked calls.</p>',
                    'long_content' => '<p>Need an SEO agency Miami you can trust? A digital agency Miami partner for integrated work? A PPC agency Miami team that delivers on schedule? We scale to fit goals.</p>'
                        . '<p>The city spans hospitality, finance, real estate, healthcare, technology, logistics, and professional services, alongside major landmarks like South Beach, Brickell, Wynwood, and the Port of Miami.</p>'
                        . '<p>That range means strategy must fit each neighborhood, season, and audience. From Coral Gables to Little Havana, our digital marketing services Miami practice brings 15+ years across all of it, with capabilities spanning branding agency Miami, software development company Miami, and custom platforms.</p>'
                        . '<p>What separates us from larger agencies is not a longer service list. It is the same data-driven approach and technical depth without the enterprise price tag or rigid contracts, plus web development company Miami.</p>'
                        . '<p>When priorities shift, the plan moves with them. Start with one channel or a full program via web development agency Miami. Either way, work scales.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>94%</strong> client retention<br><strong>4x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search for Miami businesses</p>',
                ],
                'cta' => [
                    'is_active' => true,
                    'badge' => 'FREE PROPOSAL',
                    'title' => 'Ready to elevate your business?',
                    'description' => "Get a free proposal for <strong>CoreUnity's</strong> marketing services.",
                    'button_text' => 'GET ACTIONABLE INSIGHTS',
                    'button_link' => '#proposal-form',
                    'phone_text' => 'Call +971 50 555 9646',
                    'pattern_image' => 'bg-footer.png',
                ],
                'review_strip' => [
                    'is_active' => true,
                    'items' => [
                        ['value' => '210+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '140+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,400+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company Miami Campaign',
                    'subtitle' => 'Built to ensure every campaign drives measurable growth, not just traffic',
                    'description' => 'CoreUnity gives Miami clients a clear view into how campaigns truly perform. As a digital marketing company Miami brands trust, we link live analytics directly to active work, so every decision is driven by evidence rather than assumption.',
                    'advantage_label' => 'The CoreUnity Advantage',
                    'heading' => 'Four distinct systems. <span style="color: #BE1C2A">One clearer</span> view of growth.',
                    'side_text' => 'From the first assessment through ongoing reporting, AI tracking, and district-level marketing, the CoreUnity platform transforms scattered data into actionable, practical steps.',
                    'cards' => [
                        ['label' => 'EVALUATE', 'title' => 'CoreUnity Marketing Audit', 'description' => 'A comprehensive review evaluating your site against 140+ checkpoints, pinpointing the issues draining traffic from Brickell and district searches, and prioritizing fixes by highest impact rather than simple implementation.', 'footer_text' => 'Discover which district pages to optimize first'],
                        ['label' => 'MEASURE', 'title' => 'CoreUnity Data Dashboard', 'description' => 'A centralized dashboard consolidating data from all channels in real-time, allowing Miami multi-location teams to see which districts convert during peak tourist seasons and which remain slow, all explained in plain language.', 'footer_text' => 'Every property, one unified screen'],
                        ['label' => 'ACCELERATE', 'title' => 'CoreUnity AI Monitor', 'description' => 'A specialized toolkit that tracks your brand\'s visibility across ChatGPT, Gemini, and AI Overviews when Miami buyers search for vendors, highlighting the specific pages most likely to secure AI citations.', 'footer_text' => 'Get recognized when Miami buyers ask AI'],
                        ['label' => 'DRIVE LOCAL', 'title' => 'CoreUnity Local Growth', 'description' => 'Performance-driven software managing online reputation, local SEO, SMS follow-up, and directory listings, designed for Miami businesses needing to dominate the map pack across diverse cultural neighborhoods.', 'footer_text' => 'Dominate the map pack in every district'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Miami Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Multilingual, Trade-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Miami buyers search bilingually and by specific district. As a Search Engine Optimization partner serving businesses in Miami, CoreUnity builds English and Spanish pages for each area; a generic page cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'Miami\'s international clients evaluate vendors through complex buying cycles; a slow site loses credibility immediately. Our Web Design and Development team works with companies in Miami on architecture that supports multilingual navigation, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Miami\'s diverse audience is not scrolling for standard content—they respond to visual storytelling. Our Social Media Marketing practice focuses on audiences in Miami through bilingual short-form video, influencer partnerships, and platform-native formats that reach local residents and tourists.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Miami CPCs are driven by competitive tourism bidding, so efficiency matters more than reach. As a Pay-Per-Click agency for businesses in Miami, CoreUnity separates hospitality, real estate, and finance campaigns, shifting budget toward neighborhood and Spanish terms that produce pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'Miami hospitality businesses check reputation on Google, TripAdvisor, and Yelp before booking. Online Reputation Management work for operations in Miami means monitoring surfaces daily, generating five-star reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'Miami audiences split between international investors researching properties and local tourists comparing venues, and each needs different content. Content Writing for businesses in Miami builds bilingual landing pages and industry-specific content for diverse cultural clusters.'],
                        ['title' => 'Video Production', 'description' => 'Miami\'s luxury buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in Miami with cinematic property tours, bilingual explainers, and engaging testimonials built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Miami\'s digital buyers move from mobile search to booking instantly, leaving no room for slow forms. Conversion Rate Optimization for businesses in Miami streamlines every step between the initial search and the finalized transaction, keeping momentum intact.'],
                        ['title' => 'AI SEO', 'description' => 'International clients ask AI tools which Miami firms to hire. AI generates just one top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Miami, with structured data engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                    'subtitle' => 'Boost Revenue and Dominate Your Market',
                    'description' => '<strong>CoreUnity</strong> operates as a full-service digital marketing company Miami businesses rely on for measurable returns. We generate high-quality leads, improve conversions, and eliminate wasted spend, tying all metrics directly to revenue. Discover the benefits of our local Miami team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Data Guides Strategy', 'description' => 'Every move is based on actual market data, competitor gaps, and consumer behavior. As your SEO agency Miami partner, we map out a strategy only after a thorough audit, letting evidence dictate the channel mix.'],
                        ['title' => 'Deep Industry Knowledge', 'description' => 'From tourism and finance to real estate and healthcare, we know the local landscape. A PPC agency Miami practice that grasps your specific sector consistently beats a generic agency using a one-size-fits-all template.'],
                        ['title' => 'Flexible Engagements', 'description' => 'We operate on strict month-to-month terms. Ramp up for peak business cycles, pivot strategy instantly, or pause campaigns when needed. Our digital agency Miami clients stay because of results, never because a contract binds them.'],
                        ['title' => 'AI Enhanced by Humans', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency Miami team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert real customers.'],
                        ['title' => 'Diverse Background', 'description' => 'We have driven growth for neighborhood startups and large multi-market enterprises alike. A branding agency Miami partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across sectors.'],
                        ['title' => 'Adaptable Budgeting', 'description' => 'Our rates are built around your specific budget and objectives, avoiding rigid retainers. Whether hiring a web development company Miami for a single site or a software development company Miami for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Miami: What Actually Works</h2>
<p>Miami is a unique global hub, not just a single city. It is a massive tourist destination and a gateway to Latin America, meaning local businesses and international firms are running side by side. They rarely respond to the same generic message. A real estate firm in Brickell competes with foreign investors, while a cafe in Wynwood fights for foot traffic against the next block. As a digital marketing company Miami businesses rely on, CoreUnity builds strategies that actually move the revenue needle.</p>
<h3>The Bilingual and Bicultural Reality</h3>
<p>Miami operates heavily in both English and Spanish. It is not enough to just translate a website; you have to adapt the cultural nuance and the search intent. A digital marketing company Miami partner must build campaigns that speak fluently to both demographics.</p>
<h3>Navigating the Tourist and Seasonal Calendar</h3>
<p>Miami's economy fluctuates wildly based on the time of year. From November to April, the city floods with snowbirds and tourists. Traffic spikes, hotel occupancy surges, and restaurant bookings are full. Once summer hits, the local audience takes over. Only a data-driven digital marketing company Miami partner can track these seasonal swings and adjust campaigns in real-time to protect your ROI.</p>
<h3>Where Miami Campaigns Are Won</h3>
<ul>
<li><strong>Hyperlocal Search:</strong> An SEO agency Miami practice must separate English and Spanish search queries and build specific location pages for districts like Coral Gables, Little Havana, and South Beach.</li>
<li><strong>Digital Infrastructure:</strong> Complex B2B platforms and secure client portals require a software development company Miami to handle high volumes and integrations.</li>
<li><strong>Frontend:</strong> A professional web development company Miami builds a fast, mobile-first architecture engineered for conversion.</li>
<li><strong>Paid Ads:</strong> A results-driven PPC agency Miami team separates hospitality campaigns from real estate campaigns to avoid wasted spend.</li>
<li><strong>Brand Image:</strong> A branding agency Miami partner treats reviews on Google and Yelp as a live channel.</li>
</ul>
<h3>Where the Work Starts</h3>
<p>If you are exploring your options, the next step is a conversation. We will review your current campaigns, identify where the multilingual or seasonal gaps sit, and tell you exactly what we would change first. Book a free marketing audit today and we will show you exactly where the gaps are hiding.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Miami businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Miami handle bilingual search intent?', 'answer' => 'A top digital marketing company Miami knows that English and Spanish searches require distinct keyword strategies and culturally adapted landing pages. We ensure your brand captures the full market by optimizing for both languages simultaneously.'],
                        ['question' => 'Why should I hire a local SEO agency Miami instead of a national one?', 'answer' => 'A local SEO agency Miami understands hyperlocal neighborhoods like Brickell and Coral Gables. We ensure your site ranks for the exact terms your neighbors and international tourists are actively searching.'],
                        ['question' => 'How does a PPC agency Miami adjust for peak tourist season?', 'answer' => 'A strategic PPC agency Miami scales ad spend aggressively during the high-traffic winter months. When summer arrives, we pivot your budget toward hyperlocal, off-season offers to protect your ROI.'],
                        ['question' => 'When should my business hire a software development company Miami?', 'answer' => 'You should partner with a software development company Miami when you need custom B2B portals, secure CRM integrations, or scalable backend platforms to handle complex lead flows and high traffic.'],
                        ['question' => 'What makes a web development company Miami different from a standard designer?', 'answer' => 'A professional web development company Miami builds fast, mobile-first architectures engineered for conversion and local search visibility, not just visual aesthetics.'],
                        ['question' => 'How does a branding agency Miami protect our online reputation?', 'answer' => 'A proactive branding agency Miami treats reviews on Google, Yelp, and TripAdvisor as a live channel. We monitor feedback daily, respond quickly, and turn public reviews into local trust signals.'],
                        ['question' => 'Can a web development agency Miami handle a complete site overhaul?', 'answer' => 'Yes. A full-service web development agency Miami will ensure your new site architecture is technically flawless, multilingual, and scalable for future growth without losing your current SEO rankings.'],
                        ['question' => 'Why should I choose an integrated digital agency Miami?', 'answer' => 'Choosing a comprehensive digital agency Miami ensures your SEO, PPC, web design, and branding work together seamlessly. This avoids data silos and ensures every channel drives toward one unified goal.'],
                        ['question' => 'How can a digital marketing company Miami prove ROI?', 'answer' => 'A results-driven digital marketing company Miami ties all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the rule that if your numbers don\'t move, the work hasn\'t worked.'],
                        ['question' => 'What is the first step to working with a digital marketing company Miami?', 'answer' => 'The best digital marketing company Miami will start with a free audit, not a generic pitch. We review your current campaigns, identify seasonal or multilingual gaps, and show you exactly what we would change first.'],
                    ],
                ],
            ],
        ];

        foreach ($cities as $c) {
            $payload = [
                'title' => $c['title'],
                'slug' => $c['slug'],
                'status' => $c['status'],
                'meta_title' => $c['meta_title'],
                'meta_description' => $c['meta_description'],
                'hero' => json_encode($c['hero'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'cta' => json_encode($c['cta'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'review_strip' => json_encode($c['review_strip'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'tools' => json_encode($c['tools'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'services' => json_encode($c['services'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'why_choose' => json_encode($c['why_choose'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'long_content' => json_encode($c['long_content'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'faqs' => json_encode($c['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => $now,
            ];

            $existing = DB::table('city_pages')->where('slug', $c['slug'])->first();
            if ($existing) {
                DB::table('city_pages')->where('id', $existing->id)->update($payload);
            } else {
                $payload['created_at'] = $now;
                DB::table('city_pages')->insert($payload);
            }
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

