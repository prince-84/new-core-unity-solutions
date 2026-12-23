<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Home page "Long Content" section (editorial SEO content below the
 * blog section, before FAQs). Edited from Pages > Home > Long Content.
 * Only the Home page reads this record; other pages that include the
 * shared partial keep showing the exact default texts below.
 */
class LongContentSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'blocks',
        'content',
        'is_active',
    ];

    protected $casts = [
        'blocks' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Exact current UI content, used as CMS defaults and as the
     * rendering fallback when no record/blocks exist yet.
     */
    public static function defaultBlocks(): array
    {
        return [
            [
                'heading' => "Off-Plan Properties in Dubai",
                'body' => "Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate, largely because it combines the lowest entry price, instalment-based payments during construction, and strong potential for capital appreciation by the time the project is handed over.\n\nOffplans.com lists more than 2,000 live off-plan projects from Dubai's leading developers, complete with verified pricing, detailed payment plans, and floor plans, giving investors a single, reliable source to research and compare opportunities across the city.\n\nIf you are new to off-plan investing, we recommend starting with our complete Off-Plan Dubai Guide, browsing our curated list of off-plan projects in Dubai and off-plan apartments in Dubai, comparing payment plans across developers, or exploring the full catalogue of live off-plan projects currently on the market.",
                'list_style' => "none",
                'list_items' => [

                ],
                'closing_text' => "",
            ],
            [
                'heading' => "Why Buy Off-Plan Property in Dubai?",
                'body' => "Off-plan is the preferred entry point for most investors because it brings together several distinct advantages in a single transaction:",
                'list_style' => "bullets",
                'list_items' => [
                    [
                        'bold_text' => "Lower entry price.",
                        'text' => "Off-plan units are typically priced below comparable ready properties, since developers offer launch-stage pricing to attract early buyers.",
                    ],
                    [
                        'bold_text' => "Staged payments.",
                        'text' => "Rather than paying the full purchase price upfront, buyers pay in instalments spread across the construction period, keeping capital available for other investments.",
                    ],
                    [
                        'bold_text' => "Favourable tax environment.",
                        'text' => "Dubai imposes no annual property tax, no tax on rental income, and no capital gains tax, allowing investors to retain a greater share of their returns.",
                    ],
                    [
                        'bold_text' => "Golden Visa eligibility.",
                        'text' => "A property purchase of AED 2 million or more can qualify the buyer for a 10-year UAE Golden Visa, offering long-term residency benefits.",
                    ],
                    [
                        'bold_text' => "Escrow-protected payments.",
                        'text' => "Every off-plan payment is held in a government-regulated escrow account and released to the developer only once construction milestones have been independently certified, ensuring that funds are tied directly to verified progress on site.",
                    ],
                ],
                'closing_text' => "Together, these factors make off-plan property one of the most accessible and structurally protected ways to enter the Dubai real estate market, whether for personal use or investment purposes.",
            ],
            [
                'heading' => "How to Buy an Off-Plan Property in Dubai",
                'body' => "The purchasing process is transparent and well-regulated, and it is open to international buyers with no residency requirement. It generally follows five key stages:",
                'list_style' => "numbers",
                'list_items' => [
                    [
                        'bold_text' => "Shortlist and compare.",
                        'text' => "Identify suitable projects based on community, developer reputation, budget, and expected handover date, and compare the available payment plans.",
                    ],
                    [
                        'bold_text' => "Reserve the unit.",
                        'text' => "Pay a booking fee and sign the developer's reservation form to secure your chosen unit.",
                    ],
                    [
                        'bold_text' => "Sign the Sales & Purchase Agreement (SPA).",
                        'text' => "Formalise the purchase and pay the initial down payment, usually between 10% and 20% of the property value.",
                    ],
                    [
                        'bold_text' => "Register with the Dubai Land Department.",
                        'text' => "Pay the applicable registration fee and receive your Oqood, the interim title document confirming your ownership during the off-plan period.",
                    ],
                    [
                        'bold_text' => "Complete the payment plan and take handover.",
                        'text' => "Continue instalment payments through the construction period, then receive the finished unit along with the full title deed upon completion.",
                    ],
                ],
                'closing_text' => "",
            ],
            [
                'heading' => "Off-Plan vs. Ready Property in Dubai",
                'body' => "Both off-plan and ready properties have a place in a well-balanced investment strategy, and the right choice depends largely on an investor's goals and timeline.\n\nA ready property generates rental income immediately and allows buyers to inspect the exact unit before purchase, but it typically requires a larger upfront payment and comes at a higher overall price point. An off-plan property, by contrast, trades that immediate income for a lower entry cost, a longer and more manageable payment schedule, and the opportunity for the property's value to appreciate before the buyer even takes possession.\n\nMany experienced investors in Dubai use both strategies in tandem — allocating capital to off-plan projects to build a growing portfolio over time, while relying on ready units to maintain steady rental cash flow. We encourage you to browse our full range of off-plan projects to compare current prices, developers, and payment structures side by side.",
                'list_style' => "none",
                'list_items' => [

                ],
                'closing_text' => "",
            ],
            [
                'heading' => "Popular Off-Plan Areas in Dubai",
                'body' => "",
                'list_style' => "simple",
                'list_items' => [
                    [
                        'bold_text' => "",
                        'text' => "Dubai Marina",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Business Bay",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Downtown Dubai",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Dubai Creek Harbour",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Dubai Hills Estate",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Jumeirah Village Circle (JVC)",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Dubai South",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Palm Jumeirah",
                    ],
                ],
                'closing_text' => "",
            ],
            [
                'heading' => "Leading Off-Plan Developers in Dubai",
                'body' => "",
                'list_style' => "simple",
                'list_items' => [
                    [
                        'bold_text' => "",
                        'text' => "Emaar",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "DAMAC",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Sobha",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Binghatti",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Nakheel",
                    ],
                    [
                        'bold_text' => "",
                        'text' => "Danube",
                    ],
                ],
                'closing_text' => "",
            ],
        ];
    }

    /** Rich-editor HTML: saved content, else built from legacy blocks/defaults. */
    public function getContentHtmlAttribute(): string
    {
        if (! empty($this->content)) {
            return static::cleanPastedHtml($this->content);
        }
        if (! empty($this->blocks) && is_array($this->blocks)) {
            return static::blocksToHtml($this->blocks);
        }
        return static::defaultContentHtml();
    }

    /**
     * Strip pasted inline font-family / font-size / white-space / color clutter
     * and unwrap headings accidentally wrapping block elements (<p>, <ul>, <ol>).
     */
    public static function cleanPastedHtml(string $html): string
    {
        // Unwrap <h1..h6> that wraps <p>/<ul>/<ol> (caused by pasting from external sites)
        $html = preg_replace('/<h([1-6])\b[^>]*>\s*(?=<(?:p|ul|ol|div|h[1-6])\b)/i', '', $html);
        $html = preg_replace('/(<\/(?:p|ul|ol|div|h[1-6])>)\s*<\/h[1-6]>/i', '$1', $html);

        // Strip inline style attributes that override site typography/wrapping
        $html = preg_replace_callback('/\sstyle=(["\'])(.*?)\1/is', function ($m) {
            $cleaned = preg_replace(
                '/(?:font-family|font-size|font-weight|white-space|letter-spacing|line-height|color|scroll-margin-top|scrollbar-[a-z-]+|margin(?:-[a-z]+)?)\s*:[^;"]*(?:;|$)/i',
                '',
                $m[2]
            );
            $cleaned = trim((string) $cleaned, " \t\n\r\0\x0B;");
            return $cleaned !== '' ? ' style="' . $cleaned . '"' : '';
        }, $html);

        return trim((string) $html);
    }

    public static function defaultContentHtml(): string
    {
        return <<<'HTML'
<h2>Digital Marketing Company in Dubai</h2>
<p>Dubai is a tough market, and anyone who's tried to build a brand here knows it. It moves fast, every category is crowded, and the city is full of agencies promising page-one rankings that never quite arrive.</p>
<p>Standing out takes more than a service list. It takes a partner who understands how this city searches, buys, and makes decisions.</p>
<p>We're CoreUnity Solutions, a digital marketing company in Dubai, and for over a decade we've helped brands across the Emirates take scattered marketing efforts and turn them into one connected growth system. We don't build campaigns that spike and fade; we build systems that compound.</p>
<p>Most agencies sell tactics, but we build the engine underneath them.</p>

<h2>What "Full-Service" Really Means</h2>
<p>Every agency in Dubai calls itself full-service, which usually means they have a designer, a media buyer, and one person who knows SEO. That's fine as far as it goes, but it isn't really full-service. It's three freelancers sharing a logo.</p>
<p>Our version looks different. As a digital marketing agency UAE businesses rely on, we connect every channel to the next one. Your SEO feeds your content, which feeds your landing pages, which feed your paid campaigns. Those campaigns generate the data that loops back into your SEO.</p>
<p>Nothing works in isolation, which is the whole point. When your SEO team doesn't talk to your ads team, you end up paying for the gap in wasted budget, mixed messaging, and leads that never convert.</p>
<p>As a digital marketing company UAE clients trust, we built our entire model around closing those gaps. Being a digital marketing company in Dubai means seeing every day how much that alignment changes results.</p>

<h2>What We Do</h2>
<p>Four disciplines, each one designed to make the others stronger.</p>
<h3>SEO and CRO</h3>
<p>We're not chasing algorithms here, we're chasing buyers. That means technical audits, content built around real search intent, and conversion work that turns visitors into enquiries. Ranking is where the job starts, not where it ends.</p>
<h3>Performance marketing</h3>
<p>Your ad budget isn't a donation, and we treat it accordingly. We run Google, Meta, LinkedIn, and programmatic campaigns with one number that matters: profitable customer acquisition. Every dirham and dollar is tracked and optimised.</p>
<h3>Websites and branding</h3>
<p>Your website is either your hardest-working salesperson or dead weight. We build sites and identities that attract attention, hold it, and convert it.</p>
<h3>Social media and PR</h3>
<p>Presence without strategy is just noise. We build content calendars that start real conversations, grow communities that care, and position your brand as the authority in your space.</p>
<p>For clients comparing digital marketing services USA providers against regional options, our edge is simple. We combine global standards with local fluency, so we know how to win in Dubai and how to win in competitive Western markets.</p>

<h2>Who We Work With</h2>
<p>Not every client needs the same thing. A five-person startup in Dubai Internet City has different problems than a 200-person enterprise in Riyadh.</p>
<p>As a digital marketing agency for small businesses, we focus on whatever moves revenue fastest, usually local SEO, Google Ads, and a website that converts. We don't push bloated retainers or services you don't need yet.</p>
<p>As a digital marketing agency for startups, we focus on traction and story and building a presence that investors can see, customers can find, and competitors can't easily copy. Go-to-market systems that scale when the funding arrives.</p>
<p>For established brands, we work as an extension of your marketing team, handling strategy, execution, and reporting all under one roof.</p>

<h2>Our Work Goes Beyond Dubai</h2>
<p>We're based in Dubai, but our clients aren't limited to it.</p>
<p>As a digital marketing agency Abu Dhabi brands turn to, we've helped businesses across the capital build visibility in one of the UAE's most competitive landscapes. Government-adjacent sectors, professional services, real estate, and hospitality each come with their own buying behaviour.</p>
<p>We're also a digital marketing agency Saudi Arabia clients bring in as the Kingdom's digital economy accelerates. Vision 2030 has changed how Saudi consumers search, shop, and engage online, and we help clients capture that shift.</p>
<p>And through our USA presence, we work as a digital marketing company USA businesses can lean on for cross-border growth. That might mean a Dubai brand entering North America, or an American company targeting the Middle East.</p>

<h2>Our Global Footprint</h2>
<p>Our team works across the USA, UAE, Saudi Arabia, and Pakistan.</p>
<p>That footprint isn't decoration. It means coverage across time zones, access to talent across markets, and a perspective that's genuinely international rather than locked to one region.</p>
<p>If you're scaling across borders, that matters more than any single service line. It's also why brands pick us as their digital marketing company in Dubai partner instead of a single-market vendor.</p>

<h2>What Makes Us Different</h2>
<h3>We're Results-Driven</h3>
<p>Every strategy is measured against a real outcome like bookings, leads, revenue, or retention, rather than impressions. As a digital marketing company in Dubai, we're judged on what changes in your business, not what shows up in a report.</p>
<h3>We're Transparent</h3>
<p>We're transparent. You'll know where your budget goes, what's working, what isn't, and what we're changing. There's no jargon and no smoke.</p>
<h3>We Customise Everything</h3>
<p>We customize everything. We don't use templates or recycled playbooks. Every plan fits your goals, your market, and your stage of growth.</p>
<h3>We're Affordable and Scalable</h3>
<p>We're affordable and scalable. Cost-effective work that grows as fast as you do, so you don't have to rebuild your marketing at every milestone.</p>
<h3>We Work as One Team</h3>
<p>We work as one team. Content, ads, SEO, design, and development all sit under one roof with one strategy. That's what separates a real digital marketing agency UAE partner from a vendor juggling three disconnected channels.</p>
<p>We treat your brand as our own. Your goals guide everything, and that's not a tagline, it's how we decide what to work on next.</p>

<h2>How We Measure Success</h2>
<p>Every engagement starts with a baseline and a target.</p>
<p>During onboarding, we audit your digital footprint, find the biggest opportunities, and set measurable goals against a realistic timeline.</p>
<p>From there, we report monthly. We don't send data dumps; we send decisions. What worked, what didn't, and what we're changing next month.</p>
<p>SEO usually shows meaningful traction in three to six months, while paid campaigns can generate leads in weeks. Your free audit will give you a realistic picture for your specific market.</p>
<p>That's the difference between a digital marketing company in Dubai that reports activity and one that reports progress.</p>

<h2>Let's Talk About Where You Want to Be</h2>
<p>You don't need more marketing. You need marketing that works together.</p>
<p>Whether you're a startup finding your footing, a small business ready to scale, or an established brand looking for an edge, we'd like to hear what you're working on.</p>
<p>If you're weighing up a digital marketing company UAE provider, or comparing a digital marketing company in Dubai against overseas options, start with a free growth audit. We'll review your marketing, show you the biggest opportunities, and walk you through how we'd approach your growth.</p>
<p>There's no pressure and no commitment.</p>
<p><strong>Book Your Free Growth Audit</strong></p>
HTML;
    }

    public static function blocksToHtml(array $blocks): string
    {
        $html = '';
        foreach ($blocks as $i => $block) {
            $tag = $i === 0 ? 'h2' : 'h3';
            $html .= '<' . $tag . '>' . e($block['heading'] ?? '') . '</' . $tag . '>';
            foreach (array_filter(array_map('trim', preg_split('/\R{2,}/', trim($block['body'] ?? '')))) as $p) {
                $html .= '<p>' . e($p) . '</p>';
            }
            $items = !empty($block['list_items']) && is_array($block['list_items']) ? $block['list_items'] : [];
            $style = $block['list_style'] ?? 'none';
            if ($items && $style !== 'none') {
                $listTag = $style === 'numbers' ? 'ol' : 'ul';
                $html .= '<' . $listTag . '>';
                foreach ($items as $item) {
                    $html .= '<li>' . (!empty($item['bold_text']) ? '<strong>' . e($item['bold_text']) . '</strong> ' : '') . e($item['text'] ?? '') . '</li>';
                }
                $html .= '</' . $listTag . '>';
            }
            if (!empty($block['closing_text'])) {
                $html .= '<p>' . e($block['closing_text']) . '</p>';
            }
        }
        return $html;
    }
}
