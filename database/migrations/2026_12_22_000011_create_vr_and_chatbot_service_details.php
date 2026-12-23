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
        // 1. Virtual Reality Development (/services/vr-solutions-in-dubai)
        // ============================================================
        $vrLeftItems = [
            ['text' => 'Improve customer engagement'],
            ['text' => 'Create realistic virtual experiences'],
            ['text' => 'Showcase products and properties remotely'],
            ['text' => 'Enhance employee training'],
            ['text' => 'Simplify complex demonstrations'],
            ['text' => 'Expand your digital capabilities'],
            ['text' => 'Improve customer interaction'],
            ['text' => 'Reduce physical demonstration costs'],
            ['text' => 'Deliver interactive learning experiences'],
            ['text' => 'Build stronger brand experiences'],
            ['text' => 'Explore new business opportunities'],
            ['text' => 'Increase customer confidence'],
            ['text' => 'Improve product understanding'],
            ['text' => 'Support business innovation'],
        ];

        $vrRightItems = [
            ['text' => 'Identify the right VR technology'],
            ['text' => 'Define clear project objectives'],
            ['text' => 'Understand your target audience'],
            ['text' => 'Create effective user experiences'],
            ['text' => 'Choose suitable development platforms'],
            ['text' => 'Optimize application performance'],
            ['text' => 'Integrate interactive functionalities'],
            ['text' => 'Manage development resources'],
            ['text' => 'Control project expenses'],
            ['text' => 'Deliver realistic environments'],
            ['text' => 'Improve user engagement'],
            ['text' => 'Measure experience performance'],
            ['text' => 'Maintain application compatibility'],
            ['text' => 'Scale your virtual experiences'],
        ];

        $vrLongContent = <<<'HTML'
<h2>All over the industry, this tendency holds true</h2>
<p>A company commissions a VR experience, the team builds something impressive, it gets showcased at an event, and then it quietly stops being used. The headset goes in a drawer, and the project gets questioned during the next planning cycle.</p>
<p>That failure rarely comes from bad technology. It comes from starting with the medium instead of the outcome. At CoreUnity Solutions, our VR solutions start with a different question: what does this need to accomplish that nothing else can? If there's a clear answer, we build it. If there isn't, we say so before anyone spends a budget. That's what separates useful VR experiences from forgotten projects.</p>

<h3>What Virtual Reality Development Services Actually Cover</h3>
<p>A complete engagement involves more than building a virtual environment. Professional virtual reality development services cover:</p>
<ul>
    <li>Discovery and storyboarding</li>
    <li>3D environment design</li>
    <li>Interaction design</li>
    <li>Platform selection</li>
    <li>System integration</li>
    <li>Deployment and post-launch refinement</li>
</ul>
<p>Every project moves through these stages, but not every client needs the same level of support. Some arrive with a clear use case, while others need help identifying one. Our VR development services cover the complete process without selling unnecessary features.</p>

<h3>Custom Builds vs. Off-the-Shelf VR</h3>
<p>There's no shortage of VR content libraries and templates. For simple marketing experiences, these can be cheaper, faster, and easier to deploy.</p>
<p>However, templates often fall short when an experience needs to reflect specific business requirements. A generic property tour won't showcase what makes your listings different, and a standard training module won't reflect your actual procedures.</p>
<p>That's where custom VR development makes a difference. It allows businesses to create branded experiences, use their own content, and integrate with existing systems. Our VR solutions focus on delivering experiences built around long-term business needs.</p>

<h3>Why Immersive Experience Development Works Differently</h3>
<p>VR training can outperform traditional video because people often remember what they actively do better than what they simply watch. It allows trainees to practice procedures in realistic environments before performing them in real situations.</p>
<p>The same applies to marketing and sales. Customers who walk through a property, configure a product, or explore a virtual space experience it differently from those viewing photographs. That's the value of immersive experience development. Our virtual reality services focus on creating meaningful interactions rather than technology for its own sake.</p>

