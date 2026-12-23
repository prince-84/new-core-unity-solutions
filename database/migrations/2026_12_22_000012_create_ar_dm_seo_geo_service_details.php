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
        // 1. Augmented Reality Development
        // ============================================================
        $arLeft = $toItems([
            'Improve customer engagement',
            'Showcase products interactively',
            'Increase purchasing confidence',
            'Create realistic product previews',
            'Enhance online shopping experiences',
            'Reduce product return rates',
            'Improve product demonstrations',
            'Strengthen brand experiences',
            'Reach wider audiences',
            'Simplify product discovery',
            'Support marketing campaigns',
            'Increase customer interaction',
            'Explore new business opportunities',
        ]);
        $arRight = $toItems([
            'Identify suitable AR technologies',
            'Define clear project objectives',
            'Understand customer expectations',
            'Choose the right development platforms',
            'Create effective user experiences',
            'Optimize application performance',
            'Integrate interactive functionalities',
            'Manage development resources',
            'Control project expenses',
            'Deliver realistic 3D experiences',
            'Improve customer engagement',
            'Measure campaign performance',
            'Maintain application compatibility',
            'Scale your digital experiences',
        ]);

        $arLong = <<<'HTML'
<h2>The trend is constant across the industry</h2>
<p>When a brand introduces an AR filter or a virtual try-on, it is extensively shared in the first few days, engagement jumps, and then interest drops. By week three, the campaign has been discontinued, and the team is quietly questioning whether AR was worthwhile.</p>
<p>That failure almost never comes from bad technology. It comes from an AR experience built for novelty rather than for a job. Filters get shared because they're new, not because they're useful, and once the novelty wears off there's nothing left to hold attention.</p>
<p>Our augmented reality development services start with a different question: what should the customer be able to do that they can't do today? If a clear answer exists, we build it. If it doesn't, we say so before anyone spends a budget. That discipline is what separates AR development solutions that stay in market from ones that get shelved after a fortnight.</p>

<h3>What a Full AR Engagement Actually Covers</h3>
<p>The term gets used loosely, so it's worth being specific. A complete engagement covers:</p>
<ul>
    <li>Discovery</li>
    <li>Use case validation</li>
    <li>3D asset creation</li>
    <li>Interaction design</li>
    <li>Platform selection</li>
    <li>Integration with your existing systems</li>
    <li>Deployment</li>
    <li>Post-launch refinement</li>
</ul>
<p>Every project we run moves through those stages, though not every client needs the same depth in each one. Some arrive with a clear use case and want help with production. Others want help finding the right use case first. And others need an existing augmented reality application development project rebuilt because it never worked the way it was supposed to.</p>
<p>If you're evaluating AR app development company options, ask what happens after launch. The answer tells you whether you're hiring a partner or a vendor. A serious set of AR application development services should cover the full sequence, and the honest version tells you which parts you actually need rather than selling the complete package by default.</p>

<h3>AR Product Visualization Changes How Customers Decide</h3>
<p>Product visualization is where AR delivers its clearest commercial return, because the problem it solves is one every retailer knows: customers can't picture what they're buying.</p>
<p>A shopper looking at a sofa on a website can't tell whether it will fit their living room. Someone considering a pair of sunglasses can't tell whether the shape suits their face. A customer browsing furniture has no way to know whether the colour will match their walls. All three hesitate, and hesitation costs conversions.</p>
<p>AR product visualization removes that hesitation. A customer points a phone at their space and sees the product in it, at scale, in their own lighting. Purchase confidence goes up, returns go down, and the customer makes a decision in the moment rather than opening twelve tabs to compare.</p>
<p>That's the same logic behind AR product demo experiences in B2B. A sales team that can put a piece of equipment, a building, or a machine into a customer's space closes faster, because the buyer understands what they're getting before the contract is signed.</p>

<h3>Why Augmented Reality Ecommerce Works</h3>
<p>The commercial case for AR in retail has been established for years now, and it's worth stating plainly. Augmented reality ecommerce reduces returns, because customers who visualize a product in their own space are more likely to keep it. It increases conversion, because hesitation gets resolved in the moment rather than in a review section. And it reduces the support burden, because fewer customers write in asking whether something will fit.</p>
<p>Furniture, eyewear, cosmetics, footwear, home goods, and consumer electronics are the categories where the returns are most visible. In each case, the AR experience answers a question the customer would otherwise have to guess at, and guessing is what stops purchases.</p>
<p>That's also why augmented reality solutions built for retail succeed more often than campaigns. A try-on tool keeps earning its place on the product page for years. A campaign filter stops earning anything after the novelty fades.</p>

<h3>Custom Builds vs Templates</h3>
<p>There's no shortage of AR template platforms and filter builders you can subscribe to, and for a one-off marketing moment a template is often the right answer because it's cheaper, faster, and easy to test.</p>
<p>Where templates break down is when the experience has to do something specific to your business. A generic try-on won't reflect how your products actually behave. A template 3D viewer won't integrate with your ecommerce stack. And none of them will connect to the CRM your sales team already runs on.</p>
<p>That's where AR app development and true custom AR development earn their cost. A custom build trains on your assets, respects your brand, and connects to the systems your operation depends on. The tradeoff is upfront time and budget, and the return is an experience that stays useful rather than one you outgrow in a year.</p>

<h3>Should You Hire Augmented Reality Developers In-House?</h3>
<p>It depends on how much ongoing Augmented reality development services you expect. If you have a steady pipeline of campaigns, a permanent team can make sense. If your AR projects are periodic, seasonal, or tied to specific launches, the calculus changes.</p>
<p>The work that most in-house teams underestimate isn't the initial build. It's the ongoing layer:</p>
<ul>
    <li>Asset updates</li>
    <li>OS and platform changes</li>
    <li>Tracking adjustments</li>
    <li>Improvements based on real usage data</li>
</ul>
<p>Most brands find it cheaper to hire augmented reality developers on a retained basis through a partner than to build and keep that capacity internally.</p>

<h3>Working Across Dubai and the USA</h3>
<p>Our team is based in Dubai, and most regional clients come to us after searching for AR development company USA or regional alternatives and comparing what each offers. The choice usually comes down to time zone coverage, sector experience, and whether the studio has worked inside their specific industry.</p>
<p>Our AR development services cover the UAE and wider Gulf region, with local language and cultural context built in from the start rather than translated afterward. For North American clients, we run the same process with overlapping hours, so nothing waits a full day for a response.</p>

<h3>How We Measure Success</h3>
<p>We don't report session counts and call it done. The numbers that matter depend on the use case:</p>
<ul>
    <li>Conversion rate and return rate for product visualization</li>
    <li>Engagement time and share rate for campaigns</li>
    <li>Sales cycle length for B2B demos</li>
</ul>
<p>Every engagement starts with a baseline, and we track against those figures after launch. If a try-on tool has high engagement but no measurable lift in conversion, it hasn't worked. That's the standard we hold our augmented reality development services to, and it's why AR development solutions that only measure usage are usually solving the wrong problem.</p>

