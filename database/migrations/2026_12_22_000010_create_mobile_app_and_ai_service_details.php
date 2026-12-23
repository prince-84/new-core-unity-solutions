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
        // 1. Mobile App Development (/services/mobile-app-development-company-in-uae)
        // ============================================================
        $mobLeftItems = [
            ['text' => 'Improve mobile user experiences'],
            ['text' => 'Simplify application navigation'],
            ['text' => 'Optimize application performance'],
            ['text' => 'Integrate secure payment gateways'],
            ['text' => 'Automate business operations'],
            ['text' => 'Improve cross-platform compatibility'],
            ['text' => 'Increase user engagement'],
            ['text' => 'Streamline business processes'],
            ['text' => 'Support business scalability'],
            ['text' => 'Improve customer retention'],
            ['text' => 'Simplify data management'],
            ['text' => 'Connect third-party business systems'],
            ['text' => 'Strengthen brand credibility'],
            ['text' => 'Increase conversion opportunities'],
        ];

        $mobRightItems = [
            ['text' => 'Understand user expectations'],
            ['text' => 'Identify application usability issues'],
            ['text' => 'Optimize application features'],
            ['text' => 'Provide convenient user experiences'],
            ['text' => 'Manage application data securely'],
            ['text' => 'Simplify business workflows'],
            ['text' => 'Improve application performance'],
            ['text' => 'Deliver consistent platform experiences'],
            ['text' => 'Reduce navigation friction'],
            ['text' => 'Integrate essential business tools'],
            ['text' => 'Support growing user volumes'],
            ['text' => 'Improve customer satisfaction'],
            ['text' => 'Track application performance'],
            ['text' => 'Adapt to changing market demands'],
        ];

        $mobLongContent = <<<'HTML'
<h2>Launch day gets all the attention</h2>
<p>The app goes live, the team celebrates, downloads tick up for a week or two, and then the real test begins: does anyone come back?</p>
<p>That's where most apps quietly die. Not from a bad idea or a failed build, but from the slow accumulation of problems nobody planned for, like an OS update that breaks a core feature, a backend that can't handle growth, a checkout flow that loses users at exactly the wrong moment.</p>
<p>We're a mobile app development company in UAE that builds for the second six months rather than the first week. Every custom mobile app development decision we make, from architecture to interface, is judged against a simple question: will this still work when your user base has grown tenfold?</p>

<h3>Custom Development vs Off-the-Shelf Builders</h3>
<p>Drag-and-drop app builders are fine for prototypes and internal tools. They stop being fine the moment your app becomes part of how customers interact with your business.</p>
<p>Custom mobile app development removes the ceilings those platforms build in. When you own the code, you can integrate with your existing systems, add features that don't exist as plugins, and tune performance in ways template builders simply won't allow. You also own what you paid for. There are no platform fees that rise without warning, no waiting for someone else's roadmap to catch up with your needs.</p>
<p>The tradeoff is time and cost upfront. What you get in return is an app that doesn't need to be rebuilt in eighteen months because you've outgrown the platform.</p>

<h3>Native, Cross-Platform, or Both</h3>
<p>The platform decision shapes everything downstream, so it's worth making deliberately rather than by habit.</p>
<p>Native iOS and Android builds give you the best performance, the deepest access to device features, and interfaces that feel correct on each platform.</p>
<p>Cross-platform frameworks let you ship to both stores from a single codebase, which is often the right answer for MVPs and internal products where time to market matters more than marginal performance gains.</p>
<p>Our mobile app development services Dubai do both, and the recommendation depends on your users, your timeline, and what your app actually needs to do. An app that has to feel native on iOS and handle complex background processing is a different project than a booking tool that needs to exist on both platforms next quarter.</p>

<h3>What Makes a Good App Great</h3>
<p>Features are easy to list and hard to prioritise. Push notifications, secure payments, and loyalty programmes all sound valuable, but adding all three to a first release usually means shipping none of them well.</p>
<p>The apps that succeed are the ones that do three or four things properly:</p>
<ul>
    <li>Fast load times</li>
    <li>Clear navigation</li>
    <li>An onboarding flow that gets new users to their first meaningful action in under a minute</li>
    <li>A checkout or conversion path that doesn't ask for more than it needs</li>