<h3>Choosing the Right Platform</h3>
<p>Platform selection is one of the biggest decisions in any VR project.</p>
<p>Standalone headsets work well for training and internal use. Tethered headsets offer higher visual fidelity for marketing installations. Browser-based VR reaches wider audiences without dedicated hardware, while mobile AR can be more suitable for product demonstrations.</p>
<p>We recommend platforms after understanding the use case, not before. As a VR development company, we focus on selecting technology that supports your objectives. An experienced virtual reality development company should also recognize when a simpler platform delivers better results.</p>

<h3>Integration Is Where Most Projects Stall</h3>
<p>A VR experience that operates in isolation solves only part of the problem. Its real value comes from connecting with the systems your team already uses.</p>
<p>We integrate experiences with:</p>
<ul>
    <li>CRMs</li>
    <li>Learning management systems</li>
    <li>Product catalogues</li>
    <li>Analytics platforms</li>
</ul>
<p>Training results can feed into your LMS, sales interactions into your CRM, and engagement data into existing dashboards. Businesses looking to hire VR developers should consider integration expertise alongside development capabilities.</p>

<h3>Working Across Dubai and the USA</h3>
<p>Our team is based in Dubai, supporting businesses across the UAE, wider Gulf region, and North America.</p>
<p>Our virtual reality services consider local language requirements, cultural expectations, and available hardware. For USA-based clients, we maintain overlapping working hours to keep communication and project progress moving.</p>
<p>For businesses comparing VR development services providers, we're happy to discuss previous deployments and relevant project outcomes.</p>

<h3>What Actually Determines Whether VR Pays Off</h3>
<p>Three factors separate successful VR projects from those that end up unused:</p>
<ul>
    <li>Whether the use case genuinely needs VR</li>
    <li>Whether the experience integrates with existing systems</li>
    <li>Whether outcomes are measured after launch</li>
</ul>
<p>Everything else, from headset models to polygon counts, matters less. A technically impressive experience without a business purpose delivers little value. Our VR solutions begin with these three considerations before design or development starts.</p>

<h3>How We Measure Success</h3>
<p>We don't count headset deployments and call it success. The metrics depend on the project:</p>
<ul>
    <li>Training completion and knowledge retention for learning</li>
    <li>Engagement time and conversions for marketing</li>
    <li>Sales cycle length for product configurators</li>
</ul>
<p>Every engagement starts with a baseline, and we measure results after launch. If users engage with a training simulation but fail to retain information, the experience hasn't achieved its purpose. That's the standard behind our VR solutions.</p>

