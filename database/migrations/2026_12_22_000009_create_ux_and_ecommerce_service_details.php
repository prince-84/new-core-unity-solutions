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

        // ============================================================
        // 1. UX Design Services (/services/ux-design-services-in-dubai)
        // ============================================================
        $uxLeftItems = [
            ['text' => 'Improve overall website usability'],
            ['text' => 'Understand your target audience'],
            ['text' => 'Simplify digital navigation'],
            ['text' => 'Enhance customer satisfaction'],
            ['text' => 'Increase user engagement and retention'],
            ['text' => 'Create consistent brand experiences'],
            ['text' => 'Improve digital accessibility'],
            ['text' => 'Reduce user frustration'],
            ['text' => 'Build intuitive customer journeys'],
            ['text' => 'Strengthen brand recognition'],
            ['text' => 'Improve conversion opportunities'],
            ['text' => 'Simplify digital interactions'],
            ['text' => 'Create responsive interfaces'],
            ['text' => 'Support business growth'],
        ];

        $uxRightItems = [
            ['text' => 'Understand user expectations'],
            ['text' => 'Identify usability issues'],
            ['text' => 'Improve customer journeys'],
            ['text' => 'Create intuitive navigation'],
            ['text' => 'Establish consistent design standards'],
            ['text' => 'Reduce unnecessary interactions'],
            ['text' => 'Improve customer retention'],
            ['text' => 'Build customer confidence'],
            ['text' => 'Increase engagement and conversions'],
            ['text' => 'Deliver seamless experiences'],
            ['text' => 'Identify improvement opportunities'],
            ['text' => 'Provide accessible experiences'],
            ['text' => 'Simplify complex workflows'],
            ['text' => 'Adapt to changing expectations'],
        ];

        $uxLongContent = <<<'HTML'
<h2>Most products don't fail because they're ugly, they fail because people can't figure out how to use them</h2>
<p>And that problem shows up in your numbers long before it shows up in a design review, including things like higher support tickets, lower conversion, users who sign up once and never come back.</p>
<p>CoreUnity Solutions is a UX design agency that treats design as an engineering discipline rather than a decorative one, so we start with how people actually behave and build the interface around that evidence instead of around a mood board. Our UX UI design services exist for one purpose: removing the friction that costs you money.</p>

<h3>What UX Design Services Actually Cover</h3>
<p>The term gets used loosely, so it's worth being specific about what sits inside a real engagement:</p>
<ul>
    <li>User research</li>
    <li>Journey mapping</li>
    <li>Information architecture</li>
    <li>Wireframes</li>
    <li>Interface design</li>
    <li>Prototyping</li>
    <li>Usability testing</li>
    <li>Developer handoff</li>
</ul>
<p>These all belong in the sequence, and a complete UX design services project moves through most of them, though not every client needs the full journey. Some come to us for a usability audit, others for a design system, others for a mobile rebuild, and we'll tell you which one you need even when it's the smaller job.</p>

<h3>The Business Case for Better Design</h3>
<p>Design decisions show up in revenue, usually faster than most business owners expect. A checkout flow that loses people at step three costs you every sale that never completes, while a dashboard nobody understands generates support tickets instead of retention and onboarding with unclear next steps produces users who churn in week two.</p>
<p>Good user experience design services remove those points of friction, not by making things prettier, but by removing what costs you money.</p>

<h3>Research Comes First, Always</h3>
<p>We don't open a design tool until we understand who's using the product and why, which means interviews with real users, session recordings, analytics reviews, competitor audits, and journey maps showing where people get stuck and what they do instead. Skip this step and you're designing from assumptions that are usually wrong in ways that only surface after launch, when fixing them costs ten times what it would have at the start.</p>
<p>Our UX design services never begin with a blank canvas. They begin with evidence.</p>

<h3>Structure Before Surface</h3>
<p>Wireframes aren't a formality, they're where these hard decisions get made:</p>
<ul>
    <li>Navigation hierarchy</li>
    <li>Content priority</li>
    <li>How many steps a flow takes</li>
    <li>Whether a feature belongs on the main screen or three taps deep</li>
</ul>

<h3>Where Brand Meets Function</h3>
<p>Once the structure holds, we design the surface:</p>
<ul>
    <li>Typography</li>
    <li>Colour</li>
    <li>Spacing</li>
    <li>Motion</li>
    <li>States</li>
    <li>Error handling</li>