</ul>
<p>Every project we deliver treats those fundamentals as non-negotiable. Everything else depends on what your users actually need.</p>

<h3>Built for Startups and Enterprises Alike</h3>
<p>Not every client has the same constraints, and the work changes accordingly.</p>
<p>For startups, we focus on getting a functional product into users' hands quickly, then iterating based on what real usage tells us rather than what a planning document assumed.</p>
<p>Mobile app development for startups means building for speed without building something you'll have to throw away.</p>
<p>For larger organisations, the priorities shift. Enterprise mobile app development has to account for security reviews, integration with existing systems, compliance requirements, and internal stakeholders who all need to sign off before anything ships. We've worked inside those constraints and know how to keep projects moving without cutting the corners that matter.</p>
<p>Whether you're a five-person team or a five-hundred-person one, the standard doesn't change. Only the process does.</p>

<h3>Integration Is Where Apps Succeed or Stall</h3>
<p>An app that sits apart from your existing systems creates work rather than removing it. Every order needs to be re-entered, every customer record duplicated, every report reconciled by hand.</p>
<p>We build integrations as part of the project rather than as an afterthought. This involves:</p>
<ul>
    <li>Connecting your app to inventory systems</li>
    <li>CRMs</li>
    <li>Payment gateways</li>
    <li>The internal tools your team already uses</li>
</ul>
<p>APIs are documented, error handling is tested, and the system keeps working when one piece goes down.</p>
<p>That work is less visible than interface design, but it's usually what determines whether an app becomes part of how your business operates or a tool people quietly stop using. Business mobile app development done properly always includes this layer.</p>

<h3>Working Across the UAE and Beyond</h3>
<p>Our team is based in Dubai, and most of our regional work comes through clients who need a mobile app development agency Dubai partner for products serving the Gulf market. That means understanding local payment preferences, regional app store behaviour, and the languages and currencies shoppers here actually use.</p>
<p>We also work further afield. Our mobile app development company USA engagements cover North American clients who need delivery capacity with overlapping hours, and the process is identical in both regions. Whether you're a mobile app development company Abu Dhabi-based people turn to or a US startup expanding into the Middle East, only the time zone changes.</p>

<h3>How We Measure Whether an App Worked</h3>
<p>Downloads are a vanity metric. They tell you how well the launch went, not whether the product is doing its job.</p>
<p>We track retention by:</p>
<ul>
    <li>Cohort</li>
    <li>Session frequency</li>
    <li>Time to first meaningful action</li>
    <li>Crash-free sessions</li>
    <li>Conversion or revenue per user</li>
</ul>
<p>Those numbers tell you whether the app is earning its place. If they don't move in the right direction after launch, the app isn't working regardless of how it looks in a portfolio or how many people installed it in week one.</p>
<p>That's the standard we hold ourselves to on every project. It's also what separates a mobile app development company in UAE that reports progress from one that reports activity.</p>

<h3>Choosing a Development Partner</h3>
<p>If you're comparing development agencies, ask four things:</p>
<ul>
    <li>Who writes the code, and will I meet them?</li>
    <li>What happens if I want to add a major feature six months after launch?</li>
    <li>Who owns the code and the IP?</li>
    <li>What does your support look like when something goes wrong?</li>
</ul>
<p>The best mobile app development company for your project is rarely the one with the longest client list. It's the one asking the most questions before quoting, because that's a sign they're thinking about your specific situation rather than applying a template.</p>