<h3>Let's Talk About Where VR Actually Helps</h3>
<p>Not every business needs VR. Some need better photography, others need a 3D web viewer, while some only need a single training simulation.</p>
<p>If you're exploring the possibilities, we'd rather have an honest conversation than sell you a headset demonstration you don't need. Book a free consultation, and we'll evaluate your requirements, identify where VR can help, and recommend the right approach through custom VR development and tailored VR solutions.</p>
<p><strong>Book Your Free VR Consultation</strong></p>
HTML;

        $vrSections = [
            'hero' => [
                'is_active' => true,
                'title' => 'Innovative VR Solutions',
                'subtitle' => 'Build Immersive Experiences That Bring Your Ideas to Life',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'VR Solutions Strategy',
                'title' => 'Your Business Needs More Than Just Virtual Experiences',
                'subtitle' => 'It Needs VR Solutions That Engage Audiences and Drive Growth',
                'content' => '<p>Virtual reality is changing how businesses connect with customers, showcase products, and deliver memorable experiences. From interactive property tours to realistic training simulations, VR creates opportunities to engage audiences beyond traditional digital platforms.</p>'
                    . '<p>Are your customers experiencing your products before making decisions? Can your business deliver interactive demonstrations remotely? Are you using immersive technology to improve engagement and customer experiences?</p>'
                    . '<p>At CoreUnity Solutions, we create innovative VR solutions that combine advanced technology, interactive environments, and realistic 3D experiences. Our virtual reality development services help businesses improve engagement, simplify complex processes, and explore new digital opportunities.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => 'Whether you need an interactive property walkthrough, a training simulation, or a fully customized virtual environment, our team develops VR solutions tailored to your business objectives.',
                'bottom_content' => '<p>Bring your vision to life with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom VR\nSolutions &\nDevelopment",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'Real Estate Virtual Reality Development',
                        'description' => 'At CoreUnity Solutions, we create immersive property experiences that help real estate businesses showcase developments remotely. Our VR developers build interactive 3D walkthroughs, realistic architectural environments, and virtual property tours that improve buyer engagement and simplify property presentations.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'Interactive VR Applications',
                        'description' => 'At CoreUnity Solutions, we develop interactive VR applications designed around your business requirements. Our team creates engaging digital environments, integrates interactive functionalities, and delivers scalable VR experiences that support customer engagement, product demonstrations, and business innovation.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'VR Training & Simulation Development',
                        'description' => 'At CoreUnity Solutions, we build realistic training simulations that help businesses improve learning and practical experiences. Our VR development services include interactive scenarios, realistic environments, and customized simulations that make professional training more engaging and effective.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Innovation with\nAdvanced VR Solutions",
                'description' => 'At CoreUnity Solutions, explore new opportunities with immersive technology and customized digital experiences. Our team delivers innovative VR solutions that help businesses engage audiences, improve operations, and create meaningful digital interactions.',
                'stats' => [
                    ['number' => '45+', 'label' => 'VR Experiences Built'],
                    ['number' => '60%', 'label' => 'Faster Remote Sales Closes'],
                    ['number' => '95%', 'label' => 'Immersion Satisfaction'],
                    ['number' => '4K', 'label' => 'Ultra HD Resolution'],
                ],
            ],
            'why_strategy' => [
                'is_active' => true,
                'title' => 'Why You Need to Start With Strategy',
                'subtitle' => 'Create Immersive Experiences and Strengthen Customer Engagement',
                'intro_content' => '<p>Introducing virtual reality without a clear strategy or the right development expertise can result in unnecessary costs, poor experiences, and limited business value.</p>'
                    . "<p>Today's businesses need innovative ways to attract customers, communicate ideas, and demonstrate products. Traditional presentations and digital experiences may not always provide the interaction modern audiences expect. VR solutions help bridge this gap by creating realistic environments where users can explore, interact, and experience your offerings.</p>"
                    . '<p>From real estate and healthcare to education and retail, immersive technology creates new opportunities for businesses. However, choosing the right technology, development approach, and user experience is essential to achieving meaningful results. At CoreUnity Solutions, we help businesses identify opportunities for immersive experience development and build customized solutions that align with their goals. Partner with a trusted VR development company and transform the way your audience experiences your brand.</p>',
                'left_title' => 'A Professional VR Development Strategy Allows You To:',
                'left_content' => $toUl($vrLeftItems),
                'left_items' => $vrLeftItems,
                'right_title' => 'Without A Well-Defined VR Development Strategy, You Fail To:',
                'right_content' => $toUl($vrRightItems),
                'right_items' => $vrRightItems,
                'outro_text' => 'Investing in VR solutions without a structured development approach can limit your results and waste valuable resources. Work with experienced developers who understand your business requirements and can turn your ideas into engaging virtual experiences.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'Virtual Reality Development Process',
                'steps' => [
                    ['title' => 'Discovery', 'description' => 'We understand your business goals, audience, and project requirements before development begins.'],
                    ['title' => 'Design & Prototyping', 'description' => 'We create 3D concepts and interactive prototypes to establish the experience before development.'],
                    ['title' => 'Development', 'description' => 'We build realistic virtual environments, interactive features, and optimized VR applications.'],
                    ['title' => 'Deployment', 'description' => 'We test, launch, and optimize your experience across supported VR devices and platforms.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $vrLongContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'VR Development Services FAQs',
                'description' => 'Find Answers To Common Questions About VR Solutions, Virtual Reality Development, Immersive Experiences, Project Costs, Technologies, And Choosing The Right Development Partner.',
                'items' => [
                    ['question' => 'What Are VR Solutions for Businesses?', 'answer' => 'VR solutions use virtual reality technology to create interactive digital environments for businesses. These experiences support product demonstrations, training, property tours, and customer engagement through customized virtual environments.'],
                    ['question' => 'What Does a Virtual Reality Development Company Do?', 'answer' => 'A virtual reality development company creates immersive applications, interactive simulations, and 3D environments. CoreUnity Solutions develops customized experiences that help businesses improve engagement and explore new opportunities.'],
                    ['question' => 'What Virtual Reality Development Services Does CoreUnity Solutions Offer?', 'answer' => 'Our virtual reality development services include real estate walkthroughs, interactive applications, training simulations, and customized virtual environments designed around specific business requirements.'],
                    ['question' => 'How Much Does VR Development Cost?', 'answer' => 'VR development costs depend on project complexity, features, supported devices, and design requirements. As a VR development company, we provide customized solutions based on your project scope and business objectives.'],
                    ['question' => 'How Long Does It Take to Develop a VR Application?', 'answer' => 'A basic VR application may take several weeks, while complex interactive environments can require several months. Timelines depend on functionality, 3D assets, integrations, and project requirements.'],
                    ['question' => 'Why Choose CoreUnity Solutions for Virtual Reality Development?', 'answer' => 'CoreUnity Solutions combines technical expertise, creative design, and modern technologies to deliver innovative VR solutions. Our team focuses on realistic environments, interactive functionality, and experiences tailored to business goals.'],
                    ['question' => 'Can I Hire VR Developers for a Custom Project?', 'answer' => 'Yes. You can hire VR developers to build customized applications, simulations, and interactive environments. Our team works with your requirements to deliver scalable solutions and engaging user experiences.'],
                    ['question' => 'What Is the Difference Between Custom VR Development and Standard VR Applications?', 'answer' => 'Custom VR development focuses on creating experiences specifically for your business requirements, while standard applications offer predefined functionality. Customized solutions provide greater flexibility, control, and tailored user experiences.'],
                    ['question' => 'Which Industries Can Benefit from Virtual Reality Services?', 'answer' => 'Virtual reality services benefit real estate, healthcare, education, retail, hospitality, and manufacturing. Businesses can use immersive technology for training, virtual tours, product demonstrations, and interactive experiences.'],
                    ['question' => 'What Technologies Are Used for VR Development?', 'answer' => 'We use technologies such as Unreal Engine 5, Unity, and WebXR to create interactive virtual environments. Our development approach supports Meta Quest, Apple Vision Pro, HTC Vive, and browser-based experiences.'],
                ],
            ],
        ];

        $vrPayload = [
            'title' => 'Virtual Reality Development',
            'slug' => 'vr-solutions-in-dubai',
            'meta_title' => 'VR Solutions in Dubai | CoreUnity Solutions',
            'meta_description' => 'Looking for expert VR solutions in Dubai? CoreUnity Solutions creates interactive simulations and custom VR applications for your business.',
            'detail_sections' => json_encode($vrSections),
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existingVr = DB::table('services')->whereNull('deleted_at')->where('slug', 'vr-solutions-in-dubai')->first();
        if ($existingVr) {
            DB::table('services')->where('id', $existingVr->id)->update($vrPayload);
        } else {
            DB::table('services')->insert(array_merge($vrPayload, ['sort_order' => 6, 'created_at' => $now]));
        }

        // ============================================================
        // 2. AI Chatbot Development Services (/services/ai-chatbot-development-services)
        // ============================================================
        $botLeftItems = [
            ['text' => 'Automate customer conversations'],
            ['text' => 'Provide instant customer support'],
            ['text' => 'Generate and qualify sales leads'],
            ['text' => 'Improve customer engagement'],
            ['text' => 'Reduce repetitive support tasks'],
            ['text' => 'Streamline communication workflows'],
            ['text' => 'Enhance customer experiences'],
            ['text' => 'Manage multiple inquiries simultaneously'],
            ['text' => 'Integrate chatbots with CRM platforms'],
            ['text' => 'Improve response times'],
            ['text' => 'Support multilingual communication'],
            ['text' => 'Increase sales opportunities'],
            ['text' => 'Provide continuous customer assistance'],
            ['text' => 'Scale customer support operations'],
        ];

        $botRightItems = [
            ['text' => 'Identify customer communication needs'],
            ['text' => 'Define clear chatbot objectives'],
            ['text' => 'Automate repetitive inquiries'],
            ['text' => 'Improve customer response times'],
            ['text' => 'Capture valuable business leads'],
            ['text' => 'Integrate existing business systems'],
            ['text' => 'Personalize customer interactions'],
            ['text' => 'Reduce operational workloads'],
            ['text' => 'Improve customer satisfaction'],
            ['text' => 'Manage conversations effectively'],
            ['text' => 'Optimize chatbot performance'],
            ['text' => 'Build customer confidence'],
            ['text' => 'Increase sales conversions'],
            ['text' => 'Take advantage of emerging AI technologies'],
        ];

        $botLongContent = <<<'HTML'
<h2>The pattern repeats across almost every failed chatbot deployment</h2>
<p>The bot launches with a confident set of scripted answers, handles the first fifty queries well, and then quietly falls apart. Customers ask questions the script never anticipated, the bot loops or escalates everything to a human, and within a few weeks support teams are answering more tickets than before the chatbot was introduced.</p>
<p>That isn't a technology problem. It's a training problem. A chatbot built on assumptions about what customers ask will fail the moment those assumptions meet real traffic. It has to be built from your actual transcripts, your actual content, and your actual tone.</p>
<p>As an AI chatbot development company, CoreUnity Solutions starts every engagement with those inputs before writing a single response. The result is a bot that handles the questions your customers actually bring, not the ones a planning document imagined.</p>

<h3>What AI Chatbot Development Services Should Cover</h3>
<p>The term gets used loosely, so it's worth being specific about what a full engagement includes:</p>
<ul>
    <li>Discovery</li>
    <li>Intent mapping</li>
    <li>Conversation flow design</li>
    <li>Tone training</li>
    <li>Integration with your existing channels</li>
    <li>Escalation logic</li>
    <li>Post-launch tuning based on real transcripts</li>
</ul>
<p>Every AI chatbot development services project we run moves through those stages. Not every client needs the same depth in each one. Some arrive with an existing bot that needs retraining, others want a first deployment scoped to FAQs, and others need a multi-channel system that handles support, lead qualification, and internal queries at once.</p>
<p>A proper set of chatbot development services should cover all of it, and the honest version tells you which parts you actually need rather than selling the full package by default.</p>

<h3>Why Custom Builds Beat Off-the-Shelf Tools</h3>
<p>There's no shortage of chatbot platforms you can subscribe to, and for simple FAQ automation, a template tool is often the right starting point. It's cheaper, faster to launch, and easier to test.</p>
<p>Where those platforms break down is when your customers ask things that aren't in the template. A generic bot trained on retail data won't understand your industry's vocabulary. A subscription tool won't integrate with your CRM the way your sales team needs. And none of them will learn from your specific transcripts.</p>
<p>That's where custom chatbot development services earn their cost. A custom build trains on your content, respects your tone, and connects to the systems your team already uses. The tradeoff is upfront time and budget. The return is a bot that gets better as it runs rather than one you outgrow in six months.</p>

<h3>Conversation Design Determines Whether It Works</h3>
<p>Features get the attention, but conversation design is what determines whether a bot feels helpful or infuriating.</p>
<p>A well-designed flow anticipates the ways a question can be asked, offers shortcuts for common intents, and knows when to hand off to a human. A poorly designed one asks the same clarifying question three times, ignores context from earlier in the conversation, or escalates a simple query because it wasn't anticipated.</p>
<p>Our custom chatbot development company approach treats conversation design as the centre of the project rather than the layer applied after the model is trained. Tone, phrasing, and escalation rules are decided early, then tested against real transcripts before launch.</p>

<h3>Chatbot Automation Is Where the Savings Show Up</h3>
<p>The business case for a chatbot is straightforward once you look at where support time actually goes.</p>
<p>Most teams spend a disproportionate amount of their day on the same twenty or thirty questions, repeated across email, chat, and social. Those are the queries a chatbot handles first, freeing agents for the cases that genuinely need a person. The effect is measurable within weeks: ticket volume drops, response time falls, and agents report better focus on the work that matters.</p>
<p>Chatbot automation also scales in a way human teams can't. When a product launch triples your query volume, your bot handles the spike without hiring. When a new feature generates a fresh set of questions, you retrain once and the answers propagate everywhere.</p>

<h3>Integration Is Where Most Projects Stall</h3>
<p>A chatbot that lives in one channel solves a fraction of the problem. Customers ask questions where they already are, and if your bot doesn't exist in those channels, they won't use it.</p>
<p>We deploy across websites, WhatsApp, Messenger, in-app chat, and CRM-connected ticketing systems. The work is less visible than the conversation design, but it's what determines whether the bot becomes part of your support operation or a tool people forget exists.</p>
<p>If you're considering whether to hire chatbot developer talent in-house versus working with an agency, the integration layer is worth weighing carefully. It's ongoing work, not a one-time project, and it needs attention every time you add a channel or change systems.</p>

<h3>Working Across Dubai and the USA</h3>
<p>Our AI chatbot development services team is based in Dubai, and most regional clients come to us as a chatbot development agency partner for products serving the Gulf market. That means understanding local language patterns, regional support expectations, and the messaging platforms customers here actually use.</p>
<p>Our chatbot development company USA engagements run on the same process with overlapping hours, covering North American clients who need delivery capacity without a time-zone gap. Whether you're an enterprise in Riyadh or a startup in Austin, the standard doesn't change, only the compliance and language landscape does.</p>
<p>For clients specifically looking at AI chatbot development Dubai options, we're happy to share transcripts from comparable deployments so you can see how the bot handles real questions in your sector.</p>

<h3>What Actually Determines Whether a Chatbot Pays Off</h3>
<p>Three things separate bots that deliver returns from ones that get quietly retired: the quality of the training data, the clarity of the escalation rules, and whether anyone is reviewing real transcripts after launch.</p>
<p>Everything else, the model architecture, the platform, the hosting, matters far less. A perfectly built bot on weak transcripts gives confident wrong answers. A great model with no escalation rules frustrates customers who need a human. And a bot nobody reviews after launch slowly drifts away from the questions customers are actually asking.</p>
<p>We spend the first phase of every engagement on those three questions before any build work begins. It's the least visible part of the project and the part that determines everything downstream.</p>

<h3>How We Measure Success</h3>
<p>We don't report conversation counts and call it done. The numbers that matter are on your support P&amp;L:</p>
<ul>
    <li>Ticket volume reduced</li>
    <li>Average response time</li>
    <li>First-contact resolution rate</li>
    <li>Cost per resolved query</li>
</ul>
<p>Every engagement starts with a baseline, and we track against those figures after launch. If a bot resolves 90% of queries but customers escalate to email anyway, it hasn't worked. That's the standard we hold our AI chatbot development services to, and it's why reporting starts with outcomes rather than accuracy metrics.</p>

<h3>Let's Talk About Where a Chatbot Actually Helps</h3>
<p>Not every business needs a chatbot. Some need better help centre content. Some need a ticketing system that routes properly. Some need to automate three question types and stop there.</p>
<p>If you're exploring what's possible, we'd rather have that conversation honestly than sell you a platform you don't need. Book a free consultation and we'll look at your transcripts, identify where a bot would genuinely help, and tell you where it wouldn't.</p>
<p><strong>Book Your Free Chatbot Consultation</strong></p>
HTML;

        $botSections = [
            'hero' => [
                'is_active' => true,
                'title' => 'AI Chatbot Development Services',
                'subtitle' => 'Build Intelligent Chatbots That Engage Customers and Drive Business Growth',
                'button_text' => 'CONTACT US NOW',
                'button_link' => '#proposal-form',
            ],
            'intro' => [
                'is_active' => true,
                'badge' => 'AI Chatbot Development Strategy',
                'title' => 'Your Business Needs More Than Just Automated Conversations',
                'subtitle' => 'It Needs Intelligent Chatbots That Engage Customers and Generate Leads',
                'content' => '<p>Your customers expect quick answers, personalized support and seamless communication. But managing every inquiry manually can slow down operations, increase costs and create frustrating customer experiences.</p>'
                    . '<p>Are your customers getting immediate responses? Can your business handle multiple inquiries simultaneously? Are you losing potential leads because of delayed communication? Does your current support system meet customer expectations?</p>'
                    . '<p>At CoreUnity Solutions, we combine advanced AI technologies, conversational design and technical expertise to deliver intelligent chatbot solutions that transform customer interactions. Our AI chatbot development services focus on building secure, responsive and scalable chatbots that automate conversations, qualify leads and support business growth.</p>',
                'image' => 'sd-video.png',
                'bottom_heading' => 'Whether you need WhatsApp chatbots, website assistants or intelligent customer support systems, our team develops solutions tailored to your business requirements.',
                'bottom_content' => '<p>Improve customer engagement and automate communication with CoreUnity Solutions.</p>',
            ],
            'roi_social' => [
                'is_active' => true,
                'title' => "Custom Chatbot\nDevelopment &\nAutomation Solutions",
                'bg_image' => 'sd-bg.png',
                'accordions' => [
                    [
                        'title' => 'AI-Powered Chatbot Development',
                        'description' => 'At CoreUnity Solutions, we build intelligent chatbots tailored to your business needs. Our experts develop conversational assistants, integrate knowledge bases and automate customer interactions to improve engagement and streamline communication.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'WhatsApp Chatbot Development',
                        'description' => 'At CoreUnity Solutions, we create intelligent WhatsApp chatbots that automate customer conversations and generate leads. Our experts integrate WhatsApp Business API, enable bilingual communication and simplify customer interactions.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                    [
                        'title' => 'CRM & Lead Automation Integration',
                        'description' => 'At CoreUnity Solutions, we integrate chatbots with CRM platforms to streamline lead management. Our experts automate lead routing, connect business systems and enable seamless human handoffs to improve customer relationships.',
                        'button_text' => 'Learn more',
                        'button_link' => '#proposal-form',
                    ],
                ],
            ],
            'smm_growth' => [
                'is_active' => true,
                'title' => "Experience Growth with\nExpert Chatbot Development",
                'description' => 'At CoreUnity Solutions, transform customer communication with intelligent chatbot technologies. Our team delivers AI chatbot development services that automate conversations, improve engagement and help businesses scale customer support.',
                'stats' => [
                    ['number' => '85%', 'label' => 'Routine Inquiries Resolved'],
                    ['number' => '3 Sec', 'label' => 'Average Response Time'],
                    ['number' => '3x', 'label' => 'Increase in Lead Capture'],
                    ['number' => '24/7', 'label' => 'Continuous Operation'],
                ],
            ],
            'why_strategy' => [
                'is_active' => true,
                'title' => 'Why You Need to Start With Strategy',
                'subtitle' => 'Build Better Customer Experiences and Increase Your Conversions',
                'intro_content' => '<p>Implementing chatbots without a proper strategy or relying on basic automated responses can frustrate customers, create communication gaps and limit business growth.</p>'
                    . "<p>In today's digital world, businesses need faster communication, personalized customer experiences and efficient support systems. Different industries require different chatbot capabilities. A solution that works for one business may not deliver the same results for another.</p>"
                    . '<p>All too often, businesses lose valuable customers because of delayed responses, inefficient communication and missed sales opportunities. Does your business have an intelligent chatbot strategy? Are you automating customer interactions effectively? Now is the time to invest in professional AI chatbot development services and transform the way your business communicates. At CoreUnity Solutions, our chatbot development services help businesses automate conversations, improve customer satisfaction and capture valuable leads. As a chatbot development agency, we create intelligent solutions that support your business objectives.</p>',
                'left_title' => 'A Professional Chatbot Development Strategy Allows You To:',
                'left_content' => $toUl($botLeftItems),
                'left_items' => $botLeftItems,
                'right_title' => 'Without A Well-Defined, Effective Chatbot Strategy, You Fail To:',
                'right_content' => $toUl($botRightItems),
                'right_items' => $botRightItems,
                'outro_text' => 'Launching a chatbot without a structured strategy can create more problems than it solves. Avoid unnecessary complexity and missed opportunities. Partner with our chatbot development company and invest in custom chatbot development services designed around your business requirements.',
            ],
            'process' => [
                'is_active' => true,
                'badge' => 'Our Process',
                'title' => 'Chatbot Development Process',
                'steps' => [
                    ['title' => 'Discovery', 'description' => 'We understand your business, customers and communication requirements before planning your chatbot solution.'],
                    ['title' => 'Strategy & Design', 'description' => 'We map conversation flows, define chatbot functionality and plan integrations around your business objectives.'],
                    ['title' => 'Development & Integration', 'description' => 'We build intelligent chatbots, connect business platforms and test conversations to ensure reliable performance.'],
                    ['title' => 'Deployment & Optimization', 'description' => 'We launch, monitor and improve your chatbot to maintain seamless conversations and consistent customer experiences.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => $botLongContent,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'AI Chatbot Development Services FAQs',
                'description' => 'Find Answers To Common Questions About AI Chatbot Development Services, Custom Chatbots, Automation, Integrations, Project Timelines, Pricing, And Choosing The Right Development Partner.',
                'items' => [
                    ['question' => 'What Are AI Chatbot Development Services?', 'answer' => 'AI chatbot development services involve building intelligent conversational systems that automate customer interactions. CoreUnity Solutions develops chatbots for websites, WhatsApp and mobile applications to improve communication, qualify leads and streamline customer support.'],
                    ['question' => 'Why Choose CoreUnity Solutions for Chatbot Development?', 'answer' => 'We combine advanced AI technologies, conversational design and integration expertise to build scalable chatbot solutions. As an AI chatbot development company, we provide custom chatbot development services tailored to your business needs.'],
                    ['question' => 'What Is Custom Chatbot Development?', 'answer' => 'Custom chatbot development involves creating intelligent conversational systems based on specific business requirements. A custom chatbot development company builds personalized assistants with tailored workflows, integrations and features to improve customer experiences.'],
                    ['question' => 'How Much Do Chatbot Development Services Cost?', 'answer' => 'Costs depend on chatbot complexity, integrations, features and AI capabilities. Our chatbot development services include flexible solutions for businesses looking to automate communication, improve efficiency and enhance customer support.'],
                    ['question' => 'How Long Does It Take to Develop a Chatbot?', 'answer' => 'A basic chatbot may take a few weeks, while advanced AI-powered systems can require several months. Timelines depend on functionality, integrations, conversation design and project requirements.'],
                    ['question' => 'How Do I Choose the Right Chatbot Development Company?', 'answer' => 'Consider technical expertise, portfolio, integration capabilities and customer reviews. Whether comparing a chatbot development company USA or an AI chatbot development Dubai provider, choose a partner that understands your business goals.'],
                    ['question' => 'Why Should I Hire a Chatbot Developer?', 'answer' => 'When you hire chatbot developer experts, you get customized conversational systems designed around your business processes. A professional chatbot development agency can help automate customer interactions, improve engagement and streamline support operations.'],
                    ['question' => 'Does CoreUnity Solutions Provide Custom Chatbot Development Services?', 'answer' => 'Yes. We provide custom chatbot development services for websites, WhatsApp and business applications. As a custom chatbot development company, we build intelligent assistants with CRM integrations, automated workflows and personalized conversations.'],
                    ['question' => 'Do You Provide International Chatbot Development Services?', 'answer' => 'Yes. CoreUnity Solutions works with businesses across different markets, including organizations searching for a chatbot development company USA or AI chatbot development Dubai services. We develop solutions tailored to different industries and customer requirements.'],
                    ['question' => 'Can Chatbots Integrate With WhatsApp and CRM Platforms?', 'answer' => 'Yes. Our chatbots integrate with WhatsApp Business API and CRM platforms such as HubSpot, Salesforce and Zoho. Our chatbot automation solutions support lead routing, customer communication and seamless human-agent handoffs.'],
                ],
            ],
        ];

        $botPayload = [
            'title' => 'AI Chatbot Development Services',
            'slug' => 'ai-chatbot-development-services',
            'meta_title' => 'AI Chatbot Development Services: CoreUnity Solutions',
            'meta_description' => 'Looking for AI chatbot development services? CoreUnity Solutions builds chatbots that automate conversations and improve customer experiences.',
            'detail_sections' => json_encode($botSections),
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existingBot = DB::table('services')->whereNull('deleted_at')->where('slug', 'ai-chatbot-development-services')->first();
        if ($existingBot) {
            DB::table('services')->where('id', $existingBot->id)->update($botPayload);
        } else {
            DB::table('services')->insert(array_merge($botPayload, ['sort_order' => 7, 'created_at' => $now]));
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
                            ['label' => 'Virtual Reality Development', 'url' => '/services/vr-solutions-in-dubai'],
                            ['label' => 'AI Chatbot Development', 'url' => '/services/ai-chatbot-development-services'],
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

