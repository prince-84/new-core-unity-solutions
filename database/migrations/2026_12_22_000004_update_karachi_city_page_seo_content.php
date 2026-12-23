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
<h2>Marketing a Business in New York City: An Honest Look at What Works</h2>
<p>New York does not reward the same marketing playbook that works elsewhere. Five boroughs, roughly 200 languages, and millions of businesses competing for the same attention. Getting found here takes more than a good website and a few ads.</p>
<p>CoreUnity Solutions works with businesses across all five boroughs as a digital agency NYC companies rely on. We handle search, paid media, web design, and branding, with one rule that guides every engagement: if the numbers don't move, the work hasn't worked.</p>

<h3>Why NYC Is Its Own Marketing Problem</h3>
<p>The density cuts both ways. Manhattan has more buyers within a two-mile radius than most states have in total. It also has more competitors fighting for the same search terms.</p>
<p>What works in Arlington or Dallas rarely transfers here. A digital agency NYC practice has to account for borough-level search behavior, review platforms that vary by neighborhood, and multilingual audiences that most single-market agencies never encounter. A digital marketing company NYC partner that treats the city as one market will underperform. The strategy has to be built block by block.</p>

<h3>Breaking the City Down</h3>
<p>Each borough runs on different rules.</p>
<p>Manhattan buyers research more before contacting. Professional services, finance, and hospitality compete at a level that pushes ad costs well above national averages.</p>
<p>Brooklyn buyers respond to local signals and community presence. Retail, food, and creative services thrive when the marketing feels neighborhood-specific rather than citywide. A digital agency NYC team that treats Brooklyn like Manhattan will miss both audiences.</p>
<p>Queens runs on multilingual discovery. A social media marketing agency New York City practice that only produces English-language content misses a large share of the addressable market here.</p>
<p>The Bronx and Staten Island often offer lower competition and faster ranking gains for local service businesses, because most agencies ignore them. Any digital agency New York City partner worth hiring will tell you that before you sign.</p>

<h3>What Actually Moves the Needle</h3>
<p>Three things matter more than anything else in this market.</p>
<p>Search visibility at the neighborhood level. A SEO services New York City engagement that ranks for "near me" queries and borough-specific terms will outperform one chasing citywide head terms.</p>
<p>Conversion paths built for mobile. Most New York buyers research on a phone while moving. If the site takes more than three seconds to load, the visit is over before it starts. That's why we treat web design agency New York City work as a performance project, not a design one.</p>
<p>Messaging that matches the buyer. A branding agency New York City partner that gets positioning right will make every channel downstream work harder. When positioning is vague, no amount of ad spend fixes it.</p>
<p>A digital agency NYC practice that ignores any of the three is leaving results on the table.</p>

<h3>What Most Agencies Get Wrong</h3>
<p>The same mistakes repeat across the market.</p>
<ul>
    <li>Treating the five boroughs as one market. The targeting, the messaging, and the review platforms all differ.</li>
    <li>Measuring activity instead of outcomes. Impressions and clicks are easy to inflate. Revenue is not.</li>
    <li>Running paid and organic as separate projects. When they target different terms, the budget fights itself.</li>
    <li>Skipping the audit. A strategy built before diagnosis is a guess with a budget attached.</li>
</ul>
<p>A digital agency NYC worth hiring will ask about all four before proposing anything.</p>

<h3>Choosing the Right Partner</h3>
<p>Ask three questions:</p>
<ul>
    <li>What would you measure in the first thirty days?</li>
    <li>What happens in month two if the first channel doesn't work?</li>
    <li>Can you show a client whose numbers I can verify?</li>
</ul>
<p>A digital marketing company NYC partner with real answers will respond without hesitation. Vague answers are a warning sign regardless of how impressive the portfolio looks. The best digital agency NYC partner answers those questions in the first call, not after the contract is signed.</p>

<h3>How We Work</h3>
<p>Every engagement runs month-to-month. Clients stay because the work performs, not because a contract holds them in place.</p>
<p>We start with a full audit of your current marketing, competitors, and market position. From there, we build the channel mix around what your business actually needs, then adjust as the data comes in. That process runs the same whether you're working with a digital agency NYC team for one channel or across every channel.</p>