<h3>Let's Talk About Where AR Actually Helps</h3>
<p>Not every business needs Augmented reality development services. Some need better photography. Some need a 3D web viewer. Some need to build one try-on tool and stop there.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you an experience you don't need. Book a free consultation and we'll look at your use case, identify where AR would genuinely help, and tell you where it wouldn't.</p>
<p><strong>Book Your Free AR Consultation</strong></p>
HTML;

        $upsertService(
            'Augmented Reality Development',
            'augmented-reality-development-services',
            'Augmented Reality Development Services in Dubai | CoreUnity Solutions',
            'Looking for augmented reality development services? CoreUnity Solutions builds interactive AR experiences that engage customers and grow your business.',
            [
                'hero' => [
                    'is_active' => true,
                    'title' => 'Augmented Reality Development Services',
                    'subtitle' => 'Bring Digital Experiences Into the Real World With Interactive AR',
                    'button_text' => 'CONTACT US NOW',
                    'button_link' => '#proposal-form',
                ],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Augmented Reality Development Strategy',
                    'title' => 'Your Business Needs More Than Just Digital Experiences',
                    'subtitle' => 'It Needs Interactive AR Solutions That Engage Customers and Drive Growth.',
                    'content' => '<p>Customers want more than static images and traditional product demonstrations. They want to explore, interact, and experience products before making purchasing decisions. Augmented reality makes this possible by blending digital content with the physical world.</p>'
                        . '<p>Are your customers able to visualize products before purchasing? Can they interact with your offerings without visiting your store? Are you using immersive technology to improve customer engagement and increase conversions?</p>'
                        . '<p>At CoreUnity Solutions, our augmented reality development services combine advanced technology, creative design, and interactive features to build meaningful digital experiences. Our AR solutions help businesses showcase products, improve customer experiences, and create new opportunities for growth.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need virtual try-ons, interactive product demonstrations, or browser-based AR experiences, our team develops customized solutions around your business objectives.',
                    'bottom_content' => '<p>Transform customer experiences with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Custom AR\nSolutions &\nDevelopment",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'AR Application Development', 'description' => 'At CoreUnity Solutions, we build interactive applications that connect digital experiences with the physical world. Our AR application development services include customized features, 3D environments, and real-time interactions designed to improve customer engagement and support business growth.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'AR Product Visualization & Ecommerce', 'description' => 'At CoreUnity Solutions, we create immersive shopping experiences that allow customers to visualize products in their surroundings before purchasing. Our AR product visualization solutions include virtual try-ons, realistic 3D previews, and interactive shopping features that reduce product returns.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Interactive AR Experiences & Product Demonstrations', 'description' => 'At CoreUnity Solutions, we develop engaging AR experiences that help businesses demonstrate products and communicate their value. From interactive packaging to browser-based demonstrations, our AR product demo solutions make product discovery more engaging and accessible.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Innovation with\nAdvanced AR Solutions",
                    'description' => 'At CoreUnity Solutions, our augmented reality development services help businesses turn ordinary interactions into immersive digital experiences. Our team builds scalable AR applications that improve product discovery, strengthen customer engagement, and support business innovation.',
                    'stats' => [
                        ['number' => '80+', 'label' => 'AR Projects'],
                        ['number' => '40%', 'label' => 'Fewer Returns'],
                        ['number' => '2.5x', 'label' => 'More Engagement'],
                        ['number' => '100%', 'label' => 'Mobile Ready'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Create Interactive Experiences and Improve Customer Engagement',
                    'intro_content' => '<p>Introducing augmented reality without a clear strategy or the right technology can result in unnecessary expenses and limited business value.</p>'
                        . "<p>Today's customers expect convenient ways to explore products and make informed purchasing decisions. Traditional photographs and product descriptions may not provide enough information to build buying confidence. Augmented reality solutions bridge this gap by allowing customers to interact with digital products in real-world environments.</p>"
                        . '<p>From retail and ecommerce to real estate, education, and healthcare, AR creates new opportunities for businesses. With the right AR development solutions, companies can improve product presentations, simplify demonstrations, and deliver more engaging customer experiences. At CoreUnity Solutions, our augmented reality development services focus on building practical applications that support measurable business objectives. Partner with an experienced development team and discover how AR can transform your digital presence.</p>',
                    'left_title' => 'A Professional AR Development Strategy Allows You To:',
                    'left_content' => $toUl($arLeft),
                    'left_items' => $arLeft,
                    'right_title' => 'Without A Well-Defined AR Development Strategy, You Fail To:',
                    'right_content' => $toUl($arRight),
                    'right_items' => $arRight,
                    'outro_text' => 'Investing in AR without a structured approach can limit your results and waste valuable resources. Our AR development services focus on identifying the right opportunities, selecting suitable technologies, and building experiences that deliver lasting business value.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Augmented Reality Development Process',
                    'steps' => [
                        ['title' => 'Discovery', 'description' => 'We understand your business, audience, and project requirements before development begins.'],
                        ['title' => 'Design & Prototyping', 'description' => 'We create 3D concepts and interactive prototypes to establish the experience.'],
                        ['title' => 'Development', 'description' => 'We build realistic AR environments, interactive features, and optimized applications.'],
                        ['title' => 'Deployment', 'description' => 'We test, launch, and optimize your AR experience across supported devices and platforms.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $arLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Augmented Reality Development Services FAQs',
                    'description' => 'Find Answers To Common Questions About Augmented Reality Development Services, AR Applications, Interactive Product Experiences, Technologies, Project Costs, And Choosing The Right Development Partner.',
                    'items' => [
                        ['question' => 'What Are Augmented Reality Development Services?', 'answer' => 'Augmented reality development services involve creating interactive digital experiences that combine virtual content with real-world environments. CoreUnity Solutions develops customized applications, product visualizations, and immersive experiences for businesses.'],
                        ['question' => 'What Are AR Development Solutions Used For?', 'answer' => 'AR development solutions help businesses showcase products, improve customer engagement, and create interactive demonstrations. They are commonly used in retail, ecommerce, real estate, education, and healthcare.'],
                        ['question' => 'What AR Application Development Services Does CoreUnity Solutions Offer?', 'answer' => 'Our AR application development services include virtual try-ons, interactive product previews, WebAR experiences, and customized applications. We develop solutions based on your business requirements and target audience.'],
                        ['question' => 'How Much Does AR Application Development Cost?', 'answer' => 'Costs depend on application complexity, features, 3D assets, integrations, and supported devices. As an AR app development company, we provide customized development options based on your project scope.'],
                        ['question' => 'Can I Hire Augmented Reality Developers for a Custom Project?', 'answer' => 'Yes. You can hire augmented reality developers to build interactive applications, virtual product demonstrations, and customized experiences. Our team focuses on delivering solutions aligned with your business goals.'],
                        ['question' => 'What Is the Difference Between AR and VR Development?', 'answer' => 'AR adds digital elements to real-world environments, while VR creates completely virtual environments. Both technologies offer different opportunities for businesses depending on their audience and objectives.'],
                        ['question' => 'How Does AR Product Visualization Improve Ecommerce?', 'answer' => 'AR product visualization allows customers to see products in their surroundings before purchasing. It improves buying confidence, supports product discovery, and helps businesses create more engaging shopping experiences.'],
                        ['question' => 'What Is Augmented Reality Ecommerce?', 'answer' => 'Augmented reality ecommerce allows online shoppers to interact with digital product models, preview furniture in their homes, and try virtual products. Our AR app development approach helps businesses create interactive shopping experiences.'],
                        ['question' => 'What Technologies Are Used for AR Development?', 'answer' => 'We use technologies such as Unity, ARKit, ARCore, and WebAR to develop interactive applications. Our augmented reality application development approach focuses on compatibility, performance, and engaging user experiences.'],
                        ['question' => 'Why Choose CoreUnity Solutions as Your AR Development Company?', 'answer' => 'CoreUnity Solutions combines technical expertise, creative design, and modern technologies to deliver customized AR experiences. As an experienced AR development company USA businesses can work with, we support projects across international markets.'],
                    ],
                ],
            ],
            8
        );

        // ============================================================
        // 2. Digital Marketing (Best Digital marketing agency in UAE)
        // ============================================================
        $dmLeft = $toItems([
            'Improve online visibility',
            'Generate qualified leads',
            'Increase website traffic',
            'Reach your target audience',
            'Build brand awareness',
            'Improve customer engagement',
            'Increase conversion rates',
            'Reduce advertising costs',
            'Maximize marketing returns',
            'Strengthen brand reputation',
            'Improve search rankings',
            'Attract potential customers',
            'Scale marketing campaigns',
        ]);
        $dmRight = $toItems([
            'Identify your target audience',
            'Define clear marketing goals',
            'Choose suitable advertising platforms',
            'Allocate marketing budgets effectively',
            'Understand campaign performance',
            'Generate consistent leads',
            'Improve conversion rates',
            'Build brand recognition',
            'Optimize advertising campaigns',
            'Measure return on investment',
            'Understand customer behavior',
            'Compete with industry leaders',
            'Identify profitable opportunities',
            'Scale your business effectively',
        ]);

        $dmLong = <<<'HTML'
<h2>Digital marketing has a measurement problem, and it's costing businesses real money</h2>
<p>Impressions, traffic, and engagement are all easy to report and easy to inflate. Revenue is harder, which is why so few agencies put it at the top of the monthly deck. The gap between the two is where most marketing budgets quietly disappear.</p>
<p>That gap between activity and outcome is the single most common problem in digital marketing, and it exists because most agencies are set up to deliver deliverables rather than results. Being the best digital marketing agency in UAE is usually judged on awards and case studies, and it should be judged on whether the numbers in your business changed. That's the standard we hold ourselves to, and it's why every engagement starts with the metric you want to move. It's also why clients looking for the best digital marketing agency in UAE tend to notice the difference in month two rather than month twelve.</p>

<h3>What a Connected Strategy Actually Looks Like</h3>
<p>Most businesses come to us running three or four channels that don't talk to each other. SEO is handled by one freelancer, Google Ads agency work sits with a media buyer, social is managed in-house by whoever has time, and nobody is looking at the whole picture.</p>
<p>The problem with that setup isn't the quality of any individual channel. It's that when SEO content and paid search target different keywords, or when your social ads contradict your landing page messaging, the budget quietly works against itself. A proper digital marketing company in Dubai engagement starts by mapping what each channel is doing and where the overlaps are. For businesses comparing a digital marketing company in Dubai against a full-service alternative, this mapping step is usually where the gaps surface.</p>

<h3>Why We Lead With Paid Media</h3>
<p>Paid channels are usually where the fastest returns come from, which is why we tend to start there.</p>
<p>A paid media agency engagement gives you something SEO can't: data within days rather than months. You learn which audiences respond, which messages convert, and which offers fall flat. Performance marketing services built around that principle look different from traditional campaigns, because every ad set has a clear target cost per acquisition and every creative has a hypothesis behind it. For businesses wanting a Google Ads agency that treats spend as an investment rather than a line item, that's the operating model. It's also why performance marketing services engagements rarely run longer than four weeks before the first meaningful budget shift.</p>

<h3>Small Business and Startup Marketing Works Differently</h3>
<p>The advice that applies to an established brand rarely fits a company that's still finding its footing.</p>
<p>For early-stage businesses, the priorities are different. There's usually a limited budget, no established audience, and no historical data to work from. We work with clients who need digital marketing packages for small businesses that make sense at their size rather than a scaled-down enterprise plan. As a digital marketing agency for startups, the focus is different again, because pre-product-market-fit companies need to test messaging hypotheses quickly rather than optimize a funnel that hasn't been validated yet.</p>
<p>Our digital marketing services for startups are built around short cycles and fast feedback. For founders who need that kind of responsiveness, an affordable digital marketing services engagement structured around experiments usually delivers more than a full retainer. If you're a digital marketing company for small business comparison shopping, the question worth asking is what happens in month two if the first channel doesn't work.</p>
<p>Clients who've worked with a digital marketing agency for startups before often arrive with clear expectations about reporting cadence. Ours is weekly. Any digital marketing services for startups engagement that reports monthly is usually too slow to act on what the data shows.</p>

<h3>Where Social Fits Into the Mix</h3>
<p>Social media works when it has a job. It fails when it's treated as a box to tick.</p>
<p>For some brands, the job is awareness: getting a product in front of new audiences at a cost per impression that paid search can't match. For others, it's community. A social media marketing agency Dubai brands trust should tell you which job social is doing for you before proposing a content calendar. That's also why social media marketing agency Dubai work tends to focus on one primary objective at a time.</p>

<h3>Working Across the UAE and Beyond</h3>
<p>Our team is based in Dubai, and most regional clients come to us through a digital marketing UAE search or a referral from another founder. That means understanding local buying behaviour, regional ad platform nuances, and the payment and messaging channels customers here actually use. For businesses outside the region, a digital marketing UAE search often surfaces agencies that don't actually operate locally, which is worth checking before you shortlist.</p>
<p>For North American clients, we run the same process with overlapping hours. Our digital marketing packages for small business work there follows the same standard as everything we deliver regionally.</p>

<h3>How We Measure Success</h3>
<p>We don't report impressions and call it done. Every engagement starts with a baseline across the metrics that matter to your business, whether that's cost per qualified lead, revenue per session, return on ad spend, or something else entirely.</p>
<p>After launch, we track against those figures monthly. If a campaign has high engagement but no measurable lift in pipeline, it hasn't worked. That's the standard we hold our performance marketing services to. It's also the reason a paid media agency engagement with us starts with a baseline rather than a campaign plan.</p>

<h3>Let's Talk About the Number You Want to Move</h3>
<p>Not every business needs a full-funnel strategy. Some need one channel fixed. Some need to know whether their current agency is actually performing.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a retainer you don't need. Book a free consultation and we'll look at your current setup, identify where the biggest opportunity is, and tell you what we'd change. That's what the best digital marketing agency in UAE should offer before asking for a signature.</p>
<p><strong>Book a Free Marketing Audit</strong></p>
HTML;

        $upsertService(
            'Best Digital marketing agency in UAE',
            'best-digital-marketing-agency-in-uae',
            'Best Digital Marketing Agency in UAE: CoreUnity Solutions',
            'Looking for the Best Digital marketing agency in UAE? CoreUnity Solutions delivers SEO, and social media strategies that grow your business.',
            [
                'hero' => [
                    'is_active' => true,
                    'title' => 'Best Digital marketing agency in UAE',
                    'subtitle' => 'Turn Your Marketing Investment Into Measurable Business Growth',
                    'button_text' => 'CONTACT US NOW',
                    'button_link' => '#proposal-form',
                ],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Digital Marketing Strategy',
                    'title' => 'Your Business Needs More Than Just Online Visibility',
                    'subtitle' => 'It Needs Marketing Strategies That Attract Customers and Drive Growth.',
                    'content' => '<p>Your business needs more than website traffic and social media followers. It needs marketing strategies that attract the right audience, generate qualified leads, and increase revenue.</p>'
                        . '<p>Are your campaigns reaching potential customers? Are you converting website visitors into paying clients? Are you getting measurable returns from your marketing investment?</p>'
                        . '<p>At CoreUnity Solutions, our digital marketing services combine creative strategies, targeted campaigns, and performance analytics. As the Best Digital marketing agency in UAE, we help businesses improve online visibility and achieve measurable growth.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need SEO, paid advertising, or social media campaigns, our team develops customized strategies around your business objectives.',
                    'bottom_content' => '<p>Grow your business with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Custom Digital\nMarketing Solutions\n& Growth",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'Search Engine Optimization', 'description' => 'At CoreUnity Solutions, we develop SEO strategies that improve search visibility and attract qualified website traffic. Our approach helps businesses strengthen their online presence and achieve sustainable growth.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Paid Advertising & Google Ads', 'description' => 'At CoreUnity Solutions, we create targeted advertising campaigns that generate qualified leads and improve advertising returns. Our Google Ads agency strategies focus on keyword targeting, campaign optimization, and better budget utilization.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'SMM & Brand Growth', 'description' => 'At CoreUnity Solutions, we build engaging social media campaigns that strengthen brand awareness and customer relationships. As a social media marketing agency Dubai businesses can approach, we create campaigns that encourage engagement and generate opportunities.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with\nExpert Digital Marketing",
                    'description' => 'At CoreUnity Solutions, our digital marketing strategies help businesses attract customers, improve online visibility, and increase revenue. As the Best Digital marketing agency in UAE, we build campaigns around your marketing objectives and growth requirements.',
                    'stats' => [
                        ['number' => '200+', 'label' => 'Marketing Campaigns Delivered'],
                        ['number' => '4.8x', 'label' => 'Average ROAS'],
                        ['number' => '60%', 'label' => 'Lower Cost Per Acquisition'],
                        ['number' => '500+', 'label' => 'Clients Worldwide'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Build Your Online Presence and Generate More Revenue',
                    'intro_content' => '<p>Investing in digital marketing without a clear strategy can waste advertising budgets and limit business growth.</p>'
                        . "<p>Today's customers discover brands through search engines, social media, and online advertising. Businesses need the right channels to reach potential customers and turn online interactions into sales.</p>"
                        . '<p>Our digital marketing UAE strategies help businesses identify profitable opportunities, improve customer acquisition, and strengthen their market presence. We also develop digital marketing packages for small business requirements and solutions for companies looking for a digital marketing company for small business growth. Whether you need a digital marketing agency for startups or digital marketing services for startups, our team develops strategies around your business stage and objectives. As the Best Digital marketing agency in UAE, we also provide affordable digital marketing services that help businesses manage their budgets while working toward measurable results.</p>',
                    'left_title' => 'A Professional Digital Marketing Strategy Allows You To:',
                    'left_content' => $toUl($dmLeft),
                    'left_items' => $dmLeft,
                    'right_title' => 'Without A Well-Defined Digital Marketing Strategy, You Fail To:',
                    'right_content' => $toUl($dmRight),
                    'right_items' => $dmRight,
                    'outro_text' => 'Investing in marketing without a structured approach can limit results and waste valuable resources. Our digital marketing services focus on identifying opportunities, optimizing campaigns, and delivering measurable business growth.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Digital Marketing Process',
                    'steps' => [
                        ['title' => 'Discovery', 'description' => 'We understand your business, audience, and marketing objectives before developing your strategy.'],
                        ['title' => 'Strategy & Planning', 'description' => 'We identify suitable marketing channels and create a campaign plan around your goals.'],
                        ['title' => 'Campaign Execution', 'description' => 'We launch targeted campaigns, manage advertising, and implement marketing strategies.'],
                        ['title' => 'Optimization', 'description' => 'We monitor results, improve campaign performance, and optimize your marketing investment.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $dmLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Digital Marketing Services FAQs',
                    'description' => 'Find Answers To Common Questions About Digital Marketing Services, SEO, Paid Advertising, Social Media Marketing, Campaign Pricing, And Choosing The Right Marketing Partner.',
                    'items' => [
                        ['question' => 'What Does a Digital Marketing Agency in UAE Do?', 'answer' => 'A digital marketing agency helps businesses improve online visibility, generate leads, and increase sales through SEO, advertising, and social media. CoreUnity Solutions is the Best Digital marketing agency in UAE for businesses seeking measurable growth.'],
                        ['question' => 'How Much Do Digital Marketing Packages Cost?', 'answer' => 'Pricing depends on campaign requirements, marketing channels, and business objectives. Our digital marketing packages for small business include customized strategies and flexible deliverables. We also help companies find a digital marketing company for small business requirements.'],
                        ['question' => 'Does CoreUnity Solutions Work With Startups?', 'answer' => 'Yes. Our digital marketing agency for startups helps emerging businesses build brand awareness, attract customers, and generate qualified leads through targeted marketing campaigns.'],
                        ['question' => 'What Digital Marketing Services Do Startups Need?', 'answer' => 'Startups can benefit from SEO, paid advertising, and social media campaigns. Our digital marketing services for startups focus on building visibility and generating customers while managing available budgets.'],
                        ['question' => 'Do You Offer Affordable Digital Marketing Services?', 'answer' => 'Yes. Our affordable digital marketing services are tailored to different business goals, budgets, and marketing requirements.'],
                        ['question' => 'Why Choose CoreUnity Solutions?', 'answer' => 'We combine creative strategies, technical expertise, and performance analytics to deliver measurable results. As the Best Digital marketing agency in UAE, we focus on customer acquisition and sustainable business growth.'],
                        ['question' => 'Do You Provide Google Ads Management?', 'answer' => 'Yes. Our team manages advertising campaigns, including keyword research, audience targeting, and conversion tracking. As a Google Ads agency, we focus on generating qualified leads and improving advertising returns.'],
                        ['question' => 'What Is a Paid Media Agency?', 'answer' => 'A paid media agency manages advertising campaigns across platforms such as Google, Facebook, and Instagram. Our paid media agency approach focuses on audience targeting, budget optimization, and measurable campaign results.'],
                        ['question' => 'Do You Provide Social Media Marketing in Dubai?', 'answer' => 'Yes. We develop social media strategies that improve brand awareness, engagement, and customer acquisition. As a social media marketing agency Dubai businesses can approach, we create campaigns tailored to their audiences.'],
                        ['question' => 'What Are Performance Marketing Services?', 'answer' => 'Performance marketing services focus on measurable results such as leads, sales, conversions, and return on advertising spend. Our performance marketing services focus on continuous campaign improvement.'],
                    ],
                ],
            ],
            9
        );

        // ============================================================
        // 3. SEO (Best SEO agency in Dubai)
        // ============================================================
        $seoLeft = $toItems([
            'Improve search engine rankings',
            'Increase organic website traffic',
            'Generate qualified business leads',
            'Strengthen online visibility',
            'Reach your target audience',
            'Improve website performance',
            'Build brand authority',
            'Increase customer engagement',
            'Enhance local search presence',
            'Improve content relevance',
            'Strengthen backlink profiles',
            'Discover new growth opportunities',
            'Increase organic conversions',
        ]);
        $seoRight = $toItems([
            'Identify relevant keywords',
            'Understand search intent',
            'Fix technical website issues',
            'Improve website indexing',
            'Create optimized content',
            'Build quality backlinks',
            'Improve website structure',
            'Reach local customers',
            'Monitor search performance',
            'Analyze competitor strategies',
            'Improve organic rankings',
            'Generate qualified traffic',
            'Strengthen online authority',
            'Measure SEO performance',
        ]);

        $seoLong = <<<'HTML'
<h2>Most businesses have been pitched SEO at least once</h2>
<p>The pitch usually includes guaranteed rankings, a suspiciously low monthly retainer, and a promise to get to page one within ninety days. Almost none of it turns out to be true, and after a year of paying for reports that show "growth" without showing revenue, most owners conclude the whole discipline is a scam.</p>
<p>The problem isn't SEO. It's that the industry attracts providers who sell activity rather than outcomes, and it's easier to sell a rank-tracking dashboard than to explain the underlying work that actually moves a site.</p>
<p>Being the best SEO agency in Dubai shouldn't be judged on rankings in isolation. It should be judged on whether the traffic you earn actually converts into revenue. That's the standard we hold ourselves to, and it's why every engagement here starts with a commercial question before it touches a keyword list. Any best SEO agency in Dubai worth hiring should be able to answer that question in the first call.</p>

<h3>What SEO Content Writing Services Actually Do</h3>
<p>Content is where most SEO budgets disappear without producing anything. The volume is easy to scale, the quality is hard to assess, and the results take months to appear, which means bad content rarely gets caught early.</p>
<p>SEO content writing services done properly start with intent. Before a single word gets written, we look at what the searcher is trying to accomplish, what they already know, and what would make them leave the page. A piece that targets "best CRM software" is a different task than a piece targeting "how to migrate from Salesforce," and treating them the same is why most content fails to rank. Good SEO content writing services start with the reader's situation, not the keyword volume.</p>
<p>Every article we produce is assigned a specific keyword target, a specific audience, and a specific next step. Nothing gets published because it was on the calendar.</p>

<h3>Off-Page Signals Are Where Rankings Are Won or Lost</h3>
<p>On-page optimization is table stakes. Almost any site can get its titles, headings, and internal links in decent shape. What separates sites that rank from sites that don't is usually what's happening off the page, and that's where most agencies quietly give up.</p>
<p>Our off page SEO services focus on earning links rather than building them. That means:</p>
<ul>
    <li>Digital PR</li>
    <li>Expert contributions</li>
    <li>Data-led research pieces</li>
    <li>Relationships with journalists who cover your space</li>
</ul>
<p>It's slower than buying links from a marketplace, and it's the only approach that survives an algorithm update.</p>
<p>If you're comparing off page SEO services providers, ask where their links come from. If the answer involves a marketplace, a private blog network, or "aged domains," you're paying for something that will eventually be devalued. The agencies that earn links through relationships are the ones that keep working after every Google update.</p>

<h3>SEO for Startups Is a Different Discipline</h3>
<p>Startups rarely need the same playbook as an established brand. There's usually no historical data, no established authority, and no time to wait eighteen months for a content strategy to compound.</p>
<p>SEO for startups has to focus on the queries where ranking is realistic in months rather than years, which usually means long-tail intent-driven terms and specific problem-based searches rather than broad category keywords. It also means building the technical foundation properly from day one, so the site isn't rebuilt in twelve months.</p>
<p>Our SEO services for startups typically run in tighter cycles than larger engagements. We identify the twenty most valuable queries you can actually win, build content and technical fixes around those, and measure against a specific conversion goal from the start.</p>

<h3>Organic and Technical Work Together</h3>
<p>Organic SEO services and technical SEO are often treated as separate disciplines. They shouldn't be. A site with strong content and poor technical foundations will always underperform, and a site with clean technical work but weak content will rank for terms nobody searches.</p>
<p>We run both together. Technical audits come first, because fixing crawlability, page speed, and schema markup is usually faster than producing content and compounds immediately. Content builds on top of that foundation, targeting the terms the audit identified as winnable.</p>
<p>If you're evaluating a technical SEO agency, ask how they'd approach a site that ranks well for its brand terms but poorly for everything else. The answer tells you whether they understand the technical layer or just resell audit tools. A technical SEO agency that can't answer that specifically is selling a service, not expertise.</p>

<h3>Ecommerce Needs Its Own Approach</h3>
<p>Ecommerce SEO services have different priorities from content-led SEO. Category pages, product pages, faceted navigation, and internal search results all create structural challenges that don't exist on a blog or a service site, and getting them wrong caps your visibility no matter how good the content is.</p>
<p>Our ecommerce SEO services focus on category architecture first, because that's where the money is. Product pages matter, but they rarely rank for high-volume terms on their own. A well-optimised category page captures demand across hundreds of product variations and it's the asset that compounds over time.</p>
<p>For local SEO services USA clients, the priorities shift again:</p>
<ul>
    <li>Google Business Profile optimization</li>
    <li>Citation consistency</li>
    <li>Review management</li>
    <li>Location-specific landing pages</li>
</ul>
<p>These matter more than they do for national campaigns. A local SEO agency Dubai or US-based engagement has to understand how local search results differ between markets, because the ranking factors are not identical.</p>

<h3>Working Across the Region</h3>
<p>Our team is based in Dubai, and most regional clients come to us through a SEO company Abu Dhabi or Dubai search after comparing agencies. What separates the options usually comes down to whether the agency has worked in the client's specific sector and whether they can show real traffic data rather than ranking screenshots.</p>
<p>For clients outside the UAE, our SEO company Saudi Arabia and local SEO agency Dubai engagements run on the same process with local language and platform context built in. A SEO company Saudi Arabia search often surfaces agencies that don't actually operate locally, which is worth checking before you shortlist.</p>

<h3>How We Measure SEO Success</h3>
<p>Rankings are a leading indicator, not an outcome. What matters is whether the traffic you earn converts into enquiries, sales, or signups. Every engagement starts with a baseline across organic sessions, keyword visibility, and conversion rate, and we report against those figures monthly.</p>
<p>If a page ranks in position three but doesn't convert, it hasn't worked. That's the standard we hold our organic SEO services to. It's also why we'd tell you if SEO company Abu Dhabi options in your sector are a better fit, and it's the same standard we apply to any best SEO agency in Dubai comparison you're running.</p>

<h3>Let's Talk About What You Want to Rank For</h3>
<p>Not every site needs a full SEO program. Some need technical fixes that unlock existing content. Some need one specific page to rank. And some need to fix the foundation before investing in content.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a retainer you don't need. Book a free audit and we'll look at your site, identify the biggest opportunity, and tell you what we'd change first. That's what the best SEO agency in Dubai should offer before asking for a signature.</p>
<p><strong>Book Your Free SEO Audit</strong></p>
HTML;

        $upsertService(
            'Best SEO agency in Dubai',
            'best-seo-agency-in-dubai',
            'Best SEO agency in Dubai | CoreUnity Solutions',
            'Looking for the Best SEO agency in Dubai? CoreUnity Solutions delivers SEO strategies that improve rankings, increase organic traffic, and generate qualified leads.',
            [
                'hero' => [
                    'is_active' => true,
                    'title' => 'Best SEO agency in Dubai',
                    'subtitle' => 'Improve Your Rankings and Grow Your Business Organically',
                    'button_text' => 'CONTACT US NOW',
                    'button_link' => '#proposal-form',
                ],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Search Engine Optimization Strategy',
                    'title' => 'Your Business Needs More Than Just Website Traffic',
                    'subtitle' => 'It Needs SEO Strategies That Improve Visibility and Generate Leads.',
                    'content' => '<p>Ranking on Google requires more than adding keywords to your website. It takes technical optimization, quality content, and a clear strategy to attract the right audience and turn organic visitors into customers.</p>'
                        . '<p>Is your website appearing in relevant search results? Are your competitors attracting customers you could be reaching? Is your website generating qualified leads through organic search?</p>'
                        . '<p>At CoreUnity Solutions, our SEO strategies combine technical expertise, content optimization, and quality link building. As the Best SEO agency in Dubai, we help businesses improve search visibility, attract relevant traffic, and achieve sustainable growth.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need better rankings, local search visibility, or a complete SEO strategy, our team develops solutions around your business objectives.',
                    'bottom_content' => '<p>Grow your online presence with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Custom SEO\nSolutions &\nOptimization",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'Technical SEO & Website Optimization', 'description' => 'At CoreUnity Solutions, we improve website performance through technical audits, indexing improvements, and structured data. As a technical SEO agency, we identify website issues and implement solutions that strengthen search engine visibility.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'SEO Content & Link Building', 'description' => 'At CoreUnity Solutions, we create optimized content that attracts relevant audiences and supports search rankings. Our SEO content writing services and off page SEO services help businesses strengthen topical authority and build a stronger online presence.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Local & Ecommerce SEO', 'description' => 'At CoreUnity Solutions, we optimize business websites and online stores to reach customers with high purchase intent. Our ecommerce SEO services and local SEO agency Dubai strategies improve visibility, attract potential customers, and support business growth.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with\nExpert SEO Services",
                    'description' => "At CoreUnity Solutions, unlock your website's full potential and utilize strategic search optimization for business success. As the Best SEO agency in Dubai, we build effective SEO campaigns that improve organic visibility and support long-term growth.",
                    'stats' => [
                        ['number' => '250%', 'label' => 'Average Search Traffic Surge'],
                        ['number' => '1,200+', 'label' => '#1 Page Rankings Achieved'],
                        ['number' => '90%', 'label' => 'Client Retention Rate'],
                        ['number' => '350+', 'label' => 'SEO Audits Completed'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Improve Search Visibility and Generate More Organic Traffic',
                    'intro_content' => '<p>Investing in SEO without a clear strategy can waste resources, limit search visibility, and prevent your business from reaching potential customers.</p>'
                        . "<p>Today's customers rely on search engines to discover products, compare services, and find trusted businesses. A successful SEO strategy requires technical optimization, relevant content, and a strong understanding of search intent.</p>"
                        . '<p>Whether you\'re planning SEO for startups or need SEO services for startups, the right approach helps establish search visibility from the beginning. Our organic SEO services also help established businesses attract relevant visitors and build long-term growth. At CoreUnity Solutions, we develop strategies for different industries and markets, including local SEO services USA, businesses looking for an SEO company Saudi Arabia, and companies searching for an SEO company Abu Dhabi. As the Best SEO agency in Dubai, we focus on building practical strategies that improve rankings, attract qualified traffic, and support measurable business objectives.</p>',
                    'left_title' => 'A Professional SEO Strategy Allows You To:',
                    'left_content' => $toUl($seoLeft),
                    'left_items' => $seoLeft,
                    'right_title' => 'Without A Well-Defined SEO Strategy, You Fail To:',
                    'right_content' => $toUl($seoRight),
                    'right_items' => $seoRight,
                    'outro_text' => 'Investing in SEO without a structured approach can limit your results and waste valuable resources. Our SEO strategies focus on identifying opportunities, improving website performance, and building sustainable search visibility.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'SEO Process',
                    'steps' => [
                        ['title' => 'Discovery', 'description' => 'We understand your business, audience, competitors, and search objectives before developing your SEO strategy.'],
                        ['title' => 'SEO Audit & Planning', 'description' => 'We analyze your website, identify optimization opportunities, and create a focused search strategy.'],
                        ['title' => 'Implementation', 'description' => 'We optimize website content, technical elements, and backlink strategies to improve search performance.'],
                        ['title' => 'Monitoring & Optimization', 'description' => 'We track rankings, analyze traffic, and continuously improve your SEO performance.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $seoLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Search Engine Optimization FAQs',
                    'description' => 'Find Answers To Common Questions About SEO Services, Search Rankings, Technical Optimization, Local SEO, Ecommerce SEO, And Choosing The Right SEO Partner.',
                    'items' => [
                        ['question' => 'What Does an SEO Agency in Dubai Do?', 'answer' => 'An SEO agency improves website visibility through keyword research, technical optimization, content development, and link building. CoreUnity Solutions is the Best SEO agency in Dubai for businesses seeking sustainable organic growth.'],
                        ['question' => 'What Are SEO Content Writing Services?', 'answer' => 'SEO content writing services involve creating optimized website content that matches search intent, targets relevant keywords, and improves organic visibility. Our content strategies help businesses attract qualified audiences.'],
                        ['question' => 'What Are Off Page SEO Services?', 'answer' => 'Off page SEO services focus on improving website authority through quality backlinks, brand mentions, and external optimization activities. These strategies help strengthen search engine credibility.'],
                        ['question' => 'Does CoreUnity Solutions Offer SEO for Startups?', 'answer' => 'Yes. Our SEO for startups strategies help new businesses establish online visibility, target relevant keywords, and attract potential customers. We also provide SEO services for startups looking to build sustainable organic growth.'],
                        ['question' => 'What Are Organic SEO Services?', 'answer' => 'Organic SEO services improve unpaid search visibility through content optimization, keyword targeting, technical improvements, and link building. They help businesses attract relevant traffic over time.'],
                        ['question' => 'Why Do I Need a Technical SEO Agency?', 'answer' => 'A technical SEO agency identifies website issues affecting crawling, indexing, site speed, and search performance. Our team improves website architecture and technical health to support better rankings.'],
                        ['question' => 'Do You Provide Ecommerce SEO Services?', 'answer' => 'Yes. Our ecommerce SEO services help online stores improve product visibility, optimize category pages, and attract customers actively searching for their products.'],
                        ['question' => 'Do You Provide Local SEO Services in the USA?', 'answer' => 'Yes. Our local SEO services USA strategies help businesses improve location-based search visibility, optimize business listings, and reach customers in their target markets.'],
                        ['question' => 'What Is a Local SEO Agency in Dubai?', 'answer' => 'A local SEO agency Dubai businesses work with helps improve Google Maps visibility, optimize Google Business Profiles, and target location-specific searches to attract nearby customers.'],
                        ['question' => 'Do You Provide SEO Services in Saudi Arabia?', 'answer' => 'Yes. Businesses searching for an SEO company Saudi Arabia can work with our team for customized SEO strategies, technical optimization, and organic growth campaigns.'],
                    ],
                ],
            ],
            10
        );

        // ============================================================
        // 4. Generative Engine Optimization (GEO)
        // ============================================================
        $geoLeft = $toItems([
            'Improve visibility across AI search platforms',
            'Increase brand mentions in AI-generated answers',
            'Strengthen topical authority',
            'Improve content relevance',
            'Help AI systems understand your business',
            'Reach conversational search audiences',
            'Build brand credibility',
            'Improve structured data',
            'Strengthen website accessibility',
            'Optimize content for AI citations',
            'Increase digital brand recognition',
            'Improve search discovery',
            'Generate qualified business leads',
        ]);
        $geoRight = $toItems([
            'Identify relevant AI search opportunities',
            'Understand conversational search intent',
            'Improve content accessibility',
            'Structure information for AI systems',
            'Establish topical authority',
            'Build credible brand mentions',
            'Optimize content for AI answers',
            'Improve website discoverability',
            'Monitor AI search presence',
            'Analyze competitor visibility',
            'Strengthen digital reputation',
            'Create authoritative content',
            'Reach emerging search audiences',
            'Measure optimization performance',
        ]);

        $geoLong = <<<'HTML'
<h2>Ask a business owner how their brand shows up when someone asks ChatGPT about their category</h2>
<p>And the answer is almost always the same: they've never checked. They know their Google rankings because they pay for a rank-tracking tool. They have no idea what AI engines say about them, or whether they're cited at all.</p>
<p>That gap matters more every quarter. A page that ranks on Google may never be quoted in an AI answer, and the overlap between top Google results and AI-cited sources has fallen from roughly 70 percent to under 20 percent. Rankings no longer predict visibility.</p>
<p>Generative Engine Optimization Services exist to close that gap. A generative engine optimization agency worth hiring will ask that question before proposing anything else, and a serious set of Generative Engine Optimization Services should be able to show you the audit before you sign anything.</p>

<h3>What a GEO Engagement Actually Covers</h3>
<p>It's worth being specific about what GEO services cost, because most agencies won't say until you're on a call. Professional AI search optimization services should begin with an assessment rather than a predefined package.</p>
<p>The work starts with an audit of how your brand currently appears across ChatGPT, Gemini, Perplexity, Claude, and Google AI Overviews. That audit surfaces which queries trigger your brand, which competitors are cited instead, and where the gaps sit.</p>
<p>From there, the work falls into three categories:</p>
<ul>
    <li>Structuring existing content so AI systems can extract facts cleanly</li>
    <li>Building the off-site signals AI models weigh heavily</li>
    <li>Monitoring citation frequency across platforms</li>
</ul>
<p>A generative engine optimization company should be able to tell you which of those three you actually need.</p>

<h3>The Signals That Drive AI Citations</h3>
<p>AI models weigh signals differently from the ones SEO has trained businesses to chase. Understanding the differences is the starting point for any AI SEO agency engagement. Effective LLM SEO services must account for these differences rather than simply repeat traditional SEO practices.</p>
<p>Backlinks matter less than unlinked brand mentions. A mention on Reddit, a forum thread, or a review site carries almost the same weight as a followed link, because LLMs read the text itself rather than the link graph.</p>
<p>Domain authority matters less than source credibility, since AI engines draw disproportionately on Wikipedia, academic sources, and primary research regardless of commercial domain metrics.</p>
<p>Content freshness matters more. AI citation pools decay in roughly thirteen weeks without updates, compared to SEO where annual refreshes are often adequate.</p>
<p>And content style matters most of all, because persuasive, conversion-oriented prose performs worse than neutral, factual, reference-material writing. This is why AI search optimization services prioritize clear, authoritative, and easily extractable information.</p>

<h3>Where AI Search Outperforms Traditional Search</h3>
<p>Some queries have already shifted decisively toward AI-generated answers.</p>
<p>Recommendation queries are the clearest example. When someone asks "who's the best SEO agency in Dubai" or "what roofing company should I use in Denver," the AI answer increasingly determines the choice. Users don't browse ten blue links for these questions. They read one synthesized answer.</p>
<p>Pricing queries have moved the same way. "How much does X cost in Dubai" now returns an AI-synthesized range drawn from multiple sources. Comparison and decision queries follow: "Brand A vs Brand B" questions are answered directly by the model, often with a recommendation.</p>
<p>For businesses in categories where customers ask these questions, LLM SEO services are no longer optional. AI search visibility services at this stage of the market are what SEO was in 2008: a small window before the channel gets crowded. Generative Engine Optimization Services help businesses establish visibility before competition increases.</p>

<h3>GEO and SEO Work Together</h3>
<p>Roughly 60 percent of the signals that drive visibility overlap with those that drive SEO:</p>
<ul>
    <li>Structured data</li>
    <li>Consistent citations</li>
    <li>Strong reviews</li>
    <li>High-quality content</li>
</ul>
<p>The additional 40 percent, quotable formatting, entity-first structuring, and multi-platform freshness, is what separates businesses that appear in AI answers from those that don't.</p>
<p>Your existing SEO foundation becomes the base. AI search visibility services sit on top:</p>
<ul>
    <li>Restructuring key pages for quotability</li>
    <li>Building the off-site citation footprint AI models draw on</li>
    <li>Monitoring visibility across platforms rather than just Google</li>
</ul>
<p>Any GEO for small businesses program that ignores the SEO foundation underneath it will struggle. Any AI SEO company that claims to replace SEO entirely is selling something they can't deliver. And any GEO for small businesses engagement that starts with content rather than an audit is starting in the wrong place.</p>
<p>Our Generative Engine Optimization Services bring these strategies together, while helping businesses understand how traditional optimization supports AI discovery.</p>

<h3>Working Across Dubai and the USA</h3>
<p>Our team is based in Dubai, and most regional clients come to us after noticing that their Google rankings no longer translate into the same volume of enquiries.</p>
<p>For AI SEO agency Dubai searches and comparable regional terms, the competitive landscape is still less saturated than the US. Businesses that move early on this are building a citation footprint that will be hard for competitors to displace. Our generative engine optimization agency approach helps businesses identify these opportunities before competitors establish stronger visibility.</p>
<p>For North American clients, our AI SEO services USA engagements run on the same process with overlapping hours. The signals that drive AI citations are consistent across markets. What changes is the competitive landscape, and that's why AI SEO services USA work tends to move faster than regional equivalents.</p>
<p>Businesses searching for an AI SEO agency Dubai can benefit from our understanding of regional competition, while our Generative Engine Optimization Services help international brands strengthen their AI search presence.</p>

<h3>What ChatGPT SEO Services Actually Include</h3>
<p>ChatGPT SEO services are one part of a broader GEO program that draws heavily on external sources it can find, parse, and quote, which means the work overlaps substantially with the rest of the engagement.</p>
<p>What differs is emphasis. ChatGPT tends to reward content with a clear definition layer near the top, structured data that anchors the entity, and off-site mentions in places the model already trusts, such as Reddit, Quora, and industry forums.</p>
<p>For businesses considering AI SEO agency partners, this is the practical test. Can the agency explain how ChatGPT differs from Google AI Overviews, and what that difference means for content structure? An AI SEO agency that can't answer that isn't doing GEO. It's doing SEO with a new label on the invoice.</p>

<h3>How We Measure GEO Success</h3>
<p>We track citation frequency across AI Overviews. We monitor which queries trigger your brand and which competitors are cited instead. We report on AI referral traffic reaching your site, and we connect it to a pipeline where attribution allows.</p>
<p>Initial citations can appear in three to five days for well-structured content, with measurable citation frequency building over sixty to ninety days. That feedback loop is faster than SEO, which means Generative Engine Optimization Services can adapt sooner.</p>
<p>If a page is being cited but the citations never reach anyone who converts, it hasn't worked. That's the standard we hold our generative engine optimization company work to, and it's why we'd tell you if Generative Engine Optimization Services aren't the right investment for your business yet.</p>

<h3>Let's Talk About What You Want to Be Cited For</h3>
<p>Not every business needs a full GEO program. Some need key pages restructured for quotability. Some need their off-site presence cleaned up so AI models trust the data they find. And some need to understand where they currently stand before investing anything.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a retainer you don't need. Book a free audit and we'll look at how your brand appears across AI platforms today, identify the biggest opportunity, and tell you what we'd change first. That's what a serious generative engine optimization agency should offer before asking for a signature.</p>
<p>Our Generative Engine Optimization Services start with understanding your current AI search presence and identifying the improvements that matter most.</p>
<p><strong>Book Your Free GEO Audit</strong></p>
HTML;

        $upsertService(
            'Generative Engine Optimization Services',
            'generative-engine-optimization-services',
            'Generative Engine Optimization Services: CoreUnity Solutions',
            'Looking for Generative Engine Optimization Services? CoreUnity Solutions helps businesses appear in AI-generated answers.',
            [
                'hero' => [
                    'is_active' => true,
                    'title' => 'Generative Engine Optimization Services',
                    'subtitle' => 'Improve Your AI Search Visibility and Grow Your Brand',
                    'button_text' => 'CONTACT US NOW',
                    'button_link' => '#proposal-form',
                ],
                'intro' => [
                    'is_active' => true,
                    'badge' => 'Generative Engine Optimization Strategy',
                    'title' => 'Your Business Needs More Than Just Search Engine Rankings',
                    'subtitle' => 'It Needs AI Search Strategies That Improve Visibility and Build Recognition.',
                    'content' => '<p>Search behavior is evolving as customers increasingly use AI platforms to discover businesses, compare services, and find recommendations. Traditional search rankings alone are no longer enough. Your brand needs to become a trusted source across AI-powered search experiences.</p>'
                        . '<p>Is your business appearing in ChatGPT recommendations? Are AI platforms referencing your website? Are potential customers discovering your services through AI-generated answers?</p>'
                        . '<p>At CoreUnity Solutions, our Generative Engine Optimization Services combine content strategy, technical improvements, and brand authority development. As an experienced AI SEO agency, we help businesses improve AI search visibility, strengthen online credibility, and increase brand discovery.</p>',
                    'image' => 'sd-video.png',
                    'bottom_heading' => 'Whether you need better AI search presence, stronger content authority, or a complete GEO strategy, our team develops solutions around your business objectives.',
                    'bottom_content' => '<p>Grow your digital presence with CoreUnity Solutions.</p>',
                ],
                'roi_social' => [
                    'is_active' => true,
                    'title' => "Custom GEO\nSolutions &\nOptimization",
                    'bg_image' => 'sd-bg.png',
                    'accordions' => [
                        ['title' => 'AI Search & Technical Optimization', 'description' => 'At CoreUnity Solutions, we improve website structure, technical accessibility, and structured data to help AI platforms understand your business. Our AI search optimization services strengthen discoverability and support effective AI SEO services USA strategies.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'AI Content & LLM Optimization', 'description' => 'At CoreUnity Solutions, we create authoritative, answer-focused content that helps AI platforms understand and reference your expertise. Our LLM SEO services and ChatGPT SEO services improve content relevance and strengthen brand authority.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                        ['title' => 'Brand Authority & AI Search Visibility', 'description' => 'At CoreUnity Solutions, we develop strategies that improve brand recognition across AI-powered platforms. Our GEO services and AI search visibility services help businesses establish credibility and reach relevant audiences.', 'button_text' => 'Learn more', 'button_link' => '#proposal-form'],
                    ],
                ],
                'smm_growth' => [
                    'is_active' => true,
                    'title' => "Experience Growth with Generative\nEngine Optimization Services",
                    'description' => "At CoreUnity Solutions, unlock your brand's potential across AI-powered search platforms. Our Generative Engine Optimization Services help businesses improve AI discovery, strengthen digital authority, and build sustainable online visibility.",
                    'stats' => [
                        ['number' => '250%', 'label' => 'Average Search Traffic Surge'],
                        ['number' => '1,200+', 'label' => '#1 Page Rankings Achieved'],
                        ['number' => '90%', 'label' => 'Client Retention Rate'],
                        ['number' => '350+', 'label' => 'SEO Audits Completed'],
                    ],
                ],
                'why_strategy' => [
                    'is_active' => true,
                    'title' => 'Why You Need to Start With Strategy',
                    'subtitle' => 'Improve AI Search Visibility and Build Brand Authority',
                    'intro_content' => '<p>Investing in digital visibility without an AI search strategy can limit your reach and prevent potential customers from discovering your business across emerging search platforms.</p>'
                        . "<p>Today's customers increasingly use AI tools to research products, compare services, and find trusted recommendations. A successful strategy requires authoritative content, technical accessibility, structured information, and a clear understanding of conversational search intent.</p>"
                        . '<p>Whether you need GEO for small businesses or enterprise-level optimization, the right approach helps establish your brand across AI-powered discovery platforms. Our Generative Engine Optimization Services also help established businesses strengthen digital authority and improve AI search presence. At CoreUnity Solutions, we develop strategies for different industries and markets, including businesses seeking AI SEO services USA, companies looking for an AI SEO agency Dubai, and organizations working with an AI SEO company to expand their digital presence. As a generative engine optimization agency, we focus on practical strategies that improve brand discoverability, strengthen content authority, and support measurable business objectives.</p>',
                    'left_title' => 'A Professional GEO Strategy Allows You To:',
                    'left_content' => $toUl($geoLeft),
                    'left_items' => $geoLeft,
                    'right_title' => 'Without A Well-Defined GEO Strategy, You Fail To:',
                    'right_content' => $toUl($geoRight),
                    'right_items' => $geoRight,
                    'outro_text' => 'Investing in AI search without a structured approach can limit your results. Our Generative Engine Optimization Services focus on identifying opportunities, improving content quality, and building sustainable brand visibility.',
                ],
                'process' => [
                    'is_active' => true,
                    'badge' => 'Our Process',
                    'title' => 'Generative Engine Optimization Process',
                    'steps' => [
                        ['title' => 'Discovery', 'description' => 'We understand your business, audience, competitors, and AI search objectives before developing your optimization strategy.'],
                        ['title' => 'GEO Audit & Planning', 'description' => 'We analyze your website, identify AI visibility opportunities, and create a focused search optimization strategy.'],
                        ['title' => 'Implementation', 'description' => 'We optimize website content, technical elements, and brand authority signals to improve AI search discoverability.'],
                        ['title' => 'Monitoring & Optimization', 'description' => 'We monitor AI search presence, evaluate brand mentions, and continuously improve your optimization performance.'],
                    ],
                ],
                'long_content' => ['is_active' => true, 'content' => $geoLong],
                'faqs' => [
                    'is_active' => true,
                    'title' => 'Generative Engine Optimization FAQs',
                    'description' => 'Find Answers To Common Questions About GEO Services, AI Search Visibility, LLM Optimization, ChatGPT Discovery, And Choosing The Right GEO Partner.',
                    'items' => [
                        ['question' => 'What Are Generative Engine Optimization Services?', 'answer' => 'Generative Engine Optimization Services improve how businesses are discovered, understood, and referenced across AI-powered search platforms. They focus on content quality, brand authority, and AI search visibility.'],
                        ['question' => 'What Does an AI SEO Agency Do?', 'answer' => 'An AI SEO agency helps businesses improve their presence across AI-driven search experiences through content optimization, technical improvements, and brand authority strategies.'],
                        ['question' => 'What Does an AI SEO Company Provide?', 'answer' => 'An AI SEO company develops strategies that improve content relevance, website accessibility, and brand discovery across AI-powered platforms.'],
                        ['question' => 'What Are GEO Services?', 'answer' => 'GEO services focus on optimizing website content and brand information to improve discoverability in AI-generated answers and conversational search experiences.'],
                        ['question' => 'What Are AI Search Optimization Services?', 'answer' => 'AI search optimization services improve website structure, content quality, and digital authority to help AI systems understand and retrieve relevant business information.'],
                        ['question' => 'What Are LLM SEO Services?', 'answer' => 'LLM SEO services focus on making website information more accessible and understandable to large language models through content structuring, entity optimization, and topical authority development.'],
                        ['question' => 'Why Do Businesses Need AI Search Visibility Services?', 'answer' => 'AI search visibility services help businesses adapt to changing customer discovery habits, improve brand recognition, and strengthen their presence across AI-powered platforms.'],
                        ['question' => 'What Does a Generative Engine Optimization Agency Do?', 'answer' => 'A generative engine optimization agency develops strategies to improve brand discoverability through authoritative content, technical optimization, and consistent business information.'],
                        ['question' => 'What Is a Generative Engine Optimization Company?', 'answer' => 'A generative engine optimization company provides specialized strategies that help businesses improve AI search presence, strengthen digital authority, and adapt to evolving search experiences.'],
                        ['question' => 'Is GEO Suitable for Small Businesses?', 'answer' => 'Yes. GEO for small businesses helps smaller brands target specific customer questions, improve service-related content, and establish visibility across relevant AI-powered discovery platforms.'],
                    ],
                ],
            ],
            11
        );

        // ============================================================
        // 5. Link all 4 new services inside Menu Mega Menu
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

                    if ($title === 'Digital Marketing') {
                        if ($addLink($items, 'Digital Marketing Agency in UAE', '/services/best-digital-marketing-agency-in-uae')) {
                            $changed = true;
                        }
                    } elseif ($title === 'Search Engine Optimization (SEO)') {
                        if ($addLink($items, 'SEO Agency in Dubai', '/services/best-seo-agency-in-dubai')) {
                            $changed = true;
                        }
                        if ($addLink($items, 'Generative Engine Optimization (GEO)', '/services/generative-engine-optimization-services')) {
                            $changed = true;
                        }
                    } elseif ($title === 'Web Design & Development') {
                        if ($addLink($items, 'Augmented Reality Development', '/services/augmented-reality-development-services')) {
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