</ul>
<p>Our user interface design services balance brand expression with usability, so nothing stays decorative if it gets in the way. Accessibility sits inside this work rather than beside it, which means contrast ratios, keyboard navigation, screen reader support, and touch target sizes are part of the build from day one. Roughly one in six people live with some form of disability, so designing for the other five is a business mistake as much as an ethical one, and it's a standard any serious UI design services provider should hold without being asked.</p>

<h3>Design Systems That Hold Up</h3>
<p>One-off screens don't scale, and once you have forty of them, inconsistency creeps in and every new feature takes longer than the last. That's why we build component libraries with documented rules like:</p>
<ul>
    <li>Spacing scales</li>
    <li>Type hierarchies</li>
    <li>Interaction patterns</li>
    <li>Usage guidance</li>
</ul>
<p>If you're comparing ui ux design services options, ask whether a design system is part of the deliverable or an extra, because the answer changes what you own at the end. Teams that invest here rarely need to hire UI UX designer support later just to keep things consistent.</p>

<h3>Mobile Apps Need a Different Approach</h3>
<p>A responsive website isn't a mobile app, and the constraints differ more than most teams expect:</p>
<ul>
    <li>Thumb reach</li>
    <li>Gesture conventions</li>
    <li>Offline states</li>
    <li>Notification permissions</li>
    <li>Platform-specific patterns on iOS and Android</li>
</ul>
<p>All of these shape whether the app feels native or foreign on the device it lives on. Our UI UX design for mobile apps work covers native iOS, Android, and cross-platform builds, tested on real devices rather than a browser window resized to phone dimensions.</p>

<h3>Test Before You Build</h3>
<p>Prototypes exist so problems surface while they're cheap, so we put clickable versions in front of real users, watch where they hesitate, and fix what confuses them. A usability session costs a fraction of a development sprint, while finding the same issue after launch costs considerably more, which is why every UX design services project we run includes testing before handoff rather than treating it as an optional phase.</p>
<p>That's particularly true for UI UX design for mobile apps, where gesture and layout problems are almost impossible to catch without a real device in someone's hand.</p>

<h3>Serving Clients Across the UAE and the USA</h3>
<p>Our design team is based in Dubai, but our clients aren't limited to it. We work as a UI UX design agency Dubai businesses rely on for products serving the Gulf market, and as a ui ux design company in dubai that international teams bring in when they need regional fluency alongside global standards.</p>
<p>Our UI UX design services USA engagements cover North American clients who need design capacity with overlapping hours, and the ui ux design services we deliver there follow the same process as everything we do in the Emirates, only the time zone changes.</p>

<h3>How We Measure Design Success</h3>
<p>Design isn't a matter of taste, it has numbers, and those numbers are the ones we track:</p>
<ul>
    <li>Task completion rate</li>
    <li>Time on task</li>
    <li>Error frequency</li>
    <li>Conversion rate</li>
    <li>Support ticket volume</li>
    <li>Retention by cohort</li>
</ul>
<p>We set a baseline before starting and measure against it after launch, because if a redesign doesn't move any of those, it hasn't worked regardless of how it looks in a portfolio.</p>
<p>That's the standard we hold our UX design services to, and it's the same one we apply to every UI UX design services USA engagement we take on.</p>

<h3>Choosing a Design Partner</h3>
<p>If you're evaluating ux design companies in dubai, ask three things:</p>
<ul>
    <li>Who does the research and will you see it?</li>
    <li>What happens if you disagree with a design direction?</li>
    <li>Who owns the files when the project ends?</li>
</ul>
<p>Those answers separate design partners from design vendors, and the best UX design agency firms answer all three without hesitating.</p>

