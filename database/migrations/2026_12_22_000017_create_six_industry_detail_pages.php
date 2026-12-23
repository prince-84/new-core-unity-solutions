<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Remove duplicate dummy row if present
        DB::table('industry_pages')->where('slug', 'reputation-management-software')->delete();

        $pages = [
            // 1. Government (replaces legacy 'detail' row if present)
            [
                'replace_slug' => 'detail',
                'title' => 'Government Software Development Company',
                'slug' => 'government-software-development-company',
                'status' => 'public',
                'meta_title' => 'Government Software Development Company: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a government software development company delivering government cybersecurity solutions and government web development in Dubai.',
                'detail_sections' => [
                    'hero' => [
                        'is_active' => true,
                        'title' => 'Government Software Development Company',
                        'subtitle' => 'Your Trusted Government Software Development Company',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                        'banner_text' => 'Home / CoreUnity / Government',
                    ],
                    'local_software' => [
                        'is_active' => true,
                        'title' => 'CoreUnity <span style="color: #BE1C2A">Government</span> Solutions Hub',
                        'subtitle' => 'Your Government Software Development Company',
                        'content' => '<p>Build a more responsive public sector with a trusted Government Software Development Company that puts citizens at the centre of every interaction. CoreUnity equips government agencies with intelligent, user-friendly technology to simplify administrative processes, improve service delivery, and make essential services easier to access.</p><p>Today, public expectations extend beyond basic service delivery. People want quicker responses, clear communication, and convenient ways to interact with government departments. Meeting these expectations requires public sector digital transformation, where technology helps agencies remove service barriers, address citizen concerns, and make public information more accessible.</p><p>Bring your departments and digital operations together through one connected platform. CoreUnity\'s government software solutions help streamline everyday administrative tasks, coordinate public services, and give agencies the tools to create more accountable, efficient, and citizen-focused experiences.</p>',
                        'button_text' => 'GROW MY AGENCY NOW',
                        'button_link' => '#demo-form',
                        'image' => 'id-1.png',
                    ],
                    'trust_strip' => [
                        'is_active' => true,
                        'items' => [
                            ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                            ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                            ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                        ],
                    ],
                    'all_in_one' => [
                        'is_active' => true,
                        'title' => 'All-in-One <span style="color: #BE1C2A">Government Software Development</span> Company',
                        'subtitle' => 'Many department leaders tackle everything from budgets and compliance to citizen service single-handedly.',
                        'content' => '<p>AI-powered government technology solutions are your best choice to streamline processes and maintain good citizen relationships.</p><p>CoreUnity\'s advanced government software development services are designed to assist public agencies in three major areas: service delivery, data security and compliance.</p><p>Take advantage of our government software development and simplify complicated processes that consume most of your time and effort!</p>',
                        'image' => 'id-2.png',
                    ],
                    'platform_features' => [
                        'is_active' => true,
                        'title' => 'What Does a Government Software Development Company Offer?',
                        'subtitle' => "Choosing reliable government technology solutions means finding a provider that can handle changing regulations, strengthen public accountability and support citizen services across multiple channels. But how do you select a Government Software Development Company that fits your agency's objectives and long-term digital plans?\n\nEach provider offers different tools and capabilities. Focus on solutions that support teamwork between departments, fit your budget and meet regulatory standards. Before choosing a provider, assess your financial resources and technical needs. Evaluating past deployments and security certifications is also essential before committing to a long-term partnership.\n\nThe best government software development services are built to protect sensitive data while keeping public portals simple to use. Here are key capabilities to expect from CoreUnity:",
                        'features_list' => [
                            ['text' => 'User-friendly citizen service portals'],
                            ['text' => 'Automated case tracking'],
                            ['text' => 'Department performance dashboards'],
                            ['text' => 'Cybersecurity & encryption tools'],
                            ['text' => 'AI-assisted service routing'],
                            ['text' => 'Integration with existing agency systems'],
                            ['text' => 'Regulatory compliance monitoring'],
                            ['text' => 'Mobile citizen apps'],
                            ['text' => 'Custom workflow tools'],
                            ['text' => 'Dedicated technical support'],
                        ],
                        'button_text' => 'LEARN MORE ABOUT FEATURES',
                        'button_link' => '#demo-form',
                    ],
                    'red_cta' => [
                        'is_active' => true,
                        'title' => 'Looking for Trusted Government Software Solutions?',
                        'content' => '<ul><li>Streamline department operations with our AI-powered government software development services.</li><li>Provide seamless citizen access through modern government website design and portals.</li><li>Protect public records with enterprise-grade government cybersecurity solutions.</li></ul>',
                        'button_text' => 'GET STARTED WITH COREUNITY',
                        'button_link' => '#demo-form',
                    ],
                    'why_needed' => [
                        'is_active' => true,
                        'title' => 'Why Agencies Need Government Software Development Services',
                        'subtitle' => 'Public sector digital transformation ensures you deliver faster services and maintain strong accountability.',
                        'description' => 'Every day, citizens judge public departments based on responsiveness, accessibility and transparency. Without the right government cybersecurity solutions and software, agencies risk delays, service bottlenecks and declining public trust.',
                        'cards' => [
                            ['title' => 'Citizen Trust', 'description' => 'Modern digital portals show transparency and build stronger community confidence.'],
                            ['title' => 'Operational Efficiency', 'description' => 'Automated workflows eliminate paperwork and reduce service turnaround times.'],
                            ['title' => 'Data Security', 'description' => 'Government security solutions protect sensitive citizen information from cyber threats.'],
                            ['title' => 'Regulatory Compliance', 'description' => 'Built-in compliance tracking ensures every department meets national standards.'],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'comparison' => [
                        'is_active' => true,
                        'title' => 'Key Capabilities of Our Government Software Solutions',
                        'subtitle' => 'CoreUnity makes public sector digital transformation practical, secure and effortless.',
                        'description' => 'Our platform gives agencies all the tools needed to manage citizen services, protect sensitive data and meet compliance requirements.',
                        'rows' => [
                            [
                                'title' => 'Seamless Citizen Service Delivery',
                                'content' => '<p>Modernize public interactions with intuitive government web development.</p><ul><li>Allow citizens to submit applications online</li><li>Provide real-time status updates</li><li>Reduce physical queue times across offices</li></ul>',
                                'image' => 'id-3.png',
                            ],
                            [
                                'title' => 'Role-Based Access & Security Controls',
                                'content' => '<p>Protect sensitive public data with advanced government cybersecurity solutions.</p><ul><li>Multi-level user permissions</li><li>End-to-end encryption protocols</li><li>Continuous threat monitoring</li></ul>',
                                'image' => 'id-4.png',
                            ],
                            [
                                'title' => 'Automated Case & Request Tracking',
                                'content' => '<p>Eliminate manual paperwork with smart government application development.</p><ul><li>Route requests automatically to the right department</li><li>Track resolution timelines effortlessly</li><li>Prevent missed citizen inquiries</li></ul>',
                                'image' => 'id-6.png',
                            ],
                            [
                                'title' => 'Data-Driven Department Analytics',
                                'content' => '<p>Turn public service data into clear insights.</p><ul><li>Monitor service completion rates</li><li>Identify operational bottlenecks early</li><li>Make informed resource allocation decisions</li></ul>',
                                'image' => 'id-5.png',
                            ],
                            [
                                'title' => 'Automated Compliance & Audit Reporting',
                                'content' => '<p>Simplify regulatory oversight with government compliance solutions.</p><ul><li>Generate audit-ready reports in seconds</li><li>Maintain transparent digital records</li><li>Stay aligned with government data laws</li></ul>',
                                'image' => 'id-7.png',
                            ],
                            [
                                'title' => 'Mobile-Ready Citizen Portals',
                                'content' => '<p>Reach residents anywhere with responsive government website design.</p><ul><li>Accessible across smartphones and tablets</li><li>Multilingual interface support</li><li>Easy document uploads and digital forms</li></ul>',
                                'image' => 'id-8.png',
                            ],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'feedback_steps' => [
                        'is_active' => true,
                        'title' => 'How Our Government Software Development Process Works',
                        'subtitle' => 'Simple. Secure. Scalable.',
                        'intro_text' => '<p>Many government digital initiatives fail because agencies lack structured implementation processes.</p><p>CoreUnity provides government digital solutions Dubai and global departments rely on through a clear four-step delivery framework:</p>',
                        'steps' => [
                            ['label' => 'Step 1: Assess Agency Needs', 'description' => 'We audit your existing systems, workflows and security gaps.'],
                            ['label' => 'Step 2: Custom Solution Design', 'description' => 'Our engineers design tailored government software solutions aligned with your regulations.'],
                            ['label' => 'Step 3: Secure Deployment', 'description' => 'We launch your platform with zero disruption and full staff training.'],
                            ['label' => 'Step 4: Ongoing Optimization', 'description' => 'Continuous updates, monitoring and support keep your systems running reliably.'],
                        ],
                        'outro_text' => '<p>With CoreUnity, agencies never worry about outdated software or security vulnerabilities.</p><p>Ready to transform your public service delivery?</p>',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                    ],
                    'why_choose' => [
                        'is_active' => true,
                        'heading' => 'Why Choose CoreUnity for Government Software Development?',
                        'subtitle' => 'We help public agencies modernize operations without complexity.',
                        'description' => 'Whether you manage a municipal department or a national agency, our government web development and security tools make digital governance easy.',
                        'button_text' => 'BOOST YOUR AGENCY EFFICIENCY',
                        'button_link' => '#proposal-form',
                        'cards' => [
                            ['title' => 'Dedicated Account Support', 'description' => 'Work with a dedicated technical lead who understands public sector workflows.'],
                            ['title' => 'Custom Built Platforms', 'description' => 'Every solution is tailored to your agency\'s exact administrative requirements.'],
                            ['title' => 'Compliance Ready', 'description' => 'Built-in security controls align with strict government compliance solutions.'],
                            ['title' => 'Full Data Security', 'description' => 'Advanced encryption and monitoring safeguard sensitive citizen information.'],
                            ['title' => 'Long-Term Scalability', 'description' => 'Easily add new departments, services and users as public needs grow.'],
                            ['title' => 'Transparent Pricing', 'description' => 'Clear project milestones and predictable costs with no hidden fees.'],
                        ],
                    ],
                    'long_content' => [
                        'is_active' => true,
                        'content' => '<h2>Why Public Agencies Need a Dedicated Government Software Development Company</h2>
<p>Public sector agencies face growing pressure to deliver faster, more transparent services while protecting sensitive citizen data. Legacy systems often slow down inter-departmental coordination and create frustrating delays for residents. Partnering with an experienced Government Software Development Company allows agencies to replace fragmented tools with unified, secure digital platforms.</p>
<p>At CoreUnity, our government software development services focus on reliability, usability and security. Whether building citizen portals, internal workflow engines or compliance dashboards, we create systems designed around real public sector operations.</p>
<h3>Integrating Government Cybersecurity Solutions Into Every Layer</h3>
<p>Security is never an afterthought in public administration. Every application we build includes encrypted data transmission, strict access controls and automated audit trails. Our government cybersecurity solutions help agencies prevent unauthorized access while maintaining smooth daily workflows for authorized personnel.</p>
<h3>Modernizing Citizen Access Through Government Web Development</h3>
<p>Citizens expect the same convenience from public portals that they experience with modern private platforms. Through thoughtful government website design and responsive government web development, CoreUnity makes it effortless for residents to submit forms, track applications and access public information from any device.</p>
<p>If your department is ready for public sector digital transformation, CoreUnity delivers the technology, security and long-term support needed to succeed.</p>',
                    ],
                    'faqs' => [
                        'is_active' => true,
                        'title' => 'Government Software Development FAQs',
                        'description' => 'Answers to common questions about our government software solutions.',
                        'items' => [
                            ['question' => 'What does a Government Software Development Company do?', 'answer' => 'A Government Software Development Company designs, builds and maintains secure digital platforms for public sector agencies, including citizen portals, workflow automation and compliance systems.'],
                            ['question' => 'Are CoreUnity\'s government software solutions secure?', 'answer' => 'Yes. Our platforms incorporate end-to-end encryption, role-based access controls and government cybersecurity solutions to protect sensitive citizen data.'],
                            ['question' => 'Do you offer custom government web development?', 'answer' => 'Yes. We provide custom government web development and government website design tailored to your department\'s accessibility and service standards.'],
                            ['question' => 'Can your software integrate with legacy government systems?', 'answer' => 'Yes. Our engineering team connects new government software solutions securely with existing databases and agency infrastructure.'],
                            ['question' => 'How does public sector digital transformation benefit citizens?', 'answer' => 'Public sector digital transformation reduces wait times, simplifies form submissions and improves transparency across public services.'],
                            ['question' => 'Do you provide government digital solutions in Dubai?', 'answer' => 'Yes. CoreUnity delivers government digital solutions Dubai agencies rely on, along with international public sector deployments.'],
                            ['question' => 'How long does government application development take?', 'answer' => 'Timelines depend on project scope, typically ranging from a few weeks for portals to several months for full enterprise systems.'],
                            ['question' => 'Do your systems support regulatory compliance?', 'answer' => 'Yes. We build government compliance solutions featuring automated audit logs and strict data governance controls.'],
                            ['question' => 'Will our agency staff receive training?', 'answer' => 'Yes. Every deployment includes comprehensive staff onboarding, documentation and ongoing technical support.'],
                            ['question' => 'How do we get started with CoreUnity?', 'answer' => 'Simply request a free demo using the form on this page, and our specialists will schedule a tailored consultation for your agency.'],
                        ],
                    ],
                ],
            ],

            // 2. Healthcare
            [
                'replace_slug' => null,
                'title' => 'Healthcare Digital Marketing Services',
                'slug' => 'healthcare-digital-marketing-services',
                'status' => 'public',
                'meta_title' => 'Healthcare Digital Marketing Services: CoreUnity Solutions',
                'meta_description' => 'CoreUnity delivers healthcare digital marketing services, healthcare SEO and patient lead generation to grow clinics and hospitals.',
                'detail_sections' => [
                    'hero' => [
                        'is_active' => true,
                        'title' => 'Healthcare Digital Marketing Services',
                        'subtitle' => 'Attract More Patients and Build Lasting Trust Online',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                        'banner_text' => 'Home / CoreUnity / Healthcare',
                    ],
                    'local_software' => [
                        'is_active' => true,
                        'title' => 'CoreUnity <span style="color: #BE1C2A">Healthcare</span> Growth Hub',
                        'subtitle' => 'The Best Partner To Grow Your Medical Practice Online',
                        'content' => '<p>Capitalize on proven healthcare digital marketing services that connect your clinic, hospital or medical practice with patients actively searching for care. CoreUnity\'s specialized medical marketing solutions help healthcare providers improve online visibility, earn patient trust and book more appointments consistently.</p><p>Today, patients research doctors, read reviews and compare clinics online before ever scheduling a visit. Without strong healthcare SEO and a clear digital presence, even the best medical practices lose patients to competitors showing up first in search results.</p><p>Take control of your clinic\'s growth with one dedicated healthcare digital marketing agency. CoreUnity combines patient-focused content, local search optimization and compliant advertising to build sustainable patient pipelines.</p>',
                        'button_text' => 'GROW MY PRACTICE NOW',
                        'button_link' => '#demo-form',
                        'image' => 'id-1.png',
                    ],
                    'trust_strip' => [
                        'is_active' => true,
                        'items' => [
                            ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                            ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                            ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                        ],
                    ],
                    'all_in_one' => [
                        'is_active' => true,
                        'title' => 'Your All-in-One <span style="color: #BE1C2A">Healthcare Digital Marketing</span> Partner',
                        'subtitle' => 'Many clinic managers and doctors juggle patient care, staffing and marketing all at once.',
                        'content' => '<p>Partnering with a specialized healthcare marketing agency removes the guesswork from patient acquisition.</p><p>CoreUnity\'s healthcare digital marketing services focus on three critical pillars: local search visibility, patient trust and appointment conversion.</p><p>Let our medical marketing experts handle your digital growth while you focus on delivering exceptional patient care!</p>',
                        'image' => 'id-2.png',
                    ],
                    'platform_features' => [
                        'is_active' => true,
                        'title' => 'What Are the Features of Effective Healthcare Digital Marketing Services?',
                        'subtitle' => "Healthcare is built on trust, accuracy and accessibility. Patients looking for specialists, dental care or diagnostic services want clear answers and credible providers before booking.\n\nA generic marketing agency rarely understands medical compliance, patient sensitivity or local healthcare search intent. Choosing experienced healthcare digital marketing services ensures your campaigns attract the right patients while protecting your clinical reputation.\n\nHere are the core capabilities included in CoreUnity's healthcare marketing programs:",
                        'features_list' => [
                            ['text' => 'Local healthcare SEO & Google Maps ranking'],
                            ['text' => 'Targeted Google Ads for medical specialties'],
                            ['text' => 'Patient review & reputation management'],
                            ['text' => 'High-converting medical website design'],
                            ['text' => 'Online appointment booking integration'],
                            ['text' => 'Educational healthcare content marketing'],
                            ['text' => 'Social media engagement for clinics'],
                            ['text' => 'Multi-location clinic SEO management'],
                            ['text' => 'Patient lead tracking & call analytics'],
                            ['text' => 'Dedicated healthcare marketing strategist'],
                        ],
                        'button_text' => 'LEARN MORE ABOUT FEATURES',
                        'button_link' => '#demo-form',
                    ],
                    'red_cta' => [
                        'is_active' => true,
                        'title' => 'Ready to Grow Your Clinic With Healthcare Digital Marketing Services?',
                        'content' => '<ul><li>Rank higher on Google when patients search for treatments in your city.</li><li>Convert website visitors into booked consultations with modern medical UX.</li><li>Build 5-star credibility across Google and healthcare directories.</li></ul>',
                        'button_text' => 'GET STARTED WITH COREUNITY',
                        'button_link' => '#demo-form',
                    ],
                    'why_needed' => [
                        'is_active' => true,
                        'title' => 'Why Medical Practices Need Healthcare Digital Marketing Services',
                        'subtitle' => 'Patients choose providers they find easily and trust immediately.',
                        'description' => 'With more clinics competing online every year, relying solely on word-of-mouth limits your growth. Strategic healthcare digital marketing services keep your appointment calendar full.',
                        'cards' => [
                            ['title' => 'Patient Visibility', 'description' => 'Appear at the top of search results when local patients need urgent or specialist care.'],
                            ['title' => 'Verified Trust', 'description' => 'Authentic patient reviews and informative pages reassure new patients before they call.'],
                            ['title' => 'Higher Bookings', 'description' => 'Streamlined booking flows turn website visits into confirmed clinic appointments.'],
                            ['title' => 'Measurable ROI', 'description' => 'Track every patient inquiry, phone call and booked consultation clearly.'],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'comparison' => [
                        'is_active' => true,
                        'title' => 'Key Solutions in Our Healthcare Digital Marketing Services',
                        'subtitle' => 'CoreUnity gives clinics, hospitals and specialists everything required for sustainable patient growth.',
                        'description' => 'From search visibility to patient retention, our integrated healthcare marketing tools work seamlessly together.',
                        'rows' => [
                            [
                                'title' => 'Healthcare SEO & Local Search Dominance',
                                'content' => '<p>Help local patients find your clinic first on Google Search and Maps.</p><ul><li>Optimize treatment and specialty service pages</li><li>Improve Google Business Profile rankings</li><li>Capture high-intent local medical searches</li></ul>',
                                'image' => 'id-3.png',
                            ],
                            [
                                'title' => 'Compliant Paid Search & Social Ads',
                                'content' => '<p>Generate immediate patient inquiries for priority treatments.</p><ul><li>Target patients searching specific procedures</li><li>Control cost per booked appointment</li><li>Compliant ad messaging tailored to healthcare</li></ul>',
                                'image' => 'id-4.png',
                            ],
                            [
                                'title' => 'Medical Website Design & Conversion Optimization',
                                'content' => '<p>Turn your clinic website into a 24/7 patient booking engine.</p><ul><li>Mobile-friendly, fast-loading patient portals</li><li>Clear doctor profiles and service details</li><li>One-click WhatsApp and appointment booking</li></ul>',
                                'image' => 'id-6.png',
                            ],
                            [
                                'title' => 'Patient Reputation & Review Management',
                                'content' => '<p>Build undeniable social proof for your doctors and clinics.</p><ul><li>Automated post-visit review invitations</li><li>Centralized review monitoring and responses</li><li>Showcase verified patient stories safely</li></ul>',
                                'image' => 'id-5.png',
                            ],
                            [
                                'title' => 'Educational Patient Content Marketing',
                                'content' => '<p>Answer patient questions with clear, trustworthy medical articles.</p><ul><li>Procedure guides written for real patients</li><li>FAQ optimization for voice and AI search</li><li>Build authority across key medical specialties</li></ul>',
                                'image' => 'id-7.png',
                            ],
                            [
                                'title' => 'Transparent Patient Acquisition Analytics',
                                'content' => '<p>See exactly which channels bring new patients to your door.</p><ul><li>Call, form and booking conversion tracking</li><li>Monthly performance reports in plain language</li><li>Continuous campaign optimization</li></ul>',
                                'image' => 'id-8.png',
                            ],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'feedback_steps' => [
                        'is_active' => true,
                        'title' => 'How Our Healthcare Digital Marketing Process Works',
                        'subtitle' => 'Ethical. Patient-Focused. Results-Driven.',
                        'intro_text' => '<p>Growing a medical practice online requires more than generic ad campaigns.</p><p>CoreUnity follows a proven four-step healthcare marketing process:</p>',
                        'steps' => [
                            ['label' => 'Step 1: Practice & Market Audit', 'description' => 'We evaluate your website, local rankings, competitors and patient search demand.'],
                            ['label' => 'Step 2: Custom Patient Growth Plan', 'description' => 'We build a tailored strategy covering healthcare SEO, ads and conversion improvements.'],
                            ['label' => 'Step 3: Campaign & Content Launch', 'description' => 'Our team launches optimized treatment pages, local listings and targeted campaigns.'],
                            ['label' => 'Step 4: Track Bookings & Scale', 'description' => 'We measure real appointment inquiries and continuously improve patient acquisition ROI.'],
                        ],
                        'outro_text' => '<p>With CoreUnity, your clinic builds long-term digital authority while filling your calendar with qualified patient bookings.</p><p>Ready to grow your healthcare brand?</p>',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                    ],
                    'why_choose' => [
                        'is_active' => true,
                        'heading' => 'Why Choose CoreUnity for Healthcare Digital Marketing Services?',
                        'subtitle' => 'We help clinics and hospitals connect with more patients every month.',
                        'description' => 'Whether you run a single-specialty clinic or a multi-location hospital network, our healthcare marketing team delivers measurable patient growth.',
                        'button_text' => 'BOOST YOUR PATIENT BOOKINGS',
                        'button_link' => '#proposal-form',
                        'cards' => [
                            ['title' => 'Healthcare Expertise', 'description' => 'Strategies tailored specifically for clinics, doctors, dentists and hospitals.'],
                            ['title' => 'Patient-First Messaging', 'description' => 'Clear, empathetic communication that builds immediate trust with prospective patients.'],
                            ['title' => 'Local Search Focus', 'description' => 'Dominate nearby treatment searches where patients are ready to book.'],
                            ['title' => 'Full Funnel Tracking', 'description' => 'Connect clicks directly to calls, forms and confirmed appointments.'],
                            ['title' => 'Multi-Channel Growth', 'description' => 'Unite SEO, paid search, social media and reputation management under one roof.'],
                            ['title' => 'Transparent Reporting', 'description' => 'Clear monthly metrics with zero vanity numbers or hidden fees.'],
                        ],
                    ],
                    'long_content' => [
                        'is_active' => true,
                        'content' => '<h2>How Healthcare Digital Marketing Services Transform Patient Acquisition</h2>
<p>Modern patients begin their healthcare journey online. Whether searching for a family physician, cosmetic dentist, orthopedic specialist or diagnostic center, people rely on search engines, clinic websites and patient reviews to decide where to book care. Professional healthcare digital marketing services ensure your practice is visible, credible and easy to contact at that exact moment.</p>
<p>At CoreUnity Solutions, we design medical marketing strategies that respect patient trust while delivering measurable appointment growth. Instead of chasing random website traffic, we focus on high-intent treatment searches and local visibility.</p>
<h3>Building Authority With Healthcare SEO and Content</h3>
<p>Ranking on page one for key procedures and local clinic terms creates steady, long-term patient flow. Our healthcare SEO specialists optimize your service pages, physician bios, structured schema and local directory profiles so both search engines and AI assistants recommend your practice accurately.</p>
<h3>Converting Visitors Into Booked Appointments</h3>
<p>Traffic only matters when it turns into real patient consultations. We streamline your website navigation, mobile booking forms and trust signals so patients can schedule confidently in seconds.</p>',
                    ],
                    'faqs' => [
                        'is_active' => true,
                        'title' => 'Healthcare Digital Marketing Services FAQs',
                        'description' => 'Common questions from clinics, hospitals and medical practices.',
                        'items' => [
                            ['question' => 'What are healthcare digital marketing services?', 'answer' => 'Healthcare digital marketing services include SEO, paid advertising, website optimization, content marketing and reputation management tailored specifically for clinics, hospitals and medical practitioners.'],
                            ['question' => 'How does healthcare SEO help attract more patients?', 'answer' => 'Healthcare SEO improves your clinic\'s visibility on Google Search and Maps when local patients search for specific treatments, doctors or medical services.'],
                            ['question' => 'Do you work with both single clinics and multi-location hospitals?', 'answer' => 'Yes. We build scalable strategies for independent practices, specialty clinics and large multi-branch healthcare networks.'],
                            ['question' => 'How quickly can paid ads generate patient inquiries?', 'answer' => 'Targeted Google Ads and social campaigns can begin driving qualified patient calls and appointment requests within the first few weeks of launch.'],
                            ['question' => 'Can you help improve our clinic\'s online reviews?', 'answer' => 'Yes. Our reputation management tools help clinics collect authentic patient feedback and maintain strong ratings on Google and healthcare platforms.'],
                            ['question' => 'Do you redesign medical websites for mobile users?', 'answer' => 'Yes. We build fast, mobile-first healthcare websites with clear service pages and seamless online booking integration.'],
                            ['question' => 'How do you measure marketing ROI for clinics?', 'answer' => 'We track phone calls, contact form submissions, WhatsApp clicks and online appointment bookings so you see real patient acquisition results.'],
                            ['question' => 'What medical specialties do you support?', 'answer' => 'We support dental clinics, aesthetic centers, general practices, hospitals, diagnostics, physiotherapy, mental health and specialty care providers.'],
                            ['question' => 'Is educational medical content part of your service?', 'answer' => 'Yes. We create patient-friendly treatment guides and FAQs that build trust and improve organic search rankings.'],
                            ['question' => 'How do we get started with CoreUnity?', 'answer' => 'Request a free consultation or demo on this page and our healthcare marketing specialists will review your current digital presence.'],
                        ],
                    ],
                ],
            ],

            // 3. Education
            [
                'replace_slug' => null,
                'title' => 'Education Marketing Agency in Dubai',
                'slug' => 'education-marketing-agency-in-dubai',
                'status' => 'public',
                'meta_title' => 'Education Marketing Agency in Dubai: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is an education marketing agency in Dubai helping schools, universities and training institutes increase student enrollments.',
                'detail_sections' => [
                    'hero' => [
                        'is_active' => true,
                        'title' => 'Education Marketing Agency in Dubai',
                        'subtitle' => 'Increase Student Enrollments and Build Academic Authority',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                        'banner_text' => 'Home / CoreUnity / Education',
                    ],
                    'local_software' => [
                        'is_active' => true,
                        'title' => 'CoreUnity <span style="color: #BE1C2A">Education</span> Growth Hub',
                        'subtitle' => 'The Leading Education Marketing Agency in Dubai',
                        'content' => '<p>Grow student applications and strengthen your institution\'s reputation with an experienced education marketing agency in Dubai. CoreUnity helps schools, universities, nurseries and training centers connect with parents and prospective students through targeted digital campaigns.</p><p>Parents and learners compare campuses, curricula, accreditation and reviews online long before booking an open house or admissions call. Without strong search visibility and engaging digital journeys, institutions miss qualified applicants every semester.</p><p>Unite your admissions marketing under one strategic partner. CoreUnity\'s education marketing services turn online discovery into campus tours, prospectus downloads and confirmed enrollments.</p>',
                        'button_text' => 'GROW MY INSTITUTION NOW',
                        'button_link' => '#demo-form',
                        'image' => 'id-1.png',
                    ],
                    'trust_strip' => [
                        'is_active' => true,
                        'items' => [
                            ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                            ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                            ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                        ],
                    ],
                    'all_in_one' => [
                        'is_active' => true,
                        'title' => 'Your All-in-One <span style="color: #BE1C2A">Education Marketing</span> Partner',
                        'subtitle' => 'Admissions teams already manage inquiries, campus tours, open days and enrollment deadlines.',
                        'content' => '<p>Working with a specialized education marketing agency in Dubai keeps your inquiry pipeline full all year round.</p><p>CoreUnity\'s education marketing framework focuses on three pillars: student discovery, institutional trust and admissions conversion.</p><p>Let our team attract qualified parents and learners while your admissions staff focus on welcoming new students!</p>',
                        'image' => 'id-2.png',
                    ],
                    'platform_features' => [
                        'is_active' => true,
                        'title' => 'What Does an Education Marketing Agency in Dubai Offer?',
                        'subtitle' => "Academic decisions are high-consideration investments for families and adult learners. Your digital presence must communicate curriculum quality, student outcomes and campus life clearly.\n\nA specialized education marketing agency understands enrollment cycles, seasonal admissions peaks and parent decision journeys. Here are the key capabilities CoreUnity delivers for educational institutions:",
                        'features_list' => [
                            ['text' => 'Education SEO for courses & admissions'],
                            ['text' => 'Targeted Google & Meta enrollment ads'],
                            ['text' => 'High-converting admissions landing pages'],
                            ['text' => 'Virtual campus tour & website UX'],
                            ['text' => 'Parent & student review management'],
                            ['text' => 'Open day & event lead campaigns'],
                            ['text' => 'CRM & admissions inquiry integration'],
                            ['text' => 'Content marketing for academic programs'],
                            ['text' => 'Multilingual campaign targeting'],
                            ['text' => 'Dedicated education marketing strategist'],
                        ],
                        'button_text' => 'LEARN MORE ABOUT FEATURES',
                        'button_link' => '#demo-form',
                    ],
                    'red_cta' => [
                        'is_active' => true,
                        'title' => 'Looking to Boost Student Enrollments This Term?',
                        'content' => '<ul><li>Attract qualified parents and students searching for programs in Dubai and globally.</li><li>Fill campus tours and open houses with high-intent admissions campaigns.</li><li>Simplify inquiry forms to capture more student applications effortlessly.</li></ul>',
                        'button_text' => 'GET STARTED WITH COREUNITY',
                        'button_link' => '#demo-form',
                    ],
                    'why_needed' => [
                        'is_active' => true,
                        'title' => 'Why Schools & Institutes Need an Education Marketing Agency in Dubai',
                        'subtitle' => 'Every admissions cycle is competitive — visibility and trust decide where families apply.',
                        'description' => 'Parents and students research dozens of options before choosing an institution. Strategic digital marketing ensures your school or academy stands out for the right reasons.',
                        'cards' => [
                            ['title' => 'Consistent Inquiries', 'description' => 'Keep admissions leads flowing steadily before and during peak enrollment windows.'],
                            ['title' => 'Parent & Student Trust', 'description' => 'Showcase accreditation, faculty expertise and student success stories clearly.'],
                            ['title' => 'Higher Tour Bookings', 'description' => 'Turn website visitors into scheduled campus visits and admissions consultations.'],
                            ['title' => 'Lower Cost Per Enrollment', 'description' => 'Focus ad spend on high-intent families and learners ready to apply.'],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'comparison' => [
                        'is_active' => true,
                        'title' => 'Key Solutions From Our Education Marketing Agency in Dubai',
                        'subtitle' => 'CoreUnity equips schools, universities and training providers with complete enrollment growth systems.',
                        'description' => 'From organic search rankings to admissions funnel tracking, every channel works together to increase student applications.',
                        'rows' => [
                            [
                                'title' => 'Education SEO & Program Visibility',
                                'content' => '<p>Rank your institution when parents and students search for curricula and courses.</p><ul><li>Optimize degree, school and course pages</li><li>Capture local Dubai and international searches</li><li>Improve visibility in Google and AI search</li></ul>',
                                'image' => 'id-3.png',
                            ],
                            [
                                'title' => 'Enrollment-Focused Paid Advertising',
                                'content' => '<p>Reach families and professionals actively looking to enroll.</p><ul><li>Google Search ads for high-intent course terms</li><li>Meta and Instagram campaigns for open days</li><li>Geo-targeted campaigns across key neighborhoods</li></ul>',
                                'image' => 'id-4.png',
                            ],
                            [
                                'title' => 'Admissions Website & Landing Page Design',
                                'content' => '<p>Make it effortless for parents to explore programs and apply online.</p><ul><li>Clear curriculum, fee and admissions pages</li><li>Fast mobile experience for busy parents</li><li>Streamlined inquiry and campus tour forms</li></ul>',
                                'image' => 'id-6.png',
                            ],
                            [
                                'title' => 'School Reputation & Review Building',
                                'content' => '<p>Strengthen credibility with authentic parent and alumni feedback.</p><ul><li>Monitor and respond to institution reviews</li><li>Highlight student achievements and testimonials</li><li>Build confidence during the admissions journey</li></ul>',
                                'image' => 'id-5.png',
                            ],
                            [
                                'title' => 'Content & Video Storytelling',
                                'content' => '<p>Bring campus life, faculty and student outcomes to life online.</p><ul><li>Informative guides for prospective parents</li><li>Program comparison and career outcome pages</li><li>Social media storytelling that builds community</li></ul>',
                                'image' => 'id-7.png',
                            ],
                            [
                                'title' => 'Admissions Funnel & ROI Analytics',
                                'content' => '<p>Track every inquiry from first click through to final enrollment.</p><ul><li>Lead source tracking across all campaigns</li><li>Clear cost-per-application reporting</li><li>Ongoing optimization for every intake</li></ul>',
                                'image' => 'id-8.png',
                            ],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'feedback_steps' => [
                        'is_active' => true,
                        'title' => 'How Our Education Marketing Process Works',
                        'subtitle' => 'Strategic. Measurable. Enrollment-Focused.',
                        'intro_text' => '<p>Filling seats each academic year requires planning ahead of the admissions calendar.</p><p>CoreUnity executes a clear four-step enrollment marketing process:</p>',
                        'steps' => [
                            ['label' => 'Step 1: Admissions & Market Audit', 'description' => 'We review your current inquiries, website conversion rate and local competitor landscape.'],
                            ['label' => 'Step 2: Enrollment Strategy Design', 'description' => 'We align SEO, paid campaigns and landing pages around your upcoming intake dates.'],
                            ['label' => 'Step 3: Multi-Channel Launch', 'description' => 'We launch targeted ads, optimized program pages and lead-capture workflows.'],
                            ['label' => 'Step 4: Optimize for Enrollments', 'description' => 'We refine targeting and messaging based on real application and campus tour data.'],
                        ],
                        'outro_text' => '<p>With CoreUnity, your institution attracts more right-fit students while maximizing every dirham of your marketing budget.</p><p>Ready to grow your next intake?</p>',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                    ],
                    'why_choose' => [
                        'is_active' => true,
                        'heading' => 'Why Choose CoreUnity as Your Education Marketing Agency in Dubai?',
                        'subtitle' => 'We understand how parents, students and corporate learners choose institutions.',
                        'description' => 'Whether you operate a K-12 school, university, nursery or professional training institute, we build campaigns that drive real enrollments.',
                        'button_text' => 'BOOST YOUR ENROLLMENTS',
                        'button_link' => '#proposal-form',
                        'cards' => [
                            ['title' => 'Education Sector Focus', 'description' => 'Proven experience across schools, higher education, nurseries and training centers.'],
                            ['title' => 'Admissions Calendar Alignment', 'description' => 'Campaigns timed precisely around key application and open day windows.'],
                            ['title' => 'High-Intent Targeting', 'description' => 'Reach families and learners actively comparing educational programs.'],
                            ['title' => 'Conversion-Ready UX', 'description' => 'Websites and inquiry forms designed to maximize tour and application completions.'],
                            ['title' => 'Full Transparency', 'description' => 'Track inquiries, cost per lead and enrollment impact clearly every month.'],
                            ['title' => 'Dedicated Team', 'description' => 'Direct collaboration with strategists, designers and performance marketers.'],
                        ],
                    ],
                    'long_content' => [
                        'is_active' => true,
                        'content' => '<h2>Why Partner With a Specialized Education Marketing Agency in Dubai</h2>
<p>Dubai\'s education landscape is vibrant and highly competitive, with international schools, universities, vocational academies and early learning centers competing for families\' attention. An experienced education marketing agency in Dubai helps your institution stand out by combining data-driven digital marketing with authentic academic storytelling.</p>
<p>Parents rarely make enrollment decisions after a single ad click. They search Google, explore curriculum details, read parent reviews, attend open days and compare campus facilities. CoreUnity maps every touchpoint of that journey so your institution remains top-of-mind from first search to signed enrollment.</p>
<h3>Driving Organic and Paid Student Inquiries Together</h3>
<p>Strong education SEO builds sustainable visibility for your school or courses year-round, while targeted Google and social media campaigns accelerate inquiries during key admissions months. Combining both channels lowers acquisition costs and improves lead quality.</p>
<h3>Turning Website Visitors Into Campus Visits</h3>
<p>Our team optimizes your admissions pages, mobile navigation and inquiry forms so interested parents can book a tour or request a prospectus in seconds.</p>',
                    ],
                    'faqs' => [
                        'is_active' => true,
                        'title' => 'Education Marketing Agency in Dubai FAQs',
                        'description' => 'Answers to common questions from schools, universities and training institutes.',
                        'items' => [
                            ['question' => 'What does an education marketing agency in Dubai do?', 'answer' => 'An education marketing agency in Dubai helps schools, universities, nurseries and training institutes attract prospective students and parents through SEO, paid ads, web design and enrollment campaigns.'],
                            ['question' => 'What types of educational institutions do you work with?', 'answer' => 'We work with K-12 schools, international academies, universities, colleges, nurseries, language institutes and corporate training providers.'],
                            ['question' => 'How can digital marketing increase student enrollments?', 'answer' => 'By placing your programs in front of families actively searching for education options and guiding them seamlessly to book campus tours or submit applications.'],
                            ['question' => 'When should we start marketing for the next academic intake?', 'answer' => 'Ideally 3 to 6 months before your main admissions deadline, while maintaining year-round SEO and brand awareness.'],
                            ['question' => 'Do you create campaigns for open days and campus tours?', 'answer' => 'Yes. We run dedicated event registration campaigns across Google, Meta and Instagram to fill open houses and virtual info sessions.'],
                            ['question' => 'Can you help us target both local and international students?', 'answer' => 'Yes. We structure geo-targeted and multilingual campaigns for families in Dubai as well as international applicants.'],
                            ['question' => 'Do you redesign school and university websites?', 'answer' => 'Yes. We design fast, accessible, mobile-friendly education websites built to convert parent inquiries.'],
                            ['question' => 'Can you integrate leads with our admissions CRM?', 'answer' => 'Yes. We connect website and ad inquiry forms directly to your admissions CRM or student management workflow.'],
                            ['question' => 'How do you measure campaign success?', 'answer' => 'We track qualified inquiries, prospectus downloads, tour bookings, application starts and cost per lead.'],
                            ['question' => 'How do we get started with CoreUnity?', 'answer' => 'Submit the demo form on this page and our education marketing team will prepare a tailored growth audit for your institution.'],
                        ],
                    ],
                ],
            ],

            // 4. Hospitality
            [
                'replace_slug' => null,
                'title' => 'Hospitality Digital Marketing',
                'slug' => 'hospitality-digital-marketing',
                'status' => 'public',
                'meta_title' => 'Hospitality Digital Marketing Agency: CoreUnity Solutions',
                'meta_description' => 'CoreUnity provides hospitality digital marketing, hotel SEO and direct booking campaigns for hotels, resorts and restaurants.',
                'detail_sections' => [
                    'hero' => [
                        'is_active' => true,
                        'title' => 'Hospitality Digital Marketing',
                        'subtitle' => 'Drive More Direct Bookings and Elevate Your Guest Experience',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                        'banner_text' => 'Home / CoreUnity / Hospitality',
                    ],
                    'local_software' => [
                        'is_active' => true,
                        'title' => 'CoreUnity <span style="color: #BE1C2A">Hospitality</span> Growth Hub',
                        'subtitle' => 'The Best Partner To Increase Direct Bookings',
                        'content' => '<p>Grow direct room reservations, dining bookings and event inquiries with results-driven hospitality digital marketing. CoreUnity helps hotels, resorts, serviced apartments and restaurants reduce reliance on third-party OTAs while maximizing occupancy and guest lifetime value.</p><p>Travelers and diners discover venues through search, social media and guest reviews before booking. If your brand isn\'t visible or your booking journey feels slow, third-party platforms capture your margin.</p><p>Take back control of your guest pipeline with CoreUnity\'s hospitality digital marketing agency. We combine visual storytelling, local SEO and conversion-focused web design to turn travelers into direct guests.</p>',
                        'button_text' => 'GROW MY BOOKINGS NOW',
                        'button_link' => '#demo-form',
                        'image' => 'id-1.png',
                    ],
                    'trust_strip' => [
                        'is_active' => true,
                        'items' => [
                            ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                            ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                            ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                        ],
                    ],
                    'all_in_one' => [
                        'is_active' => true,
                        'title' => 'Your All-in-One <span style="color: #BE1C2A">Hospitality Digital Marketing</span> Partner',
                        'subtitle' => 'Hospitality teams focus on delivering memorable guest stays, dining and events.',
                        'content' => '<p>Managing seasonal occupancy, guest reviews and multi-channel marketing requires dedicated digital expertise.</p><p>CoreUnity\'s hospitality digital marketing services target three key outcomes: direct bookings, brand prestige and repeat guest visits.</p><p>Let our hospitality specialists grow your direct revenue while your team delights every guest on property!</p>',
                        'image' => 'id-2.png',
                    ],
                    'platform_features' => [
                        'is_active' => true,
                        'title' => 'What Are the Features of Effective Hospitality Digital Marketing?',
                        'subtitle' => "Hospitality is visual, experiential and deeply reputation-driven. Guests choose properties and restaurants that inspire confidence and make booking effortless.\n\nA dedicated hospitality digital marketing strategy aligns search, social inspiration and fast reservation flows. Here are the key capabilities CoreUnity provides:",
                        'features_list' => [
                            ['text' => 'Hotel & restaurant local SEO'],
                            ['text' => 'Direct-booking Google & Meta ad campaigns'],
                            ['text' => 'High-converting hospitality website design'],
                            ['text' => 'Guest review & reputation management'],
                            ['text' => 'Seasonal & holiday offer promotions'],
                            ['text' => 'Visual social media & reel strategy'],
                            ['text' => 'Influencer & travel creator collaborations'],
                            ['text' => 'Event, wedding & corporate venue marketing'],
                            ['text' => 'Booking engine UX optimization'],
                            ['text' => 'Dedicated hospitality marketing strategist'],
                        ],
                        'button_text' => 'LEARN MORE ABOUT FEATURES',
                        'button_link' => '#demo-form',
                    ],
                    'red_cta' => [
                        'is_active' => true,
                        'title' => 'Ready to Increase Direct Bookings and Cut OTA Commissions?',
                        'content' => '<ul><li>Attract high-intent travelers searching for stays and experiences in your destination.</li><li>Convert more website visitors into direct reservations with seamless booking UX.</li><li>Showcase 5-star guest reviews and visual storytelling across every channel.</li></ul>',
                        'button_text' => 'GET STARTED WITH COREUNITY',
                        'button_link' => '#demo-form',
                    ],
                    'why_needed' => [
                        'is_active' => true,
                        'title' => 'Why Hotels & Venues Need Hospitality Digital Marketing',
                        'subtitle' => 'Direct bookings mean higher margins, stronger guest relationships and predictable occupancy.',
                        'description' => 'Relying only on OTAs erodes profit margins and limits brand loyalty. Strategic hospitality digital marketing puts your property directly in front of travelers.',
                        'cards' => [
                            ['title' => 'More Direct Bookings', 'description' => 'Capture guests on your own website instead of paying high third-party commissions.'],
                            ['title' => 'Year-Round Occupancy', 'description' => 'Smooth out off-peak seasons with targeted staycation, corporate and event campaigns.'],
                            ['title' => '5-Star Reputation', 'description' => 'Strengthen trust across Google, TripAdvisor and social platforms.'],
                            ['title' => 'Stronger Brand Loyalty', 'description' => 'Own your guest data and encourage repeat stays, dining and referrals.'],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'comparison' => [
                        'is_active' => true,
                        'title' => 'Key Capabilities of Our Hospitality Digital Marketing Services',
                        'subtitle' => 'CoreUnity helps hotels, resorts and restaurants turn online attention into confirmed reservations.',
                        'description' => 'Every campaign is built to showcase your property\'s unique experience and maximize direct booking revenue.',
                        'rows' => [
                            [
                                'title' => 'Hospitality SEO & Destination Search',
                                'content' => '<p>Appear first when travelers search for hotels, dining or venues in your area.</p><ul><li>Optimize room, dining and amenity pages</li><li>Improve Google Maps and local pack visibility</li><li>Capture non-brand destination travel searches</li></ul>',
                                'image' => 'id-3.png',
                            ],
                            [
                                'title' => 'Paid Search & Social Booking Campaigns',
                                'content' => '<p>Drive immediate bookings for stays, brunches and seasonal packages.</p><ul><li>Protect your brand terms from OTA bidding</li><li>Run visually rich Instagram and Facebook ads</li><li>Target international travelers and local staycations</li></ul>',
                                'image' => 'id-4.png',
                            ],
                            [
                                'title' => 'Direct-Booking Website & UX Optimization',
                                'content' => '<p>Make reserving a room or table fast and effortless on any device.</p><ul><li>Showcase high-impact photography and rooms</li><li>Streamline mobile reservation flows</li><li>Highlight direct-booking perks clearly</li></ul>',
                                'image' => 'id-6.png',
                            ],
                            [
                                'title' => 'Guest Review & Reputation Management',
                                'content' => '<p>Turn happy guests into your strongest marketing asset.</p><ul><li>Monitor reviews across Google and travel sites</li><li>Respond promptly and professionally</li><li>Increase positive guest ratings consistently</li></ul>',
                                'image' => 'id-5.png',
                            ],
                            [
                                'title' => 'Social Media & Influencer Storytelling',
                                'content' => '<p>Inspire travelers with authentic property experiences.</p><ul><li>Curated feeds, reels and seasonal highlights</li><li>Partner with vetted travel and food creators</li><li>Promote dining, spa and venue experiences</li></ul>',
                                'image' => 'id-7.png',
                            ],
                            [
                                'title' => 'Revenue & Booking Attribution',
                                'content' => '<p>Measure every reservation generated by your marketing investment.</p><ul><li>Track direct booking revenue and ROAS</li><li>Monitor table and event inquiry conversions</li><li>Clear monthly reporting for ownership teams</li></ul>',
                                'image' => 'id-8.png',
                            ],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'feedback_steps' => [
                        'is_active' => true,
                        'title' => 'How Our Hospitality Digital Marketing Process Works',
                        'subtitle' => 'Experiential. Data-Driven. Revenue-Focused.',
                        'intro_text' => '<p>Maximizing direct bookings requires aligning brand storytelling with performance marketing.</p><p>CoreUnity follows a clear four-step hospitality growth process:</p>',
                        'steps' => [
                            ['label' => 'Step 1: Property & Booking Audit', 'description' => 'We analyze your current booking flow, OTA dependency, search rankings and reviews.'],
                            ['label' => 'Step 2: Custom Growth Roadmap', 'description' => 'We map seasonal campaigns, SEO priorities and direct-booking incentives.'],
                            ['label' => 'Step 3: Creative & Campaign Launch', 'description' => 'We launch high-converting ads, optimized web pages and social storytelling.'],
                            ['label' => 'Step 4: Revenue Optimization', 'description' => 'We track direct reservations and scale the highest-performing channels.'],
                        ],
                        'outro_text' => '<p>With CoreUnity, your hospitality brand builds lasting demand and higher direct margins all year long.</p><p>Ready to grow your direct bookings?</p>',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                    ],
                    'why_choose' => [
                        'is_active' => true,
                        'heading' => 'Why Choose CoreUnity for Hospitality Digital Marketing?',
                        'subtitle' => 'We help hotels, resorts and restaurants win more direct guests.',
                        'description' => 'From boutique properties to luxury hospitality groups, our digital strategies deliver measurable occupancy and revenue growth.',
                        'button_text' => 'BOOST YOUR DIRECT BOOKINGS',
                        'button_link' => '#proposal-form',
                        'cards' => [
                            ['title' => 'Direct-Booking Focus', 'description' => 'Strategies engineered to reduce OTA fees and increase direct website revenue.'],
                            ['title' => 'Visual Brand Storytelling', 'description' => 'Showcase rooms, dining and guest experiences in their best light.'],
                            ['title' => 'Seasonal Agility', 'description' => 'Rapid campaign adjustments for holidays, events and off-peak periods.'],
                            ['title' => 'Reputation Mastery', 'description' => 'Build 5-star credibility that influences traveler booking decisions.'],
                            ['title' => 'Full Funnel Tracking', 'description' => 'Connect ad spend and SEO directly to confirmed reservations.'],
                            ['title' => 'Dedicated Partner', 'description' => 'Work directly with strategists who understand hospitality KPIs like RevPAR and ADR.'],
                        ],
                    ],
                    'long_content' => [
                        'is_active' => true,
                        'content' => '<h2>Growing Direct Revenue With Hospitality Digital Marketing</h2>
<p>In today\'s travel and dining market, guests discover, compare and book experiences online within minutes. While third-party booking platforms offer exposure, heavy commissions reduce profitability and keep guest relationships at arm\'s length. Strategic hospitality digital marketing helps hotels, resorts and restaurants capture demand directly.</p>
<p>At CoreUnity Solutions, we align search engine optimization, paid media, conversion-focused web design and reputation management so travelers choose to book directly with your property.</p>
<h3>Balancing Brand Prestige With Performance</h3>
<p>Hospitality brands must inspire emotion while making reservations effortless. We pair rich visual campaigns with fast, mobile-ready booking journeys and clear direct-booking advantages.</p>
<h3>Turning Seasonal Peaks Into Year-Round Growth</h3>
<p>Whether promoting summer staycations, festive dining, corporate retreats or international tourism, our campaigns adapt continuously to keep your rooms and tables full.</p>',
                    ],
                    'faqs' => [
                        'is_active' => true,
                        'title' => 'Hospitality Digital Marketing FAQs',
                        'description' => 'Answers to common questions from hotels, resorts and restaurants.',
                        'items' => [
                            ['question' => 'What is hospitality digital marketing?', 'answer' => 'Hospitality digital marketing uses SEO, paid advertising, social media, web design and review management to attract guests and drive direct bookings for hotels, resorts and restaurants.'],
                            ['question' => 'How can digital marketing reduce our OTA commissions?', 'answer' => 'By capturing travelers directly via Google Search, brand protection ads and a high-converting website booking flow instead of letting OTAs intercept them.'],
                            ['question' => 'Do you work with restaurants and cafes as well as hotels?', 'answer' => 'Yes. We support hotels, resorts, serviced apartments, restaurants, beach clubs and event venues.'],
                            ['question' => 'Can you promote seasonal offers and holiday packages?', 'answer' => 'Yes. We build targeted seasonal campaigns for festive dining, staycations, weddings, conferences and holiday periods.'],
                            ['question' => 'How important are guest reviews for hospitality SEO?', 'answer' => 'Guest reviews directly influence both local search rankings and traveler booking confidence, making reputation management essential.'],
                            ['question' => 'Do you manage social media and influencer marketing?', 'answer' => 'Yes. We create engaging visual content and manage vetted travel and lifestyle creator collaborations.'],
                            ['question' => 'Can you optimize our existing hotel website for more bookings?', 'answer' => 'Yes. We improve page speed, mobile UX and booking engine pathways to increase conversion rates.'],
                            ['question' => 'How do you measure hospitality marketing ROI?', 'answer' => 'We track direct room bookings, table reservations, event inquiries, cost per booking and return on ad spend.'],
                            ['question' => 'Can you target international travelers?', 'answer' => 'Yes. We run geo-targeted and multilingual campaigns aimed at key inbound tourism markets.'],
                            ['question' => 'How do we get started with CoreUnity?', 'answer' => 'Request a free demo using the form on this page and our hospitality marketing team will audit your digital presence.'],
                        ],
                    ],
                ],
            ],

            // 5. Legal And Law
            [
                'replace_slug' => null,
                'title' => 'Digital Marketing for Law Firms',
                'slug' => 'digital-marketing-for-law-firms',
                'status' => 'public',
                'meta_title' => 'Digital Marketing for Law Firms: CoreUnity Solutions',
                'meta_description' => 'CoreUnity delivers digital marketing for law firms, law firm SEO, legal PPC and authoritative web design that generate qualified client consultations.',
                'detail_sections' => [
                    'hero' => [
                        'is_active' => true,
                        'title' => 'Digital Marketing for Law Firms',
                        'subtitle' => 'Attract High-Value Legal Clients and Establish Authority',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                        'banner_text' => 'Home / CoreUnity / Legal & Law',
                    ],
                    'local_software' => [
                        'is_active' => true,
                        'title' => 'CoreUnity <span style="color: #BE1C2A">Legal</span> Growth Hub',
                        'subtitle' => 'Trusted Digital Marketing for Law Firms',
                        'content' => '<p>Win more high-value consultations with specialized digital marketing for law firms. CoreUnity helps corporate law practices, family attorneys, real estate lawyers and litigation firms rank at the top of search results and convert prospects into retained clients.</p><p>Clients facing legal matters search urgently for credible, experienced counsel they can trust. If your firm is invisible on Google or your website fails to project authority, prospective clients call another firm first.</p><p>Build a predictable client acquisition pipeline with CoreUnity. We combine authoritative legal SEO, targeted paid search and conversion-focused law firm web design.</p>',
                        'button_text' => 'GROW MY FIRM NOW',
                        'button_link' => '#demo-form',
                        'image' => 'id-1.png',
                    ],
                    'trust_strip' => [
                        'is_active' => true,
                        'items' => [
                            ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                            ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                            ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                        ],
                    ],
                    'all_in_one' => [
                        'is_active' => true,
                        'title' => 'Your All-in-One <span style="color: #BE1C2A">Digital Marketing for Law Firms</span> Partner',
                        'subtitle' => 'Partners and attorneys focus on winning cases, advising clients and managing practice operations.',
                        'content' => '<p>Competing in high-value legal search markets requires precision, compliance and credible positioning.</p><p>CoreUnity\'s legal marketing programs focus on three essentials: search authority, client trust and consultation conversion.</p><p>Let our specialists bring qualified legal inquiries to your firm while you focus on practicing law!</p>',
                        'image' => 'id-2.png',
                    ],
                    'platform_features' => [
                        'is_active' => true,
                        'title' => 'What Are the Features of Effective Digital Marketing for Law Firms?',
                        'subtitle' => "Legal services require professionalism, clarity and strict adherence to ethical advertising standards. Generic marketing tactics rarely build the credibility needed to win corporate or private legal retainers.\n\nHere are the core capabilities CoreUnity delivers through digital marketing for law firms:",
                        'features_list' => [
                            ['text' => 'Law firm SEO by practice area'],
                            ['text' => 'Local Google Maps ranking for legal offices'],
                            ['text' => 'High-intent legal PPC & Google Ads'],
                            ['text' => 'Authoritative law firm website design'],
                            ['text' => 'Practice-area content & legal guides'],
                            ['text' => 'Client review & reputation management'],
                            ['text' => 'Consultation booking & intake optimization'],
                            ['text' => 'AI search & citation optimization'],
                            ['text' => 'Call & lead quality tracking'],
                            ['text' => 'Dedicated legal marketing strategist'],
                        ],
                        'button_text' => 'LEARN MORE ABOUT FEATURES',
                        'button_link' => '#demo-form',
                    ],
                    'red_cta' => [
                        'is_active' => true,
                        'title' => 'Ready to Generate More Qualified Legal Consultations?',
                        'content' => '<ul><li>Rank on page one for your highest-value practice areas and jurisdictions.</li><li>Capture urgent legal inquiries with precision-targeted search advertising.</li><li>Project unmatched credibility with a modern, authoritative law firm website.</li></ul>',
                        'button_text' => 'GET STARTED WITH COREUNITY',
                        'button_link' => '#demo-form',
                    ],
                    'why_needed' => [
                        'is_active' => true,
                        'title' => 'Why Practices Need Digital Marketing for Law Firms',
                        'subtitle' => 'Referrals alone are unpredictable — search visibility puts your firm in front of active clients.',
                        'description' => 'When businesses or individuals need legal representation, they turn to Google and trusted reviews. Strong digital positioning ensures your firm wins those calls.',
                        'cards' => [
                            ['title' => 'Practice Authority', 'description' => 'Demonstrate deep expertise across corporate, commercial, family or property law.'],
                            ['title' => 'High-Intent Leads', 'description' => 'Reach prospects actively searching for legal representation right now.'],
                            ['title' => 'Client Credibility', 'description' => 'Professional design and verified client testimonials build immediate confidence.'],
                            ['title' => 'Measurable Growth', 'description' => 'Track every consultation request, phone call and case inquiry clearly.'],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'comparison' => [
                        'is_active' => true,
                        'title' => 'Key Solutions in Our Digital Marketing for Law Firms',
                        'subtitle' => 'CoreUnity delivers complete, ethical growth systems tailored to legal practices.',
                        'description' => 'Every strategy is customized around your target practice areas, jurisdiction and ideal case profile.',
                        'rows' => [
                            [
                                'title' => 'Practice-Area SEO & Authority Building',
                                'content' => '<p>Rank for the exact legal services your firm wants to grow.</p><ul><li>Dedicated pages for each practice area</li><li>Local SEO for every office location</li><li>Authoritative legal content and FAQs</li></ul>',
                                'image' => 'id-3.png',
                            ],
                            [
                                'title' => 'Targeted Legal PPC Advertising',
                                'content' => '<p>Capture immediate consultations for high-value legal matters.</p><ul><li>Strict keyword filtering to avoid low-quality clicks</li><li>Compelling, compliant legal ad copy</li><li>Optimized landing pages for higher intake rates</li></ul>',
                                'image' => 'id-4.png',
                            ],
                            [
                                'title' => 'Authoritative Law Firm Web Design',
                                'content' => '<p>Make a decisive first impression on prospective corporate and private clients.</p><ul><li>Clean attorney bios and case highlights</li><li>Fast, secure, mobile-friendly architecture</li><li>Clear consultation request pathways</li></ul>',
                                'image' => 'id-6.png',
                            ],
                            [
                                'title' => 'Legal Reputation & Review Management',
                                'content' => '<p>Build trust before prospects ever pick up the phone.</p><ul><li>Grow verified Google and legal directory reviews</li><li>Showcase client trust signals professionally</li><li>Protect your firm\'s online standing</li></ul>',
                                'image' => 'id-5.png',
                            ],
                            [
                                'title' => 'Thought Leadership & AI Search Visibility',
                                'content' => '<p>Position your partners as recognized voices in your legal field.</p><ul><li>Clear legal guides answering client questions</li><li>Structured data for Google and AI citations</li><li>LinkedIn and executive visibility support</li></ul>',
                                'image' => 'id-7.png',
                            ],
                            [
                                'title' => 'Consultation & Intake Analytics',
                                'content' => '<p>Know exactly how many qualified cases your marketing produces.</p><ul><li>Phone call and form attribution tracking</li><li>Practice-area ROI reporting</li><li>Continuous refinement around case quality</li></ul>',
                                'image' => 'id-8.png',
                            ],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'feedback_steps' => [
                        'is_active' => true,
                        'title' => 'How Our Law Firm Marketing Process Works',
                        'subtitle' => 'Authoritative. Compliant. Client-Focused.',
                        'intro_text' => '<p>Winning legal clients online requires clarity, credibility and disciplined execution.</p><p>CoreUnity follows a structured four-step legal growth framework:</p>',
                        'steps' => [
                            ['label' => 'Step 1: Practice & Competitor Audit', 'description' => 'We analyze your practice areas, search rankings, website UX and local legal competition.'],
                            ['label' => 'Step 2: Tailored Legal Strategy', 'description' => 'We design a focused plan prioritizing your most profitable case types.'],
                            ['label' => 'Step 3: Content, SEO & Campaign Launch', 'description' => 'We build authoritative practice pages, launch targeted ads and optimize intake forms.'],
                            ['label' => 'Step 4: Refine for Case Quality', 'description' => 'We track consultation quality and scale the channels delivering the best retainers.'],
                        ],
                        'outro_text' => '<p>With CoreUnity, your law firm builds lasting digital authority and a steady stream of qualified client inquiries.</p><p>Ready to grow your practice?</p>',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                    ],
                    'why_choose' => [
                        'is_active' => true,
                        'heading' => 'Why Choose CoreUnity for Digital Marketing for Law Firms?',
                        'subtitle' => 'We understand the trust, discretion and precision legal practices require.',
                        'description' => 'Whether you are a boutique firm or a multi-practice legal group, our team helps you attract better cases consistently.',
                        'button_text' => 'BOOST YOUR FIRM GROWTH',
                        'button_link' => '#proposal-form',
                        'cards' => [
                            ['title' => 'Legal Industry Insight', 'description' => 'Strategies tailored to how corporate and individual clients choose attorneys.'],
                            ['title' => 'High-Value Case Focus', 'description' => 'Target practice areas and keywords that drive profitable retainers.'],
                            ['title' => 'Authoritative Design', 'description' => 'Websites and content that reflect the professionalism of your partners.'],
                            ['title' => 'Ethical & Compliant', 'description' => 'Respectful, accurate messaging aligned with legal advertising standards.'],
                            ['title' => 'Transparent Metrics', 'description' => 'Measure real consultations and cost per inquiry with full clarity.'],
                            ['title' => 'Dedicated Support', 'description' => 'Direct communication with senior strategists focused on your firm\'s goals.'],
                        ],
                    ],
                    'long_content' => [
                        'is_active' => true,
                        'content' => '<h2>Why Digital Marketing for Law Firms Is Essential for Sustainable Growth</h2>
<p>Word-of-mouth referrals will always matter in the legal profession, but modern clients—from corporate general counsel to individuals seeking legal help—verify every firm online before making contact. Professional digital marketing for law firms ensures your practice appears prominently, communicates expertise clearly and converts visitors into consultations.</p>
<p>At CoreUnity Solutions, we build legal marketing programs around high-intent search behavior. Rather than broad, unfocused traffic, we help your firm rank for specific practice areas, jurisdictions and client questions.</p>
<h3>Building Authority With Law Firm SEO and Content</h3>
<p>Comprehensive practice-area pages, clear legal FAQs and strong local profiles help your firm outrank competitors on Google Search, Maps and AI-driven search results.</p>
<h3>Converting Prospective Clients Confidently</h3>
<p>From fast mobile websites to intuitive consultation forms, every element of your digital presence is designed to turn prospects into booked appointments.</p>
<p><strong>Book a Free Legal Marketing Audit</strong></p>',
                    ],
                    'faqs' => [
                        'is_active' => true,
                        'title' => 'Digital Marketing for Law Firms FAQs',
                        'description' => 'Common questions from managing partners and legal practices.',
                        'items' => [
                            ['question' => 'What does digital marketing for law firms include?', 'answer' => 'It includes law firm SEO, legal PPC advertising, authoritative website design, practice-area content, reputation management and consultation tracking.'],
                            ['question' => 'How does SEO help law firms get more clients?', 'answer' => 'Law firm SEO places your practice at the top of Google when prospective clients search for legal help in your specific practice areas and city.'],
                            ['question' => 'Which practice areas do you work with?', 'answer' => 'We work with corporate, commercial, real estate, family, employment, immigration, intellectual property and litigation firms.'],
                            ['question' => 'How fast can PPC ads bring legal consultations?', 'answer' => 'Targeted Google Search campaigns can begin generating qualified consultation requests within weeks of launch.'],
                            ['question' => 'Are your legal marketing strategies compliant with advertising rules?', 'answer' => 'Yes. We craft accurate, ethical, professional messaging that respects legal industry standards.'],
                            ['question' => 'Do you build custom law firm websites?', 'answer' => 'Yes. We design fast, authoritative law firm websites with clear attorney profiles and easy consultation booking.'],
                            ['question' => 'How do you filter out irrelevant legal inquiries?', 'answer' => 'We use precise keyword targeting, negative keyword lists and clear intake form qualifiers to focus on your ideal case types.'],
                            ['question' => 'Can you help multi-office law firms rank in different cities?', 'answer' => 'Yes. We build dedicated local SEO and location pages for every office your firm operates.'],
                            ['question' => 'How do you report on results?', 'answer' => 'We provide clear monthly reporting covering rankings, traffic, phone calls, form submissions and cost per consultation.'],
                            ['question' => 'How do we get started?', 'answer' => 'Request a free consultation or audit using the form on this page and our legal marketing team will review your firm\'s online presence.'],
                        ],
                    ],
                ],
            ],

            // 6. Fintech
            [
                'replace_slug' => null,
                'title' => 'Fintech Software Development Company',
                'slug' => 'fintech-software-development-company',
                'status' => 'public',
                'meta_title' => 'Fintech Software Development Company: CoreUnity Solutions',
                'meta_description' => 'CoreUnity is a fintech software development company building secure payment platforms, mobile banking apps and compliant financial systems.',
                'detail_sections' => [
                    'hero' => [
                        'is_active' => true,
                        'title' => 'Fintech Software Development Company',
                        'subtitle' => 'Build Secure, Scalable Financial Platforms That Users Trust',
                        'button_text' => 'GET MY FREE DEMO',
                        'button_link' => '#demo-form',
                        'banner_text' => 'Home / CoreUnity / Fintech',
                    ],
                    'local_software' => [
                        'is_active' => true,
                        'title' => 'CoreUnity <span style="color: #BE1C2A">Fintech</span> Engineering Hub',
                        'subtitle' => 'Your Trusted Fintech Software Development Company',
                        'content' => '<p>Launch secure, high-performing financial products with an experienced fintech software development company. CoreUnity engineers digital wallets, payment gateways, wealth platforms and custom banking applications built for speed, compliance and seamless user experience.</p><p>Financial users expect instant transactions, intuitive mobile interfaces and uncompromising data security. Legacy financial systems or poorly architected apps create friction, compliance risks and lost customer trust.</p><p>Accelerate your product roadmap with CoreUnity Solutions. We combine deep financial engineering, regulatory awareness and modern UX to help fintech startups and institutions scale confidently.</p>',
                        'button_text' => 'BUILD MY FINTECH PRODUCT',
                        'button_link' => '#demo-form',
                        'image' => 'id-1.png',
                    ],
                    'trust_strip' => [
                        'is_active' => true,
                        'items' => [
                            ['value' => '150+', 'label' => 'Google reviews', 'show_stars' => false],
                            ['value' => '100+', 'label' => 'Clutch reviews', 'show_stars' => false],
                            ['value' => '1,000+', 'label' => 'client reviews', 'show_stars' => true],
                        ],
                    ],
                    'all_in_one' => [
                        'is_active' => true,
                        'title' => 'All-in-One <span style="color: #BE1C2A">Fintech Software Development</span> Company',
                        'subtitle' => 'Fintech founders and financial leaders balance rapid product innovation with strict security and compliance demands.',
                        'content' => '<p>Partnering with a dedicated fintech software development company ensures your architecture scales safely from day one.</p><p>CoreUnity\'s fintech engineering focuses on three essential pillars: enterprise security, seamless UX and regulatory readiness.</p><p>Let our engineering team turn your financial vision into a reliable, market-ready platform!</p>',
                        'image' => 'id-2.png',
                    ],
                    'platform_features' => [
                        'is_active' => true,
                        'title' => 'What Does a Fintech Software Development Company Offer?',
                        'subtitle' => "Financial technology leaves zero room for downtime, data leaks or confusing workflows. Every transaction must be fast, auditable and protected.\n\nWhether you are launching a digital wallet, lending platform or B2B payment system, CoreUnity delivers the engineering capabilities required to succeed:",
                        'features_list' => [
                            ['text' => 'Custom payment & wallet applications'],
                            ['text' => 'End-to-end encryption & security architecture'],
                            ['text' => 'KYC / AML onboarding workflows'],
                            ['text' => 'Banking & payment gateway API integrations'],
                            ['text' => 'Real-time financial analytics dashboards'],
                            ['text' => 'iOS & Android fintech mobile apps'],
                            ['text' => 'Automated compliance & audit logging'],
                            ['text' => 'High-availability cloud architecture'],
                            ['text' => 'Role-based access & fraud controls'],
                            ['text' => 'Dedicated fintech engineering team'],
                        ],
                        'button_text' => 'LEARN MORE ABOUT FEATURES',
                        'button_link' => '#demo-form',
                    ],
                    'red_cta' => [
                        'is_active' => true,
                        'title' => 'Looking for a Reliable Fintech Software Development Company?',
                        'content' => '<ul><li>Build secure, scalable payment, lending and wealth platforms tailored to your market.</li><li>Deliver fast, intuitive mobile and web experiences that earn user trust.</li><li>Integrate KYC, payment rails and compliance controls seamlessly.</li></ul>',
                        'button_text' => 'GET STARTED WITH COREUNITY',
                        'button_link' => '#demo-form',
                    ],
                    'why_needed' => [
                        'is_active' => true,
                        'title' => 'Why Businesses Need a Specialized Fintech Software Development Company',
                        'subtitle' => 'Financial products demand specialized security, accuracy and regulatory discipline.',
                        'description' => 'Generalist development shops often miss critical financial edge cases, reconciliation logic or security standards. Specialized fintech engineering protects your users and your business.',
                        'cards' => [
                            ['title' => 'Bank-Grade Security', 'description' => 'Protect sensitive financial data with encryption, tokenization and secure APIs.'],
                            ['title' => 'Compliance Readiness', 'description' => 'Support KYC, AML and audit trail requirements from the ground up.'],
                            ['title' => 'Seamless UX', 'description' => 'Make onboarding, transfers and portfolio tracking effortless on mobile and web.'],
                            ['title' => 'Scalable Architecture', 'description' => 'Handle growing transaction volumes reliably without performance bottlenecks.'],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'comparison' => [
                        'is_active' => true,
                        'title' => 'Key Capabilities of Our Fintech Software Development Services',
                        'subtitle' => 'CoreUnity builds modern financial technology engineered for trust, speed and scale.',
                        'description' => 'From MVP launch to enterprise modernization, our team delivers robust fintech systems end-to-end.',
                        'rows' => [
                            [
                                'title' => 'Digital Wallets & Payment Platforms',
                                'content' => '<p>Launch fast, reliable payment experiences for consumers and businesses.</p><ul><li>Multi-currency wallet and transfer support</li><li>Payment gateway and card processor integrations</li><li>Instant transaction notifications and ledgers</li></ul>',
                                'image' => 'id-3.png',
                            ],
                            [
                                'title' => 'Security, Encryption & Fraud Controls',
                                'content' => '<p>Safeguard every account and transaction across your platform.</p><ul><li>End-to-end data encryption at rest and in transit</li><li>Multi-factor authentication and biometrics</li><li>Real-time anomaly and access monitoring</li></ul>',
                                'image' => 'id-4.png',
                            ],
                            [
                                'title' => 'KYC, Onboarding & Compliance Workflows',
                                'content' => '<p>Verify users quickly while meeting regulatory obligations.</p><ul><li>Automated identity verification integrations</li><li>Configurable AML screening workflows</li><li>Complete, exportable compliance audit logs</li></ul>',
                                'image' => 'id-6.png',
                            ],
                            [
                                'title' => 'Financial Dashboards & Reporting',
                                'content' => '<p>Give users and admins crystal-clear visibility into every transaction.</p><ul><li>Real-time portfolio, balance and payout views</li><li>Automated reconciliation and settlement reports</li><li>Custom analytics for operations teams</li></ul>',
                                'image' => 'id-5.png',
                            ],
                            [
                                'title' => 'Open Banking & Third-Party API Integrations',
                                'content' => '<p>Connect smoothly with financial institutions and ecosystem tools.</p><ul><li>Secure REST and webhook API integrations</li><li>Banking rails, ERP and accounting sync</li><li>Modular microservices for easy expansion</li></ul>',
                                'image' => 'id-7.png',
                            ],
                            [
                                'title' => 'High-Performance Mobile & Web Apps',
                                'content' => '<p>Deliver responsive financial experiences on every device.</p><ul><li>Native and cross-platform mobile apps</li><li>Intuitive financial UX that reduces drop-off</li><li>99.9% uptime-focused cloud deployment</li></ul>',
                                'image' => 'id-8.png',
                            ],
                        ],
                        'button_text' => 'REQUEST FREE PROPOSAL',
                        'button_link' => '#demo-form',
                    ],
                    'feedback_steps' => [
                        'is_active' => true,
                        'title' => 'How Our Fintech Software Development Company Works',
                        'subtitle' => 'Secure. Compliant. Built to Scale.',
                        'intro_text' => '<p>Building successful financial software requires disciplined architecture and transparent delivery.</p><p>CoreUnity takes your fintech product from concept to production in four clear stages:</p>',
                        'steps' => [
                            ['label' => 'Step 1: Discovery & Compliance Mapping', 'description' => 'We define product requirements, security architecture and regulatory workflows.'],
                            ['label' => 'Step 2: UX Design & System Architecture', 'description' => 'We craft intuitive financial interfaces and resilient backend blueprints.'],
                            ['label' => 'Step 3: Agile Engineering & QA Testing', 'description' => 'Our engineers build, integrate APIs and run rigorous security and load tests.'],
                            ['label' => 'Step 4: Launch & Continuous Scaling', 'description' => 'We deploy to production with monitoring, support and ongoing feature delivery.'],
                        ],
                        'outro_text' => '',
                        'button_text' => 'START MY FINTECH DEVELOPMENT PLAN',
                        'button_link' => '#demo-form',
                    ],
                    'why_choose' => [
                        'is_active' => true,
                        'heading' => 'Why Choose CoreUnity as Your Fintech Software Development Company?',
                        'subtitle' => 'We combine financial engineering rigor with modern product speed.',
                        'description' => 'Whether you are building a fintech startup MVP or modernizing enterprise financial infrastructure, CoreUnity delivers dependable software.',
                        'button_text' => 'BOOST YOUR FINTECH GROWTH',
                        'button_link' => '#proposal-form',
                        'cards' => [
                            ['title' => 'Security-First Engineering', 'description' => 'Every line of code is built with financial data protection in mind.'],
                            ['title' => 'Custom Architecture', 'description' => 'Tailored platforms designed around your exact business and transaction model.'],
                            ['title' => 'Compliance Awareness', 'description' => 'Workflows structured to support KYC, AML and audit readiness.'],
                            ['title' => 'Seamless Integrations', 'description' => 'Smooth connectivity with payment gateways, banking APIs and CRMs.'],
                            ['title' => 'Proven UX Design', 'description' => 'Clean financial interfaces that make complex money workflows simple.'],
                            ['title' => 'Competitive Pricing', 'description' => 'Transparent milestones and flexible engagement models for startups and enterprises.'],
                        ],
                    ],
                    'long_content' => [
                        'is_active' => true,
                        'content' => '<h2>Building Next-Generation Financial Products With a Fintech Software Development Company</h2>
<p>Financial technology is evolving rapidly as consumers and businesses demand instant, mobile-first and transparent financial services. Partnering with an experienced fintech software development company enables you to bring secure, compliant digital products to market faster without sacrificing architectural quality.</p>
<p>At CoreUnity Solutions, we engineer custom fintech platforms—from digital wallets and payment portals to lending systems and wealth management dashboards—tailored to your operational and regulatory environment.</p>
<h3>Balancing User Experience With Strict Security</h3>
<p>Great fintech products feel effortless to use while enforcing rigorous protection behind the scenes. We design streamlined onboarding and transaction flows backed by encryption, role-based permissions and comprehensive audit trails.</p>
<h3>Scaling Confidently From MVP to Enterprise</h3>
<p>Our modular cloud architectures grow alongside your user base and transaction volume, making it easy to launch new financial features and integrations over time.</p>',
                    ],
                    'faqs' => [
                        'is_active' => true,
                        'title' => 'Fintech Software Development Company FAQs',
                        'description' => 'Answers to common questions about building fintech platforms with CoreUnity.',
                        'items' => [
                            ['question' => 'What does a fintech software development company build?', 'answer' => 'A fintech software development company builds digital wallets, payment platforms, mobile banking apps, lending systems, wealth management portals and financial API integrations.'],
                            ['question' => 'How do you ensure fintech applications are secure?', 'answer' => 'We implement end-to-end encryption, secure authentication, role-based access controls, rigorous QA testing and audit logging across every layer.'],
                            ['question' => 'Can you integrate KYC and AML verification tools?', 'answer' => 'Yes. We integrate leading identity verification, KYC and AML screening providers directly into your user onboarding flow.'],
                            ['question' => 'Do you work with fintech startups as well as established enterprises?', 'answer' => 'Yes. We build scalable MVPs for funded startups and modernize core digital platforms for established financial businesses.'],
                            ['question' => 'Can you build both web portals and iOS/Android fintech apps?', 'answer' => 'Yes. Our team delivers cohesive web platforms and mobile applications for iOS and Android.'],
                            ['question' => 'Do you integrate third-party payment gateways and banking APIs?', 'answer' => 'Yes. We integrate payment processors, open banking APIs, accounting tools and ERP systems securely.'],
                            ['question' => 'How long does it take to build a fintech MVP?', 'answer' => 'Depending on scope and integrations, a focused fintech MVP typically takes 8 to 16 weeks from discovery to launch.'],
                            ['question' => 'Will we own the source code and intellectual property?', 'answer' => 'Yes. Upon project completion, you retain full ownership of your custom codebase and intellectual property.'],
                            ['question' => 'Do you provide ongoing maintenance after launch?', 'answer' => 'Yes. We offer continuous monitoring, security updates, performance optimization and feature expansion support.'],
                            ['question' => 'How do we start a fintech project with CoreUnity?', 'answer' => 'Fill out the demo or proposal form on this page and our fintech engineering leads will schedule a discovery session.'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($pages as $page) {
            $payload = [
                'title' => $page['title'],
                'slug' => $page['slug'],
                'status' => $page['status'],
                'meta_title' => $page['meta_title'],
                'meta_description' => $page['meta_description'],
                'detail_sections' => json_encode($page['detail_sections'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => $now,
            ];

            if (! empty($page['replace_slug'])) {
                $existingReplace = DB::table('industry_pages')->where('slug', $page['replace_slug'])->first();
                if ($existingReplace) {
                    DB::table('industry_pages')->where('id', $existingReplace->id)->update($payload);
                    continue;
                }
            }

            $existing = DB::table('industry_pages')->where('slug', $page['slug'])->first();
            if ($existing) {
                DB::table('industry_pages')->where('id', $existing->id)->update($payload);
            } else {
                $payload['created_at'] = $now;
                DB::table('industry_pages')->insert($payload);
            }
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

