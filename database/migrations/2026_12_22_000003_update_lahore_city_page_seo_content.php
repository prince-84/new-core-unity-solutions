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

        $longContentHtml = <<<'HTML'
<h2>Digital Marketing in Arlington: What Businesses Need to Know</h2>
<p>Arlington sits at the center of the Dallas–Fort Worth metroplex, and the competition for customer attention reflects that. Whether a business operates near the stadium district, along the I-20 corridor, or in the growing corridors around UT Arlington, the challenge is the same: standing out in a market where national brands and local competitors all fish from the same pool.</p>
<p>As a digital marketing company Arlington teams rely on for measurable growth, CoreUnity Solutions works across search, paid media, web development, and branding.</p>

<h3>Why Arlington Businesses Invest in Digital Marketing</h3>
<p>The DFW metro is one of the fastest-growing markets in the country, and that growth cuts both ways. More customers search online for services here, but more competitors are chasing the same searches.</p>
<p>Most businesses come to us after trying to handle marketing in-house, or after working with an agency that reported activity without producing revenue. The shift usually comes down to three things:</p>
<ul>
    <li>Measurable outcomes</li>
    <li>Channel integration</li>
    <li>Local market knowledge</li>
</ul>
<p>As a digital marketing company Arlington businesses hire for those three, we start every engagement with a baseline. If the numbers don't move, the work hasn't worked.</p>

<h3>What Services Matter Most in Arlington</h3>
<p>Different businesses need different channel mixes. Here's how the work typically splits across industries in the area.</p>

<h4>Local Service Businesses</h4>
<p>For healthcare, legal, home services, and similar categories, search visibility is usually the highest-return channel. An SEO agency Arlington practice that understands local intent "near me" searches, neighborhood queries, map pack rankings, will outperform generic national SEO every time.</p>
<p>Paid search usually complements that work. A PPC agency Arlington engagement helps with immediate lead flow while the organic foundation builds. A digital marketing company Arlington partner that runs both channels together consistently outperforms one that treats them as separate projects.</p>

<h4>Ecommerce and Retail</h4>
<p>Product-led businesses need more than traffic. They need conversion-focused sites, category architecture that ranks, and paid campaigns with clear acquisition targets.</p>
<p>For those clients, we work first as a web development company Arlington partner, building the technical foundation, then layer on paid and organic growth. Returns are usually visible within weeks when the foundation is solid, and a digital marketing company Arlington team that skips that step tends to plateau fast.</p>

<h4>Professional Services and B2B</h4>
<p>Firms selling to other businesses face a longer buying cycle. Content, LinkedIn, and account-based marketing do more work here than broad paid campaigns.</p>
<p>For B2B clients, we often operate as a branding agency Arlington partner alongside demand generation, because messaging and market position usually matter as much as the channel mix. A digital marketing company Arlington practice that leads with channels before positioning tends to produce activity without pipeline.</p>

<h4>Startups and Product Companies</h4>
<p>Early-stage companies sometimes need more than marketing. They need product work. Our software development company Arlington capability covers custom builds, integrations, and platforms that support the strategy rather than sitting apart from it.</p>

<h3>How to Evaluate a Partner</h3>
<p>Most businesses evaluating agencies ask the wrong questions. Rankings, service lists, and case study screenshots don't tell you much about how an agency will perform on your account.</p>
<p>Better questions:</p>
<ul>
    <li>What would you measure in the first 30 days?</li>
    <li>What happens in month two if the first channel doesn't work?</li>
    <li>Who actually runs the account? What's the exit clause?</li>
</ul>
<p>A digital agency Arlington worth hiring answers all four without hesitating.</p>

<h3>How an Engagement Typically Runs</h3>
<p>Every CoreUnity engagement moves through four stages.</p>
<ul>
    <li><strong>Discovery and audit</strong> — We review your current marketing, competitors, and market position before proposing anything.</li>
    <li><strong>Strategy and planning</strong> — Channel mix, target metrics, and timeline are set before campaigns go live.</li>
    <li><strong>Execution and launch</strong> — Campaigns, content, and creative assets are deployed across agreed channels.</li>
    <li><strong>Optimisation and reporting</strong> — Weekly reviews for paid, monthly for organic, quarterly for strategy.</li>
