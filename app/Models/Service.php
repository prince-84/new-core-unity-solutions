<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'badge',
        'category',
        'client_info',
        'excerpt',
        'featured_image',
        'hero_banner',
        'content',
        'blocks',
        'highlights',
        'stats',
        'faqs',
        'gallery',
        'meta_title',
        'meta_description',
        'og_image',
        'detail_sections',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'blocks' => 'array',
        'highlights' => 'array',
        'stats' => 'array',
        'faqs' => 'array',
        'gallery' => 'array',
        'detail_sections' => 'array',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected function resolveImageUrl(?string $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->featured_image, 'marketing_image.png');
    }

    public function getHeroBannerUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->hero_banner, 'marketing_image.png');
    }

    public function detailSection(string $key): array
    {
        $saved = is_array($this->detail_sections[$key] ?? null) ? $this->detail_sections[$key] : [];

        return array_merge(['is_active' => true], $saved);
    }

    public static function defaultDetailSections(): array
    {
        $leftItems = [
            ['text' => 'Improve website performance'],
            ['text' => 'Expand your digital reach'],
            ['text' => 'Enhance user experience'],
            ['text' => 'Save time, money and resources'],
            ['text' => 'Increase traffic, leads and conversions'],
            ['text' => 'Generate better, faster revenue'],
            ['text' => 'Discover more opportunities to build brand awareness'],
            ['text' => 'Deliver seamless navigation'],
            ['text' => 'Measure website performance and user engagement'],
            ['text' => 'Build a stronger brand reputation'],
            ['text' => 'Scale business operations'],
            ['text' => 'Compete with industry leaders'],
            ['text' => 'Accomplish business goals'],
            ['text' => 'Manage your development resources'],
        ];

        $rightItems = [
            ['text' => 'Define clear website goals'],
            ['text' => 'Identify and fix technical mistakes'],
            ['text' => 'Improve your conversion funnel'],
            ['text' => 'Leverage available technologies'],
            ['text' => 'Outperform your competitors'],
            ['text' => 'Allocate and spend your development budget wisely'],
            ['text' => 'Build your customer base'],
            ['text' => 'Establish brand confidence'],
            ['text' => 'Generate quality sales leads'],
            ['text' => 'Increase website traffic and conversions'],
            ['text' => 'Improve your digital capabilities'],
            ['text' => 'Provide excellent user experiences'],
            ['text' => 'Engage with customers across devices'],
            ['text' => 'Take advantage of emerging technologies and business opportunities'],
        ];

        $toUl = fn (array $items): string => '<ul>' . implode('', array_map(fn ($i) => '<li>' . e($i['text']) . '</li>', $items)) . '</ul>';

        return [
            'hero' => [
                'is_active' => true,
                'title' => 'Web Development Service in Dubai',
                'subtitle' => 'Build Powerful Websites That Turn Visitors Into Customers',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'Web development Strategy',
                'title' => 'Your Website Should Do More Than Just Look Good',
                'subtitle' => 'It Should Turn Every Digital Interaction Into An Opportunity For Growth.',
                'content' => "<p>Your website is often the first place potential customers discover your business. But a visually appealing design alone isn't enough. Slow loading speeds, complicated navigation, limited functionality and poor mobile experiences can drive visitors away before they ever become customers.</p>"
                    . "<p>Is your website built to handle your business needs? Can visitors easily find what they're looking for? Does your platform support your long-term goals? Are you getting the performance your business deserves?</p>"
                    . '<p>At CoreUnity Solutions, we combine creative thinking, modern technologies and technical expertise to build websites that work as hard as your business does. Our web development service in Dubai focuses on creating secure, responsive and scalable digital platforms that turn visitors into valuable customers.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => "Whether you're launching a new website or transforming an existing one, let our team bring your vision to life with tailored development solutions.",
                'bottom_content' => '<p>Build a stronger digital foundation with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom Website\nDevelopment &\nEngineering",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'Custom Web Application Development',
                        'description' => 'At CoreUnity Solutions, we build powerful web applications tailored to your business needs. Our development experts in Dubai create scalable solutions, integrate advanced functionalities, and ensure secure performance to streamline operations, enhance productivity, and support your business growth.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Ecommerce Website Development',
                        'description' => 'At CoreUnity Solutions, we create engaging ecommerce websites that drive online sales and strengthen your digital presence. Our ecommerce experts in Dubai develop user-friendly stores, integrate secure payment gateways, and optimize shopping experiences to boost conversions and customer satisfaction.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Custom CMS Website Development',
                        'description' => 'At CoreUnity Solutions, we develop flexible content management systems that simplify website management and content updates. Our CMS experts in Dubai build customized platforms, integrate essential features, and optimize functionality to ensure easy content control while supporting your business growth.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Growth with\nExpert Web Development",
                'description' => "At CoreUnity Solutions, unlock your website's full potential and utilize modern technologies for business success. Our team of web developers creates scalable digital experiences that support your brand's growth.",
                'stats' => [
                    ['number' => '150+', 'label' => 'Web Platforms Delivered'],
                    ['number' => '99.9%', 'label' => 'Uptime Guarantee'],
                    ['number' => '68%', 'label' => 'Average Speed Boost'],
                    ['number' => '4.9/5', 'label' => 'Client Satisfaction'],
                ],
            ],
            'why_strategy' => [
                'is_active' => true,
                'title' => 'Why You Need to Start With Strategy',
                'subtitle' => 'Build Better Digital Experiences and Increase Your Revenue',
                'intro_content' => '<p>Developing your brand\'s website without a proper development strategy or using outdated technologies is how to lose money, waste time and limit growth.</p>'
                    . '<p>In today\'s digital world, growing a business comes with many challenges and opportunities that demand different web development solutions. A website that works for a specific audience may not deliver the same experience for another. Likewise, development technologies that performed well years ago may not provide the same results today.</p>'
                    . '<p>All too often, outdated and poorly developed websites turn profitable businesses into an also-ran. Does your brand have a reliable, scalable website? Don\'t miss out on opportunities to improve your digital performance. Now\'s the time to invest in a professional web development service in Dubai and take your digital presence to the next level.</p>',
                'left_title' => 'A Professional Website Development Strategy Allows You To:',
                'left_content' => $toUl($leftItems),
                'left_items' => $leftItems,
                'right_title' => 'Without A Well-Defined, Effective Website Development Strategy, You Fail To:',
                'right_content' => $toUl($rightItems),
                'right_items' => $rightItems,
                'outro_text' => 'Jumping straight into development without a well-structured website strategy is one of the biggest business mistakes you could ever make. Eliminate any frustration and confusion in optimizing your web processes and overall online performance. Partner with our development team and take advantage of our tailored website solutions.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'Web Development Process',
                'steps' => [
                    ['title' => 'Discovery', 'description' => 'We learn your business, your users, and your goals before writing a line of code.'],
                    ['title' => 'Prototyping', 'description' => 'We design and prototype early, so you can course-correct before development begins.'],
                    ['title' => 'Development', 'description' => 'We write clean, secure, scalable code, tested at every stage, not just at the end.'],
                    ['title' => 'Deployment', 'description' => 'We launch, monitor, and maintain, so your site keeps performing after launch day.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => <<<'HTML'
<h2>A site can look flawless and still fail. Slow load times. Broken checkout. No traffic.</h2>
<p>Those aren't design problems. They're engineering problems, and they get solved in code.</p>
<p>CoreUnity Solutions is a web development service in Dubai that starts with what the site needs to do, then builds the technical foundation to support it. Design comes after, shaped by function rather than the other way around.</p>

<h3>Why Template Sites Hit a Ceiling</h3>
<p>Template platforms are fast to launch. They're also fast to outgrow.</p>
<p>Every template has limits baked in. Features you can't add. Integrations that don't exist. Performance that degrades as plugins stack up. Eventually you hit a wall, and the only way through is a rebuild.</p>
<p>Our custom web development company approach removes that ceiling. The site is shaped around how your business actually operates. Need a booking system that talks to your CRM? Multi-currency checkout with regional pricing? Those are routine projects, not exceptions.</p>
<p>Custom web development also means you own the code. No platform lock-in. No monthly fee that rises without warning. No waiting on a plugin update that breaks your site at 2 a.m.</p>

<h3>Front-End Performance Is Measurable</h3>
<p>Speed isn't a preference. It's a number, and it decides whether visitors stay.</p>
<p>Google's Core Web Vitals track three things:</p>
<ul>
    <li>How fast your main content loads</li>
    <li>How quickly the page responds to input</li>
    <li>Whether the layout jumps while loading</li>
</ul>
<p>Every site we ship targets green scores on all three.</p>
<p>That work happens during the build, not after. Retrofitting performance onto a finished site is expensive and rarely works.</p>
<p>As a web development service in Dubai, we test on real devices and real networks. Not a developer's laptop on office wifi.</p>

<h3>Back-End Architecture Decides What Happens Under Load</h3>
<p>The front-end is what visitors see. The back-end decides whether your site survives success.</p>
<p>We build on modern frameworks with clear separation between data, logic, and presentation. When something needs to change, and it will, that structure keeps the change contained. You replace one layer instead of rebuilding everything.</p>
<p>Security sits inside that architecture rather than on top of it. Input validation, authentication, encryption, and access control are built in from the first sprint, not bolted on later. Good custom web development treats security as a design constraint, not a feature.</p>

<h3>Choosing the Right CMS</h3>
<p>Not every site needs a custom CMS. Most content-driven sites work better on a proven platform.</p>
<p>For editorial sites, WordPress remains hard to beat. For product-led sites, Shopify or a headless setup often fits better. For marketing sites that need flexibility without complexity, Webflow handles it well.</p>
<p>Our job is recommending the platform that matches your needs, not the one we're most comfortable with. A custom web development company should tell you when a template is the honest answer.</p>

<h3>Technical SEO Is Built In, Not Added On</h3>
<p>SEO isn't a marketing layer you apply at the end. It's structural, and it lives in the code.</p>
<ul>
    <li>Clean semantic markup</li>
    <li>Logical URL hierarchy</li>
    <li>Proper heading structure</li>
    <li>Structured data</li>
    <li>Fast server response times</li>
</ul>
<p>These are engineering decisions. They're also far harder to fix later than to get right at the start.</p>
<p>We ship every project with these in place. That's what separates a website that ranks from one that doesn't. Every web development service in Dubai should treat this as standard.</p>

<h3>Integrations Are Part of the Project</h3>
<p>Most businesses don't need a website in isolation. They need one that talks to their CRM, payment processor, inventory system, and email platform.</p>
<p>We build integrations as part of the project, not as an afterthought. APIs are documented, error handling is tested, and the system keeps working when one piece goes down.</p>

<h3>How We Build</h3>
<p>Discovery comes first. We learn your business and your constraints before proposing anything.</p>
<p>Then we prototype, so you can react to the direction while changes are still cheap.</p>
<p>Development happens in stages, with testing at every one.</p>
<p>Deployment includes monitoring, so problems surface before your customers find them.</p>
<p>As a web development agency Dubai clients return to, we've run this process on over 200 projects.</p>
<p>If you've worked with a web development service in Dubai before, you know the difference between a team that follows a process and one that improvises.</p>

<h3>After Launch</h3>
<p>A site isn't finished on launch day. It's finished when it stops earning its keep.</p>
<p>We handle:</p>
<ul>
    <li>Updates</li>
    <li>Security patches</li>
    <li>Performance monitoring</li>
    <li>Feature additions</li>
</ul>
<p>Clients who'd rather hire web developers on an ongoing basis than manage freelancers tend to prefer this model. One team, one point of accountability.</p>
<p>If something breaks at 11 p.m., you call us. Not a contractor you've never met. That's the point of a web development service in Dubai that stays on after launch.</p>

<h3>You Own Everything</h3>
<p>Every line of code we write belongs to you.</p>
<p>If you leave, you take it with you. Documented, clean, and ready to hand to another team. No hostage situations, no proprietary lock-in, no "that's ours" conversations.</p>
<p>That's rarer than it should be. If you're comparing web development agency Dubai options, ask about ownership before you sign anything.</p>

<h3>Across the UAE and Beyond</h3>
<p>Our headquarters is in Dubai, but our clients aren't limited to it.</p>
<p>As a website development company Dubai businesses depend on, we handle projects across the Emirates and wider Gulf. Our web development services USA engagements run the same way, same process, same standards, same reporting.</p>
<p>Whether you're in Riyadh, Abu Dhabi, or Chicago, the work is identical. Only the time zone changes. And for clients who'd rather hire web developers with overlapping hours, our web development services USA team is set up to cover both.</p>

<h3>Choosing a Vendor</h3>
<p>If you're evaluating the top web development companies in Dubai, ask for references and call them. Ask:</p>
<ul>
    <li>What happens if something breaks six months after launch?</li>
    <li>Who owns the code?</li>
    <li>What does success look like in numbers rather than adjectives?</li>
</ul>
<p>Any web development service in Dubai worth hiring will answer those questions specifically. The best web development company in Dubai doesn't need to say it is. The answers do it.</p>
<p>When you're shortlisting the top web development companies in Dubai, the best web development company in Dubai for your project is usually the one that asks the most questions before quoting.</p>

<h3>Let's Build Something That Performs</h3>
<p>You don't need a new website. You need one that works.</p>
<p>Whether you're launching, rebuilding, or scaling past what your current platform can handle, we'd like to hear about it.</p>
<p>Book a free consultation and we'll review your setup, then give you a realistic picture of cost, timeline, and expected return. No pressure, no commitment.</p>
<p>That's what a web development service in Dubai should offer before asking for a signature.</p>
<p><strong>Book Your Free Consultation</strong></p>
HTML,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Web Development Services FAQs',
                'description' => 'Find Answers To Common Questions About Our Web Development Services, Custom Solutions, Technologies, Project Timelines, Pricing, And Choosing The Right Development Partner For Your Business.',
                'items' => [
                    ['question' => 'What Does a Web Development Company in Dubai Do?', 'answer' => 'A web development company builds and maintains websites tailored to business needs. CoreUnity Solutions offers a professional web development service in Dubai, creating responsive, secure websites as a trusted custom web development company.'],
                    ['question' => 'Why Choose CoreUnity Solutions for Web Development?', 'answer' => 'We combine modern technologies, creative design, and technical expertise to build high-performing websites. Our web development service in Dubai delivers quality solutions comparable to the top web development companies in Dubai.'],
                    ['question' => 'What Is Custom Web Development?', 'answer' => "Custom web development creates websites based on specific business needs. A custom web development company builds flexible, scalable platforms with personalized features that support your brand's growth."],
                    ['question' => 'How Much Does Website Development Cost in Dubai?', 'answer' => 'Costs depend on website complexity, features, integrations, and technology. As a website development company Dubai businesses can rely on, we offer flexible solutions tailored to different budgets.'],
                    ['question' => 'How Long Does It Take to Develop a Website?', 'answer' => 'A standard business website may take 2–6 weeks, while complex platforms can require several months. Timelines depend on features, content, revisions, and project scope.'],
                    ['question' => 'How Do I Choose the Best Web Development Company in Dubai?', 'answer' => 'Consider portfolio, technical expertise, pricing, and client reviews. Compare the top web development companies in Dubai and choose the best web development company in Dubai that understands your business goals.'],
                    ['question' => 'Why Should I Hire Professional Web Developers?', 'answer' => 'Professional developers build secure, responsive, and fast websites. When you hire web developers through our web development agency Dubai, you get customized solutions and reliable technical expertise.'],
                    ['question' => 'Does CoreUnity Solutions Provide Custom Web Development Services?', 'answer' => 'Yes. We offer custom web development for business websites, ecommerce platforms, and web applications through our web development agency Dubai, delivering scalable solutions tailored to your requirements.'],
                    ['question' => 'Do You Provide Web Development Services for International Businesses?', 'answer' => 'Yes. CoreUnity Solutions serves businesses across different markets, including companies seeking web development services USA and customized international website solutions.'],
                    ['question' => 'What Technologies Are Used in Modern Website Development?', 'answer' => 'We use React, Next.js, Node.js, Laravel, and Tailwind CSS. Our technology choices support performance, security, scalability, and reliable website functionality.'],
                ],
            ],
        ];
    }
}