<h3>Let's Build Something People Can Use</h3>
<p>You don't need a redesign, you need a product people can figure out, and whether you're launching something new, fixing something that isn't working, or scaling past your current interface, we'd like to hear about it.</p>
<p>As a UI UX design agency Dubai teams return to, we'd rather show you what we'd change than tell you. Book a free design audit and we'll review what you have, identify where users drop off, and give you a realistic picture of what fixing it involves, which is what UX design services should offer before asking for a signature. It's also how the ux design companies in dubai worth hiring tend to operate, and if you're comparing us against a UI UX design services USA provider, the process will look the same.</p>
<p><strong>Book Your Free Design Audit</strong></p>
HTML;

        $uxSections = [
            'hero' => [
                'is_active' => true,
                'title' => 'UI UX Design Services',
                'subtitle' => 'Create Meaningful Digital Experiences That Keep Users Engaged',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'UI UX Design Strategy',
                'title' => 'Your Digital Experience Should Do More Than Just Look Good',
                'subtitle' => 'It Should Turn Every User Interaction Into An Opportunity For Growth.',
                'content' => "<p>Your website or application is often the first place potential customers interact with your brand. But an attractive interface alone isn't enough. Confusing navigation, complicated user journeys, inconsistent layouts and poor accessibility can frustrate visitors and drive customers away.</p>"
                    . "<p>Is your digital platform designed around your users' needs? Can visitors easily navigate your website? Does your interface encourage meaningful interactions? Are you providing the experience your customers expect?</p>"
                    . '<p>At CoreUnity Solutions, we combine creative thinking, user research and design expertise to create digital experiences that work for your business. Our UX design services include user experience design services and UX UI design services that improve usability, engagement and customer satisfaction.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => "Whether you're launching a new digital product or improving an existing platform, our UX design agency delivers tailored solutions to bring your vision to life.",
                'bottom_content' => '<p>Build better digital experiences with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom UX/UI Design\n& Digital\nExperiences",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'Website UX/UI Design',
                        'description' => 'At CoreUnity Solutions, we create engaging website experiences that align with your brand identity and business objectives. Our experts apply user interface design services and UI design services to develop intuitive layouts, improve navigation and enhance customer engagement.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Mobile App UX/UI Design',
                        'description' => 'At CoreUnity Solutions, we design user-friendly mobile applications that make every interaction simple and enjoyable. Our UI UX design for mobile apps focuses on intuitive navigation, responsive interfaces and interactive elements to improve usability and customer engagement.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Dashboard & SaaS UX/UI Design',
                        'description' => 'At CoreUnity Solutions, we design functional dashboards and SaaS interfaces that simplify complex workflows. Our UI UX design services include organized layouts, interactive visualizations and user-focused features to improve productivity and support better business decisions.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Growth with\nExpert UX/UI Design",
                'description' => "At CoreUnity Solutions, unlock your digital product's full potential with user-focused design and modern design principles. Our team creates engaging interfaces that improve usability, strengthen customer relationships and support your brand's growth.",
                'stats' => [
                    ['number' => '150+', 'label' => 'Digital Experiences Designed'],
                    ['number' => '99%', 'label' => 'User-Focused Design Approach'],
                    ['number' => '68%', 'label' => 'Improved User Journey Efficiency'],
                    ['number' => '4.9/5', 'label' => 'Client Satisfaction'],
                ],
            ],
            'why_strategy' => [
                'is_active' => true,
                'title' => 'Why You Need to Start With Strategy',
                'subtitle' => 'Build Better Digital Experiences and Increase Your Revenue',
                'intro_content' => '<p>Designing your brand\'s digital platform without a proper UX strategy or understanding your audience is how to lose customers, waste resources and limit growth.</p>'
                    . '<p>In today\'s digital world, businesses face different customer expectations and challenges that demand thoughtful design solutions. An interface that works for one audience may not deliver the same experience for another. Choosing an experienced UI UX design company in Dubai helps businesses adapt to changing user expectations.</p>'
                    . '<p>All too often, poorly designed digital experiences turn profitable businesses into an also-ran. Does your brand offer an intuitive and accessible user experience? Don\'t miss opportunities to improve your digital performance. Now\'s the time to invest in professional UX design services and take your digital presence to the next level.</p>',
                'left_title' => 'A Professional UX Design Strategy Allows You To:',
                'left_content' => $toUl($uxLeftItems),
                'left_items' => $uxLeftItems,
                'right_title' => 'Without A Well-Defined, Effective UX Design Strategy, You Fail To:',
                'right_content' => $toUl($uxRightItems),
                'right_items' => $uxRightItems,
                'outro_text' => 'Jumping straight into interface design without understanding your users is one of the biggest business mistakes. Whether you hire UI UX designer professionals or choose a UI UX design agency Dubai, the right expertise matters. Compare UX design companies in Dubai before deciding. We also support businesses seeking UI UX design services USA with tailored digital solutions.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'UX design Process',
                'steps' => [
                    ['title' => 'Discovery & Research', 'description' => 'We learn your users, your market, and your goals before designing a single screen.'],
                    ['title' => 'Wireframing', 'description' => 'We map navigation and layout early, so structure is settled before visuals begin.'],
                    ['title' => 'Visual Design', 'description' => 'Our UI design services apply typography, color, and motion into a brand-aligned interface.'],
                    ['title' => 'Prototyping & Handoff', 'description' => 'We test with real users, then hand developers assets, so you never hire UI UX designers to bridge the gap.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $uxLongContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'UX/UI Design Services FAQs',
                'description' => 'Find Answers To Common Questions About Our UX/UI Design Solutions, Design Processes, Technologies, Project Timelines, Pricing And Choosing The Right Design Partner For Your Business.',
                'items' => [
                    ['question' => 'What do UX design services actually include?', 'answer' => "Research, information architecture, wireframes, interface design, prototyping, usability testing, and developer handoff all sit inside a full engagement, though most projects don't need every phase. We scope the work to what your product actually requires and tell you when a smaller piece would serve you better."],
                    ['question' => 'How much does UX design cost in Dubai?', 'answer' => "It depends on scope, because a usability audit sits at one end while a full product design engagement with research and a design system sits at the other. We quote per project after discovery, and we'll tell you honestly if your budget and your goals don't match yet."],
                    ['question' => 'How long does a UX design project take?', 'answer' => "A focused audit or design sprint runs two to four weeks, while a full product design engagement typically takes eight to sixteen weeks depending on complexity and how many platforms you're covering. We give you a realistic timeline during scoping and flag anything that could shift it."],
                    ['question' => "What's the difference between UI and UX design?", 'answer' => 'UX covers how a product works, including research, structure, flows, and testing, while UI covers how it looks and responds, including typography, colour, spacing, and interaction. Both matter, and the best results come from treating them as one process rather than two separate handoffs.'],
                    ['question' => 'Do you design for mobile apps as well as websites?', 'answer' => "Yes, and our UI UX design for mobile apps work covers native iOS, Android, and cross-platform builds. Mobile has its own constraints, thumb reach, gestures, offline states, so we don't treat it as a resized website, and we test on real devices rather than a browser window."],
                    ['question' => 'How do you handle developer handoff?', 'answer' => 'We deliver annotated assets, component documentation, and interactive prototypes developers can reference, and we stay available through the build to answer questions and review implementation. The goal is that what ships matches what was designed, so you never need to hire UI UX designer support just to translate between the two sides.'],
                    ['question' => 'Do you work with clients outside the UAE?', 'answer' => "We're based in Dubai, but our clients span the Gulf and the United States. Our UI UX design services USA engagements run on the same process as everything we deliver regionally, with overlapping hours so nothing waits a full day for a response."],
                    ['question' => 'How do you measure whether a design worked?', 'answer' => "Task completion rate, time on task, error frequency, conversion rate, and support ticket volume are the ones we track, measured against a baseline we set before starting. If a redesign doesn't move any of those numbers, it hasn't worked regardless of how it looks in a portfolio."],
                    ['question' => 'How do I choose among the UX design companies in Dubai?', 'answer' => 'Ask three questions: who does the research and will you see it, what happens if you disagree with a design direction, and who owns the files when the project ends. Vague answers are a warning sign, and the ui ux design company in Dubai firms worth hiring will answer all three without hesitating.'],
                    ['question' => "What's the first step?", 'answer' => "Book a free design audit, and we'll review your product, identify where users are dropping off, and tell you what we'd change. There's no commitment, and no obligation to proceed."],
                ],
            ],
        ];

        $uxPayload = [
            'title' => 'UX Design Services',
            'slug' => 'ux-design-services-in-dubai',
            'meta_title' => 'UX Design Services in Dubai: CoreUnity Solutions',
            'meta_description' => 'Looking for UX design services? CoreUnity is a UI UX design agency in Dubai crafting intuitive interfaces for web and mobile apps. Get a free design audit.',
            'detail_sections' => json_encode($uxSections),
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existingUx = DB::table('services')->whereNull('deleted_at')->where('slug', 'ux-design-services-in-dubai')->first();
        if ($existingUx) {
            DB::table('services')->where('id', $existingUx->id)->update($uxPayload);
        } else {
            DB::table('services')->insert(array_merge($uxPayload, ['sort_order' => 2, 'created_at' => $now]));
        }

        // ============================================================
        // 2. E-Commerce Development Services (/services/ecommerce-development-company-in-dubai)
        // ============================================================
        $ecomLeftItems = [
            ['text' => 'Improve online shopping experiences'],
            ['text' => 'Simplify product discovery'],
            ['text' => 'Optimize checkout processes'],
            ['text' => 'Integrate secure payment gateways'],
            ['text' => 'Automate inventory management'],
            ['text' => 'Improve mobile shopping experiences'],
            ['text' => 'Reduce cart abandonment'],
            ['text' => 'Streamline order processing'],
            ['text' => 'Support business scalability'],
            ['text' => 'Improve customer retention'],
            ['text' => 'Simplify product management'],
            ['text' => 'Connect third-party business systems'],
            ['text' => 'Strengthen brand credibility'],
            ['text' => 'Increase conversion opportunities'],
        ];

        $ecomRightItems = [
            ['text' => 'Understand customer expectations'],
            ['text' => 'Identify shopping experience issues'],
            ['text' => 'Optimize product catalogues'],
            ['text' => 'Provide convenient payment options'],
            ['text' => 'Manage inventory accurately'],
            ['text' => 'Simplify order fulfillment'],
            ['text' => 'Improve website performance'],
            ['text' => 'Deliver consistent mobile experiences'],
            ['text' => 'Reduce checkout friction'],
            ['text' => 'Integrate essential business tools'],
            ['text' => 'Support growing product volumes'],
            ['text' => 'Improve customer satisfaction'],
            ['text' => 'Track sales performance'],
            ['text' => 'Adapt to changing market demands'],
        ];

        $ecomLongContent = <<<'HTML'
<h2>Most online stores don't fail because they look dated</h2>
<p>They fail because somewhere between landing on a product page and completing a purchase, shoppers give up and every one of those abandoned carts is revenue you'll never see.</p>
<p>That's rarely a design failure. It's almost always a technical one: slow pages, confusing checkout, payment methods that don't match local expectations, or a catalogue that collapses under its own weight once it grows past a few hundred SKUs.</p>
<p>CoreUnity Solutions is an ecommerce development company in Dubai that treats every store as a commercial system rather than a digital shopfront. We start with how your customers buy, then build the technical foundation that makes those purchases happen.</p>

<h3>What Ecommerce Development Actually Involves</h3>
<p>The term gets used loosely, so it's worth being specific. A real ecommerce build covers:</p>
<ul>
    <li>Platform selection</li>
    <li>Catalogue architecture</li>
    <li>Product data modelling</li>
    <li>Checkout configuration</li>
    <li>Payment gateway integration</li>
    <li>Tax and shipping logic</li>
    <li>The admin tools your team uses every day after launch</li>
</ul>
<p>Our custom ecommerce development services cover all of it, from the first architecture decision through to launch and beyond.</p>

<h3>Why Platform Choice Matters More Than Most Teams Realise</h3>
<p>The platform you choose will shape what you can build for the next five years, and switching later is expensive enough that most businesses never do it.</p>
<p>A Shopify Development company works well for direct-to-consumer brands that want speed to market and don't need deep customisation. WooCommerce gives you more flexibility if you already run WordPress and want tighter control. Magento and Adobe Commerce suit larger catalogues with complex pricing and multi-store requirements.</p>
<p>For some clients, none of these fit and a headless build makes more sense.</p>
<p>We don't have a house platform. The recommendation depends on your catalogue, your team, and where you expect to be in three years.</p>

<h3>Custom Builds vs Off-the-Shelf Builders</h3>
<p>Drag-and-drop builders are fine until they aren't. They're fast to launch and easy to start with, but they cap out on performance, on checkout customisation, on how many products you can manage before the admin becomes unworkable.</p>
<p>Custom ecommerce development removes those ceilings. When you own the code, you can add features that don't exist as apps, build integrations with your ERP or CRM, and tune performance in ways that template platforms simply don't allow.</p>

<h3>Checkout Is Where Stores Make or Lose Money</h3>
<p>Most conversion loss happens in the last three screens.</p>
<p>A checkout that requires an account before purchase, hides shipping costs until the final step, or times out when a payment fails will cost you sales every single day. These aren't edge cases, they're the default behaviour of most stores, and fixing them is one of the highest-return projects any ecommerce business can run.</p>
<p>Every store we build treats checkout as the centre of the project rather than an afterthought, with guest checkout, visible shipping costs, saved payment methods, and error handling that tells shoppers what actually went wrong.</p>

<h3>B2B Stores Have Different Rules</h3>
<p>Selling to businesses isn't the same as selling to consumers, and treating them with the same architecture almost always fails.</p>
<p>B2B buyers expect:</p>
<ul>
    <li>Tiered pricing</li>
    <li>Quote requests</li>
    <li>Purchase-order workflows</li>
    <li>Account-based catalogues</li>
</ul>
<p>Our B2B ecommerce development work builds for those realities from the start, rather than trying to bolt business logic onto a consumer storefront after the fact.</p>

<h3>Performance and Security Aren't Optional</h3>
<p>A slow store loses shoppers before they see anything. A breached one loses their trust permanently, and in some jurisdictions, a great deal more than that.</p>
<p>Every build we ship is engineered for Core Web Vitals from the ground up, not retrofitted after launch when performance problems are far more expensive to fix. That means server-side rendering where it makes sense, image optimisation across the catalogue, and caching layers that survive traffic spikes.</p>
<p>Security sits inside the architecture rather than on top of it. We take care of:</p>
<ul>
    <li>PCI-compliant payment handling</li>
    <li>Encrypted customer data</li>
    <li>Validated inputs</li>
    <li>Access controls that match how your team actually works</li>
</ul>

<h3>Testing Before Launch Saves Money After</h3>
<p>We test across browsers, devices, and payment flows, including the failure cases most teams never check:</p>
<ul>
    <li>Declined cards</li>
    <li>Expired sessions</li>
    <li>Out-of-stock items during checkout</li>
    <li>Addresses that don't match a shipping zone</li>
</ul>
<p>An ecommerce development company in Dubai that skips this step is saving its own time at your expense.</p>

<h3>Working Across the UAE and the USA</h3>
<p>Our headquarters is in Dubai, and most of our regional clients come to us as an ecommerce website development UAE partner for stores serving the Gulf market. That means understanding local payment preferences, delivery expectations, and the currencies and languages shoppers here actually use.</p>
<p>Our ecommerce development company USA work runs on the same process with overlapping hours, so clients in North America aren't waiting a full day for answers. Whether you're an ecommerce website development company Dubai comparison-shopping against overseas options, or a US brand expanding into the Middle East, the standard doesn't change.</p>

<h3>How We Measure Success</h3>
<p>Design opinions don't matter here. Numbers do.</p>
<p>Before starting, we set a baseline across:</p>
<ul>
    <li>Conversion rate</li>
    <li>Average order value</li>
    <li>Cart abandonment</li>
    <li>Page load time</li>
    <li>Revenue per session</li>
</ul>
<p>After launch, we track those figures monthly, with the same reporting you'd expect from any serious commercial partner. If an ecommerce development company in Dubai can't tell you what it's measuring before the project starts, that's a warning sign worth paying attention to.</p>

<h3>Choosing a Partner</h3>
<p>If you're comparing ecommerce development agencies, ask four things:</p>
<ul>
    <li>What platform do you recommend for my catalogue, and why?</li>
    <li>What happens if I want to move to a different platform later?</li>
    <li>Who owns the code?</li>
    <li>What does a realistic launch timeline look like for a store my size?</li>
</ul>
<p>Vague answers to any of those questions usually mean the agency is selling a template rather than a build. An ecommerce development company in Dubai worth hiring will answer all four specifically.</p>
<p>The best ecommerce development company in Dubai for your project won't always be the one with the biggest portfolio, it'll be the one asking the most questions before quoting.</p>

<h3>Let's Build a Store That Sells</h3>
<p>You don't need another website. You need a store that turns visitors into revenue.</p>
<p>Whether you're launching for the first time, replatforming because your current setup has hit its limits, or fixing a store that isn't converting the way it should, we'd like to hear about it.</p>
<p>Book a free consultation and we'll review your current setup, identify where you're losing sales, and give you a realistic picture of what fixing it involves. As an ecommerce development company in Dubai, we'd rather show you what we'd change than tell you.</p>
<p><strong>Book Your Free Ecommerce Consultation</strong></p>
HTML;

        $ecomSections = [
            'hero' => [
                'is_active' => true,
                'title' => 'E-Commerce Development Services',
                'subtitle' => 'Build Online Stores That Turn Visitors Into Customers',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'E-Commerce Development Strategy',
                'title' => 'Your Online Store Should Do More Than Just Sell Products',
                'subtitle' => 'It Should Turn Every Shopping Experience Into An Opportunity For Growth.',
                'content' => "<p>Your e-commerce website is often the first place potential customers interact with your brand. But an attractive storefront alone isn't enough. Complicated navigation, slow loading speeds, limited payment options and lengthy checkout processes can frustrate shoppers and cost you sales.</p>"
                    . '<p>Is your online store designed around your customers\' needs? Can shoppers find products easily? Does your checkout process encourage completed purchases? Are your systems ready to handle business growth?</p>'
                    . '<p>At CoreUnity Solutions, we combine technical expertise, creative thinking and business strategy to build online stores that deliver results. As an ecommerce development company in Dubai, we create scalable platforms with secure payments, seamless integrations and customer-focused shopping experiences.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => "Whether you're launching a new store or upgrading an existing platform, our ecommerce website development Dubai solutions focus on performance, usability and sustainable growth.",
                'bottom_content' => '<p>Build a better online shopping experience with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom E-Commerce\nDevelopment & Digital\nShopping Experiences",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'Custom E-Commerce Website Development',
                        'description' => 'At CoreUnity Solutions, we build tailored online stores that match your brand identity and business goals. Our custom ecommerce development solutions include flexible storefronts, advanced product catalogues, secure payment integrations and optimized shopping experiences.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Shopify E-Commerce Development',
                        'description' => 'At CoreUnity Solutions, we develop scalable Shopify stores that simplify online selling. As a Shopify development company, we deliver customized themes, application integrations, product management features and seamless checkout experiences.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'B2B & Enterprise E-Commerce Development',
                        'description' => 'At CoreUnity Solutions, we build advanced online platforms for businesses managing complex sales operations. Our B2B ecommerce development solutions include bulk ordering, custom pricing, customer portals, inventory synchronization and automated workflows.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Growth with\nE-Commerce Development",
                'description' => "At CoreUnity Solutions, unlock your online business's full potential with scalable technology and conversion-focused development. Our team builds high-performance stores that simplify shopping, streamline operations and support long-term business growth.",
                'stats' => [
                    ['number' => '150+', 'label' => 'Digital Projects Delivered'],
                    ['number' => '99%', 'label' => 'Client-Focused Development Approach'],
                    ['number' => '68%', 'label' => 'Improved Operational Efficiency'],
                    ['number' => '4.9/5', 'label' => 'Client Satisfaction'],
                ],
            ],
            'why_strategy' => [
                'is_active' => true,
                'title' => 'Why You Need to Start With Strategy',
                'subtitle' => 'Build Better Online Stores and Increase Your Revenue',
                'intro_content' => '<p>Launching an online store without a clear e-commerce strategy can lead to poor customer experiences, abandoned carts and missed revenue opportunities.</p>'
                    . "<p>Today's online shoppers expect fast loading pages, convenient payment options, accurate product information and simple checkout experiences. Choosing an experienced ecommerce development company Dubai businesses trust helps you build a store that meets these expectations.</p>"
                    . '<p>A poorly developed e-commerce platform can limit your growth even when your products and marketing are strong. Does your store offer a seamless shopping experience? Can your systems handle increasing orders? Are you making it easy for customers to complete their purchases? Now is the time to invest in professional ecommerce website development UAE businesses need to compete and grow.</p>',
                'left_title' => 'A Professional E-Commerce Strategy Allows You To:',
                'left_content' => $toUl($ecomLeftItems),
                'left_items' => $ecomLeftItems,
                'right_title' => 'Without A Well-Planned E-Commerce Strategy, You Risk Failing To:',
                'right_content' => $toUl($ecomRightItems),
                'right_items' => $ecomRightItems,
                'outro_text' => 'Choosing the right development partner is equally important. Whether you need custom ecommerce development services or a complete storefront rebuild, the right technical expertise matters. Compare providers carefully before selecting an ecommerce development company in Dubai for your business. Our team also supports international projects through our ecommerce development company USA services.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'Ecommerce Web Development Process',
                'steps' => [
                    ['title' => 'Discovery & Strategy', 'description' => 'We analyze your products, your customers, and your market before designing a single screen.'],
                    ['title' => 'UX/UI Design', 'description' => 'We design shopping experiences around how your customers actually buy, not how we assume they do.'],
                    ['title' => 'Development & Integration', 'description' => 'Every store we build runs on a scalable, secure foundation. Payment gateways, shipping, and CRM included.'],
                    ['title' => 'Testing & Launch', 'description' => 'We test across every device and browser, so launch day is uneventful in the best way.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $ecomLongContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'E-Commerce Development FAQs',
                'description' => 'Find answers to common questions about our e-commerce development solutions, platforms, payment integrations, project timelines, pricing and choosing the right development partner for your business.',
                'items' => [
                    ['question' => 'What does e-commerce website development include?', 'answer' => 'E-commerce website development includes storefront design, product catalogue management, shopping cart functionality, checkout development, payment gateway integration and order management. Additional features may include inventory synchronization, customer accounts and third-party integrations.'],
                    ['question' => 'How much does e-commerce website development cost in Dubai?', 'answer' => 'The cost depends on platform selection, store complexity, product volume, custom features and required integrations. A standard Shopify store generally requires less custom development than a bespoke enterprise platform. We assess your requirements before providing a project-specific proposal.'],
                    ['question' => 'How long does it take to develop an e-commerce website?', 'answer' => 'Timelines depend on the size and complexity of your online store. A standard storefront may require a few weeks, while complex platforms with ERP integrations and specialized workflows can take several months. We establish a realistic schedule during project planning.'],
                    ['question' => 'Which e-commerce platforms do you work with?', 'answer' => 'We develop e-commerce solutions using Shopify Plus, WooCommerce and bespoke Laravel-based platforms. As an ecommerce development company in Dubai, we help businesses select the right technology based on their product catalogue, business model, integration requirements and future growth plans.'],
                    ['question' => 'Do you provide custom e-commerce development?', 'answer' => 'Yes. Our custom ecommerce development services include tailored storefronts, specialized product features, payment integrations and business workflows. We also build flexible solutions for businesses that need more than standard e-commerce templates.'],
                    ['question' => 'Can you integrate payment gateways into my online store?', 'answer' => 'Yes. We support integrations with payment solutions such as Stripe, Telr, Tabby, Tamara and Apple Pay, subject to provider availability and business eligibility. We focus on secure transaction processing and convenient checkout experiences.'],
                    ['question' => 'Do you develop B2B e-commerce platforms?', 'answer' => 'Yes. Our B2B ecommerce development solutions can include wholesale catalogues, customer-specific pricing, bulk ordering, business accounts and automated workflows. We build platforms around your sales process and customer requirements.'],
                    ['question' => 'Do you work with clients outside the UAE?', 'answer' => 'Yes. Although our team is based in Dubai, we support international e-commerce projects. Our ecommerce website development UAE capabilities extend to global markets, including businesses seeking ecommerce development company USA solutions.'],
                ],
            ],
        ];

        $ecomPayload = [
            'title' => 'E-Commerce Development Services',
            'slug' => 'ecommerce-development-company-in-dubai',
            'meta_title' => 'E-Commerce Development Company in Dubai: CoreUnity',
            'meta_description' => 'Looking for an ecommerce development company in Dubai? CoreUnity builds custom, high-converting online stores for B2B and D2C brands.',
            'detail_sections' => json_encode($ecomSections),
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existingEcom = DB::table('services')->whereNull('deleted_at')->where('slug', 'ecommerce-development-company-in-dubai')->first();
        if ($existingEcom) {
            DB::table('services')->where('id', $existingEcom->id)->update($ecomPayload);
        } else {
            DB::table('services')->insert(array_merge($ecomPayload, ['sort_order' => 3, 'created_at' => $now]));
        }

        // ============================================================
        // 3. Link both new services inside Menu Mega Menu
        // ============================================================
        if (Schema::hasTable('menu_sections') && Schema::hasColumn('menu_sections', 'mega_menu_categories')) {
            foreach (DB::table('menu_sections')->get() as $menu) {
                $categories = json_decode((string) ($menu->mega_menu_categories ?? ''), true);
                if (! is_array($categories)) {
                    continue;
                }

                $changed = false;
                foreach ($categories as &$cat) {
                    $title = $cat['title'] ?? '';
                    $items = is_array($cat['items'] ?? null) ? $cat['items'] : [];

                    if ($title === 'Web Design & Development') {
                        $hasUx = collect($items)->contains(fn ($i) => ($i['internal_url'] ?? '') === '/services/ux-design-services-in-dubai');
                        if (! $hasUx) {
                            $items[] = [
                                'label' => 'UX Design Services',
                                'link_type' => 'internal',
                                'internal_url' => '/services/ux-design-services-in-dubai',
                                'custom_url' => '/services/ux-design-services-in-dubai',
                                'is_active' => true,
                            ];
                            $cat['items'] = $items;
                            $changed = true;
                        }
                    }

                    if ($title === 'eCommerce Marketing') {
                        foreach ($items as &$item) {
                            if (($item['label'] ?? '') === 'eCommerce Web Design') {
                                $item['link_type'] = 'internal';
                                $item['internal_url'] = '/services/ecommerce-development-company-in-dubai';
                                $item['custom_url'] = '/services/ecommerce-development-company-in-dubai';
                                $changed = true;
                            }
                        }
                        unset($item);
                        $cat['items'] = $items;
                    }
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