</ul>
<p>As a digital agency Arlington businesses stay with long-term, we operate month-to-month. Clients stay because the work performs, not because they're locked in.</p>

<h3>Our Core Expertise</h3>
<p>Our work spans a wide range of sectors. Each has different search behavior, sales cycles, and competitive dynamics.</p>
<ul>
    <li>Healthcare — clinics, dental, specialists</li>
    <li>Manufacturing — B2B and industrial</li>
    <li>Education — private schools, training institutes</li>
    <li>Hospitality — restaurants, hotels, venues</li>
    <li>Retail and ecommerce</li>
    <li>Professional services — legal, accounting, consulting</li>
    <li>Construction and trades</li>
    <li>Technology — SaaS, platforms, startups</li>
</ul>
<p>Every industry gets the same process, adjusted for how customers in that sector search, compare, and buy.</p>

<h3>Geographic Coverage</h3>
<p>We work with businesses across Arlington and the wider DFW metro: Mansfield, Grand Prairie, Kennedale, Pantego, Dalworthington Gardens, Fort Worth, and Dallas.</p>
<p>For clients outside Texas, our process runs the same way with overlapping hours. Local SEO matters more in some regions than others, and the mix shifts accordingly. A web development agency Arlington partner that operates nationally keeps the same standards regardless of market.</p>

<h3>Common Mistakes We See</h3>
<p>Businesses across the metro repeat the same errors when they handle marketing without a partner.</p>
<ul>
    <li>Chasing rankings without conversion data</li>
    <li>Running paid and organic as separate projects</li>
    <li>Rebuilding a website without fixing the underlying positioning</li>
    <li>Measuring activity instead of outcomes</li>
</ul>
<p>Avoiding these is what separates a digital marketing company Arlington partner from an agency that reports activity without changing the numbers.</p>

