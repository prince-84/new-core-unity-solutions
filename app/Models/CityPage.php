<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * City detail page (e.g. /city/karachi). Edited from CMS > City.
 * There is no city listing/main page on the UI, detail pages only:
 * every record is one detail page with the exact same design
 * (resources/views/pages/city-detail.blade.php).
 *
 * One row, one JSON column per UI section. The two proposal FORMS
 * (hero card form + "Get My FREE Digital Marketing Proposal") and
 * Testimonials (Global Section) are intentionally NOT here: forms
 * stay static, testimonials stay global.
 */
class CityPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'status',
        'meta_title',
        'meta_description',
        'hero',
        'cta',
        'review_strip',
        'tools',
        'services',
        'why_choose',
        'long_content',
        'faqs',
    ];

    protected $casts = [
        'hero' => 'array',
        'cta' => 'array',
        'review_strip' => 'array',
        'tools' => 'array',
        'services' => 'array',
        'why_choose' => 'array',
        'long_content' => 'array',
        'faqs' => 'array',
    ];

    /**
     * Saved section data only -- Karachi defaults are NEVER merged in
     * here. GLOBAL RULE (11 Dec 2026): a new page starts completely
     * empty, so an empty city must stay empty in the CMS and on the UI
     * (the blade hides empty sections). The only fallback is the
     * section Active/Hide toggle, which defaults to Active.
     */
    public function section(string $key): array
    {
        $saved = is_array($this->{$key} ?? null) ? $this->{$key} : [];

        return array_merge(['is_active' => true], $saved);
    }

    /**
     * Color wale heading/description field ka saaf inline HTML.
     * Editor mein sirf Color ka button hai, lekin Summernote phir bhi
     * <p> tags aur <font color> bana deta hai, aur paste se faltu
     * HTML bhi aa sakta hai. Yahan: block tags nayi line (<br>) ban
     * jate hain, sirf colour spans (color / background-color),
     * pehle se maujood bold/italic aur <br> rehta hai, baqi sab
     * tags aur attributes khatam. Khaali editor khaali string deta
     * hai. Isi liye UI par heading ka design kabhi nahi tootta,
     * sirf text ka colour badalta hai.
     */
    public static function inlineHtml(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $html = str_replace(["\r\n", "\r"], "\n", $html);
        $html = preg_replace('#(</(?:p|div|h[1-6]|li|blockquote|tr)>|<br\s*/?>)\s*\n+#i', '$1', $html);
        $html = preg_replace('#</(?:p|div|h[1-6]|li|blockquote|tr)>#i', '<br>', $html);
        $html = str_replace("\n", '<br>', $html);
        $html = strip_tags($html, ['span', 'font', 'strong', 'b', 'em', 'i', 'u', 'br']);

        $validColor = static function (?string $value): ?string {
            $value = trim((string) $value);

            return preg_match('/^(#[0-9a-f]{3,8}|rgba?\([\d\s.,%]+\)|[a-z]+)$/i', $value) ? $value : null;
        };

        $html = preg_replace_callback(
            '#<(/?)(span|font|strong|b|em|i|u|br)\b([^>]*)>#i',
            function (array $m) use ($validColor): string {
                $tag = strtolower($m[2]) === 'font' ? 'span' : strtolower($m[2]);
                if ($tag === 'br') {
                    return '<br>';
                }
                if ($m[1] === '/') {
                    return '</' . $tag . '>';
                }
                if ($tag !== 'span') {
                    return '<' . $tag . '>';
                }

                $styles = [];
                if (preg_match('/style\s*=\s*(["\'])(.*?)\1/i', $m[3], $style)) {
                    foreach (explode(';', $style[2]) as $declaration) {
                        if (! str_contains($declaration, ':')) {
                            continue;
                        }
                        [$name, $value] = explode(':', $declaration, 2);
                        $name = strtolower(trim($name));
                        if (in_array($name, ['color', 'background-color'], true) && ($color = $validColor($value))) {
                            $styles[] = $name . ': ' . $color;
                        }
                    }
                }
                // Summernote ka Color button aksar <font color="#...">
                // banata hai, woh bhi colour span ban jata hai.
                if (! $styles && preg_match('/\bcolor\s*=\s*(["\']?)([^"\'\s>]+)\1/i', $m[3], $attr) && ($color = $validColor($attr[2]))) {
                    $styles[] = 'color: ' . $color;
                }

                return $styles ? '<span style="' . implode('; ', $styles) . '">' : '<span>';
            },
            $html
        );

        $html = preg_replace('#^\s*(?:<br>\s*)+#', '', $html);
        $html = preg_replace('#(?:\s*<br>)+\s*$#', '', $html);

        return trim($html);
    }

    /**
     * EXACT current Karachi UI texts, copied from city-detail.blade.php
     * (11 Dec 2026). Used ONLY to seed the Karachi record (and to keep
     * /city/karachi alive before the migration runs). A new city is
     * never prefilled from here: every field starts empty.
     *
     * Card numbers (01, 02, ...) and the inline SVG icons / card
     * colours are NOT stored: the blade prints them by position, so
     * drag-drop reorder renumbers automatically and the designed
     * pattern (tools: red-wide, black, black, red-wide, then repeat)
     * always stays.
     */
    public static function defaults(): array
    {
        return [
            'meta_title' => 'Digital Marketing Agency in Karachi | CoreUnity Solutions',
            'meta_description' => 'CoreUnity Solutions is a premier digital marketing agency in Karachi. Data-driven SEO, PPC management, web development, and ROI-focused marketing strategies.',

            'hero' => [
                'is_active' => true,
                'title' => "CoreUnity Solutions\nMarketing Agency",
                // Summernote HTML (same editor as Home). "See More" /
                // "See Less" are automatic on the UI, no CMS fields.
                'short_content' => '<p>Thrive combines human expertise with AI SEO to help Karachi businesses grow their leads and revenue. Packages start at $500.</p>',
                // Hero Long Content: UI par pehle sirf 2 lines (line ke
                // neeche), "See More" click par poora. Summernote HTML
                // so the bold
                // words stay exactly as designed and stay editable.
                // Plain <strong> only (blade paints it white + bold),
                // so the words stay visible inside the white editor.
                'long_content' => '<p>CoreUnity Internet Marketing Agency is a full-service digital marketing agency in Karachi, that combines <strong>human expertise</strong> and <strong>AI SEO capabilities</strong> to help local businesses grow their leads and revenue. With <strong>pricing packages starting at $500</strong>, you get solutions that put you ahead of competitors in traditional and AI search results.</p>'
                    . '<p>Home to major attractions like AT&T Stadium, Globe Life Field, Six Flags Over Texas and The University of Texas at Arlington, the city attracts millions of visitors while supporting thriving healthcare, manufacturing, education, hospitality, retail and professional service industries.</p>'
                    . '<p>Whether youâ€™re a local startup or an established enterprise, getting found online isnâ€™t optional anymore. Itâ€™s the difference between growing and getting left behind.</p>'
                    . '<p>Thatâ€™s where Thrive comes in. Our Karachi digital marketing agency boasts <strong>20+ years of experience</strong> helping thousands of businesses grow through web marketing.</p>'
                    // Purani Metrics strip khatam (11 Dec 2026): wohi
                    // exact numbers ab Long Content ke andar simple
                    // text lines hain, yahin se edit hote hain.
                    . '<p><strong>20+</strong> years in business<br><strong>95%</strong> client retention<br><strong>7Ã—</strong> Inc. 5000<br><strong>#1</strong> in Google, Google Maps and ChatGPT search</p>',
            ],

            'cta' => [
                'is_active' => true,
                'badge' => 'Free proposal',
                'title' => "Ready to grow\nyour business?",
                // Ek hi field, Color button ke saath. Bold word pehle
                // se text ke andar hai (alag Bold Word field nahi).
                'description' => 'Get a free proposal for <strong>CoreUnity</strong> marketing services.',
                'button_text' => 'GET ACTIONABLE INSIGHTS',
                'button_link' => '#proposal-form',
                'phone_text' => 'CALL +1 786 992 4808',
                'pattern_image' => 'bg-footer.png',
            ],

            'review_strip' => [
                'is_active' => true,
                'items' => [
                    ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                    ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                    ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                ],
            ],

            'tools' => [
                'is_active' => true,
                // Ek hi Title: red hissa pehle se colour span mein hai
                // (UI ka asal red #BE1C2A), <br> se wohi do lines.
                'title' => '<span style="color: #BE1C2A">CoreUnity Proprietary Tools for Streamlined</span><br>Karachi Digital Marketing',
                'subtitle' => 'Driving growth across every industry',
                'description' => "Thrive's proprietary tools give clients a clearer view of campaign performance and ongoing progress. As part of our Karachi digital marketing services, these systems keep important data accessible and connected to active marketing efforts, making it easier to evaluate direction and make informed decisions.",
                'advantage_label' => 'The CoreUnity advantage',
                'heading' => 'Four tools. <span style="color: #BE1C2A">One clearer</span> path forward.',
                'side_text' => 'From diagnosis to reporting, AI visibility and local growth, the Thrive suite turns complex marketing signals into practical next steps.',
                'cards' => [
                    [
                        'label' => 'DIAGNOSE',
                        'title' => 'Thrive Score',
                        'description' => 'A digital health diagnostic that evaluates 150+ factors, reveals marketing gaps and maps practical actions for stronger performance over time.',
                        'footer_text' => 'Know what to fix next',
                    ],
                    [
                        'label' => 'REPORT',
                        'title' => 'Thrive Stats',
                        'description' => 'A centralized dashboard that brings campaign data together across channels and turns real-time performance into clear, client-ready reporting.',
                        'footer_text' => 'See the whole picture',
                    ],
                    [
                        'label' => 'OPTIMIZE',
                        'title' => 'ThriveAI',
                        'description' => 'An exclusive tech stack that tracks brand mentions and surfaces opportunities to strengthen visibility in AI-generated results.',
                        'footer_text' => 'Build AI visibility',
                    ],
                    [
                        'label' => 'GROW LOCAL',
                        'title' => 'Thrive Local',
                        'description' => 'Pay-for-performance software for online reputation, local SEO, SMS marketing, listings management and other local marketing initiatives.',
                        'footer_text' => 'Turn presence into growth',
                    ],
                ],
            ],

            'services' => [
                'is_active' => true,
                'title' => 'Karachi Digital<br><span style="color: #BE1C2A">Marketing Services</span>',
                'subtitle' => 'Flexible Solutions Tailored to Your Business Goals',
                'cards' => [
                    [
                        'title' => 'Search Engine Optimization',
                        'description' => 'Dominate local search results with strategic SEO solutions. Our digital marketing experts in Karachi conduct in-depth keyword research, comprehensive technical audits, competitor analysis and data-driven on-page optimization to build long-term organic visibility and deliver consistent traffic growth over time.',
                    ],
                    [
                        'title' => 'Web Design & Development',
                        'description' => 'Our digital marketing agency based in Karachi builds fast, conversion-driven websites. Our experienced graphic artists and web designers work closely together to create high-quality websites that reflect your unique brand identity and deliver a seamless user experience across devices.',
                    ],
                    [
                        'title' => 'Social Media Marketing',
                        'description' => 'Build meaningful customer relationships with targeted social media campaigns. Our Karachi digital marketing agency experts create platform-specific content, manage paid and organic campaigns, engage your audience and track performance across channels so you can focus on your core business.',
                    ],
                    [
                        'title' => 'Pay-Per-Click (PPC)',
                        'description' => 'Generate immediate visibility with laser-focused PPC campaigns. Our Karachi digital marketing company develops results-driven paid advertising strategies and continuously improves your campaign performance to generate more qualified leads without wasting your ad budget.',
                    ],
                    [
                        'title' => 'Online Reputation Management',
                        'description' => 'Protect your brand with proactive online reputation management. Our Karachi digital marketing team leverages Thrive Local to monitor customer feedback, generate more reviews and simplify response publishing. With streamlined processes, we help you maintain a stellar brand image.',
                    ],
                    [
                        'title' => 'Content Writing',
                        'description' => 'From web copy and blogs to downloadable assets and social media copy, our Karachi digital marketing agency experts create AI-optimized content that supports every stage of the customer journey. Every piece is strategically optimized to improve your organic and AI search visibility.',
                    ],
                    [
                        'title' => 'Video Production',
                        'description' => 'Capture attention with professional video content that supports your overall marketing objectives. Our full-service digital marketing agency in Karachi produces promotional videos, customer testimonials, brand stories and social media content designed to showcase your expertise.',
                    ],
                    [
                        'title' => 'Conversion Rate Optimization',
                        'description' => 'Convert more website visitors into paying customers through data-backed optimization. Our Karachi digital marketing experts analyze user behavior, identify conversion barriers and continuously refine conversion paths to increase your leads and overall marketing return.',
                    ],
                    [
                        'title' => 'AI SEO',
                        'description' => 'Improve your discoverability across existing and emerging AI search platforms. Our digital marketing experts in Karachi stay up to date on the latest AI developments and continuously test new AI SEO strategies to help your business earn more citations and remain competitive across channels.',
                    ],
                ],
            ],

            'why_choose' => [
                'is_active' => true,
                'title' => 'Why Choose CoreUnity As Your Digital Marketing Agency',
                'subtitle' => 'Boost Your Revenue Growth Rate And Achieve Online Success',
                'description' => "<strong>CoreUnity</strong> Is An Award-Winning Internet Marketing Company Offering Goal-Oriented Website Marketing And Advertising Solutions. We Help Businesses Boost Client Retention And Maximize Conversions, With Full Commitment To Your Brand's Digital Success. Choose Our Inbound Marketing Services And Enjoy These Advantages (And More):",
                'button_text' => 'BUILD MY DIGITAL SUCCESS',
                'button_link' => '#proposal-form',
                'cards' => [
                    [
                        'title' => 'Data-Driven Marketing Solutions',
                        'description' => "Deliver The Right Message To Your Target Audience With Results-Oriented Digital Marketing Services. We Analyze Your Brand's Strengths, Weaknesses And Maximize Opportunities To Launch Digital Marketing Methods That Drive Measurable Performance.",
                    ],
                    [
                        'title' => 'Industry Experts',
                        'description' => 'Our Digital Marketing Professionals Boast Decades Of Industry Expertise. We Keep Track Of The Latest Digital Marketing Campaign Innovations, Develop Goal-Oriented Strategies And Ensure All Our Campaigns Meet Search Engine Guidelines.',
                    ],
                    [
                        'title' => 'No Long-Term Commitment',
                        'description' => 'Our Custom Digital Marketing Services Are Flexible. Whether You Need To Scale Up During Peak Seasons, Shift Focus Toward Lead Generation Or Temporarily Reduce Digital Advertising Spend, Our Digital Campaign Experts Will Adapt Your Strategy Accordingly.',
                    ],
                    [
                        'title' => 'Human-Driven AI',
                        'description' => 'Our Digital Marketing Expert Team Leverages AI-Driven Insights To Uncover Opportunities For Growth. However, Unlike Purely Automated Systems, Our Omnichannel Personalization Approach Remains Deeply Human, Guided By Experience And Strategic Thinking.',
                    ],
                    [
                        'title' => 'Cross-Industry Expertise',
                        'description' => 'Our Digital Marketing Company Partners With Businesses Of All Types, Sizes And Budgets. Our Broad Experience Across Multiple Industries Allows Us To Understand Unique Market Challenges And Deliver The Best Digital Marketing Services.',
                    ],
                    [
                        'title' => 'Competitive Pricing',
                        'description' => 'We Build Our Internet Marketing Services Based On Your Financial Capacity. This Ensures You Acquire The Online Attention You Need Without Incurring Significant Expenses. We Also Provide White Label Services That Offer Huge ROI For Your SEO Agency.',
                    ],
                ],
            ],

            // Same content the city page already showed through the
            // shared partials, now editable per city.
            'long_content' => [
                'is_active' => true,
                'content' => LongContentSection::defaultContentHtml(),
            ],

            'faqs' => [
                'is_active' => true,
                'title' => FaqSection::DEFAULT_TITLE,
                'description' => FaqSection::DEFAULT_DESCRIPTION,
                'items' => FaqSection::defaultItems(),
            ],
        ];
    }

    /**
     * Full record data for the SEEDED Karachi page only (migration +
     * pre-migration fallback). Karachi is live, is liye "public" --
     * nayi city hamesha khaali fields ke saath "draft" banti hai.
     */
    public static function defaultRecord(string $title, string $slug): array
    {
        return array_merge(static::defaults(), [
            'title' => $title,
            'slug' => $slug,
            'status' => 'public',
        ]);
    }
}