<h3>Getting Started</h3>
<p>If you're exploring what's possible, the next step is a conversation, not a pitch.</p>
<p>We'll review your current setup, identify where the biggest opportunity sits, and tell you what we'd change first. That diagnosis is the same whether you need a digital marketing agency New York City partner for one channel or a full program across every channel. When a digital agency NYC team leads with a diagnosis rather than a proposal, the pitch stops feeling like a pitch. Book a free marketing audit and we'll show you where the gaps are. Any digital agency NYC worth its retainer will do the same.</p>
HTML;

        $payload = [
            'title' => 'Karachi',
            'slug' => 'karachi',
            'status' => 'public',
            'meta_title' => 'Digital Agency NYC: CoreUnity Solutions',
            'meta_description' => 'CoreUnity is a digital agency NYC businesses trust for SEO, PPC, web design, and branding.',
            'hero' => json_encode([
                'is_active' => true,
                'title' => 'Leading Digital Agency NYC',
                'short_content' => '<p>Five boroughs, one of the most competitive marketing landscapes on earth. Whether you run a boutique firm in SoHo or a multi-location operation in Long Island City, the search starts well before the call. As a digital agency NYC businesses trust with growth, CoreUnity Solutions builds the channels that reach those buyers and turn them into customers.</p>',
                'long_content' => '<p>Looking for SEO services New York City businesses actually rank with? A social media marketing agency New York City team that runs paid and organic together? A web design agency New York City practice that ships on schedule? We scale the engagement to match.</p>'
                    . '<p>The city runs on finance, media, tech, healthcare, hospitality, retail, and professional services, layered alongside landmarks like the Empire State Building, Central Park, Times Square, and the Brooklyn Bridge.</p>'
                    . '<p>That range means strategy has to fit the borough, the vertical, and the buyer. Our digital agency New York City practice brings 15+ years across all of it, with capabilities spanning search, paid media, social, branding, and custom platforms.</p>'
                    . "<p>What separates us from larger shops isn't a longer deliverable list. It's that you get the same analytical rigour and technical depth they bill for, without the enterprise retainer or the annual lock-in.</p>"
                    . '<p>When priorities change, the plan moves with them. Start with one channel or a full program. Either way, the work scales with the business.</p>'
                    . '<p><strong>15+</strong> years in business<br><strong>97%</strong> client retention<br><strong>8x</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search in NYC</p>',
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
                    ['value' => '180+', 'label' => 'Google reviews', 'show_stars' => false],
                    ['value' => '120+', 'label' => 'Clutch reviews', 'show_stars' => false],
                    ['value' => '540+', 'label' => 'client reviews', 'show_stars' => true],
                ],
            ]),
            'tools' => json_encode([
                'is_active' => true,
                'title' => '<span style="color: #BE1C2A">The Systems Behind Every CoreUnity</span><br>Digital Agency NYC Campaign',
                'subtitle' => 'Built to make marketing measurable, not just visible',
                'description' => 'Every campaign sits on systems clients can see into. As a digital marketing company NYC businesses turn to and a digital agency NYC partner, we keep data accessible and connected, so decisions come from evidence.',
                'advantage_label' => 'The CoreUnity advantage',
                'heading' => 'Four systems. <span style="color: #BE1C2A">One clearer</span> picture.',
                'side_text' => 'These tools run underneath every engagement, whether you came to us for social media marketing agency New York City campaigns, branding agency New York City work, or any other service.',
                'cards' => [
                    [
                        'label' => 'DIAGNOSE',
                        'title' => 'CoreUnity Audit',
                        'description' => 'An audit built by our SEO services New York City team that scores your site across 140+ points, highlights the gaps costing you traffic, and ranks what to fix first by impact rather than effort.',
                        'footer_text' => 'Know what to fix first',
                    ],
                    [
                        'label' => 'REPORT',
                        'title' => 'CoreUnity Dashboard',
                        'description' => 'One reporting dashboard that gathers data from every active channel in real time. Performance updates as it happens, and results come back in plain language rather than metric dumps.',
                        'footer_text' => 'See every channel in one place',
                    ],
                    [
                        'label' => 'OPTIMIZE',
                        'title' => 'CoreUnity Intelligence',
                        'description' => 'Built by our web design agency New York City team. Tracks how your brand shows up across ChatGPT, Gemini, and AI Overviews, then flags sources likely to earn citations.',
                        'footer_text' => 'Build AI search visibility',
                    ],
                    [
                        'label' => 'GROW LOCAL',
                        'title' => 'CoreUnity Local',
                        'description' => 'Performance-based software covering reputation, local search, SMS follow-up, and listings, built by our digital marketing agency New York City team. Own your borough-level map pack.',
                        'footer_text' => 'Turn local presence into leads',
                    ],
                ],
            ]),
            'services' => json_encode([
                'is_active' => true,
                'title' => 'Digital Marketing Company<br><span style="color: #BE1C2A">NYC Services</span>',
                'subtitle' => 'NYC Digital Marketing Services From a Digital Agency NYC Businesses Trust',
                'cards' => [
                    [
                        'title' => 'Search Engine Optimization (SEO)',
                        'description' => 'Ranking in New York means competing against established brands, which is why we start with the technical foundation before touching content. As a Search Engine Optimization partner for businesses in NYC, CoreUnity fixes speed, crawlability, and indexation first, then builds content around the terms that bring buyers.',
                    ],
                    [
                        'title' => 'Web Design and Development',
                        'description' => 'If your site loads slowly on mobile, New York buyers have already moved on before they see your offer, which is why every build we ship starts with performance. Our web development team builds fast, conversion-driven sites for businesses in NYC, with clean code and systems that scale.',
                    ],
                    [
                        'title' => 'Social Media Marketing',
                        'description' => 'Instagram rewards video, LinkedIn rewards expertise, and treating them the same is why most social accounts underperform. Through social media marketing, we build a separate strategy for each, run paid and organic in parallel for businesses in NYC, and report on enquiries, not likes.',
                    ],
                    [
                        'title' => 'Pay-Per-Click (PPC)',
                        'description' => "Most PPC accounts waste a fifth of their budget on search terms that never convert, and the fix isn't more spend. As a Pay-Per-Click agency businesses in NYC rely on, CoreUnity rebuilds the account around buyer intent and shifts budget toward what produces qualified leads.",
                    ],
                    [
                        'title' => 'Online Reputation Management',
                        'description' => 'Before a New York buyer calls, they check Google, Yelp, and at least one industry platform, and what they find shapes whether they reach out at all. Online reputation management works differently here, so CoreUnity monitors feedback across every platform, generates reviews, and responds within hours.',
                    ],
                    [
                        'title' => 'Content Writing in NYC',
                        'description' => "Content for a New York audience has to earn attention quickly, because readers decide in seconds whether it's worth their time. Content writing for businesses in NYC starts with your voice, so our branding team shapes copy, blogs, and guides that turn search traffic into enquiries.",
                    ],
                    [
                        'title' => 'Video Production',
                        'description' => 'Video is the format audiences actually finish, which matters more in New York than reach, because attention here is the scarcest resource. Our video production team handles scripting, shooting, editing, and distribution for businesses in NYC.',
                    ],
                    [
                        'title' => 'Conversion Rate Optimization',
                        'description' => 'Traffic that never converts is the most expensive thing in marketing, and most New York sites lose visitors somewhere between the landing page and the form. Conversion rate optimization closes that gap, and for businesses in NYC, we find where people drop off and rebuild the path.',
                    ],
                    [
                        'title' => 'AI SEO',
                        'description' => 'Search is splitting into two systems, one that returns links and one that returns answers, and showing up in the second takes a different foundation. AI SEO is how you get there, and for businesses in NYC, our development team builds what AI engines actually read.',
                    ],
                ],
            ]),
            'why_choose' => json_encode([
                'is_active' => true,
                'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                'subtitle' => 'Raise Your Revenue Ceiling and Own Your Market',
                'description' => "<strong>CoreUnity</strong> is a full-service digital marketing agency New York City businesses partner with for measurable growth. We help brands expand lead volume, improve conversion rates, and reduce wasted spend, with everything tracked against outcomes rather than activity. Here's what our digital agency NYC team delivers:",
                'button_text' => 'Build my Digital Success',
                'button_link' => '#proposal-form',
                'cards' => [
                    [
                        'title' => 'Diagnosis Before Direction',
                        'description' => 'Strategy starts with your market, competitors, and customer behavior, not with a template. We map the terrain first. As an SEO services New York City partner, we run the audit before proposing the channel mix.',
                    ],
                    [
                        'title' => 'Borough-Level Fluency',
                        'description' => "Manhattan buyers don't search the way Brooklyn buyers do, and Queens behaves differently again. A social media marketing agency New York City practice that ignores those differences runs one campaign across five markets.",
                    ],
                    [
                        'title' => 'Rolling Engagements Only',
                        'description' => 'Every partnership runs month-to-month. Ramp up for seasonal pushes, redirect focus mid-quarter, or pause spend as priorities shift. Our digital agency New York City clients stay because the work earns it, not because of a contract.',
                    ],
                    [
                        'title' => 'Automation That Supports Judgment',
                        'description' => 'We use AI for testing, reporting, and pace. Then the team reads the output and makes the call. A practice that stops at step one ships campaigns that score well on paper and stall once they meet real users.',
                    ],
                    [
                        'title' => 'Range That Compounds',
                        'description' => "We've worked with single-location shops and multi-market operators across the five boroughs. A branding agency New York City partner and digital marketing company NYC resource with that spread recognises patterns a vertical-locked agency never would.",
                    ],
                    [
                        'title' => 'Pricing That Moves With You',
                        'description' => 'Rates reflect your goals and capacity, not a fixed retainer sheet. Whether you bring us in as a web design agency New York City team for one build or a full program, the engagement scales as the business does.',
                    ],
                ],
            ]),
            'long_content' => json_encode([
                'is_active' => true,
                'content' => $longContentHtml,
            ]),
            'faqs' => json_encode([
                'is_active' => true,
                'title' => 'Everything You Need to Know About CoreUnity Solutions',
                'description' => 'Answers to the questions we hear most from New York City businesses exploring a digital marketing partner, from how engagements work to what to measure, how long results take, and what to check before you commit.',
                'items' => [
                    [
                        'question' => 'What does a digital agency NYC actually do?',
                        'answer' => 'A digital agency NYC businesses hire handles search visibility, paid advertising, web design, and branding as one integrated strategy. That covers SEO, PPC, social, content, and site builds, all measured against leads and revenue rather than impressions.',
                    ],
                    [
                        'question' => 'How do I choose the right SEO services in New York City?',
                        'answer' => "Ask how they'd approach a site that ranks for its brand terms but poorly for everything else. Strong SEO services New York City providers talk about crawlability, indexation, and internal linking before proposing a content calendar.",
                    ],
                    [
                        'question' => "What's the difference between a digital agency New York City and a freelancer?",
                        'answer' => 'A digital agency New York City business runs multiple disciplines under one roof with coordination between them. A freelancer usually handles one. For a single channel, a freelancer works. For growth across channels, an agency is usually faster.',
                    ],
                    [
                        'question' => 'How much should a social media marketing agency New York City charge?',
                        'answer' => 'Most social media marketing agency New York City engagements sit between a few thousand and several thousand dollars monthly, plus ad spend. Pricing depends on platform count, content volume, and whether paid campaigns are included. We quote after an audit.',
                    ],
                    [
                        'question' => 'When does a business need a web design agency New York City?',
                        'answer' => 'When the site loads slowly, hides the offer on mobile, or loses visitors between the landing page and the form. A web design agency New York City team fixes those problems at the design and code level rather than working around them.',
                    ],
                    [
                        'question' => 'What does a branding agency New York City deliver?',
                        'answer' => 'A branding agency New York City practice delivers positioning, messaging, logo systems, colour palettes, typography, and brand guidelines. Strategy comes first. Without clear positioning, the design has nothing to express and tends to date quickly.',
                    ],
                    [
                        'question' => 'How long before I see results from a digital agency NYC?',
                        'answer' => 'Paid campaigns generate leads within weeks. SEO typically shows meaningful traction in three to six months, with compounding returns after that. Full website rebuilds run eight to twelve weeks. Your free audit will give you a realistic timeline.',
                    ],
                    [
                        'question' => 'How do I choose a digital marketing company NYC?',
                        'answer' => "Ask three things. What would you measure in the first 30 days? What happens in month two if the first channel doesn't work? Can you show a client whose numbers I can verify? A digital marketing company NYC worth hiring answers all three without hesitating.",
                    ],
                    [
                        'question' => 'What makes marketing in New York different from other cities?',
                        'answer' => 'Buyers research more, compare faster, and check more review platforms before calling. Density means more competitors chase the same terms. That makes positioning and conversion rate optimisation more important than pure visibility for any digital agency NYC practice.',
                    ],
                    [
                        'question' => 'Do you work with businesses outside New York City?',
                        'answer' => 'Yes. Our digital marketing agency New York City and regional teams follow the same process with overlapping hours. The signals that drive growth are consistent across markets. What changes is the competitive landscape and the platforms that matter most regionally.',
                    ],
                ],
            ]),
            'updated_at' => $now,
        ];

        $existing = DB::table('city_pages')->where('slug', 'karachi')->first();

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

