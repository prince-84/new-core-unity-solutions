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
            // 5. Atlanta
            [
                'title' => 'Atlanta',
                'slug' => 'atlanta-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Atlanta: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Atlanta businesses trust for SEO, PPC, web development, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Atlanta',
                    'short_content' => '<p>Atlanta businesses face a unique set of challenges compared to other major metros. Traffic follows corporate relocation cycles, film production schedules, and neighborhoods experiencing rapid redevelopment. Whether you operate a retail shop in Buckhead or a tech firm in Midtown, clients meticulously vet vendors before hiring. As a digital marketing company Atlanta team, CoreUnity Solutions engineers funnels that convert research into meetings.</p>',
                    'long_content' => '<p>Need an SEO agency Atlanta you can depend on? A digital agency Atlanta partner for cohesive strategies? A PPC agency Atlanta team that executes flawlessly? We scale to your needs.</p>'
                        . '<p>The metro spans logistics, entertainment, technology, healthcare, finance, manufacturing, and professional services, alongside iconic hubs like Peachtree Street, the BeltLine, Ponce City Market, and Centennial Olympic Park.</p>'
                        . '<p>That diversity means strategy must align with each district, economic wave, and demographic. From Buckhead to East Atlanta Village, our digital marketing services Atlanta practice delivers 15+ years across all of it, with capabilities spanning branding agency Atlanta, software development company Atlanta, and bespoke platforms.</p>'
                        . '<p>What sets us apart from massive agencies is not a bloated service menu. It is that you access the identical data-driven methodology and technical expertise without corporate bloat or restrictive contracts, along with web development company Atlanta.</p>'
                        . '<p>As goals change, the roadmap shifts with them. Begin with one channel or a full program via web development agency Atlanta. Either way, the work scales.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>95%</strong> client retention<br><strong>6x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search</p>',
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
                        ['value' => '195+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '135+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,300+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company Atlanta Campaign',
                    'subtitle' => 'Engineered to guarantee every initiative yields measurable revenue, not just web traffic',
                    'description' => 'CoreUnity gives Atlanta clients a clear view into how campaigns truly perform. As a digital marketing company Atlanta brands trust, we link live analytics directly to active work, so every decision is driven by evidence rather than assumption.',
                    'advantage_label' => 'The CoreUnity Blueprint',
                    'heading' => 'Four core systems. <span style="color: #BE1C2A">One comprehensive</span> view of expansion.',
                    'side_text' => 'From initial evaluation through continuous reporting, AI monitoring, and neighborhood-level marketing, the CoreUnity platform transforms fragmented metrics into highly direct, actionable, and practical strategies.',
                    'cards' => [
                        ['label' => 'ANALYZE', 'title' => 'CoreUnity Digital Assessment', 'description' => 'A comprehensive review evaluating your site against 140+ checkpoints, pinpointing the issues draining traffic from Buckhead and intown searches, and prioritizing fixes by highest financial impact rather than simple implementation.', 'footer_text' => 'Discover which neighborhood pages to optimize first'],
                        ['label' => 'TRACK', 'title' => 'CoreUnity Reporting Dashboard', 'description' => 'A centralized dashboard consolidating data from all channels in real-time, allowing Atlanta multi-location teams to see which districts convert during peak corporate seasons and which remain slow, all explained in plain language.', 'footer_text' => 'Every location, one unified screen'],
                        ['label' => 'EXPAND', 'title' => 'CoreUnity AI Visibility', 'description' => 'A specialized toolkit that tracks your brand\'s visibility across ChatGPT, Gemini, and AI Overviews when Atlanta buyers search for vendors, highlighting the specific pages most likely to secure AI citations.', 'footer_text' => 'Get recognized when Atlanta buyers ask AI'],
                        ['label' => 'CAPTURE LOCAL', 'title' => 'CoreUnity Local Engine', 'description' => 'Performance-driven software managing online reputation, local SEO, SMS follow-up, and directory listings, designed for Atlanta businesses needing to dominate the map pack across diverse cultural neighborhoods.', 'footer_text' => 'Dominate the map pack in every intown district'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Atlanta Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Fast-Growing, Tech-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Atlanta buyers search by specific neighborhood and surrounding metro. As a Search Engine Optimization partner serving businesses in Atlanta, CoreUnity builds localized pages for each district; a generic page simply cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'Atlanta\'s B2B buyers evaluate vendors through complex funnels; a slow site loses credibility almost immediately. Our Web Design and Development team works with companies in Atlanta on architecture that supports rapid scaling, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Atlanta\'s audience is not scrolling for generic content. They respond to authentic, local storytelling. Our Social Media Marketing practice focuses on audiences in Atlanta through short-form video, influencer partnerships, and platform-native formats that reach local residents and young professionals.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Atlanta CPCs are heavily driven by aggressive B2B bidding, so efficiency beats reach. As a Pay-Per-Click agency for businesses in Atlanta, CoreUnity cleanly separates SaaS, logistics, and retail campaigns, shifting budget toward local intown terms that produce a highly qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'Atlanta firms check their reputation on Google, LinkedIn, and Clutch before signing. Online Reputation Management work for operations in Atlanta means monitoring platforms daily, generating positive reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'Atlanta audiences split between corporate buyers researching software and local residents comparing services, and each needs very distinct content. Content Writing for businesses in Atlanta builds local landing pages and industry-specific content for intown clusters.'],
                        ['title' => 'Video Production', 'description' => 'Atlanta\'s corporate buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in Atlanta with engaging explainers, authentic client testimonials, and cinematic stories built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Atlanta\'s digital buyers often move from search to inquiry quickly, leaving no room for slow forms. Conversion Rate Optimization for businesses in Atlanta streamlines every step between the initial search and finalized transaction, keeping your momentum perfectly intact.'],
                        ['title' => 'AI SEO', 'description' => 'Corporate buyers ask AI tools which Atlanta firms to hire. AI generates a single top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Atlanta, with structured data these engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                    'subtitle' => 'Increase Profits and Dominate Your Market',
                    'description' => '<strong>CoreUnity</strong> functions as a top-tier digital marketing company Atlanta brands depend on for quantifiable returns. We secure quality leads, drive conversions, and remove wasted spend, linking every metric straight to revenue. Explore the advantages of our local Atlanta team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Data Drives Strategy', 'description' => 'Every action relies on real market data, competitor weaknesses, and consumer behavior. As your SEO agency Atlanta partner, we design a strategy only after a deep audit, letting evidence dictate the exact channel mix.'],
                        ['title' => 'Deep Sector Expertise', 'description' => 'From logistics and tech to film and healthcare, we truly know the local landscape. A PPC agency Atlanta practice that understands your exact sector consistently outperforms a generic agency using a standard one-size-fits-all template.'],
                        ['title' => 'Adaptable Contracts', 'description' => 'We work on strict month-to-month terms. Ramp up for peak business cycles, pivot strategy instantly, or pause campaigns when needed. Our digital agency Atlanta clients stay because of results, never because a contract binds them.'],
                        ['title' => 'AI Supported by Experts', 'description' => 'We utilize AI for rapid testing and reporting, but human experts make the final calls. A web development agency Atlanta team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert actual customers.'],
                        ['title' => 'Broad Experience', 'description' => 'We have driven growth for local startups and large multi-market enterprises alike. A branding agency Atlanta partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across multiple sectors.'],
                        ['title' => 'Flexible Pricing', 'description' => 'Our rates are structured around your specific budget and goals, avoiding rigid retainers. Whether hiring a web development company Atlanta for a single site or a software development company Atlanta for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Atlanta: What Actually Works</h2>
<p>Atlanta is not a typical southern city; it is a sprawling, fast-paced economic engine. The market relies on a mix of Fortune 500 headquarters, a booming film industry, and a massive logistics network. It is a city where local intown neighborhoods and suburban corporate hubs run side by side, and they rarely respond to the same generic message. As a digital marketing company Atlanta businesses trust, CoreUnity builds strategies that turn deep research into booked revenue.</p>
<h3>A Sprawling Metro of Distinct Neighborhoods</h3>
<p>Most national agencies treat Atlanta like a single dot on a map. They run one broad campaign and wonder why it fails to gain traction. From Buckhead to East Atlanta Village, the search intent changes drastically. A reliable SEO agency Atlanta practice must build specific, hyperlocal pages that address each district's unique audience, separating Inside the Perimeter (ITP) and Outside the Perimeter (OTP) search behavior.</p>
<h3>The B2B Engine and Technical Demands</h3>
<p>Enterprise buyers take their time and expect flawless digital experiences. Partnering with a software development company Atlanta ensures your backend can handle complex CRM integrations, custom portals, and secure data transfers, while a professional web development company Atlanta team ensures your frontend loads fast and captures leads effectively.</p>
<h3>Paid Media, Brand Authority, and Scalability</h3>
<ul>
<li><strong>Paid Media:</strong> A results-driven PPC agency Atlanta separates B2B tech campaigns from local retail ads so budget is spent only on terms that drive pipeline.</li>
<li><strong>Brand Authority:</strong> A proactive branding agency Atlanta monitors Google, LinkedIn, and Clutch daily and turns public feedback into a trust signal.</li>
<li><strong>Technical Scalability:</strong> A specialized web development agency Atlanta rebuilds architecture for multi-location pages and lightning-fast load times.</li>
</ul>
<h3>Where the Work Starts</h3>
<p>If you are exploring what is possible, the next step is a conversation, not a pitch. We will review your current campaigns, identify where the technical and neighborhood gaps sit, and tell you what we would change first. Book a free marketing audit and we will show you where the gaps are.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Atlanta businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Atlanta handle the differences between ITP and OTP audiences?', 'answer' => 'A top digital marketing company Atlanta understands that Inside the Perimeter (ITP) and Outside the Perimeter (OTP) audiences search with completely different intents. We build hyperlocal targeting and distinct messaging for intown neighborhoods versus the sprawling suburbs, rather than relying on a generic, metro-wide campaign.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency Atlanta?', 'answer' => 'A reliable SEO agency Atlanta must separate intent by specific neighborhood. A buyer in Buckhead searches differently than someone in East Atlanta Village. Capturing that demand requires distinct page architectures, often supported by a specialized web development agency Atlanta to ensure the site can handle the traffic.'],
                        ['question' => 'How does a PPC agency Atlanta adjust for Atlanta\'s competitive B2B landscape?', 'answer' => 'A strategic PPC agency Atlanta team knows that high-value B2B keywords are expensive. We restructure campaigns around buyer intent, ensuring your budget is not wasted on broad terms. Instead, we shift ad spend toward the specific neighborhood and industry terms that produce a qualified pipeline.'],
                        ['question' => 'What role does a software development company Atlanta play in digital marketing?', 'answer' => 'When an Atlanta business needs custom B2B portals, complex CRM integrations, or scalable backend platforms to handle enterprise-level lead volumes, a software development company Atlanta partner ensures your technical infrastructure actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company Atlanta for a total site redesign?', 'answer' => 'Yes. A slow or poorly structured site kills conversions instantly. A professional web development company Atlanta will ensure your new architecture is mobile-first, lightning-fast, and capable of handling traffic spikes during major local events without losing your existing SEO rankings.'],
                        ['question' => 'How does a branding agency Atlanta protect our online reputation?', 'answer' => 'A proactive branding agency Atlanta partner treats reviews as a live channel. We monitor Google, LinkedIn, and industry platforms daily to ensure a single negative review does not cost your business major enterprise contracts, turning public feedback into a strong trust signal.'],
                        ['question' => 'When should a business partner with a digital agency Atlanta?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency Atlanta that builds month-to-month strategies based on real evidence, competitor gaps, and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company Atlanta prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company Atlanta will tie all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the strict rule that if your business numbers do not move, the marketing work has not worked.'],
                        ['question' => 'How does an integrated agency handle technical scalability?', 'answer' => 'By combining marketing strategy with robust engineering. A digital agency Atlanta that works alongside a web development agency Atlanta will build a technical foundation that grows with you, ensuring your site performs flawlessly as you expand into new markets or launch new products.'],
                        ['question' => 'How do I start working with a digital marketing company Atlanta?', 'answer' => 'The best digital marketing company Atlanta will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the technical and neighborhood gaps sit, and tell you exactly what we would change first.'],
                    ],
                ],
            ],

            // 6. Orlando
            [
                'title' => 'Orlando',
                'slug' => 'orlando-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Orlando: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Orlando businesses trust for SEO, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Orlando',
                    'short_content' => '<p>Orlando businesses operate in a highly dynamic market distinct from other Florida metros. Traffic swings between global vacation surges, local event calendars, and neighborhoods undergoing expansion. Whether you run a hospitality group near International Drive or a tech startup in Lake Nona, buyers thoroughly compare options before reaching out. As a digital marketing company Orlando team, CoreUnity Solutions builds funnels that turn extensive research into confirmed bookings.</p>',
                    'long_content' => '<p>Need an SEO agency Orlando you can depend on? A digital agency Orlando partner for cohesive strategies? A PPC agency Orlando team that executes flawlessly? We scale to your needs.</p>'
                        . '<p>The region spans hospitality, entertainment, aerospace, healthcare, technology, finance, manufacturing, and professional services, alongside iconic hubs like Lake Eola Park, International Drive, and Orange County Convention Center.</p>'
                        . '<p>That diversity means strategy must align with each district, seasonal wave, and demographic. From Winter Park to Lake Nona, our digital marketing services Orlando practice delivers 15+ years across all of it, with capabilities spanning branding agency Orlando, software development company Orlando, and bespoke platforms.</p>'
                        . '<p>What sets us apart from massive agencies is not a bloated service menu. It is that you access the identical data-driven methodology and technical expertise without corporate bloat or restrictive contracts, along with web development company Orlando.</p>'
                        . '<p>As goals change, the roadmap shifts with them. Begin with one channel or a full program via web development agency Orlando. Either way, the work scales.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>93%</strong> client retention<br><strong>7x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search for Orlando businesses</p>',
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
                        ['value' => '220+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '150+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,500+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company Orlando Campaign',
                    'subtitle' => 'Built to ensure every strategy drives quantifiable business results, not simply website visits',
                    'description' => 'CoreUnity gives Orlando clients a clear view into how campaigns truly perform. As a digital marketing company Orlando brands trust, we link live analytics directly to active work, so every decision is driven by evidence.',
                    'advantage_label' => 'The CoreUnity Framework',
                    'heading' => 'Four distinct systems. <span style="color: #BE1C2A">One comprehensive</span> view of growth.',
                    'side_text' => 'From initial evaluation through continuous reporting, AI monitoring, and district-level marketing, the CoreUnity platform transforms fragmented metrics into highly direct, actionable, and practical strategies.',
                    'cards' => [
                        ['label' => 'EVALUATE', 'title' => 'CoreUnity Marketing Review', 'description' => 'A detailed review scoring your site against 140+ checkpoints, pinpointing issues draining traffic from Lake Nona and local searches, and prioritizing fixes by highest financial impact over simple implementation.', 'footer_text' => 'Discover which local pages to optimize first'],
                        ['label' => 'MEASURE', 'title' => 'CoreUnity Data Hub', 'description' => 'A centralized dashboard consolidating data from all channels in real-time, allowing Orlando multi-location teams to see which areas convert during peak tourist seasons and which ones remain slow, all explained in plain language.', 'footer_text' => 'Every location, one unified screen'],
                        ['label' => 'AMPLIFY', 'title' => 'CoreUnity AI Tracker', 'description' => 'A specialized toolkit that tracks your brand\'s visibility across ChatGPT, Gemini, and AI Overviews when Orlando buyers search for vendors, highlighting the specific pages most likely to secure AI citations.', 'footer_text' => 'Get recognized when Orlando buyers ask AI'],
                        ['label' => 'DRIVE LOCAL', 'title' => 'CoreUnity Local Suite', 'description' => 'Performance-driven software managing online reputation, local SEO, SMS follow-up, and directory listings, designed for Orlando businesses needing to dominate the map pack across diverse local neighborhoods.', 'footer_text' => 'Dominate the map pack in every local district'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Orlando Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Tourism and Tech-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Orlando buyers search by specific resort corridor and local area. As a Search Engine Optimization partner serving businesses in Orlando, CoreUnity builds localized pages for each district; a generic page simply cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'Orlando\'s diverse buyers evaluate vendors through complex funnels; a slow site loses credibility almost immediately. Our Web Design and Development team works with companies in Orlando on architecture that supports rapid scaling, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Orlando\'s audience is not scrolling for generic content. They respond to authentic, local storytelling. Our Social Media Marketing practice focuses on audiences in Orlando through short-form video, influencer partnerships, and platform-native formats that reach local residents and constant tourists.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Orlando CPCs are heavily driven by fierce tourism bidding, so efficiency beats reach. As a Pay-Per-Click agency for businesses in Orlando, CoreUnity cleanly separates hospitality, tech, and retail campaigns, shifting budget toward local district terms that produce a highly qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'Orlando firms check their reputation on Google, TripAdvisor, and Yelp before booking. Online Reputation Management work for operations in Orlando means monitoring platforms daily, generating positive reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'Orlando audiences split between vacation planners researching venues and local residents comparing services, and each needs very distinct content. Content Writing for businesses in Orlando builds local landing pages and industry-specific content for local clusters.'],
                        ['title' => 'Video Production', 'description' => 'Orlando\'s diverse buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in Orlando with engaging explainers, authentic client testimonials, and cinematic stories built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Orlando\'s digital buyers often move from search to inquiry quickly, leaving no room for slow forms. Conversion Rate Optimization for businesses in Orlando streamlines every step between the initial search and finalized transaction, keeping your momentum perfectly intact.'],
                        ['title' => 'AI SEO', 'description' => 'Local buyers ask AI tools which Orlando firms to hire. AI generates a single top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Orlando, with structured data these engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Partner',
                    'subtitle' => 'Boost Conversions and Dominate Your Market',
                    'description' => '<strong>CoreUnity</strong> operates as a premier digital marketing company Orlando businesses rely on for measurable ROI. We generate high-quality traffic, boost sales, and eliminate wasted ad spend, tying every campaign to revenue. Discover the benefits of our local Orlando team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Evidence Over Guesses', 'description' => 'Every move relies on actual market data, competitor gaps, and consumer behavior. As your SEO agency Orlando partner, we build a strategy only after a thorough audit, letting data dictate the exact channel mix.'],
                        ['title' => 'Industry-Specific Insight', 'description' => 'From hospitality and tech to aerospace and healthcare, we truly know the local landscape. A PPC agency Orlando practice that understands your exact sector consistently outperforms a generic agency using a standard one-size-fits-all template.'],
                        ['title' => 'Flexible Terms', 'description' => 'We operate on strict month-to-month agreements. Ramp up for peak visitor seasons, pivot strategy instantly, or pause campaigns when needed. Our digital agency Orlando clients stay because of results, never because a contract forces them.'],
                        ['title' => 'AI With Human Oversight', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency Orlando team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert real customers.'],
                        ['title' => 'Proven Range', 'description' => 'We have driven growth for local startups and large multi-market enterprises alike. A branding agency Orlando partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across multiple sectors.'],
                        ['title' => 'Scalable Rates', 'description' => 'Our fees are structured around your specific budget and goals, avoiding rigid retainers. Whether hiring a web development company Orlando for one site or a software development company Orlando for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Orlando: What Actually Works</h2>
<p>Orlando is not just a theme park capital; it is a dual economy. You have a massive global tourism engine running right alongside a rapidly expanding local tech and healthcare sector. A hospitality group near International Drive competes for attention differently than a B2B software firm in Lake Nona, and they rarely respond to the same message. As a digital marketing company Orlando businesses trust, CoreUnity builds strategies that turn diverse research into booked revenue.</p>
<h3>The Tourism Swing and the Local Core</h3>
<p>Most agencies treat Orlando as a single, homogenous market. A digital marketing company Orlando partner must adjust ad spend and creative dynamically around the convention calendar and seasonal vacations—scaling up when the Orange County Convention Center is packed and pivoting toward locals during slower months.</p>
<h3>Where Orlando Campaigns Are Won</h3>
<ul>
<li><strong>Search Intent:</strong> An SEO agency Orlando practice builds localized pages that capture intown residents differently than tourists.</li>
<li><strong>Digital Infrastructure:</strong> Complex B2B platforms and secure portals require a software development company Orlando, while a web development company Orlando builds fast, mobile-first frontends.</li>
<li><strong>Paid Ads:</strong> A results-driven PPC agency Orlando team separates hospitality campaigns from B2B ads to avoid wasted spend.</li>
<li><strong>Brand Authority:</strong> A proactive branding agency Orlando monitors review platforms daily and turns public feedback into a trust signal.</li>
</ul>
<h3>Where the Work Starts</h3>
<p>If you are exploring what is possible, the next step is a conversation, not a pitch. We will review your current campaigns, identify where the technical and neighborhood gaps sit, and tell you what we would change first. Book a free marketing audit and we will show you where the gaps are.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Orlando businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Orlando handle the mix of tourists and local residents?', 'answer' => 'A top digital marketing company Orlando knows that visitors and locals search completely differently. We build hyperlocal targeting for residents in Winter Park while capturing high-intent tourist searches near International Drive, ensuring your brand captures both audiences effectively.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency Orlando?', 'answer' => 'A reliable SEO agency Orlando must separate visitor intent from local intent. Tourists search for "best theme park dining," while locals search for "Italian restaurant near Lake Eola." Capturing both requires distinct page architectures and localized content strategies.'],
                        ['question' => 'How does a PPC agency Orlando adjust for peak tourism seasons?', 'answer' => 'A strategic PPC agency Orlando team knows that convention weeks and summer holidays require tighter targeting and higher bids. Conversely, during slower periods, we pivot your budget toward hyperlocal, off-season offers to protect your ROI and keep lead flow steady.'],
                        ['question' => 'What role does a software development company Orlando play in digital marketing?', 'answer' => 'When a business needs custom B2B portals, secure healthcare integrations, or scalable platforms to handle high lead volumes, a software development company Orlando partner ensures your technical backend actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company Orlando for a total site redesign?', 'answer' => 'Yes. A slow or poorly structured site kills conversions. A professional web development company Orlando will ensure your new architecture is mobile-first, lightning-fast, and capable of handling traffic spikes without losing your existing search rankings.'],
                        ['question' => 'How does a branding agency Orlando protect our online reputation?', 'answer' => 'A proactive branding agency Orlando partner treats reviews as a live channel. We monitor Google, TripAdvisor, and Yelp daily to ensure a single negative review doesn\'t cost your business bookings, turning public feedback into a strong trust signal.'],
                        ['question' => 'When should a business partner with a digital agency Orlando?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency Orlando that builds month-to-month strategies based on real evidence and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company Orlando prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company Orlando will tie all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the strict rule that if the numbers don\'t move, the work hasn\'t worked.'],
                        ['question' => 'How does an integrated agency handle technical scalability?', 'answer' => 'By combining marketing strategy with robust engineering. A digital agency Orlando that works alongside a web development agency Orlando will build a technical foundation that grows with you, ensuring your site performs flawlessly as you expand into new markets.'],
                        ['question' => 'How do I start working with a digital marketing company Orlando?', 'answer' => 'The best digital marketing company Orlando will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the seasonal and neighborhood gaps sit, and tell you exactly what we would change first.'],
                    ],
                ],
            ],

            // 7. San Diego
            [
                'title' => 'San Diego',
                'slug' => 'san-diego-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company San Diego: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company San Diego businesses trust for SEO, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company San Diego',
                    'short_content' => '<p>San Diego companies face unique obstacles unlike any other West Coast hub. Consumer demand fluctuates with tourism peaks, defense cycles, and neighborhoods experiencing continuous growth. Whether you operate a biotech firm in Torrey Pines or a boutique in the Gaslamp Quarter, clients rigorously vet agencies before committing. As a digital marketing company San Diego team, CoreUnity engineers systems that turn research into confirmed sales.</p>',
                    'long_content' => '<p>Searching for an SEO agency San Diego you can trust? A digital agency San Diego partner for unified campaigns? A PPC agency San Diego team that delivers? We adapt.</p>'
                        . '<p>The county features biotech, defense, hospitality, healthcare, technology, maritime, finance, and professional services, alongside famous areas like Balboa Park, La Jolla, and the historic Gaslamp Quarter district.</p>'
                        . '<p>This complex landscape requires tailored tactics for every district, season, and audience. From Coronado to North Park, our digital marketing services San Diego practice brings 15+ years across the region, with capabilities spanning branding agency San Diego, software development company San Diego, and tech.</p>'
                        . '<p>We differ from global firms because you do not need a massive service catalog. You get equal analytical rigor and engineering depth minus the corporate price tag or strict contracts, plus a specialized web development company San Diego partner.</p>'
                        . '<p>Whenever targets evolve, our tactics adjust accordingly. Launch with a single channel or a comprehensive program through a web development agency San Diego. The scope grows.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>96%</strong> client retention<br><strong>5x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search for San Diego businesses</p>',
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
                        ['value' => '205+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '145+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,350+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company San Diego Campaign',
                    'subtitle' => 'Engineered so every initiative delivers measurable financial returns, not just raw page views',
                    'description' => 'CoreUnity provides San Diego clients an unfiltered look into how campaigns actually perform. As a digital marketing company San Diego brands trust, we wire live data straight to ongoing initiatives, ensuring every choice relies on facts.',
                    'advantage_label' => 'The CoreUnity Playbook',
                    'heading' => 'Four specialized tools. <span style="color: #BE1C2A">One complete</span> perspective on expansion.',
                    'side_text' => 'From the opening assessment through ongoing analytics, AI tracking, and localized campaigns, the CoreUnity framework turns disjointed signals into incredibly precise, actionable, and practical plans.',
                    'cards' => [
                        ['label' => 'ASSESS', 'title' => 'CoreUnity Digital Audit', 'description' => 'A comprehensive audit evaluating your platform against 140+ checkpoints, uncovering gaps draining traffic from La Jolla and nearby searches, and ordering fixes by highest financial impact rather than simple execution.', 'footer_text' => 'Identify which neighborhood pages to optimize first'],
                        ['label' => 'MONITOR', 'title' => 'CoreUnity Live Dashboard', 'description' => 'A unified interface merging metrics from every single channel in real-time, letting San Diego multi-location teams track which districts convert during peak tourist waves and which stay flat, all explained in plain English.', 'footer_text' => 'Every property, one unified screen'],
                        ['label' => 'BOOST', 'title' => 'CoreUnity AI Monitor', 'description' => 'A dedicated system tracking your brand\'s presence across ChatGPT, Gemini, and AI Overviews when San Diego shoppers look for vendors, identifying the exact pages most likely to win AI citations.', 'footer_text' => 'Get noticed when San Diego buyers query AI'],
                        ['label' => 'WIN LOCAL', 'title' => 'CoreUnity Local Engine', 'description' => 'Performance-focused software handling online reputation, local search, SMS follow-ups, and directory listings, built for San Diego brands needing to dominate the map pack across distinct coastal neighborhoods.', 'footer_text' => 'Own the map pack in every beach town'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'San Diego Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Coastal and Tech-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'San Diego buyers search by specific coastal neighborhood areas. As a Search Engine Optimization partner serving businesses in San Diego, CoreUnity builds localized pages for each district; a generic page simply cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'San Diego buyers evaluate vendors through complex funnels; a slow site loses credibility immediately. Our Web Design and Development team works with companies in San Diego on architecture that supports rapid scaling, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'San Diego\'s audience is not scrolling for generic content. They respond to authentic storytelling. Our Social Media Marketing practice focuses on audiences in San Diego through short-form video, influencer partnerships, and platform-native formats that reach local residents and tourists.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'San Diego CPCs are driven by fierce coastal bidding, so efficiency beats reach. As a Pay-Per-Click agency for businesses in San Diego, CoreUnity separates hospitality, biotech, and retail campaigns, shifting budget toward local district terms that produce a highly qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'San Diego firms check reputation on Google and Yelp before booking. Online Reputation Management work for operations in San Diego means monitoring platforms daily, generating positive reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'San Diego audiences split between vacation planners researching venues and residents comparing services, and each needs distinct content. Content Writing for businesses in San Diego builds local landing pages and industry-specific content for local clusters.'],
                        ['title' => 'Video Production', 'description' => 'San Diego buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in San Diego with engaging explainers, authentic client testimonials, and stories built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'San Diego digital buyers move from search to inquiry quickly, leaving no room for slow forms. Conversion Rate Optimization for businesses in San Diego streamlines every step between the initial search and transaction, keeping your momentum perfectly intact.'],
                        ['title' => 'AI SEO', 'description' => 'Local buyers ask AI tools which San Diego firms to hire. AI generates one top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in San Diego, with data engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Partner',
                    'subtitle' => 'Accelerate Growth and Capture Your Market',
                    'description' => '<strong>CoreUnity</strong> serves as a top digital marketing company San Diego brands trust for measurable returns. We drive targeted traffic, increase sales, and cut wasted spend, connecting every effort to revenue. Discover the advantages of our local San Diego team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Data Over Assumptions', 'description' => 'Every decision depends on actual market data, competitor weaknesses, and consumer behavior. As your SEO agency San Diego partner, we build a strategy only after a deep audit, letting data dictate the channel mix.'],
                        ['title' => 'Deep Sector Expertise', 'description' => 'From biotech and tech to defense and healthcare, we truly know the local landscape. A PPC agency San Diego practice that understands your exact sector consistently outperforms a generic agency using a standard template.'],
                        ['title' => 'Flexible Terms', 'description' => 'We use strict month-to-month agreements. Scale up for peak tourist seasons, pivot strategy instantly, or pause campaigns when needed. Our digital agency San Diego clients stay because of results, never because a contract forces them.'],
                        ['title' => 'AI With Human Oversight', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency San Diego team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert customers.'],
                        ['title' => 'Proven Range', 'description' => 'We have driven growth for local startups and large multi-market enterprises alike. A branding agency San Diego partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across sectors.'],
                        ['title' => 'Flexible Pricing', 'description' => 'Our fees are structured around your specific budget and goals, avoiding rigid retainers. Whether hiring web development company San Diego for one site or software development company San Diego for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in San Diego: What Actually Works</h2>
<p>San Diego is a highly complex and dynamic market, blending a booming biotech sector, a massive defense footprint, and a world-class tourism engine. A B2B software firm in Torrey Pines operates completely differently than a hospitality group in the Gaslamp Quarter, and they rarely respond to the exact same advertising message. As a digital marketing company San Diego businesses rely on, CoreUnity builds tailored, data-backed strategies that turn deep market research into tangible revenue.</p>
<h3>A Coastal Hub of Contrasting Audiences</h3>
<p>Consumer demand fluctuates heavily between massive summer tourist surges and quiet local off-seasons. If your digital marketing company San Diego team does not adjust ad budgets, creative, and targeting around these seasonal waves, you are burning money.</p>
<h3>Where San Diego Campaigns Are Won</h3>
<ul>
<li><strong>Local Search Intent:</strong> A reliable SEO agency San Diego practice builds hyperlocal pages to capture residents in La Jolla differently than visitors near Petco Park.</li>
<li><strong>Technical Infrastructure:</strong> Complex biotech platforms require a software development company San Diego, while a web development company San Diego builds fast, mobile-first frontends.</li>
<li><strong>Paid Ads:</strong> A results-driven PPC agency San Diego team cleanly separates tourism campaigns from B2B software ads to avoid wasted spend.</li>
<li><strong>Brand Authority:</strong> A proactive branding agency San Diego monitors Google and Yelp daily and turns public feedback into a strong trust signal.</li>
</ul>
<h3>Where the Work Starts</h3>
<p>If you are exploring what is possible, the next step is a conversation, not a pitch. We will review your current campaigns, identify where the technical and neighborhood gaps sit, and tell you exactly what we would change first. Book a free marketing audit and we will show you precisely where the gaps are.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from San Diego businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company San Diego handle the mix of tourists and local residents?', 'answer' => 'A top digital marketing company San Diego knows that visitors and locals search completely differently. We build hyperlocal targeting for residents in North Park while capturing high-intent tourist searches near the Gaslamp Quarter, ensuring your brand captures both audiences without wasting budget.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency San Diego?', 'answer' => 'A reliable SEO agency San Diego must separate visitor intent from local intent. Tourists search for "best surf spots," while locals search for "Italian restaurant near La Jolla." Capturing both requires distinct page architectures and localized content strategies.'],
                        ['question' => 'How does a PPC agency San Diego adjust for peak tourism seasons?', 'answer' => 'A strategic PPC agency San Diego team knows that summer holidays and convention weeks require tighter targeting and higher bids. During slower periods, we pivot your budget toward hyperlocal, off-season offers to protect your ROI and keep lead flow steady.'],
                        ['question' => 'What role does a software development company San Diego play in digital marketing?', 'answer' => 'When a business needs custom B2B portals, secure biotech integrations, or scalable platforms to handle high lead volumes, a software development company San Diego partner ensures your technical backend actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company San Diego for a total site redesign?', 'answer' => 'Yes. A slow or poorly structured site kills conversions. A professional web development company San Diego will ensure your new architecture is mobile-first, lightning-fast, and capable of handling traffic spikes without losing your existing search rankings.'],
                        ['question' => 'How does a branding agency San Diego protect our online reputation?', 'answer' => 'A proactive branding agency San Diego partner treats reviews as a live channel. We monitor Google, Yelp, and industry platforms daily to ensure a single negative review doesn\'t cost your business major contracts, turning public feedback into a strong trust signal.'],
                        ['question' => 'When should a business partner with a digital agency San Diego?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency San Diego that builds month-to-month strategies based on real evidence, competitor gaps, and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company San Diego prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company San Diego will tie all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the strict rule that if your business numbers do not move, the marketing work has not worked.'],
                        ['question' => 'How does an integrated agency handle technical scalability?', 'answer' => 'By combining marketing strategy with robust engineering. A digital agency San Diego that works alongside a web development agency San Diego will build a technical foundation that grows with you, ensuring your site performs flawlessly as you expand into new markets or launch new products.'],
                        ['question' => 'How do I start working with a digital marketing company San Diego?', 'answer' => 'The best digital marketing company San Diego will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the seasonal and neighborhood gaps sit, and tell you exactly what we would change first.'],
                    ],
                ],
            ],

            // 8. Minneapolis
            [
                'title' => 'Minneapolis',
                'slug' => 'minneapolis-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Minneapolis: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Minneapolis businesses trust for SEO, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Minneapolis',
                    'short_content' => '<p>Minneapolis businesses operate in a highly competitive Midwestern corporate landscape. Traffic swings between harsh winter slowdowns, summer lake tourism, and major corporate quarters. Whether you run a medical tech firm in Downtown or a retail brand at the Mall of America, buyers thoroughly compare options before reaching out. As a digital marketing company Minneapolis team, CoreUnity Solutions builds funnels that turn extensive research into confirmed meetings.</p>',
                    'long_content' => '<p>Need an SEO agency Minneapolis you can depend on? A digital agency Minneapolis partner for cohesive strategies? A PPC agency Minneapolis team that executes flawlessly? We scale to your needs.</p>'
                        . '<p>The region spans healthcare, finance, manufacturing, technology, retail, logistics, and professional services, alongside iconic hubs like the North Loop, Uptown, and the Chain of Lakes.</p>'
                        . '<p>That diversity means strategy must align with each district, seasonal wave, and demographic. From Edina to Saint Paul, our digital marketing services Minneapolis practice delivers 15+ years across all of it, with capabilities spanning branding agency Minneapolis, software development company Minneapolis, and bespoke platforms.</p>'
                        . '<p>What sets us apart from massive agencies is not a bloated service menu. It is that you access the identical data-driven methodology and technical expertise without corporate bloat or restrictive contracts, along with web development company Minneapolis.</p>'
                        . '<p>As goals change, the roadmap shifts with them. Begin with one channel or a full program via web development agency Minneapolis. Either way, the work scales.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>95%</strong> client retention<br><strong>6x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search</p>',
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
                        ['value' => '230+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '160+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,600+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company Minneapolis Campaign',
                    'subtitle' => 'Built to ensure every strategy drives quantifiable business results, not simply website visits',
                    'description' => 'CoreUnity gives Minneapolis clients a clear view into how campaigns truly perform. As a digital marketing company Minneapolis brands trust, we link live analytics directly to active work, so every decision is driven by evidence.',
                    'advantage_label' => 'The CoreUnity Framework',
                    'heading' => 'Four distinct systems. <span style="color: #BE1C2A">One comprehensive</span> view of growth.',
                    'side_text' => 'From initial evaluation through continuous reporting, AI monitoring, and district-level marketing, the CoreUnity platform transforms fragmented metrics into highly direct, actionable, and practical strategies.',
                    'cards' => [
                        ['label' => 'EVALUATE', 'title' => 'CoreUnity Marketing Review', 'description' => 'A detailed review scoring your site against 140+ checkpoints, pinpointing issues draining traffic from Uptown and local searches, and prioritizing fixes by highest financial impact over simple implementation.', 'footer_text' => 'Discover which local pages to optimize first'],
                        ['label' => 'MEASURE', 'title' => 'CoreUnity Data Hub', 'description' => 'A centralized dashboard consolidating data from all channels in real-time, allowing Minneapolis multi-location teams to see which areas convert during peak corporate seasons and which ones remain slow, all explained in plain language.', 'footer_text' => 'Every location, one screen'],
                        ['label' => 'AMPLIFY', 'title' => 'CoreUnity AI Tracker', 'description' => 'A specialized toolkit that tracks your brand\'s visibility across ChatGPT, Gemini, and AI Overviews when Minneapolis buyers search for vendors, highlighting the specific pages most likely to secure AI citations.', 'footer_text' => 'Get recognized when Minneapolis buyers ask AI'],
                        ['label' => 'DRIVE LOCAL', 'title' => 'CoreUnity Local Suite', 'description' => 'Performance-driven software managing online reputation, local SEO, SMS follow-up, and directory listings, designed for Minneapolis businesses needing to dominate the map pack across diverse local neighborhoods.', 'footer_text' => 'Dominate the map pack in every local district'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Minneapolis Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Corporate and Healthcare-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Minneapolis buyers search by specific neighborhood and metro area. As a Search Engine Optimization partner serving businesses in Minneapolis, CoreUnity builds localized pages for each district; a generic page simply cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'Minneapolis buyers evaluate vendors through complex funnels; a slow site loses credibility immediately. Our Web Design and Development team works with companies in Minneapolis on architecture that supports rapid scaling, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Minneapolis\'s audience is not scrolling for generic content. They respond to authentic storytelling. Our Social Media Marketing practice focuses on audiences in Minneapolis through short-form video, influencer partnerships, and platform-native formats that reach local residents and corporate buyers.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Minneapolis CPCs are driven by fierce corporate bidding, so efficiency beats reach. As a Pay-Per-Click agency for businesses in Minneapolis, CoreUnity separates healthcare, tech, and retail campaigns, shifting budget toward local district terms that produce a highly qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'Minneapolis firms check reputation on Google and LinkedIn before signing. Online Reputation Management work for operations in Minneapolis means monitoring platforms daily, generating positive reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'Minneapolis audiences split between corporate buyers researching software and residents comparing services, and each needs distinct content. Content Writing for businesses in Minneapolis builds local landing pages and industry-specific content for local clusters.'],
                        ['title' => 'Video Production', 'description' => 'Minneapolis buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in Minneapolis with engaging explainers, authentic client testimonials, and stories built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Minneapolis digital buyers move from search to inquiry quickly, leaving no room for slow forms. Conversion Rate Optimization for businesses in Minneapolis streamlines every step between the initial search and transaction, keeping your business momentum perfectly intact.'],
                        ['title' => 'AI SEO', 'description' => 'Local buyers ask AI tools which Minneapolis firms to hire. AI generates one top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Minneapolis, with structured data these engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Partner',
                    'subtitle' => 'Boost Conversions and Dominate Your Market',
                    'description' => '<strong>CoreUnity</strong> operates as a premier digital marketing company Minneapolis businesses rely on for measurable ROI. We generate high-quality traffic, boost sales, and eliminate wasted spend, tying every campaign to revenue. Discover the benefits of our local team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Evidence Over Assumptions', 'description' => 'Every decision depends on actual market data, competitor weaknesses, and consumer behavior. As your SEO agency Minneapolis partner, we build a strategy only after a deep audit, letting data dictate the exact channel mix.'],
                        ['title' => 'Deep Sector Expertise', 'description' => 'From healthcare and tech to finance and manufacturing, we truly know the local landscape. A PPC agency Minneapolis practice that understands your exact sector consistently outperforms a generic agency using a standard template.'],
                        ['title' => 'Flexible Terms', 'description' => 'We use strict month-to-month agreements. Scale up for peak business seasons, pivot strategy instantly, or pause campaigns when needed. Our digital agency Minneapolis clients stay because of results, never because a contract forces them.'],
                        ['title' => 'AI With Human Oversight', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency Minneapolis team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert customers.'],
                        ['title' => 'Proven Range', 'description' => 'We have driven growth for local startups and large multi-market enterprises alike. A branding agency Minneapolis partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across sectors.'],
                        ['title' => 'Flexible Pricing', 'description' => 'Our fees are structured around your specific budget and goals, avoiding rigid retainers. Whether hiring web development company Minneapolis for one site or software development company Minneapolis for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Minneapolis: What Actually Works</h2>
<p>Minneapolis is not a standard Midwestern city; it is a highly sophisticated economic engine. The market thrives on a unique blend of top-tier healthcare, robust financial services, advanced manufacturing, and a rapidly growing tech sector. As a digital marketing company Minneapolis businesses rely on, CoreUnity builds strategies that turn deep market research into tangible, booked revenue.</p>
<h3>A City of Corporate Giants and Harsh Seasons</h3>
<p>Minneapolis demand fluctuates drastically based on brutal winter weather, bustling summer lake traffic, and the corporate fiscal calendar. A digital marketing company Minneapolis partner must adjust bids, creative, and budget around these distinct seasonal waves.</p>
<h3>Where Minneapolis Campaigns Are Won</h3>
<ul>
<li><strong>Local Search Intent:</strong> A reliable SEO agency Minneapolis practice builds hyperlocal pages to capture residents in the North Loop differently than corporate clients in Edina.</li>
<li><strong>Technical Infrastructure:</strong> Complex healthcare portals and financial platforms require a software development company Minneapolis, while a web development company Minneapolis builds fast, mobile-first frontends.</li>
<li><strong>Paid Ads:</strong> A results-driven PPC agency Minneapolis team cleanly separates B2B healthcare campaigns from local retail ads.</li>
<li><strong>Brand Authority:</strong> A proactive branding agency Minneapolis monitors Google and LinkedIn daily and turns public feedback into a strong trust signal.</li>
</ul>
<h3>Where the Work Starts</h3>
<p>If you are exploring what is possible, the next step is a conversation, not a pitch. We will review your current campaigns, identify where the technical and neighborhood gaps sit, and tell you exactly what we would change first. Book a free marketing audit and we will show you precisely where the gaps are.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Minneapolis businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Minneapolis handle the mix of corporate and local audiences?', 'answer' => 'A top digital marketing company Minneapolis knows that corporate enterprise buyers and local residents search completely differently. We build hyperlocal targeting for neighborhoods like Uptown while capturing high-intent B2B searches in Downtown, ensuring your brand captures both demographics effectively.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency Minneapolis?', 'answer' => 'A reliable SEO agency Minneapolis must separate intent by specific neighborhood and industry. A buyer in the North Loop searches differently than a medical professional in Edina. Capturing both requires distinct page architectures and localized content strategies.'],
                        ['question' => 'How does a PPC agency Minneapolis adjust for the harsh winter seasons?', 'answer' => 'A strategic PPC agency Minneapolis team knows that freezing winter weeks require tighter targeting and precise bids to capture indoor-focused consumer behavior. During peak summer lake weekends, we pivot your budget to capture the massive surge in local and tourist traffic.'],
                        ['question' => 'What role does a software development company Minneapolis play in digital marketing?', 'answer' => 'When a business needs custom B2B portals, secure healthcare integrations, or scalable platforms to handle high lead volumes, a software development company Minneapolis partner ensures your technical backend actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company Minneapolis for a total site redesign?', 'answer' => 'Yes. A slow or poorly structured site kills conversions. A professional web development company Minneapolis will ensure your new architecture is mobile-first, lightning-fast, and capable of handling traffic spikes without losing your existing search rankings.'],
                        ['question' => 'How does a branding agency Minneapolis protect our online reputation?', 'answer' => 'A proactive branding agency Minneapolis partner treats reviews as a live channel. We monitor Google, LinkedIn, and industry platforms daily to ensure a single negative review doesn\'t cost your business major corporate contracts, turning public feedback into a strong trust signal.'],
                        ['question' => 'When should a business partner with a digital agency Minneapolis?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency Minneapolis that builds month-to-month strategies based on real evidence, competitor gaps, and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company Minneapolis prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company Minneapolis will tie all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the strict rule that if your business numbers do not move, the marketing work has not worked.'],
                        ['question' => 'How does an integrated agency handle technical scalability?', 'answer' => 'By combining marketing strategy with robust engineering. A digital agency Minneapolis that works alongside a web development agency Minneapolis will build a technical foundation that grows with you, ensuring your site performs flawlessly as you expand into new markets.'],
                        ['question' => 'How do I start working with a digital marketing company Minneapolis?', 'answer' => 'The best digital marketing company Minneapolis will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the seasonal and technical gaps sit, and tell you exactly what we would change first.'],
                    ],
                ],
            ],

            // 9. Portland
            [
                'title' => 'Portland',
                'slug' => 'portland-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Portland: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Portland businesses trust for SEO, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Portland',
                    'short_content' => '<p>Portland enterprises operate in an independent market distinct from other West Coast hubs. Attention fluctuates between outdoor recreation seasons, local craft culture, and tech expansion. Whether you manage an apparel brand in the Pearl District or a software startup near the Silicon Forest, clients vet partners before connecting. As a digital marketing company Portland team, CoreUnity builds pipelines that turn research into deals.</p>',
                    'long_content' => '<p>Need an SEO agency Portland you can depend on? A digital agency Portland partner for cohesive strategies? A PPC agency Portland team that executes flawlessly? We scale.</p>'
                        . '<p>The area features outdoor gear, technology, green energy, manufacturing, healthcare, food, and creative services, alongside famous spots like Forest Park, the Pearl District, and the Alberta Arts District.</p>'
                        . '<p>This diverse landscape requires tailored tactics for every neighborhood, weather pattern, and demographic. From Beaverton to Sellwood, our digital marketing services Portland practice delivers 15+ years across the region, with capabilities spanning branding agency Portland, software development company Portland, and custom tech.</p>'
                        . '<p>We differ from global firms because you do not need a massive service catalog. You gain equal analytical rigor and engineering depth minus the corporate price tag or strict contracts, plus a specialized web development company Portland partner.</p>'
                        . '<p>Whenever targets evolve, our tactics adjust accordingly. Launch with a single channel or a comprehensive program through a web development agency Portland. The scope grows.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>97%</strong> client retention<br><strong>8x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search</p>',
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
                        ['value' => '245+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '175+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,700+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company Portland Campaign',
                    'subtitle' => 'Designed so every tactic generates measurable financial outcomes, not merely site visitors',
                    'description' => 'CoreUnity provides Portland clients an unfiltered look into how campaigns actually perform. As a digital marketing company Portland brands trust, we wire live data straight to ongoing initiatives, ensuring every choice relies on facts.',
                    'advantage_label' => 'The CoreUnity Playbook',
                    'heading' => 'Four specialized tools. <span style="color: #BE1C2A">One complete</span> perspective on expansion.',
                    'side_text' => 'From the opening assessment through ongoing analytics, AI tracking, and localized campaigns, the CoreUnity framework turns disjointed signals into incredibly precise, actionable, and practical plans.',
                    'cards' => [
                        ['label' => 'ASSESS', 'title' => 'CoreUnity Digital Audit', 'description' => 'A comprehensive audit evaluating your platform against 140+ checkpoints, uncovering gaps draining traffic from the Pearl District and nearby searches, and ordering fixes by highest financial impact rather than simple execution.', 'footer_text' => 'Identify which neighborhood pages to optimize first'],
                        ['label' => 'MONITOR', 'title' => 'CoreUnity Live Dashboard', 'description' => 'A unified interface merging metrics from every single channel in real-time, letting Portland multi-location teams track which districts convert during peak tourist waves and which stay flat, all explained in plain English.', 'footer_text' => 'Every property, one unified screen'],
                        ['label' => 'BOOST', 'title' => 'CoreUnity AI Monitor', 'description' => 'A dedicated system tracking your brand\'s presence across ChatGPT, Gemini, and AI Overviews when Portland shoppers look for vendors, identifying the exact pages most likely to win AI citations.', 'footer_text' => 'Get noticed when Portland buyers query AI'],
                        ['label' => 'WIN LOCAL', 'title' => 'CoreUnity Local Engine', 'description' => 'Performance-focused software handling online reputation, local search, SMS follow-ups, and directory listings, built for Portland brands needing to dominate the map pack across distinct local neighborhoods.', 'footer_text' => 'Own the map pack in every district'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Portland Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Tech and Outdoor-Driven Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Portland buyers search by specific neighborhood and local district. As a Search Engine Optimization partner serving businesses in Portland, CoreUnity builds localized pages for each area; a generic page simply cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'Portland buyers evaluate vendors through complex funnels; a slow site loses credibility immediately. Our Web Design and Development team works with companies in Portland on architecture that supports rapid scaling, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Portland\'s audience is not scrolling for generic content. They respond to authentic storytelling. Our Social Media Marketing practice focuses on audiences in Portland through short-form video, influencer partnerships, and platform-native formats that reach local residents and tourists.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'Portland CPCs are driven by fierce tech and retail bidding, so efficiency beats reach. As a Pay-Per-Click agency for businesses in Portland, CoreUnity separates ecommerce, B2B, and hospitality campaigns, shifting budget toward local district terms that produce a highly qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'Portland firms check reputation on Google and Yelp before buying. Online Reputation Management work for operations in Portland means monitoring platforms daily, generating positive reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'Portland audiences split between tech buyers researching software and residents comparing services, and each needs distinct content. Content Writing for businesses in Portland builds local landing pages and industry-specific content for local clusters.'],
                        ['title' => 'Video Production', 'description' => 'Portland buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in Portland with engaging explainers, authentic client testimonials, and stories built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'Portland digital buyers move from search to inquiry quickly, leaving no room for slow forms. Conversion Rate Optimization for businesses in Portland streamlines every step between the initial search and transaction, keeping your momentum perfectly intact.'],
                        ['title' => 'AI SEO', 'description' => 'Local buyers ask AI tools which Portland firms to hire. AI generates one top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Portland, with structured data these engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Partner',
                    'subtitle' => 'Accelerate Growth and Capture Your Market',
                    'description' => '<strong>CoreUnity</strong> serves as a top digital marketing company Portland brands trust for measurable returns. We drive targeted traffic, increase sales, and cut wasted spend, connecting every effort to revenue. Discover the advantages of our local Portland team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Evidence Drives Results', 'description' => 'Every decision depends on actual market data, competitor weaknesses, and consumer behavior. As your SEO agency Portland partner, we build a strategy only after a deep audit, letting data dictate the channel mix.'],
                        ['title' => 'Deep Sector Expertise', 'description' => 'From outdoor gear and tech to healthcare and manufacturing, we truly know the local landscape. A PPC agency Portland practice that understands your sector consistently outperforms a generic agency using a standard template.'],
                        ['title' => 'Flexible Terms', 'description' => 'We use strict month-to-month agreements. Scale up for peak business seasons, pivot strategy instantly, or pause campaigns when needed. Our digital agency Portland clients stay because of results, never because a contract forces them.'],
                        ['title' => 'AI With Human Oversight', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency Portland team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert actual buyers.'],
                        ['title' => 'Proven Range', 'description' => 'We have driven growth for local startups and large multi-market enterprises alike. A branding agency Portland partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across sectors.'],
                        ['title' => 'Flexible Pricing', 'description' => 'Our fees are structured around your specific budget and goals, avoiding rigid retainers. Whether hiring web development company Portland for one site or software development company Portland for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Portland: What Actually Works</h2>
<p>Portland defies the standard marketing playbook. You aren't just competing in a crowded metro; you are entering a market defined by fierce independence, a deep-rooted sustainability ethos, and a rapidly expanding tech corridor. As a digital marketing company Portland businesses rely on, CoreUnity builds data-driven frameworks that convert deep market research into tangible revenue.</p>
<h3>The Rhythm of the Rose City</h3>
<p>National agencies often fail here because they run static, year-round campaigns. If your strategy doesn't flex between the rainy indoor months and the peak summer outdoor seasons, you are wasting budget.</p>
<h3>The Technical and Local Battlefield</h3>
<ul>
<li><strong>Search Intent:</strong> A reliable SEO agency Portland practice builds hyper-local landing pages for Hawthorne and Beaverton alike.</li>
<li><strong>Digital Infrastructure:</strong> Complex ecommerce systems demand a software development company Portland, while a web development company Portland constructs fast, mobile-first experiences.</li>
<li><strong>Paid Acquisition:</strong> A results-driven PPC agency Portland team isolates ecommerce campaigns from B2B ads, shifting budget toward high-intent search terms.</li>
<li><strong>Earning Digital Trust:</strong> A proactive branding agency Portland monitors Google and Yelp daily and converts public feedback into a strong trust signal.</li>
</ul>
<h3>Taking the Next Step</h3>
<p>If you are ready to explore what is possible, the next step is a straightforward conversation. We will audit your current campaigns, pinpoint where your technical and neighborhood gaps are, and tell you exactly what we would change first. Book a free marketing audit today.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Portland businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Portland handle the mix of corporate and local audiences?', 'answer' => 'A top digital marketing company Portland knows that tech enterprise buyers and local residents search completely differently. We build hyperlocal targeting for neighborhoods like Alberta Arts while capturing high-intent B2B searches in the Silicon Forest, ensuring your brand captures both demographics.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency Portland?', 'answer' => 'A reliable SEO agency Portland must separate intent by specific neighborhood and industry. A buyer in the Pearl District searches differently than a manufacturing executive in Beaverton. Capturing both requires distinct page architectures and localized content strategies.'],
                        ['question' => 'How does a PPC agency Portland adjust for seasonal weather shifts?', 'answer' => 'A strategic PPC agency Portland team knows that rainy winter weeks require tighter targeting and precise bids to capture indoor-focused consumer behavior. During peak summer outdoor seasons, we pivot your budget to capture the massive surge in local and tourist traffic.'],
                        ['question' => 'What role does a software development company Portland play in digital marketing?', 'answer' => 'When a business needs custom B2B portals, secure ecommerce integrations, or scalable platforms to handle high lead volumes, a software development company Portland partner ensures your technical backend actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company Portland for a total site redesign?', 'answer' => 'Yes. A slow or poorly structured site kills conversions. A professional web development company Portland will ensure your new architecture is mobile-first, lightning-fast, and capable of handling traffic spikes without losing your existing search rankings.'],
                        ['question' => 'How does a branding agency Portland protect our online reputation?', 'answer' => 'A proactive branding agency Portland partner treats reviews as a live channel. We monitor Google, Yelp, and industry platforms daily to ensure a single negative review doesn\'t cost your business major corporate contracts, turning public feedback into a strong trust signal.'],
                        ['question' => 'When should a business partner with a digital agency Portland?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency Portland that builds month-to-month strategies based on real evidence, competitor gaps, and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company Portland prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company Portland will tie all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the strict rule that if your business numbers do not move, the marketing work has not worked.'],
                        ['question' => 'How does an integrated agency handle technical scalability?', 'answer' => 'By combining marketing strategy with robust engineering. A digital agency Portland that works alongside a web development agency Portland will build a technical foundation that grows with you, ensuring your site performs flawlessly as you expand into new markets.'],
                        ['question' => 'How do I start working with a digital marketing company Portland?', 'answer' => 'The best digital marketing company Portland will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the seasonal and technical gaps sit, and tell you exactly what we would change first.'],
                    ],
                ],
            ],

            // 10. Los Angeles
            [
                'title' => 'Los Angeles',
                'slug' => 'los-angeles-digital-marketing-agency',
                'status' => 'public',
                'meta_title' => 'Digital Marketing Company Los Angeles: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a digital marketing company Los Angeles businesses trust for SEO, PPC, and branding.',
                'hero' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Company Los Angeles',
                    'short_content' => '<p>Los Angeles businesses navigate a hyper-competitive market unlike any other global metropolis. Attention fluctuates between massive entertainment cycles, sprawling real estate development, and relentless tech innovation. Whether you run a production studio in Hollywood or a SaaS startup in Silicon Beach, clients vet partners thoroughly before connecting. As a digital marketing company Los Angeles team, CoreUnity builds robust pipelines that turn research into deals.</p>',
                    'long_content' => '<p>Need an SEO agency Los Angeles you can depend on? A digital agency Los Angeles partner for cohesive strategies? A PPC agency Los Angeles team that executes flawlessly? We scale.</p>'
                        . '<p>The sprawling region features entertainment, technology, healthcare, ecommerce, manufacturing, real estate, and various highly competitive professional services, alongside iconic hubs like Hollywood, Silicon Beach, and Downtown Los Angeles.</p>'
                        . '<p>This diverse landscape requires tailored tactics for every neighborhood, cultural pocket, and demographic. From Santa Monica to Pasadena, our digital marketing services Los Angeles practice delivers 15+ years across the region, with capabilities spanning branding agency Los Angeles, software development company Los Angeles, and custom tech.</p>'
                        . '<p>We differ from global firms because you do not need a massive service catalog. You gain equal analytical rigor and engineering depth minus the corporate price tag or strict contracts, plus a specialized web development company Los Angeles partner.</p>'
                        . '<p>Whenever targets evolve, our tactics adjust accordingly. Launch with a single channel or a comprehensive program through a web development agency Los Angeles. The scope grows.</p>'
                        . '<p><strong>15+</strong> years in business<br><strong>98%</strong> client retention<br><strong>9x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search</p>',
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
                        ['value' => '310+', 'label' => 'Google reviews', 'show_stars' => false],
                        ['value' => '185+', 'label' => 'Clutch reviews', 'show_stars' => false],
                        ['value' => '1,850+', 'label' => 'client reviews', 'show_stars' => true],
                    ],
                ],
                'tools' => [
                    'is_active' => true,
                    'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Marketing Company Los Angeles Campaign',
                    'subtitle' => 'Engineered so every strategy drives quantifiable revenue, not simply web traffic',
                    'description' => 'CoreUnity provides Los Angeles clients an unfiltered look into how campaigns truly perform. As a digital marketing company Los Angeles brands trust, we wire live data straight to ongoing initiatives, ensuring every choice relies on facts.',
                    'advantage_label' => 'The CoreUnity Framework',
                    'heading' => 'Four specialized tools. <span style="color: #BE1C2A">One complete</span> perspective on growth.',
                    'side_text' => 'From the opening assessment through ongoing analytics, AI tracking, and localized campaigns, the CoreUnity platform turns disjointed signals into incredibly precise, actionable, and practical plans.',
                    'cards' => [
                        ['label' => 'EVALUATE', 'title' => 'CoreUnity Site Assessment', 'description' => 'A comprehensive audit evaluating your platform against 140+ checkpoints, uncovering gaps draining traffic from Santa Monica and nearby searches, and ordering fixes by highest financial impact rather than simple execution.', 'footer_text' => 'Identify which local pages to optimize first'],
                        ['label' => 'MONITOR', 'title' => 'CoreUnity Analytics Hub', 'description' => 'A unified interface merging metrics from every single channel in real-time, letting Los Angeles multi-location teams track which districts convert during peak seasons and which stay flat, all explained in plain English.', 'footer_text' => 'Every property, one unified screen'],
                        ['label' => 'BOOST', 'title' => 'CoreUnity AI Tracker', 'description' => 'A dedicated system tracking your brand\'s presence across ChatGPT, Gemini, and AI Overviews when Los Angeles shoppers look for vendors, identifying the exact pages most likely to win AI citations.', 'footer_text' => 'Get noticed when LA buyers query AI'],
                        ['label' => 'DRIVE LOCAL', 'title' => 'CoreUnity Local Engine', 'description' => 'Performance-focused software handling online reputation, local search, SMS follow-ups, and directory listings, built for Los Angeles brands needing to dominate the map pack across distinct cultural neighborhoods.', 'footer_text' => 'Own the map pack in every local district'],
                    ],
                ],
                'services' => [
                    'is_active' => true,
                    'title' => 'Los Angeles Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                    'subtitle' => 'Moving Leads in a Sprawling Entertainment and Tech Economy',
                    'cards' => [
                        ['title' => 'Search Engine Optimization (SEO)', 'description' => 'LA buyers search by specific neighborhood and cultural enclave. As a Search Engine Optimization partner serving businesses in Los Angeles, CoreUnity builds localized pages for each distinct area; a generic city page simply cannot capture demand it was never written for.'],
                        ['title' => 'Web Design and Development', 'description' => 'LA consumers evaluate brands through complex funnels; a slow site loses credibility immediately. Our Web Design and Development team works with companies in Los Angeles on architecture that supports rapid scaling, secure portals, and CRM integrations.'],
                        ['title' => 'Social Media Marketing', 'description' => 'Los Angeles\'s audience is not scrolling for generic content. They respond to high-end visual storytelling. Our Social Media Marketing practice targets audiences in Los Angeles through cinematic short-form video, influencer partnerships, and platform-native formats that reach local residents and global audiences.'],
                        ['title' => 'Pay-Per-Click (PPC)', 'description' => 'LA CPCs are driven by fierce entertainment and legal bidding, so efficiency beats reach. As a Pay-Per-Click agency for businesses in Los Angeles, CoreUnity separates ecommerce, tech, and media campaigns, shifting budget toward targeted local terms that produce a highly qualified pipeline.'],
                        ['title' => 'Online Reputation Management', 'description' => 'LA firms check reputation on Google and Yelp before engaging. Online Reputation Management work for operations in Los Angeles means monitoring platforms daily, generating positive reviews, and responding before negative results damage your brand.'],
                        ['title' => 'Content Writing', 'description' => 'LA audiences split between corporate buyers researching software and local residents comparing services, and each needs distinct content. Content Writing for businesses in Los Angeles builds local landing pages and industry-specific content for local clusters.'],
                        ['title' => 'Video Production', 'description' => 'LA buyers rarely read text-heavy pages before deciding. Our Video Production team supports brands in Los Angeles with engaging explainers, authentic client testimonials, and cinematic stories built to capture attention and drive immediate online conversions.'],
                        ['title' => 'Conversion Rate Optimization', 'description' => 'LA digital buyers move from search to inquiry quickly, leaving no room for slow forms. Conversion Rate Optimization for businesses in Los Angeles streamlines every step between the initial search and transaction, keeping your momentum perfectly intact.'],
                        ['title' => 'AI SEO', 'description' => 'Local buyers ask AI tools which Los Angeles firms to hire. AI generates one top list. AI SEO ensures your brand surfaces when someone queries an AI engine about your category in Los Angeles, with structured data these engines cite.'],
                    ],
                ],
                'why_choose' => [
                    'is_active' => true,
                    'title' => 'Why Choose CoreUnity As Your Digital Marketing Partner',
                    'subtitle' => 'Accelerate Growth and Capture Your Market',
                    'description' => '<strong>CoreUnity</strong> serves as a top digital marketing company Los Angeles brands trust for measurable returns. We drive targeted traffic, increase sales, and cut wasted spend, connecting every effort to revenue. Discover the advantages of our local Los Angeles team:',
                    'button_text' => 'Build my Digital Success',
                    'button_link' => '#proposal-form',
                    'cards' => [
                        ['title' => 'Evidence Over Assumptions', 'description' => 'Every decision depends on actual market data, competitor weaknesses, and consumer behavior. As your SEO agency Los Angeles partner, we build a strategy only after a deep audit, letting data dictate the exact channel mix.'],
                        ['title' => 'Deep Sector Expertise', 'description' => 'From entertainment and tech to real estate and healthcare, we truly know the local landscape. A PPC agency Los Angeles practice that understands your sector consistently outperforms a generic agency using a standard template.'],
                        ['title' => 'Flexible Terms', 'description' => 'We use strict month-to-month agreements. Scale up for peak business seasons, pivot strategy instantly, or pause campaigns when needed. Our digital agency Los Angeles clients stay because of results, never because a contract forces them.'],
                        ['title' => 'AI With Human Oversight', 'description' => 'We leverage AI for rapid testing and reporting, but human experts make the final calls. A web development agency Los Angeles team that skips human oversight creates campaigns that appear flawless in dashboards but fail to convert actual buyers.'],
                        ['title' => 'Proven Range', 'description' => 'We have driven growth for local startups and large multi-market enterprises alike. A branding agency Los Angeles partner with this diverse background delivers sharper insights than one trapped in a single niche, spotting patterns across sectors.'],
                        ['title' => 'Flexible Pricing', 'description' => 'Our fees are structured around your specific budget and goals, avoiding rigid retainers. Whether hiring web development company Los Angeles for one site or software development company Los Angeles for a massive build, costs scale with your actual needs.'],
                    ],
                ],
                'long_content' => [
                    'is_active' => true,
                    'content' => <<<'HTML'
<h2>Marketing a Business in Los Angeles: What Actually Works</h2>
<p>Los Angeles is not a single city; it is a fragmented archipelago of fiercely independent micro-economies. From the hyper-competitive tech hubs of Silicon Beach to the global entertainment machine in Hollywood and the sprawling B2B sectors downtown, the market is incredibly diverse. As a premier digital marketing company Los Angeles businesses rely on, CoreUnity builds aggressive, data-backed systems that cut through the noise and turn impressions into actual revenue.</p>
<h3>The Influence and Visual Economy</h3>
<p>In LA, perception is everything. A forward-thinking branding agency Los Angeles crafts narratives that resonate with visually sophisticated audiences, while an integrated digital agency Los Angeles combines cinematic content with hard data.</p>
<h3>The Technical Backbone &amp; Paid Media</h3>
<ul>
<li><strong>Technical Infrastructure:</strong> A custom software development company Los Angeles builds complex B2B portals, while a web development company Los Angeles ensures mobile-first speed and frictionless ecommerce UX.</li>
<li><strong>Paid Media &amp; Local SEO:</strong> A specialized PPC agency Los Angeles team isolates buyer intent, while a local SEO agency Los Angeles builds hyper-localized content for Santa Monica, Hollywood, Venice, and Century City.</li>
<li><strong>Reputation &amp; Crisis Management:</strong> We monitor Google, Yelp, and industry platforms daily to protect brand trust across the county.</li>
</ul>
<h3>Taking the Next Step</h3>
<p>If you are ready to explore what is possible, the next step is a straightforward conversation. We will audit your current campaigns, pinpoint where the technical and neighborhood gaps are, and tell you exactly what we would change first. Book a free marketing audit today.</p>
HTML,
                ],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Frequently Asked Questions',
                    'description' => 'Answers to the questions we hear most from Los Angeles businesses exploring a digital marketing partner.',
                    'items' => [
                        ['question' => 'How does a digital marketing company Los Angeles handle the massive geographic sprawl?', 'answer' => 'A top digital marketing company Los Angeles understands that consumers in Santa Monica behave entirely differently than those in Downtown or the Valley. We build hyperlocal targeting and distinct messaging for each micro-market rather than relying on a generic, county-wide campaign.'],
                        ['question' => 'Why is hyperlocal SEO critical when hiring an SEO agency Los Angeles?', 'answer' => 'A reliable SEO agency Los Angeles must separate intent by neighborhood and industry. A buyer in Venice searches differently than a corporate executive in Century City. Capturing both requires distinct page architectures and localized content strategies to ensure you rank where it matters.'],
                        ['question' => 'How does a PPC agency Los Angeles manage the high cost of local clicks?', 'answer' => 'A strategic PPC agency Los Angeles team knows that CPCs are heavily inflated by entertainment and legal bidding. We build highly targeted campaigns around specific buyer intent, ruthlessly eliminating wasted spend on broad terms that do not convert to protect your ROI.'],
                        ['question' => 'What role does a software development company Los Angeles play in digital marketing?', 'answer' => 'When a business needs custom B2B portals, secure ecommerce integrations, or scalable platforms to handle massive lead volumes, a software development company Los Angeles partner ensures your technical backend actually supports your marketing and sales goals.'],
                        ['question' => 'Should I hire a web development company Los Angeles for a total site redesign?', 'answer' => 'Yes. In a highly visual market, a slow or poorly structured site kills conversions. A professional web development company Los Angeles will ensure your new architecture is mobile-first, lightning-fast, and capable of handling traffic spikes without losing your existing search rankings.'],
                        ['question' => 'How does a branding agency Los Angeles protect our online reputation?', 'answer' => 'A proactive branding agency Los Angeles partner treats reviews as a live channel. We monitor Google, Yelp, and industry platforms daily to ensure a single negative review doesn\'t cost your business major contracts, turning public feedback into a strong trust signal across the city.'],
                        ['question' => 'When should a business partner with a digital agency Los Angeles?', 'answer' => 'If your current marketing feels stagnant or uses a one-size-fits-all template, it is time to look for a data-driven digital agency Los Angeles that builds month-to-month strategies based on real evidence, competitor gaps, and verifiable numbers.'],
                        ['question' => 'Can a digital marketing company Los Angeles prove ROI on ad spend?', 'answer' => 'Yes. A results-driven digital marketing company Los Angeles will tie all reporting directly to booked appointments, qualified leads, and actual revenue. We operate on the strict rule that if your business numbers do not move, the marketing work has not worked.'],
                        ['question' => 'How does an integrated agency handle technical scalability?', 'answer' => 'By combining marketing strategy with robust engineering. A digital agency Los Angeles that works alongside a web development agency Los Angeles will build a technical foundation that grows with you, ensuring your site performs flawlessly as you expand into new markets or launch new products.'],
                        ['question' => 'How do I start working with a digital marketing company Los Angeles?', 'answer' => 'The best digital marketing company Los Angeles will start with a conversation and a free audit, not a generic pitch. We review your current campaigns, identify where the seasonal and technical gaps sit, and tell you exactly what we would change first.'],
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