<h3>Let's Build Something That Lasts</h3>
<p>You don't need an app. You need a product that still works in three years, when your user base has grown and the operating systems have moved on.</p>
<p>Whether you're launching for the first time, rebuilding something that hasn't kept pace, or scaling a product past what your current architecture can handle, we'd like to hear about it.</p>
<p>Book a free consultation and we'll review what you have, identify where the risks are, and give you a realistic picture of what building it properly involves. As a mobile app development company in UAE, we'd rather show you what we'd change than tell you.</p>
<p><strong>Book Your Free App Consultation</strong></p>
HTML;

        $mobSections = [
            'hero' => [
                'is_active' => true,
                'title' => 'Mobile App Development Company in UAE',
                'subtitle' => 'Build Mobile Apps That Turn Ideas Into Business Growth',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'Mobile App Development Strategy',
                'title' => 'Your Mobile App Should Do More Than Just Serve Users',
                'subtitle' => 'It Should Turn Every Interaction Into An Opportunity For Growth.',
                'content' => "<p>Your mobile app is often the first place customers interact with your business. But an attractive interface alone isn't enough. Complicated navigation, slow performance and poor user experiences can frustrate users and cost you sales.</p>"
                    . '<p>Is your mobile app designed around your customers\' needs? Can users navigate features easily? Does your app deliver seamless experiences? Can your systems support business growth?</p>'
                    . '<p>At CoreUnity Solutions, we combine technical expertise, creative thinking and business strategy to build applications that deliver results. As a Mobile App Development Company in UAE, we create scalable apps with intuitive interfaces, powerful integrations and customer-focused experiences.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => "Whether you're launching an application or upgrading an existing platform, our custom mobile app development solutions focus on performance and usability. We also support mobile app development for startups seeking sustainable growth.",
                'bottom_content' => '<p>Build a better mobile experience with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom Mobile App\nDevelopment & Digital\nExperiences",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'Custom Mobile App Development',
                        'description' => 'At CoreUnity Solutions, we build tailored applications matching your brand and business goals. Our custom mobile app development solutions include intuitive interfaces, advanced features, secure integrations and optimized experiences.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Android & iOS App Development',
                        'description' => 'At CoreUnity Solutions, we develop scalable Android and iOS applications that simplify digital interactions. As the best mobile app development company, we deliver customized interfaces, powerful integrations and seamless experiences.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'B2B & Enterprise Mobile App Development',
                        'description' => 'At CoreUnity Solutions, we build advanced platforms for complex business operations. Our enterprise mobile app development solutions include automation, custom dashboards, secure access, integrations and streamlined workflows.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Growth with\nMobile App Development",
                'description' => 'At CoreUnity Solutions, unlock your potential with scalable technology and user-focused development. As a Mobile App Development Company in UAE, we build applications that simplify interactions. Our mobile app development company USA services also support international projects.',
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
                'subtitle' => 'Build Better Mobile Apps and Grow Your Business',
                'intro_content' => '<p>Launching an application without a clear development strategy can lead to poor experiences, low engagement and missed opportunities.</p>'
                    . "<p>Today's users expect fast applications, convenient navigation, reliable performance and simple interactions. Choosing a Mobile App Development Company in UAE helps meet these expectations. Our mobile app development services Dubai businesses need prioritize usability and performance.</p>"
                    . '<p>A poorly developed application can limit growth even when your products and marketing are strong. Does your app offer seamless experiences? Can your systems handle more users? Can customers interact easily? Now is the time to invest in mobile app development services Dubai businesses need to compete and grow. Our business mobile app development solutions simplify operations and improve customer experiences.</p>',
                'left_title' => 'A Professional Mobile App Strategy Allows You To:',
                'left_content' => $toUl($mobLeftItems),
                'left_items' => $mobLeftItems,
                'right_title' => 'Without A Well-Planned Mobile App Strategy, You Risk Failing To:',
                'right_content' => $toUl($mobRightItems),
                'right_items' => $mobRightItems,
                'outro_text' => 'Whether you need business mobile app development or a complete application rebuild, technical expertise matters. Choose the best mobile app development company and a mobile app development agency Dubai businesses trust. We also serve clients seeking a mobile app development company Abu Dhabi. Our mobile app development for startups supports emerging brands. We deliver enterprise mobile app development and international mobile app development company USA solutions.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'Mobile App Development',
                'steps' => [
                    ['title' => 'Discovery & Planning', 'description' => "We define what your app needs to do, who it's for, and the stack that fits."],
                    ['title' => 'UI/UX App Design', 'description' => 'We design interfaces around platform conventions, so the app feels native on both iOS and Android.'],
                    ['title' => 'Native App Development', 'description' => 'We write native or cross-platform code, then build the APIs your app runs on.'],
                    ['title' => 'Testing & Launch', 'description' => 'We test on real devices, handle both store submissions, and stay on after launch.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $mobLongContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Mobile App Development FAQs',
                'description' => 'Find answers to common questions about our mobile app development solutions, platforms, project timelines, pricing and choosing the right development partner for your business.',
                'items' => [
                    ['question' => 'What does mobile app development include?', 'answer' => 'Mobile app development includes app planning, UI/UX design, frontend and backend development, API integrations, testing and deployment. Additional features may include payment gateways, user accounts, push notifications and third-party integrations.'],
                    ['question' => 'How much does mobile app development cost in UAE?', 'answer' => 'The cost depends on application complexity, platform selection, features, integrations and development requirements. Our Mobile App Development Company in UAE assesses your goals before providing a project-specific proposal.'],
                    ['question' => 'How long does it take to develop a mobile application?', 'answer' => 'Timelines depend on application size and functionality. A basic application may take several weeks, while complex platforms with advanced integrations can require several months. We establish realistic timelines during project planning.'],
                    ['question' => 'Which platforms do you develop mobile applications for?', 'answer' => 'We develop Android and iOS applications using technologies suited to your requirements. Our custom mobile app development approach helps businesses choose scalable solutions based on functionality, performance and future growth.'],
                    ['question' => 'Do you provide enterprise mobile app development?', 'answer' => 'Yes. Our enterprise mobile app development solutions include secure user access, custom dashboards, business automation, system integrations and advanced workflows designed around organizational requirements.'],
                    ['question' => 'Do you develop applications for startups?', 'answer' => 'Yes. Our mobile app development for startups includes planning, interface design, application development and deployment. We help emerging businesses turn ideas into functional digital products.'],
                    ['question' => 'How do I choose the best mobile app development company?', 'answer' => 'Look for technical expertise, relevant experience, transparent communication, development processes and ongoing support. The best mobile app development company should understand your business goals and deliver scalable solutions.'],
                    ['question' => 'Do you provide business mobile app development?', 'answer' => 'Yes. Our business mobile app development solutions help organizations streamline operations, improve customer engagement, automate workflows and simplify everyday business activities.'],
                    ['question' => 'Do you offer mobile app development services in Dubai?', 'answer' => 'Yes. Our mobile app development services Dubai businesses require include application strategy, UI/UX design, Android and iOS development, integrations, testing and ongoing improvements.'],
                    ['question' => 'Do you serve businesses in Abu Dhabi?', 'answer' => 'Yes. As a mobile app development company Abu Dhabi businesses can approach, we support organizations seeking customized applications, reliable integrations and scalable digital solutions.'],
                    ['question' => 'Do you work as a mobile app development agency in Dubai?', 'answer' => 'Yes. As a mobile app development agency Dubai businesses can partner with, we provide end-to-end application solutions, from initial consultation and design to development and launch.'],
                    ['question' => 'Do you work with international clients?', 'answer' => 'Yes. Our services extend beyond the UAE, and as a mobile app development company USA businesses can work with, we support international projects requiring customized applications and scalable technology.'],
                ],
            ],
        ];

        $mobPayload = [
            'title' => 'Mobile App Development Company in UAE',
            'slug' => 'mobile-app-development-company-in-uae',
            'meta_title' => 'Mobile App Development Company in UAE: CoreUnity Solutions',
            'meta_description' => 'CoreUnity Solutions is a Mobile App Development Company in UAE building custom iOS, Android, and enterprise mobile applications.',
            'detail_sections' => json_encode($mobSections),
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existingMob = DB::table('services')->whereNull('deleted_at')->where('slug', 'mobile-app-development-company-in-uae')->first();
        if ($existingMob) {
            DB::table('services')->where('id', $existingMob->id)->update($mobPayload);
        } else {
            DB::table('services')->insert(array_merge($mobPayload, ['sort_order' => 4, 'created_at' => $now]));
        }

        // ============================================================
        // 2. Custom AI Development (/services/custom-ai-development-company-in-dubai)
        // ============================================================
        $aiLeftItems = [
            ['text' => 'Automate repetitive business operations'],
            ['text' => 'Improve operational efficiency'],
            ['text' => 'Make faster, data-driven decisions'],
            ['text' => 'Reduce manual workloads and operational costs'],
            ['text' => 'Improve customer experiences'],
            ['text' => 'Streamline business processes'],
            ['text' => 'Identify patterns and business opportunities'],
            ['text' => 'Enhance data analysis and forecasting'],
            ['text' => 'Integrate intelligent tools with existing systems'],
            ['text' => 'Improve workflow accuracy'],
            ['text' => 'Strengthen business productivity'],
            ['text' => 'Scale operations with advanced technologies'],
            ['text' => 'Build a competitive digital advantage'],
        ];

        $aiRightItems = [
            ['text' => 'Identify the right AI opportunities'],
            ['text' => 'Define clear automation objectives'],
            ['text' => 'Integrate AI with existing business systems'],
            ['text' => 'Leverage your available business data'],
            ['text' => 'Improve operational workflows'],
            ['text' => 'Reduce unnecessary manual processes'],
            ['text' => 'Choose suitable AI technologies'],
            ['text' => 'Protect sensitive business information'],
            ['text' => 'Measure AI performance and results'],
            ['text' => 'Improve customer engagement'],
            ['text' => 'Build scalable intelligent applications'],
            ['text' => 'Optimize technology investments'],
            ['text' => 'Adapt to changing business requirements'],
            ['text' => 'Take advantage of emerging AI opportunities'],
        ];

        $aiLongContent = <<<'HTML'
<h2>The pattern is familiar</h2>
<p>A business decides it needs AI, buys a platform, hires a data scientist, and eighteen months later has a proof of concept that works in a notebook and nowhere else. The model is impressive, the demo convinces everyone in the room, and the business impact is zero.</p>
<p>That's rarely a technology failure. It's a scoping failure, because projects stall when they start with the tool instead of the question. Core Unity Solutions’ Custom AI development exists to fix that. It starts with your data, your processes, and the decision you're trying to improve, then works backwards to the technology. Nothing gets built until the problem is clear.</p>

<h3>What Custom Development Buys You</h3>
<p>There's no shortage of AI products you can plug in, and for standard problems an off-the-shelf tool is often the right answer.</p>
<p>Where those tools break down is when your data doesn't look like everyone else's. A model trained on public retail data won't understand your customers. That's where custom AI solutions for businesses earn their cost, because the difference between a model that works in general and one that works for you is the data underneath it. Every Custom AI Development engagement we run starts with that data assessment.</p>

<h3>Where Automation Actually Pays Off</h3>
<p>If you're new to AI, the highest-return project is rarely the most sophisticated one.</p>
<p>Most businesses have processes consuming hours every week, like:</p>
<ul>
    <li>Invoice processing</li>
    <li>Lead qualification</li>
    <li>Document review</li>
</ul>
<p>These ship in weeks rather than quarters. Our AI automation services focus on that layer first, because it builds the confidence to tackle harder problems later. Every AI business solutions project we take on starts with the smallest thing that delivers real value.</p>

<h3>Predictive Analytics Changes What You Plan For</h3>
<p>Forecasting is where AI delivers its most visible impact. Demand prediction, churn risk, inventory planning, and equipment failure are all problems where the right model shifts decisions from reactive to proactive.</p>
<p>The value isn't in the model. It's in what happens when a category manager knows three weeks ahead that a product will run out. For most AI solutions for businesses, that shift is what determines whether the investment pays off.</p>
<p>We build predictive systems that plug into the tools your team already uses, so output arrives where decisions get made.</p>

<h3>Integration Is Where Projects Sink or Swim</h3>
<p>A model living in isolation is a science experiment. A model running inside your CRM is a business tool, and the gap between those states is where most projects die.</p>
<p>As an AI integration company, we treat that layer as part of the engagement. Our AI integration services cover:</p>
<ul>
    <li>API design</li>
    <li>Data pipelines</li>
    <li>Monitoring</li>
</ul>
<p>Custom AI development without integration is a demo. We don't ship demos.</p>

<h3>Scaling Without Rebuilding</h3>
<p>AI systems behave differently from traditional software as they grow. A model that performs well on ten thousand records may fail on ten million, and the architecture that supported the pilot often can't handle production volume.</p>
<p>We build with that trajectory in mind, which means distributed processing, careful data management, and monitoring that surfaces drift before it becomes a problem.</p>
<p>That's what separates a deployed model from a deployed solution, and it's why Custom AI Development starts with production requirements rather than prototype requirements.</p>

<h3>Working Across the UAE and Beyond</h3>
<p>Our team is based in Dubai, and most regional clients come to us as an AI development company Dubai businesses rely on for products serving the Gulf market. That means working within local data residency requirements.</p>
<p>Our AI development company USA engagements run on the same process with overlapping hours, covering North American clients who need capacity without a time-zone gap.</p>
<p>Whether you're in Riyadh or Chicago, the standard doesn't change, only the compliance landscape does.</p>

<h3>What Determines Whether AI Pays Off</h3>
<p>Three things separate projects that deliver returns from ones that don't:</p>
<ul>
    <li>Data quality</li>
    <li>Decision clarity</li>
    <li>Whether the output actually reaches the people making decisions</li>
</ul>
<p>Everything else matters less. A perfectly built model on poor data produces confident nonsense.</p>
<p>Every Custom AI Development engagement we run begins with those three questions, and we spend the first phase on them before writing a line of code.</p>

<h3>How We Measure Success</h3>
<p>We don't report accuracy metrics and call it done. The numbers that matter are on your P&amp;L:</p>
<ul>
    <li>Hours saved</li>
    <li>Decisions improved</li>
    <li>Revenue protected</li>
    <li>Cost removed</li>
</ul>
<p>That's the standard we hold our AI development services to, and it's why our AI development services Dubai clients get monthly reporting rather than quarterly summaries that arrive too late to act on.</p>

<h3>Let's Talk About Where AI Actually Helps</h3>
<p>Not every business needs AI. Some need better data hygiene, some need a reporting layer that gets used.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a platform you don't need. Book a free consultation and we'll look at your data, identify where AI would genuinely help, and tell you where it wouldn't.</p>
<p><strong>Book Your Free AI Consultation</strong></p>
HTML;

        $aiSections = [
            'hero' => [
                'is_active' => true,
                'title' => 'Custom AI Development',
                'subtitle' => 'Build Intelligent AI Solutions That Transform Your Business',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'Custom AI Development Strategy',
                'title' => 'Your Business Needs More Than Just Artificial Intelligence',
                'subtitle' => 'It Needs Intelligent Solutions That Drive Efficiency and Business Growth.',
                'content' => "<p>Artificial intelligence is changing how businesses operate, compete and serve their customers. But simply adopting AI tools isn't enough. Without the right strategy, poor integrations, inaccurate outputs, security concerns and inefficient automation can limit your results.</p>"
                    . '<p>Is your business making the most of artificial intelligence? Can your existing systems support intelligent automation? Are you using data to make better decisions? Does your technology support your long-term business goals?</p>'
                    . '<p>At CoreUnity Solutions, we combine advanced technologies, technical expertise and strategic thinking to deliver custom AI development solutions that solve real business challenges. Our approach focuses on building secure, scalable and intelligent systems that improve efficiency, simplify operations and support business growth.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => 'Whether you need intelligent AI assistants, predictive analytics, automated workflows or enterprise AI applications, our team develops solutions around your specific requirements. From initial strategy to deployment, our custom AI development services help transform complex business processes into smarter digital experiences.',
                'bottom_content' => '<p>Build a smarter future with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom AI\nDevelopment &\nIntelligent Solutions",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'Custom AI Model & Agent Development',
                        'description' => 'At CoreUnity Solutions, we develop custom AI models and intelligent agents tailored to your business needs. Our AI experts build smart assistants, integrate business data and automate tasks to improve productivity and decision-making.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'AI Automation & Workflow Development',
                        'description' => 'At CoreUnity Solutions, we deliver AI automation services that simplify business operations. Our experts connect applications, automate workflows and reduce repetitive tasks to improve efficiency and support business growth.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Predictive Analytics & AI Integration',
                        'description' => 'At CoreUnity Solutions, we develop predictive analytics solutions that turn business data into actionable insights. Our AI experts integrate machine learning and forecasting tools to improve planning, performance and decision-making.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Growth with\nExpert AI Development",
                'description' => 'At CoreUnity Solutions, unlock your business potential with intelligent technologies and advanced automation. Our team delivers custom AI development solutions that improve efficiency, strengthen operations and support sustainable business growth.',
                'stats' => [
                    ['number' => '70%', 'label' => 'Reduced Manual Work Hours'],
                    ['number' => '99.5%', 'label' => 'Model Accuracy Rate'],
                    ['number' => '10x', 'label' => 'Faster Data Processing'],
                    ['number' => '24/7', 'label' => 'Autonomous Operation'],
                ],
            ],
            'why_strategy' => [
                'is_active' => true,
                'title' => 'Why You Need to Start With Strategy',
                'subtitle' => 'Build Smarter Business Operations and Improve Your Efficiency',
                'intro_content' => '<p>Adopting artificial intelligence without a clear strategy or relying on disconnected tools can waste resources, increase operational complexity and limit business growth.</p>'
                    . "<p>In today's digital world, businesses face growing demands for efficiency, automation and better decision-making. Different industries require different AI capabilities. A solution that works for one organization may not deliver the same results for another. Likewise, implementing AI without understanding your business processes can create more challenges than opportunities.</p>"
                    . '<p>All too often, businesses invest in technology without identifying the problems they actually need to solve. Does your organization have the right AI infrastructure? Are your systems connected? Are you making the most of your business data? Now is the time to invest in Custom AI Development and build intelligent systems that support your business goals. At CoreUnity Solutions, we deliver AI business solutions designed around your operations, customers and long-term objectives. As an AI integration company, we help businesses connect intelligent technologies with existing systems and workflows.</p>',
                'left_title' => 'A Professional AI Development Strategy Allows You To:',
                'left_content' => $toUl($aiLeftItems),
                'left_items' => $aiLeftItems,
                'right_title' => 'Without A Well-Defined, Effective AI Strategy, You Fail To:',
                'right_content' => $toUl($aiRightItems),
                'right_items' => $aiRightItems,
                'outro_text' => 'Jumping straight into AI implementation without a structured strategy is one of the biggest mistakes businesses can make. Avoid unnecessary complexity and make your technology investments count. Partner with CoreUnity Solutions for custom AI development and discover how intelligent systems can transform your business operations.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'Artificial Intelligence Process',
                'steps' => [
                    ['title' => 'Discovery', 'description' => 'We understand your business, existing systems and objectives to identify the right AI opportunities.'],
                    ['title' => 'Strategy & Planning', 'description' => 'We define the AI architecture, select suitable technologies and plan a solution around your requirements.'],
                    ['title' => 'Development & Integration', 'description' => 'We build, train and integrate intelligent models, agents and automation systems, testing functionality throughout development.'],
                    ['title' => 'Deployment & Optimization', 'description' => 'We deploy, monitor and refine your AI solution to support reliable performance and evolving business needs.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $aiLongContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Custom AI Development Services FAQs',
                'description' => 'Find Answers To Common Questions About Our Custom AI Development Services, Business Automation, AI Integration, Technologies, Project Timelines, Pricing, And Choosing The Right AI Development Partner.',
                'items' => [
                    ['question' => 'What Is Custom AI Development?', 'answer' => 'Custom AI development involves building artificial intelligence solutions tailored to specific business requirements. CoreUnity Solutions develops intelligent applications, AI agents, machine learning models and automation systems that improve efficiency and support business growth.'],
                    ['question' => 'Why Choose CoreUnity Solutions for AI Development?', 'answer' => 'We combine technical expertise, modern AI technologies and business-focused strategies to develop secure and scalable solutions. As an AI development company Dubai businesses can partner with, we deliver customized AI business solutions that address real operational challenges.'],
                    ['question' => 'What Are AI Automation Services?', 'answer' => 'AI automation services use intelligent technologies to automate repetitive tasks, streamline workflows and improve operational efficiency. Our solutions connect business systems, automate processes and reduce manual workloads.'],
                    ['question' => 'How Much Does Custom AI Development Cost?', 'answer' => 'Costs depend on project complexity, AI model requirements, integrations, data availability and functionality. As an AI integration company, we offer tailored development approaches based on your business requirements and budget.'],
                    ['question' => 'How Long Does It Take to Develop a Custom AI Solution?', 'answer' => 'A basic AI application may take a few weeks, while advanced enterprise solutions can require several months. Timelines depend on project scope, data preparation, model training, integrations and testing.'],
                    ['question' => 'How Do I Choose the Right AI Development Company?', 'answer' => 'Consider technical expertise, previous projects, security practices, scalability and integration capabilities. Whether comparing an AI development company USA or an AI development company Dubai, choose a partner that understands your business objectives and technical requirements.'],
                    ['question' => 'Why Should I Invest in Custom AI Solutions for Businesses?', 'answer' => 'Custom AI solutions for businesses address specific operational challenges rather than relying on generic tools. They help automate workflows, improve decision-making, enhance productivity and create scalable business processes.'],
                    ['question' => 'Does CoreUnity Solutions Provide AI Integration Services?', 'answer' => 'Yes. We provide AI integration services that connect intelligent applications, machine learning models and automation systems with existing business platforms. Our AI development services are designed to support seamless operations and scalable performance.'],
                    ['question' => 'Does CoreUnity Solutions Provide AI Development Services Internationally?', 'answer' => 'Yes. We work with businesses across different markets, including organizations seeking an AI development company USA and businesses looking for AI development services Dubai. Our AI solutions for businesses are tailored to different operational and industry requirements.'],
                    ['question' => 'What Types of AI Solutions Does CoreUnity Solutions Develop?', 'answer' => 'We develop custom AI models, intelligent agents, predictive analytics systems and automated workflow solutions. Our custom AI development approach also includes AI automation services, custom AI solutions for businesses and AI business solutions designed to improve efficiency and support business growth.'],
                ],
            ],
        ];

        $aiPayload = [
            'title' => 'Custom AI Development',
            'slug' => 'custom-ai-development-company-in-dubai',
            'meta_title' => 'Custom AI Development Company in Dubai | CoreUnity Solutions',
            'meta_description' => 'Looking for custom AI development services? CoreUnity Solutions builds secure, AI solutions, automation systems, and intelligent applications.',
            'detail_sections' => json_encode($aiSections),
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existingAi = DB::table('services')->whereNull('deleted_at')->where('slug', 'custom-ai-development-company-in-dubai')->first();
        if ($existingAi) {
            DB::table('services')->where('id', $existingAi->id)->update($aiPayload);
        } else {
            DB::table('services')->insert(array_merge($aiPayload, ['sort_order' => 5, 'created_at' => $now]));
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
                    if (($cat['title'] ?? '') === 'Web Design & Development') {
                        $items = is_array($cat['items'] ?? null) ? $cat['items'] : [];
                        foreach ([
                            ['label' => 'Mobile App Development', 'url' => '/services/mobile-app-development-company-in-uae'],
                            ['label' => 'Custom AI Development', 'url' => '/services/custom-ai-development-company-in-dubai'],
                        ] as $link) {
                            $exists = collect($items)->contains(fn ($i) => ($i['internal_url'] ?? '') === $link['url']);
                            if (! $exists) {
                                $items[] = [
                                    'label' => $link['label'],
                                    'link_type' => 'internal',
                                    'internal_url' => $link['url'],
                                    'custom_url' => $link['url'],
                                    'is_active' => true,
                                ];
                                $changed = true;
                            }
                        }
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