<h3>Getting Started</h3>
<p>If you're exploring what's possible, the next step is a conversation rather than a pitch. We'll review your current marketing, identify where the biggest opportunity sits, and tell you what we'd change first.</p>
<p>Every engagement starts with that audit, because the diagnosis determines the strategy. Whether you need an SEO agency Arlington for one channel or a digital agency Arlington team for a full rebuild, the process starts the same way. That's the standard every digital marketing company Arlington partner should be held to.</p>
<p><strong>Book a free marketing audit and we'll show you where the gaps are.</strong></p>
HTML;

        $payload = [
            'title' => 'Lahore',
            'slug' => 'lahore',
            'status' => 'public',
            'meta_title' => 'Digital Marketing Company Arlington: CoreUnity Solutions',
            'meta_description' => 'CoreUnity is a digital marketing company Arlington businesses trust for SEO, PPC, web development, and branding.',
            'hero' => json_encode([
                'is_active' => true,
                'title' => 'Arlington Digital Marketing Agency',
                'short_content' => '<p>Arlington businesses compete for attention in a market that spans two major metros. Whether you run a clinic near the stadium district or a manufacturing operation off I-20, customers are searching before they call. As a digital marketing company Arlington teams bring in for growth, CoreUnity Solutions builds the search, paid, and web systems that put you in front of those customers and converts them once they land.</p>',
                'long_content' => '<p>Need an SEO agency Arlington can rely on? A PPC agency Arlington partner? A web development agency Arlington team that ships on schedule? We scale the engagement to match.</p>'
                    . '<p>The city supports a broad mix of industries including healthcare, manufacturing, education, hospitality, retail, and professional services alongside major draws like AT&amp;T Stadium, Globe Life Field, Six Flags Over Texas, and UT Arlington.</p>'
                    . '<p>That range means the marketing approach has to fit the business, not the other way around. Our digital agency Arlington practice brings 15+ years of experience across all of it, with capabilities spanning SEO, paid media, social, branding, and custom software development.</p>'
                    . "<p>What separates us from larger agencies isn't a longer service list. It's that you get the same data-driven strategy and technical depth without the enterprise price tag or the rigid contract structure.</p>"
                    . '<p>If your goals shift mid-engagement, the plan shifts with them. Whether you start with one service or a full program, the work scales as the business does.</p>'
                    . '<p><strong>15+</strong> years in business<br><strong>93%</strong> client retention<br><strong>5x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search in Arlington</p>',
            ]),
            'cta' => json_encode([
                'is_active' => true,
                'badge' => 'FREE PROPOSAL',
                'title' => 'Ready to elevate your business?',
                'description' => "Get a free proposal for <strong>CoreUnity's</strong> marketing services.",
                'button_text' => 'GET ACTIONABLE INSIGHTS',
                'button_link' => '#proposal-form',
                'phone_text' => 'Call +971 50 555 9646',
                'pattern_image' => 'bg-footer.png',
            ]),
            'review_strip' => json_encode([
                'is_active' => true,
                'items' => [
                    ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                    ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                    ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                ],
            ]),
            'tools' => json_encode([
                'is_active' => true,
                'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Agency Arlington Campaign',
                'subtitle' => 'Built to make marketing measurable, not just visible',
                'description' => "CoreUnity's internal systems give clients a clearer view of campaign performance. As a digital marketing company Arlington businesses rely on, we keep data accessible and connected to active campaigns, so decisions get made on evidence rather than instinct.",
                'advantage_label' => 'The CoreUnity advantage',
                'heading' => 'Four systems. <span style="color: #BE1C2A">One sharper</span> view of growth.',
                'side_text' => 'From the first audit to ongoing reporting, AI visibility, and local marketing, the CoreUnity suite turns scattered signals into practical next steps.',
                'cards' => [
                    [
                        'label' => 'DIAGNOSE',
                        'title' => 'CoreUnity Audit',
                        'description' => 'A full marketing health assessment that scores your site across 140+ checkpoints, surfaces the gaps costing you traffic, and prioritises what to fix first based on impact rather than ease.',
                        'footer_text' => 'Know what to fix first',
                    ],
                    [
                        'label' => 'REPORT',
                        'title' => 'CoreUnity Dashboard',
                        'description' => 'A single reporting view that pulls campaign data from every channel into one live dashboard. Performance updates as it happens, and results are presented in plain language rather than metric dumps.',
                        'footer_text' => 'See every channel in one place',
                    ],
                    [
                        'label' => 'OPTIMIZE',
                        'title' => 'CoreUnity Intelligence',
                        'description' => 'A toolset built for AI search. It tracks how your brand appears across ChatGPT, Gemini, and AI Overviews, then flags the pages and sources most likely to earn citations.',
                        'footer_text' => 'Build AI search visibility',
                    ],
                    [
                        'label' => 'GROW LOCAL',
                        'title' => 'CoreUnity Local',
                        'description' => 'Pay-for-performance software that handles online reputation, local SEO, SMS follow-up, and listings management. Built for businesses that need to own their map pack.',
                        'footer_text' => 'Turn local presence into leads',
                    ],
                ],
            ]),
            'services' => json_encode([
                'is_active' => true,
                'title' => 'Arlington Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                'subtitle' => 'Strategies That Move Leads, Revenue, and Market Share',
                'cards' => [
                    [
                        'title' => 'Search Engine Optimization (SEO)',
                        'description' => 'Your customers are already searching. The question is whether they find you or your competitor. As a Search Engine Optimization agency that businesses in Arlington can fully rely on, CoreUnity fixes the technical foundation first, including site speed, crawlability, indexation, then builds content around the terms that actually bring buyers.',
                    ],
                    [
                        'title' => 'Web Design & Development',
                        'description' => "If your site takes more than three seconds to load, you're losing customers before they see it. Our web development company builds fast, conversion-driven sites with clean code and design systems that scale in Arlington. Our software development company covers custom builds, integrations, and platforms that hold up in Arlington.",
                    ],
                    [
                        'title' => 'Social Media Marketing',
                        'description' => 'Social media works when it has a job. You only need to pick one primary goal and the content follows. In Arlington, we build platform-specific strategies, run paid and organic in parallel, and report on enquiries rather than likes through our expert social media marketing.',
                    ],
                    [
                        'title' => 'Pay-Per-Click (PPC)',
                        'description' => 'Paid search and paid social are where you see results first, but only when the account is structured properly. As a leading Pay-Per-Click (PPC) agency that businesses in Arlington rely on, CoreUnity builds campaigns around buyer intent and shifts budget toward the ad sets producing qualified leads.',
                    ],
                    [
                        'title' => 'Online Reputation Management',
                        'description' => 'Your reputation shows up before your website does. Online reputation management works differently in Arlington, because customers check three or four review platforms before they call. CoreUnity monitors feedback across Google, Yelp, and industry platforms, generates new reviews through automated flows, and responds within hours.',
                    ],
                    [
                        'title' => 'Content Writing',
                        'description' => "Content writing for a business in Arlington shouldn't read like it was written for anywhere else. Our branding agency in Arlington shapes web copy, blog posts, downloadable guides, and social content around your voice, so search traffic turns into enquiries rather than bounce. Every piece is built for both organic search and AI citation.",
                    ],
                    [
                        'title' => 'Video Production',
                        'description' => "Of all the formats available, video production delivers the most attention, and in Arlington that's especially true when the work is produced with intent. From promotional films and customer testimonials to brand stories and social clips, our production team handles scripting, shooting, editing, and distribution.",
                    ],
                    [
                        'title' => 'Conversion Rate Optimization',
                        'description' => 'Most sites lose visitors between the landing page and the form, and conversion rate optimization is the fix. For businesses in Arlington, that work starts with analyzing user behavior and identifying every drop-off point. As a digital agency CoreUnity refines every path from visit to enquiry in Arlington.',
                    ],
                    [
                        'title' => 'AI SEO',
                        'description' => "Most businesses in Arlington haven't optimized for AI search yet. Our web development agency builds the technical foundation that AI engines actually read: structured data, entity markup, and clean architecture. AI SEO isn't a separate service by us in Arlington; it's how modern search visibility is built.",
                    ],
                ],
            ]),
            'why_choose' => json_encode([
                'is_active' => true,
                'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                'subtitle' => 'Boost Your Revenue Growth Rate and Achieve Online Success',
                'description' => '<strong>CoreUnity</strong> is a full-service digital marketing company Arlington businesses rely on for measurable growth. We help brands increase lead volume, improve conversion rates, and cut wasted ad spend, with the work tracked against outcomes rather than activity. Discover the benefits of partnering with our Arlington digital marketing team:',
                'button_text' => 'Build my Digital Success',
                'button_link' => '#proposal-form',
                'cards' => [
                    [
                        'title' => 'Evidence Before Execution',
                        'description' => 'Every decision comes from what your market, competitors, and customers actually show, not what a template assumes. As an SEO agency Arlington partner, we build strategy after diagnosis, not before, because the channel mix should follow the evidence.',
                    ],
                    [
                        'title' => 'Sector-Specific Insight',
                        'description' => "Healthcare, retail, professional services, manufacturing, hospitality – we've worked across all of them in the DFW metro. A PPC agency Arlington practice that understands your industry will always outperform a generalist running the same playbook.",
                    ],
                    [
                        'title' => 'Month-to-Month Only',
                        'description' => 'Every engagement runs month-to-month. Scale up during peak seasons, shift focus mid-campaign, or pause spend as priorities change. Our digital agency Arlington clients stay because the work performs, not because an agreement forces them to.',
                    ],
                    [
                        'title' => 'Human-Driven AI',
                        'description' => "We use AI for testing, reporting, and speed. Then our team reads the data and decides what to do next. A web development agency Arlington practice that skips the second step produces campaigns that look optimized on paper and don't convert in practice.",
                    ],
                    [
                        'title' => 'Cross-Industry Range',
                        'description' => "We've built campaigns for single-location startups and multi-market operations alike. A branding agency Arlington partner with that range executes with sharper insight than one locked into a single vertical, because patterns repeat across sectors.",
                    ],
                    [
                        'title' => 'Pricing That Scales',
                        'description' => 'Rates reflect your goals and financial capacity, not a fixed retainer template. Whether you need a web development company Arlington for one project or a software development company Arlington team for a full platform build, the engagement scales as the business does.',
                    ],
                ],
            ]),
            'long_content' => json_encode([
                'is_active' => true,
                'content' => $longContentHtml,
            ]),
            'faqs' => json_encode([
                'is_active' => true,
                'title' => 'Everything you need to know about CoreUnity Solutions',
                'description' => 'Answers to the questions we hear most from Arlington businesses exploring a digital marketing partner, from how engagements work to what to measure, how long results take, and what to check before you commit.',
                'items' => [
                    [
                        'question' => 'What does a digital marketing company in Arlington actually do?',
                        'answer' => 'A digital marketing company Arlington businesses hire handles search visibility, paid advertising, web development, and branding, usually as an integrated strategy rather than disconnected services. That covers SEO, PPC, social media, content, and site builds, all measured against outcomes like leads, bookings, and revenue.',
                    ],
                    [
                        'question' => 'How do I choose the right SEO agency in Arlington?',
                        'answer' => "Ask how they'd approach a site that ranks for its brand terms but poorly for everything else. An SEO agency Arlington worth hiring will talk about technical foundations, indexation, and internal linking before talking about content calendars. Specific answers separate real expertise from resold audit tools.",
                    ],
                    [
                        'question' => "What's the difference between a digital agency in Arlington and a freelancer?",
                        'answer' => 'A digital agency Arlington businesses work with runs multiple disciplines under one roof including SEO, paid, web, and branding, with coordination between them. A freelancer usually specialises in one. For a single channel, a freelancer works. For a full growth strategy, an agency is usually cheaper and faster.',
                    ],
                    [
                        'question' => 'How much should a PPC agency in Arlington charge?',
                        'answer' => 'Most PPC agency Arlington engagements sit between a few thousand and several thousand dollars per month, plus ad spend. Pricing depends on account complexity, number of platforms, and how much creative work is included. We quote per project after an audit, not before.',
                    ],
                    [
                        'question' => 'When does a business need a web development company in Arlington?',
                        'answer' => "When the site is slow, hard to update, or losing visitors before they convert. A web development company Arlington team fixes those problems at the code level rather than designing around them. If your current site takes more than three seconds to load on mobile, that's usually the first sign.",
                    ],
                    [
                        'question' => 'What does a branding agency in Arlington actually deliver?',
                        'answer' => 'A branding agency Arlington practice delivers positioning, messaging, logo systems, colour palettes, typography, and brand guidelines. The strategy comes before the visuals. Without clear positioning, the design has nothing to express and tends to date within a couple of years.',
                    ],
                    [
                        'question' => 'Do I need a software development company in Arlington for custom work?',
                        'answer' => 'If your marketing needs a custom platform, booking system, or CRM integration, yes. A software development company Arlington team builds the systems that sit underneath the campaigns. For most businesses, that means integrations rather than full product builds.',
                    ],
                    [
                        'question' => 'How is a web development agency in Arlington different from a designer?',
                        'answer' => "A designer creates the visual layer. A web development agency Arlington team builds the technical foundation underneath, like performance, security, accessibility, integrations. The two work together, but the skillsets don't overlap. Most agencies that offer both have separate teams for each.",
                    ],
                    [
                        'question' => 'How long before I see results from digital marketing in Arlington?',
                        'answer' => 'Paid campaigns can generate leads within weeks. SEO typically shows meaningful traction in three to six months, with compounding returns after that. Full website rebuilds run eight to twelve weeks. Your free audit will give you a realistic timeline based on your market and competition.',
                    ],
                    [
                        'question' => 'How do I choose a digital marketing company in Arlington?',
                        'answer' => "Ask three things: what would you measure in the first 30 days, what happens in month two if the first channel doesn't work, and can you show a client whose numbers I can verify. A digital marketing company Arlington worth hiring answers all three without hesitating.",
                    ],
                ],
            ]),
            'updated_at' => $now,
        ];

        $existing = DB::table('city_pages')
            ->where('slug', 'lahore')
            ->orWhere('slug', 'lahor')
            ->first();

        if ($existing) {
            DB::table('city_pages')
                ->where('id', $existing->id)
                ->update($payload);
        } else {
            DB::table('city_pages')->insert(array_merge($payload, [
                'created_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        // Content update migration — non-destructive on rollback.
    }
};

