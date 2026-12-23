<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'hero_badge',
        'hero_headline',
        'hero_subheadline',
        'hero_cta_text',
        'hero_cta_url',
        'hero_image',
        'content',
        'blocks',
        'sections',
        'industries_sections',
        'services_sections',
        'media_logos',
        'global_presence',
        'meta_title',
        'meta_description',
        'show_in_navbar',
        'navbar_order',
        'is_published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'media_logos' => 'array',
            'global_presence' => 'array',
            'sections' => 'array',
            'industries_sections' => 'array',
            'services_sections' => 'array',
            'show_in_navbar' => 'boolean',
            'is_published' => 'boolean',
            'navbar_order' => 'integer',
        ];
    }

    /**
     * Get the sections for this page.
     */
    public function homePageSections()
    {
        return $this->hasMany(HomePageSection::class)->orderBy('section_order', 'asc');
    }

    /**
     * Get the sections for the about page.
     */
    public function aboutPageSections()
    {
        return $this->hasMany(AboutPageSection::class)->orderBy('section_order', 'asc');
    }

    /**
     * Get the sections for the services page.
     */
    public function servicesPageSections()
    {
        return $this->hasMany(ServicesPageSection::class)->orderBy('section_order', 'asc');
    }

    /**
     * Get the sections for the case study page.
     */
    public function caseStudyPageSections()
    {
        return $this->hasMany(CaseStudyPageSection::class)->orderBy('section_order', 'asc');
    }

    /**
     * Get the sections for the blog page.
     */
    public function blogPageSections()
    {
        return $this->hasMany(BlogPageSection::class)->orderBy('section_order', 'asc');
    }

    /**
     * Get the sections for the contact page.
     */
    public function contactPageSections()
    {
        return $this->hasMany(ContactPageSection::class)->orderBy('section_order', 'asc');
    }

    /**
     * Get all structured sections for this page in table format.
     */
    public function getSectionsList(): \Illuminate\Support\Collection
    {
        if ($this->slug === 'home') {
            $sections = $this->homePageSections()->orderBy('section_order', 'asc')->get()->map(function ($section) {
                return (object) [
                    'section_order' => $section->section_order,
                    'name' => $section->name,
                    'description' => $section->description,
                    'edit_url' => $section->edit_url,
                    'is_active' => (bool) $section->is_active,
                    'badge' => 'Home Page Section',
                    'badge_color' => 'primary',
                ];
            });

            // Global/reusable sections displayed on the Home Page
            $globalSections = collect([
                (object) [
                    'section_order' => 4,
                    'name' => 'Our Work Showcase',
                    'description' => 'Featured portfolio work, case preview filters, client logos, and dynamic projects carousel.',
                    'edit_url' => '/admin/our-work-sections/1/edit',
                    'is_active' => true,
                    'badge' => 'Global Section',
                    'badge_color' => 'indigo',
                ],
                (object) [
                    'section_order' => 5,
                    'name' => 'Our Clients & Partners',
                    'description' => 'Client brand logos, trust badges, partner metrics, and UAE market credibility proof.',
                    'edit_url' => '/admin/our-clients-sections/1/edit',
                    'is_active' => true,
                    'badge' => 'Global Section',
                    'badge_color' => 'indigo',
                ],
                (object) [
                    'section_order' => 6,
                    'name' => 'Passionate Team Members',
                    'description' => 'Executive team members, leadership bios, designations, and social profile links.',
                    'edit_url' => '/admin/team-sections/1/edit',
                    'is_active' => true,
                    'badge' => 'Global Section',
                    'badge_color' => 'indigo',
                ],
                (object) [
                    'section_order' => 7,
                    'name' => 'Testimonials Showcase',
                    'description' => 'Client quotes, video endorsements, company ratings, and review cards.',
                    'edit_url' => '/admin/testimonial-sections/1/edit',
                    'is_active' => true,
                    'badge' => 'Global Section',
                    'badge_color' => 'indigo',
                ],
                (object) [
                    'section_order' => 8,
                    'name' => 'Latest Insights & Blog',
                    'description' => 'Homepage article highlights, category badges, publication dates, and read more CTA.',
                    'edit_url' => '/admin/blog-sections/1/edit',
                    'is_active' => true,
                    'badge' => 'Global Section',
                    'badge_color' => 'indigo',
                ],
                (object) [
                    'section_order' => 10,
                    'name' => 'Footer & Newsletter',
                    'description' => 'Global site footer, social channels, legal disclaimers, address, and newsletter subscription.',
                    'edit_url' => '/admin/footer-sections/1/edit',
                    'is_active' => true,
                    'badge' => 'Global Section',
                    'badge_color' => 'indigo',
                ],
            ]);

            return $sections->concat($globalSections);
        }

        $relationMap = [
            'about' => 'aboutPageSections',
            'services' => 'servicesPageSections',
            'case-study' => 'caseStudyPageSections',
            'blog' => 'blogPageSections',
            'contact' => 'contactPageSections',
        ];

        if (isset($relationMap[$this->slug])) {
            $rel = $relationMap[$this->slug];
            return $this->{$rel}()->orderBy('section_order', 'asc')->get()->map(function ($section) {
                return (object) [
                    'section_order' => $section->section_order,
                    'name' => $section->name,
                    'description' => $section->description,
                    'edit_url' => $section->edit_url,
                    'is_active' => (bool) $section->is_active,
                    'badge' => 'Page Section',
                    'badge_color' => 'primary',
                ];
            });
        }

        return collect();
    }

    public function industriesSection(string $key): array
    {
        $defaults = static::defaultIndustriesSections()[$key] ?? [];
        $saved = is_array($this->industries_sections[$key] ?? null) ? $this->industries_sections[$key] : [];

        return array_replace($defaults, $saved);
    }

    public static function defaultIndustriesSections(): array
    {
        return [
            'hero' => [
                'is_active' => true,
                'title' => 'Custom Software Solutions',
                'subtitle' => 'For Every Industry',
                'description' => 'Industry-Ready Software: 100% Done-For-You Web, Mobile and AI Solutions Built Around the Way Your Sector Works',
                'button_text' => 'GET MY FREE DEMO',
                'button_link' => '#proposal-form',
                'banner_text' => 'Home / CoreUnity / Industries',
            ],
            'software' => [
                'is_active' => true,
                'title' => '<span style="color: #BE1C2A">All-in-One Software Solutions</span> for Every Industry',
                'content' => '<p>Struggling with disconnected systems, manual workflows and rising customer expectations in your sector?</p>'
                    . '<p>CoreUnity Solutions builds secure, custom software around your regulations, workflows and users, so every project starts with real industry context.</p>'
                    . '<ul>'
                    . '<li>Real Estate Solutions</li>'
                    . '<li>Government Solutions</li>'
                    . '<li>Healthcare Solutions</li>'
                    . '<li>Education Solutions</li>'
                    . '<li>Hospitality Solutions</li>'
                    . '<li>Legal &amp; Law Solutions</li>'
                    . '<li>Fintech Solutions</li>'
                    . '</ul>'
                    . '<p>With deep industry expertise, secure architecture, AI-powered automation and real-time reporting, our software lets you focus on what truly matters: serving your clients, patients, students, citizens and guests with confidence.</p>',
                'button_text' => 'EXPLORE OUR INDUSTRIES',
                'button_link' => '#proposal-form',
                'image' => 'mobile_image.png',
            ],
            'reputation' => [
                'is_active' => true,
                'title' => 'All-in-One Industry Software Capabilities',
                'subtitle' => 'Custom Platforms. Complete Capabilities. Confident Decisions.',
                'button_text' => 'EXPLORE THE SERVICES',
                'button_link' => '#proposal-form',
                'cards' => [
                    ['title' => 'Custom Web Platforms', 'description' => "Scalable web applications and portals designed around your sector's workflows, giving your team and customers a fast, intuitive experience on every device."],
                    ['title' => 'Mobile App Development', 'description' => 'Native and cross-platform apps for iOS and Android that keep your clients, staff and field teams connected, informed and productive wherever they are.'],
                    ['title' => 'Workflow Automation', 'description' => 'Replace repetitive manual tasks with smart automated workflows for approvals, notifications, documents and reporting, saving hours across your organization.'],
                    ['title' => 'AI-Powered Assistants', 'description' => 'Add chatbots, smart search and predictive tools that answer questions instantly, surface insights and support better decisions around the clock.'],
                    ['title' => 'Secure Data Integration', 'description' => 'Unify your records, systems and databases into one reliable source of truth, with encrypted, well-governed data flowing safely between tools.'],
                    ['title' => 'Compliance-Ready Architecture', 'description' => "We design every solution with your industry's regulatory and security requirements in mind, from audit trails to privacy controls and data protection."],
                    ['title' => 'Role-Based Access', 'description' => 'Give every user the right level of access with customizable permissions, protecting sensitive information while keeping teams efficient and accountable.'],
                    ['title' => 'Real-Time Dashboards', 'description' => 'Track performance, activity and key metrics in one clear view, with live reporting that helps leaders act quickly and plan with confidence.'],
                    ['title' => 'Payments and Billing', 'description' => 'Connect secure payment gateways, invoicing and subscription tools so collecting, tracking and reconciling payments stays simple and transparent.'],
                    ['title' => 'Third-Party Integrations', 'description' => 'Connect your CRM, ERP, government, banking or booking systems through well-built APIs, so your new software works smoothly with the tools you already use.'],
                    ['title' => 'Multi-Language & Regional Support', 'description' => 'Serve customers across markets with Arabic, English and multi-currency support, plus right-to-left layouts built in so your software feels local everywhere.'],
                    ['title' => 'Ongoing Support', 'description' => 'From launch to long-term growth, our team provides monitoring, updates and improvements so your software keeps performing as your needs evolve.'],
                ],
            ],
            'steps' => [
                'is_active' => true,
                'title' => 'Get Started in 3 Easy Steps:',
                'subtitle' => "With a clear discovery process and transparent planning, getting started with CoreUnity Solutions' industry-focused software and digital services is a breeze.",
                'items' => [
                    ['description' => 'Book your discovery call.', 'icon' => 'images/industries/step-1.svg'],
                    ['description' => 'Share your goals, requirements and workflows.', 'icon' => 'images/industries/step-2.svg'],
                    ['description' => 'Launch a secure, scalable solution and see measurable results.', 'icon' => 'images/industries/step-3.svg'],
                ],
            ],
            'marketing_services' => [
                'is_active' => true,
                'title' => "CoreUnity Solutions' Industry Software & Digital Services",
                'subtitle' => 'Built Around the Way Your Industry Works',
                'button_text' => 'SCHEDULE A DEMO',
                'button_link' => '#proposal-form',
                'cards' => [
                    ['title' => 'Property Management Platforms', 'description' => 'Manage tenants, rent collection, maintenance requests and lease renewals from one dashboard, with automated reminders that keep every property running smoothly.'],
                    ['title' => 'Real Estate CRM & Listing Portals', 'description' => 'Showcase listings, capture leads and track every buyer, tenant and agent interaction in one system, with automated follow-ups that help you close deals faster.'],
                    ['title' => 'Citizen Service Portals', 'description' => 'Give residents one secure place to apply for permits, pay fees and track requests, with multilingual access that makes public services faster and more inclusive.'],
                    ['title' => 'Digital Forms & Case Tracking', 'description' => 'Replace paper applications with secure online forms and live status updates, so departments process requests faster and citizens always know where they stand.'],
                    ['title' => 'Telehealth & Patient Apps', 'description' => 'Connect patients and providers through secure video visits, online booking, digital records and reminders that reduce no-shows and improve care continuity.'],
                    ['title' => 'Electronic Health Records Integration', 'description' => 'Connect patient records, lab results and prescriptions across systems, giving care teams accurate information at the right moment while protecting patient privacy.'],
                    ['title' => 'Learning Management Systems', 'description' => 'Deliver courses, assignments and assessments online with progress tracking, live classes and parent or instructor dashboards that keep every learner engaged.'],
                    ['title' => 'Student Information Systems', 'description' => 'Manage enrollment, attendance, grades and fee records in one platform, with portals that keep students, parents and staff informed and connected.'],
                    ['title' => 'Hotel & Restaurant Booking Systems', 'description' => 'Take direct reservations, manage room and table availability and personalize guest offers with a booking engine built to increase occupancy and repeat visits.'],
                    ['title' => 'Guest Experience & Check-In Apps', 'description' => 'Offer mobile check-in, digital room keys and in-stay service requests that reduce front-desk queues and give every guest a smooth, personalized stay.'],
                    ['title' => 'Legal Case & Document Management', 'description' => 'Track matters, deadlines and billable hours while storing contracts and evidence securely, with e-signature and client portals that speed up every case.'],
                    ['title' => 'Client Intake & E-Signature Tools', 'description' => 'Collect client details, documents and signatures online, with automated workflows that speed up onboarding and keep every file organized and secure.'],
                    ['title' => 'Digital Payments & Lending Apps', 'description' => 'Build mobile wallets, payment gateways and loan origination tools with identity verification, instant approvals and fraud monitoring built into every transaction.'],
                    ['title' => 'Fraud Detection & KYC Verification', 'description' => 'Verify identities in seconds and flag suspicious activity in real time, with built-in checks that protect customers and support regulatory compliance.'],
                    ['title' => 'Industry Compliance & Security', 'description' => 'Meet the standards your sector demands with encryption, audit trails, access controls and privacy safeguards designed into your software from the first day.'],
                ],
            ],
            'affordable' => [
                'is_active' => true,
                'title' => 'Smart Software Solutions for Growing Organizations',
                'subtitle' => 'Cost-Effective Solutions. High-Impact Results.',
                'description' => "Don't let a limited budget stop you from competing with larger players in your sector.\nCoreUnity Solutions' scalable software and digital services are designed to deliver measurable growth without stretching your resources thin.",
                'cards' => [
                    ['title' => 'Save Time and Money', 'description' => 'Automate key processes across operations, customer service and reporting. Our custom solutions reduce the need for costly in-house teams or multiple disconnected vendors.'],
                    ['title' => 'Scale Effortlessly', 'description' => 'Expanding to new locations, users or services? Our flexible architecture makes it easy to add features, integrate new systems and keep performance strong at every stage of growth.'],
                    ['title' => 'All-in-One Industry Solutions', 'description' => 'No more juggling multiple vendors or patching together disconnected tools. CoreUnity Solutions is your one-stop technology partner, providing the strategy, design, development and support you need to grow without the high cost.'],
                ],
            ],
            'why_choose' => [
                'is_active' => true,
                'heading' => 'Why Choose CoreUnity Solutions for Your Industry Software Needs',
                'subtitle' => 'The Smart, Low-Risk Way to Build and Scale',
                'description' => 'CoreUnity Solutions is your trusted partner for custom software, mobile apps and digital transformation. With a team of seasoned specialists and a deep understanding of the industries we serve, you can expect nothing less than consistent, reliable results.',
                'closing_line' => 'Choose CoreUnity Solutions and experience the difference firsthand.',
                'button_text' => 'START MY PROJECT',
                'button_link' => '#proposal-form',
                'cards' => [
                    ['title' => 'Automated Workflows and Reporting', 'description' => 'Our solutions automate repetitive processes, approvals and reporting, sparing your team the hassle of manual tracking and giving you more time for what matters.'],
                    ['title' => 'Dedicated Project Manager', 'description' => "Our experienced project managers are committed to helping you reach your goals. You're not just getting a development vendor, you also get a dedicated technology growth partner."],
                    ['title' => 'Done-For-You Delivery', 'description' => 'From discovery and design to development, launch and support, our team handles every step, so your project is in good hands from day one.'],
                    ['title' => 'Easy Integration', 'description' => 'Get up and running quickly. Our solutions connect smoothly with your existing tools, systems and workflows, minimizing disruption during rollout.'],
                    ['title' => 'Transparent Engagement Model', 'description' => "Enjoy clear scopes, milestones and communication throughout your project. You always know what you're paying for, where progress stands and what comes next."],
                    ['title' => 'Data Ownership and Portability', 'description' => 'Your data stays yours. Easily export it and connect it to other tools and platforms, and leverage its full potential to move your business forward with confidence.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => <<<'HTML'
<h2>Every industry has its own challenges, processes, customer expectations, and operational demands</h2>
<p>Software that works well for one business may not deliver the same results for another. That's why businesses need technology that fits the way they operate, rather than forcing teams to adapt to rigid systems.</p>
<p>At CoreUnity Solutions, we develop custom software solutions for businesses, institutions, and organizations across different industries. From web platforms and mobile applications to AI-powered systems and workflow automation, we build technology that helps you simplify operations, improve service delivery, and make better decisions.</p>
<p>Whether you're managing properties, serving patients, educating students, processing financial transactions, or delivering public services, our solutions are designed around your actual workflows and long-term goals.</p>

<h3>Software That Understands Your Industry Challenges</h3>
<p>Running an organization comes with challenges that generic software doesn't always address. Teams often rely on multiple applications, spreadsheets, manual processes, and disconnected databases to get work done. Over time, this creates unnecessary complexity, delays, and opportunities for error.</p>
<p>Our industry-focused software development approach starts by understanding how your business works, where your processes slow down, and what your teams need to perform better. We help organizations address challenges such as:</p>
<ul>
    <li><strong>Disconnected systems:</strong> Bring information from different platforms together for smoother operations and better visibility.</li>
    <li><strong>Manual processes:</strong> Automate repetitive tasks, approvals, notifications, and administrative work.</li>
    <li><strong>Limited customer access:</strong> Provide convenient portals and mobile apps that allow customers to interact with your services.</li>
    <li><strong>Data management issues:</strong> Organize business information into secure, structured, and accessible systems.</li>
    <li><strong>Slow decision-making:</strong> Use dashboards, analytics, and real-time reporting to understand performance.</li>
    <li><strong>Growing operational demands:</strong> Build scalable software that can support more users, locations, transactions, and services.</li>
</ul>
<p>The result is technology that works alongside your team, reduces unnecessary effort, and makes everyday operations easier to manage.</p>

<h3>Industry-Specific Software Development for Modern Businesses</h3>
<p>Different industries require different features, integrations, security measures, and user experiences. Our custom software development services take these differences into account to deliver practical, relevant solutions.</p>
<h4>Real Estate &amp; Property Management</h4>
<p>Manage properties, listings, tenants, maintenance, and rental payments through connected digital platforms. Real estate software can help agents follow up with prospects, property managers coordinate maintenance, and owners gain better visibility into their portfolios.</p>
<h4>Healthcare &amp; Medical Services</h4>
<p>Improve patient engagement and administrative efficiency with healthcare software, patient portals, telehealth applications, appointment scheduling, and electronic health record integrations. Secure data handling and easy access to relevant information help support smoother care workflows.</p>
<h4>Education &amp; E-Learning</h4>
<p>Make learning and administration easier with learning management systems, student portals, online assessments, attendance tracking, and digital classrooms. Give students, teachers, parents, and administrators the tools they need to stay connected.</p>
<h4>Government &amp; Public Services</h4>
<p>Support more accessible public services through citizen portals, digital applications, document processing, case management, and online payments. Streamlined workflows can reduce administrative bottlenecks and make service updates easier to track.</p>
<h4>Hospitality &amp; Tourism</h4>
<p>Create smoother guest experiences with booking systems, reservation management, hotel applications, restaurant platforms, digital check-ins, and personalized service tools. Help your staff manage requests while making it easier for guests to access services.</p>
<h4>Legal &amp; Professional Services</h4>
<p>Organize client onboarding, case files, contracts, document sharing, deadlines, and billing through secure legal management platforms. Digitized workflows help professionals spend less time on administrative tasks and more time supporting clients.</p>
<h4>Fintech &amp; Financial Services</h4>
<p>Develop secure financial applications for digital payments, lending, account management, identity verification, transaction processing, and fraud monitoring. Build reliable platforms with the integrations and controls your operations require.</p>

<h3>From Business Requirements to a Connected Digital Platform</h3>
<p>The right software should do more than solve one isolated problem. It should connect the different parts of your operations and create a consistent experience for employees, customers, partners, and management. Our development process focuses on building solutions that work together through:</p>
<ul>
    <li><strong>Web and mobile applications:</strong> Make your services accessible across devices, whether users are working from an office or on the go.</li>
    <li><strong>Intelligent automation:</strong> Reduce repetitive work with automated task assignment, reminders, approvals, and notifications.</li>
    <li><strong>AI-powered functionality:</strong> Introduce AI chatbots, document processing, intelligent search, and data-driven assistance where they offer genuine value.</li>
    <li><strong>API and third-party integrations:</strong> Connect existing platforms, payment gateways, CRMs, ERPs, and other business tools.</li>
    <li><strong>Analytics and reporting:</strong> Turn operational data into meaningful insights that support planning and performance improvements.</li>
    <li><strong>Security and access management:</strong> Protect sensitive information with permissions, authentication, encryption, and audit-ready processes.</li>
</ul>
<p>Instead of adding another disconnected tool to your technology stack, we help create a unified digital environment that supports your everyday operations.</p>

<h3>Flexible Software That Grows With Your Business</h3>
<p>Your software requirements today may look very different from what you need a year from now. New services, changing customer expectations, growing teams, and expanding markets can all introduce additional complexity. That's why we prioritize scalable architecture and flexible development. Your platform can start with the essential features your business needs now, with room to introduce new capabilities as your requirements evolve.</p>
<p>This approach helps you:</p>
<ul>
    <li>Launch with a focused set of features instead of overinvesting upfront.</li>
    <li>Add modules, users, services, and integrations when needed.</li>
    <li>Adapt workflows as your business processes change.</li>
    <li>Maintain performance as your platform grows.</li>
    <li>Reduce the need to replace your entire system as your needs evolve.</li>
</ul>
<p>Our goal is to give you a reliable digital foundation that supports growth without making technology harder to manage.</p>

<h3>Your Industry. Your Requirements. Your Software.</h3>
<p>Choosing a software development partner means choosing a team that understands more than coding. You need a team that can translate your business requirements into a practical solution, communicate clearly throughout development, and remain involved beyond launch.</p>
<p>CoreUnity Solutions brings strategy, design, development, integration, and ongoing support together under one roof. From your initial discovery call to deployment and future improvements, we keep the process focused on your goals, priorities, and users.</p>
<p>You don't have to know every technical detail before getting started. Simply tell us what's slowing your team down, what you want to improve, or what kind of digital experience you're looking to create.</p>
<p><strong>Let's build an industry-ready software solution that makes your operations simpler, your services better, and your next stage of growth easier to achieve.</strong></p>
HTML,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Industry Software Solutions FAQs',
                'description' => 'Explore answers to common questions about industry software solutions, custom software development, industry-specific applications, AI-powered tools, automation, integrations, and choosing the right software development partner for your business.',
                'items' => [
                    ['question' => 'What are custom software solutions?', 'answer' => "Custom software solutions are applications and platforms built around a business's specific workflows, requirements, and goals, rather than relying on generic tools."],
                    ['question' => 'Which industries can benefit from custom software development?', 'answer' => 'Industries such as real estate, healthcare, education, government, hospitality, legal services, and fintech can benefit from custom software tailored to their operational needs.'],
                    ['question' => 'What types of industry-specific software does CoreUnity Solutions develop?', 'answer' => 'CoreUnity develops web platforms, mobile apps, management systems, customer portals, booking platforms, workflow automation tools, and AI-powered applications.'],
                    ['question' => 'How can custom software improve business efficiency?', 'answer' => 'Custom software can automate repetitive tasks, connect disconnected systems, reduce manual errors, streamline workflows, and provide faster access to business information.'],
                    ['question' => 'Can you integrate custom software with our existing systems?', 'answer' => 'Yes. Custom software can integrate with existing CRMs, ERPs, payment gateways, databases, and third-party applications through APIs and other integration methods.'],
                    ['question' => 'Do you develop AI-powered software solutions for businesses?', 'answer' => 'Yes. AI-powered software can include chatbots, intelligent search, document processing, predictive analytics, and automated assistance based on your business needs.'],
                    ['question' => 'Is custom software suitable for small and growing businesses?', 'answer' => 'Yes. Businesses can start with essential features and expand their software as their operations, teams, customer base, and requirements grow.'],
                    ['question' => 'How secure are your industry-specific software solutions?', 'answer' => "Software can include encryption, role-based access controls, authentication, audit trails, and security measures tailored to the industry's data protection requirements."],
                    ['question' => 'How long does it take to develop custom industry software?', 'answer' => "Development timelines depend on the project's complexity, features, integrations, and requirements. Smaller applications may take weeks, while larger platforms may require several months."],
                    ['question' => 'How much do custom software development services cost?', 'answer' => 'The cost depends on the software type, functionality, integrations, technology, and development scope. CoreUnity Solutions can help define a suitable scope and budget during the discovery process.'],
                ],
            ],
        ];
    }

    public function servicesSection(string $key): array
    {
        $defaults = self::defaultServicesSections()[$key] ?? ['is_active' => true];
        $saved = is_array($this->services_sections[$key] ?? null) ? $this->services_sections[$key] : [];

        return array_merge(['is_active' => true], $defaults, $saved);
    }

    public static function defaultServicesSections(): array
    {
        return [
            'hero' => [
                'is_active' => true,
                'title' => 'Data-Driven Digital Marketing',
                'subtitle' => 'Grow Your Revenue With Precise, Data-Driven, and Highly Targeted Strategies',
                'button_text' => 'CLAIM YOUR FREE PROPOSAL',
                'button_link' => '#proposal-form',
                'breadcrumb_text' => 'Home / Digital Marketing Services',
            ],
            'strategy_agency' => [
                'is_active' => true,
                'title' => "A Strategy-Led Digital Marketing<br><span style=\"color: #BE1C2A\">Agency to Grow Your Business</span>",
                'content' => '<p>CoreUnity Solutions delivers high-impact Web Development, UI/UX, Mobile Apps, AI, Chatbots, and AR/VR alongside complete Digital Marketing, SEO, GEO, PPC, Social Media, Influencer Marketing, and Branding to grow your revenue.</p>'
                    . '<p>CoreUnity Solutions offers these innovative tech and marketing services to businesses of all types and budgets. We chart your fastest path to growth by providing a custom strategy backed by clear Key Performance Indicators (KPIs), transparent timelines, and insightful reporting.</p>'
                    . '<p>As a comprehensive tech and marketing agency, CoreUnity has been empowering businesses of all sizes. We don\'t rely on smoke and mirrors to attract new clients; instead, we use deep web development expertise, modern AI, and comprehensive marketing to help businesses achieve long-term growth.</p>',
                'button_text' => 'ACCELERATE MY BUSINESS GROWTH',
                'button_link' => '#proposal-form',
                'image' => 's-1.png',
                'image_caption' => 'Invest In Our Digital Marketing Services To Get Maximum Return On Your Investment.',
            ],
            'trust_strip' => [
                'is_active' => true,
                'items' => [
                    ['value' => '150+', 'label' => 'Google Testimonials', 'show_stars' => false],
                    ['value' => '100+', 'label' => 'Clutch Endorsements', 'show_stars' => false],
                    ['value' => '1,000+', 'label' => 'Delighted Clients', 'show_stars' => true],
                ],
            ],
            'drive_growth' => [
                'is_active' => true,
                'title' => 'How Digital Marketing Drives Measurable Business Growth',
                'subtitle' => 'Reach the Right People with the Right Message at the Right Moment',
                'content' => '<p>With a focused digital strategy, your business can appear where customers are searching. CoreUnity’s Digital marketing helps brands of every size build visibility, earn trust, and create opportunities to:</p>'
                    . '<ul>'
                    . '<li>Build lasting brand awareness around the clock at scale.</li>'
                    . '<li>Grow your reach while building stronger relationships with your existing customers.</li>'
                    . '<li>Reach relevant audience segments across regions, time zones, and digital channels.</li>'
                    . '</ul>'
                    . '<p>Rather than relying on guesswork or one-size-fits-all campaigns, use meaningful insights to make every marketing move count. CoreUnity’s digital marketing approach turns strategy into action, helping you attract qualified prospects, build lasting engagement, and achieve sustainable business growth.</p>',
                'image' => 's-2.png',
            ],
            'proprietary_tools' => [
                'is_active' => true,
                'title' => "<span style=\"color: #BE1C2A\">CoreUnity Exclusive Platforms:</span><br>Delivering Digital Marketing Solutions Everywhere",
                'subtitle' => 'Global expansion across all industries',
                'description' => 'Our exclusive platforms give you a clear view of your campaigns. With real-time insights and key performance metrics all in one place, you can easily track progress, measure results, and make informed decisions to keep your brand moving toward success.',
                'intro_badge' => 'The CoreUnity advantage',
                'intro_title' => 'Four systems. One unified strategy.',
                'intro_description' => 'From audits and analytics to AI and regional growth, our platform turns complex global data into clear insights and practical steps you can use to improve your business.',
                'cards' => [
                    ['badge' => 'AUDIT', 'title' => 'Global Index', 'description' => 'A thorough international health check examining over 150 elements, uncovering weaknesses and outlining concrete steps for enduring performance.', 'footer_note' => 'Discover your next move'],
                    ['badge' => 'TRACK', 'title' => 'Solid Metrics', 'description' => 'A unified interface consolidating multi-channel metrics to transform live data into transparent, actionable client reports.', 'footer_note' => 'Grasp the full scope'],
                    ['badge' => 'ENHANCE', 'title' => 'Personalised AI', 'description' => 'A dedicated suite monitoring worldwide brand presence and highlighting chances to maximize appearances in AI search outputs.', 'footer_note' => 'Amplify AI presence'],
                    ['badge' => 'SCALE REGIONAL', 'title' => 'Regional Hub', 'description' => 'Results-based platforms for managing global reputation, regional search, text campaigns, directory listings, and targeted geographic promotions.', 'footer_note' => 'Convert reach to revenue'],
                ],
            ],
            'services_grid' => [
                'is_active' => true,
                'title' => "CoreUnity Digital<br><span style=\"color: #BE1C2A\">Services</span>",
                'subtitle' => 'Flexible Solutions Tailored to Your Business Goals',
                'cards' => [
                    ['title' => 'Web Development', 'description' => 'Partner with our premier web development service in Dubai to build fast, secure, and scalable websites tailored to your business needs that drive conversions.'],
                    ['title' => 'UI/UX Design', 'description' => 'Elevate your digital products with intuitive UX design services. We craft engaging, user-friendly interfaces that keep visitors hooked and boost satisfaction.'],
                    ['title' => 'Ecommerce Web Development', 'description' => 'As a leading ecommerce development company in Dubai, we build secure, feature-rich online stores optimized for seamless shopping and maximum revenue.'],
                    ['title' => 'Mobile App Development', 'description' => 'Partner with a top Mobile App Development Company in UAE to design high-performance iOS and Android apps that extend your brand’s reach.'],
                    ['title' => 'Artificial Intelligence', 'description' => 'Transform operations with Custom AI Development. We integrate intelligent systems to automate processes, reduce costs, and give your business a competitive edge.'],
                    ['title' => 'Chatbot Development', 'description' => 'Enhance service with expert AI chatbot development services. Our 24/7 conversational bots guide users through your site, improving efficiency and satisfaction.'],
                    ['title' => 'Virtual Reality Development', 'description' => 'Captivate audiences with immersive VR solutions. From virtual tours to training simulations, we create interactive experiences that drive brand loyalty.'],
                    ['title' => 'Augmented Reality Development', 'description' => 'Bridge physical and digital worlds with our Augmented reality development services. We build interactive AR solutions that set your brand apart.'],
                    ['title' => 'Digital Marketing', 'description' => 'Partner with the Best Digital marketing agency in UAE to accelerate growth. We deliver comprehensive strategies to increase visibility and drive measurable revenue.'],
                    ['title' => 'Search Engine Optimization (SEO)', 'description' => 'Dominate search rankings with the Best SEO agency in Dubai. We conduct deep keyword research and technical audits for long-term organic growth.'],
                    ['title' => 'Generative Engine Optimization (GEO)', 'description' => 'Future-proof your brand with our Generative engine optimization services. We optimize your content to ensure it is cited by advanced AI search platforms.'],
                    ['title' => 'Pay-Per-Click Advertising (PPC)', 'description' => 'Generate immediate visibility with expert PPC campaign management. We develop results-driven paid strategies to deliver qualified leads without wasting budget.'],
                    ['title' => 'Social Media Marketing', 'description' => 'Engage audiences with a top-rated Social Media Marketing Agency Dubai. We create targeted content and manage campaigns to build meaningful relationships.'],
                    ['title' => 'Influencer Marketing', 'description' => 'Amplify your reach with an expert Influencer Marketing Consultant. We connect you with trusted creators to build credibility and drive leads.'],
                    ['title' => 'Branding & Creative Design', 'description' => 'Stand out with a top Creative design agency in dubai. Our experts craft unique visual assets and messaging that deeply connect with your market.'],
                    ['title' => 'AI Development', 'description' => 'We engineer bespoke AI business solutions designed to solve complex challenges, automate workflows, and drive significant innovation across your organization.'],
                ],
            ],
            'why_use' => [
                'is_active' => true,
                'title' => 'Why Your Brand Needs Expert Digital Marketing Services Now',
                'subtitle' => 'Attract More Clients and Dominate High Search Rankings',
                'intro_content' => '<p>The digital world is constantly changing. As competitors invest more in global online marketing, traditional advertising alone is no longer enough to reach and attract today\'s international customers.</p>'
                    . '<p>A trusted international marketing partner helps you understand your competitors, identify customer needs, and see new opportunities for growth. Through detailed digital audits and targeted global campaigns, you can reach the right audiences, create meaningful customer experiences, and build lasting relationships that support long-term success.</p>'
                    . '<p>Construct a powerful global foundation with our performance-driven services. CoreUnity\'s expert digital marketing tactics help you:</p>',
                'bullets' => [
                    ['text' => 'Save time, money, and resources'],
                    ['text' => 'Secure massive ROI'],
                    ['text' => 'Track global marketing campaign results'],
                    ['text' => 'Refine digital marketing campaign strategies based on hard analytics and data'],
                    ['text' => 'Utilize precise audience targeting'],
                    ['text' => 'Build stellar brand reputation across diverse online channels'],
                    ['text' => 'Maximize diverse customer touchpoints'],
                    ['text' => 'Boost greater consumer engagement'],
                    ['text' => 'Drive profitable long-term growth'],
                    ['text' => 'Boost conversion rates'],
                ],
                'outro_text' => 'Avoid wasting your valuable budget on digital campaigns or marketing techniques that fail to deliver measurable results. Partner with CoreUnity today and establish your undeniable global market dominance.',
                'button_text' => 'SECURE MY GLOBAL SUCCESS',
                'button_link' => '#proposal-form',
            ],
            'why_choose' => [
                'is_active' => true,
                'heading' => 'Why CoreUnity Is Your Ultimate Digital Services Partner',
                'subtitle' => 'Grow Revenue And Strengthen Your Online Presence',
                'description' => 'CoreUnity Solutions is a global digital services company offering tailored web development and marketing solutions. We help businesses attract customers, improve engagement, and increase conversions through strategies built around their goals. Choose our services to strengthen your brand and achieve lasting digital growth.',
                'button_text' => 'GROW MY BUSINESS',
                'button_link' => '#proposal-form',
                'cards' => [
                    ['title' => 'Data-Driven Strategies', 'description' => "Reach the right audience with marketing solutions backed by data and insights. We analyze your brand's strengths and weaknesses to create tailored campaigns that improve performance and deliver measurable results."],
                    ['title' => 'Industry Professionals', 'description' => 'Our digital experts bring years of industry experience. We stay updated with the latest marketing trends, develop effective strategies, and ensure campaigns follow search engine best practices.'],
                    ['title' => 'Flexible Services', 'description' => 'Our digital solutions adapt to your changing business needs. Whether you want to expand during peak seasons, focus on lead generation, or adjust your advertising budget, our experts will shape your strategy accordingly.'],
                    ['title' => 'Human-Centered AI', 'description' => 'Our marketing team combines AI-powered insights with human expertise to discover new growth opportunities. Rather than relying entirely on automation, we use creativity and strategic thinking to create meaningful customer experiences.'],
                    ['title' => 'Industry Experience', 'description' => 'We work with businesses across different industries, sizes, and budgets. Our diverse experience helps us understand unique challenges and deliver effective digital solutions that support your business goals.'],
                    ['title' => 'Competitive Pricing', 'description' => 'We create digital solutions around your business needs and budget. This helps you strengthen your online presence without unnecessary expenses. We also offer white-label services that help SEO agencies expand their offerings and increase client value.'],
                ],
            ],
            'long_content' => [
                'is_active' => true,
                'content' => <<<'HTML'
<h2>Empowering Your Global Growth with End-to-End Digital Solutions</h2>
<p>In today’s hyper-connected world, a strong digital presence is no longer a luxury. It is the foundation of business survival and growth. At CoreUnity Solutions, we bridge the gap between cutting-edge technology and high-performance marketing. Whether you are a startup looking to make a splash or an established enterprise aiming for global domination, our comprehensive suite of services is designed to scale with you. We don’t just build digital assets; we engineer growth engines that deliver measurable, long-term ROI.</p>

<h3>Build a Powerful Digital Foundation</h3>
<p>Your website and digital platforms are the digital storefronts of the modern era. They must be fast, secure, visually stunning, and highly functional.</p>
<p>Every successful digital journey begins with a solid technical foundation. As a premier web development service in Dubai and beyond, we craft bespoke, scalable websites tailored to your unique business logic. Our UX design services ensure that every interaction is intuitive, engaging, and frictionless, turning casual visitors into loyal customers. For businesses ready to sell online, partnering with a top-tier ecommerce development company in Dubai is crucial. We build secure, feature-rich online stores optimized for conversions, seamless payment gateways, and inventory management.</p>
<p>Furthermore, with mobile devices dominating global web traffic, having a robust mobile strategy is essential. Choose a Mobile App Development Company in UAE that understands your industry. We design and build high-performance iOS and Android applications that provide seamless user experiences, keeping your brand at your customers' fingertips wherever they are in the world.</p>

<h3>Future-Proof Your Business with Advanced Technology</h3>
<p>The digital landscape is evolving rapidly, and staying ahead requires embracing the technologies of tomorrow, today.</p>
<p>Artificial Intelligence is revolutionizing how businesses operate. Our Custom AI Development services help you automate complex workflows, analyze vast datasets for actionable insights, and personalize customer experiences at scale. To enhance customer service and operational efficiency, our AI chatbot development services deploy intelligent, conversational agents capable of handling queries 24/7 with human-like empathy.</p>
<p>Beyond AI, we are pioneers in immersive technologies. Our bespoke VR solutions offer captivating virtual tours, training simulations, and interactive product demos that leave lasting impressions. Similarly, our Augmented reality development services bridge the physical and digital worlds, allowing your customers to visualize products in their real environment before making a purchase. By integrating these advanced AI business solutions, CoreUnity empowers your organization to reduce costs, boost efficiency, and secure a significant competitive advantage in your market.</p>

<h3>Dominate Search and Drive Targeted Traffic</h3>
<p>Building a beautiful platform is only half the battle; the other half is ensuring your target audience can find it.</p>
<p>As the Best Digital marketing agency in UAE, we employ data-driven strategies to put your brand in front of the right people at the right time. Search engines remain the primary way customers find businesses. Recognizing this, we act as your dedicated Best SEO agency in Dubai, conducting deep technical audits, comprehensive keyword research, and on-page optimization to secure sustainable, long-term organic rankings.</p>
<p>However, the future of search is changing with the rise of AI. We are at the forefront of Generative engine optimization services, ensuring your content is structured in a way that emerging AI models and generative search platforms (like ChatGPT and Gemini) will cite and recommend your brand. For immediate, high-intent traffic, our expert PPC campaign management delivers highly targeted paid advertising. We constantly optimize your ad spend to maximize ROI, ensuring you capture qualified leads without wasting a single dollar of your budget.</p>

<h3>Build Your Brand and Engage Your Audience</h3>
<p>Visibility drives traffic, but brand loyalty drives sustainable revenue.</p>
<p>Our social media strategies are designed to build communities, not just audiences. When you partner with a specialized Social Media Marketing Agency Dubai, you gain access to creative minds who craft platform-specific content that resonates with your demographic. To amplify your message and build authentic credibility, our Influencer Marketing Consultant team connects you with trusted creators who can authentically showcase your products to their engaged followers.</p>
<p>All these efforts are held together by a strong visual identity. As a leading Creative design agency in Dubai, we craft compelling logos, unified brand messaging, and stunning visual assets that deeply connect with your market.</p>

<h3>Why Choose CoreUnity Solutions?</h3>
<p>We combine human-driven AI, deep industry expertise, and competitive pricing to deliver exceptional results. We operate without long-term, restrictive commitments, allowing you to adapt your strategy as your business scales. From the latest web development to advanced digital marketing, CoreUnity is your single, global partner for success.</p>
<p><strong>Ready to dominate your market? Let’s build your digital success together.</strong></p>
HTML,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Expert Digital Services FAQs',
                'description' => 'Explore Quick Answers To Frequent Questions About Our Digital Services. We Detail Core Strategies, Content Creation, Social Media Management, Paid Advertising, And Vital Factors To Review Before Selecting A New Digital Agency Partner.',
                'items' => [
                    ['question' => 'Which digital services does CoreUnity provide?', 'answer' => 'We offer a full suite of tech and marketing solutions, including web development, mobile apps, AI integration, SEO, GEO, PPC, and social media management.'],
                    ['question' => 'Do you serve clients globally?', 'answer' => 'Yes, our agency is built to support businesses of all sizes worldwide, adapting our strategies to fit local markets and international goals.'],
                    ['question' => 'Can you build both websites and mobile apps?', 'answer' => 'Absolutely. Our expert developers create fast, secure, and scalable platforms, from responsive websites to fully functional iOS and Android applications.'],
                    ['question' => 'What is Generative Engine Optimization (GEO)?', 'answer' => 'GEO is the future of search. We optimize your content so emerging AI platforms and generative search engines recommend your brand.'],
                    ['question' => 'How do you integrate AI into my business?', 'answer' => 'We build custom AI models and chatbots that automate workflows, improve customer support, and provide deep data insights to drive efficiency.'],
                    ['question' => 'Do you require long-term contracts?', 'answer' => 'No. Our custom services are highly flexible. You can scale up, shift focus, or adjust your ad spend based on your current business needs.'],
                    ['question' => 'How quickly will we see SEO results?', 'answer' => 'SEO is a long-term strategy. While PPC and social ads offer immediate visibility, organic SEO typically takes 3 to 6 months to show strong, compounding growth.'],
                    ['question' => 'Are your campaigns fully customized?', 'answer' => 'Yes. We never use one-size-fits-all templates. Every marketing strategy and development project is built from scratch based on your specific industry and audience.'],
                    ['question' => 'Will I have a dedicated point of contact?', 'answer' => 'Yes, every client is paired with a dedicated account manager who handles communication, reporting, and strategy updates.'],
                    ['question' => 'How do we get started?', 'answer' => 'Simply click the "Build My Digital Success" button below to request a free proposal. We will audit your current digital presence and map out a tailored growth plan.'],
                ],
            ],
        ];
    }
}

