<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('case_studies')) {
            return;
        }

        $now = now();

        $cases = [
            // 1. DentalZorg (Website) - replaces legacy 'detail'
            [
                'replace_slug' => 'detail',
                'title' => 'DentalZorg: From a Slow, Outdated Site to a Modern Patient-Booking Platform',
                'slug' => 'dentalzorg-website-redesign',
                'category' => 'website',
                'badge' => 'Website',
                'client_name' => 'DentalZorg',
                'meta_title' => 'Dental Clinic Website Redesign: Faster, More Patient-Friendly',
                'meta_description' => 'See how a slow, outdated dental clinic website was rebuilt into a fast, user-friendly platform built to turn visitors into booked patients.',
                'excerpt' => 'How DentalZorg cut page load time by 68% and boosted online patient bookings by 145% within 90 days.',
                'tagline' => 'Increase in online bookings',
                'percentage' => '145%',
                'hero_subtitle' => 'How DentalZorg rebuilt a slow legacy site into a fast, mobile-first patient booking platform.',
                'cta_title' => 'Is your website turning visitors away before they ever contact you?',
                'cta_subtitle' => 'Get a free consultation with our web development team and see what a rebuild could do for your practice.',
                'cta_button' => 'Get Free Consultation',
                'body' => <<<'HTML'
<h3>Project Overview</h3>
<p>DentalZorg is a leading dental practice offering general, cosmetic, and pediatric dentistry to patients across Amsterdam and the surrounding regions. With a loyal patient base built over years of hands-on care, the clinic had never struggled to retain the patients it already had. However, its website hadn't kept pace with how new patients search for and choose a dentist today, turning what should have been the clinic's strongest digital asset into a quiet liability.</p>

<h3>Business Challenge</h3>
<p>DentalZorg faced several critical challenges prior to the overhaul:</p>
<ul>
<li><strong>Outdated Theme:</strong> The site ran on a legacy, unsupported theme that no longer reflected the clinic's premium care, making the practice look far less current than the services it delivered.</li>
<li><strong>Slow Load Times:</strong> Desktop and mobile pages took over 6 seconds to load. Every extra second meant lost patients bouncing directly to local competitors.</li>
<li><strong>Poor User Experience:</strong> Navigation was convoluted. Visitors struggled to find essential details like service breakdowns, clinic hours, or online booking options.</li>
<li><strong>Zero Tracking Visibility:</strong> Mobile bounce rates were soaring above 70%, with no reliable analytics to attribute new patient bookings back to specific marketing efforts.</li>
</ul>

<h3>Strategy</h3>
<p>We executed a comprehensive website rebuild focused on speed, intuitive UX, and seamless conversions:</p>
<ul>
<li><strong>Modern CMS &amp; Custom Redesign:</strong> Replaced the legacy setup with a custom, ultra-clean design built on a scalable CMS that the DentalZorg team can update internally without web developer assistance.</li>
<li><strong>Performance Engineering:</strong> Compressed media assets, eliminated bloated legacy scripts, streamlined CSS/JS files, and migrated the infrastructure to high-performance local hosting.</li>
<li><strong>Frictionless Booking Pathways:</strong> Restructured site navigation around the patient journey, integrating prominent "Book Appointment," click-to-call, and direct WhatsApp actions across every mobile and desktop view.</li>
</ul>

<h3>Execution Timeline</h3>
<p>The full rebuild was launched in an agile 8-week sprint:</p>
<table class="table table-bordered">
<thead>
<tr><th>Timeline</th><th>Phase Focus</th><th>Key Deliverables</th></tr>
</thead>
<tbody>
<tr><td>Weeks 1–2</td><td>Audit &amp; Strategy</td><td>Technical audit, UX research, competitor analysis, and patient journey wireframing.</td></tr>
<tr><td>Weeks 3–5</td><td>Design &amp; Development</td><td>Mobile-first front-end engineering, custom theme build, and speed optimization.</td></tr>
<tr><td>Weeks 6–8</td><td>Integration &amp; Launch</td><td>Content migration, online booking integration, QA cross-device testing, staff training, and go-live.</td></tr>
</tbody>
</table>

<h3>Results</h3>
<p>Following the rebuild, DentalZorg transformed its online presence into a direct engine for patient acquisition:</p>
<ul>
<li><strong>68% Decrease in Load Time:</strong> Average page load speeds dropped from 6.2 seconds to 1.9 seconds.</li>
<li><strong>145% Increase in Online Bookings:</strong> Streamlined scheduling converted high-intent traffic into confirmed appointments within the first 90 days.</li>
<li><strong>42% Reduction in Mobile Bounce Rate:</strong> Fast mobile rendering kept prospective patients on-site longer.</li>
<li><strong>Modern Brand Perception:</strong> Aligned the clinic's digital storefront with the high standard of care provided in the office.</li>
</ul>

<h3>Conclusion</h3>
<p>For a healthcare practice that depends on trust, an outdated, sluggish website actively turns patients away before they ever make contact. By rebuilding around performance, clarity, and easy conversion paths, DentalZorg turned its digital presence into a consistent source of new patient growth.</p>
HTML,
            ],

            // 2. Salwa Real Estate (Branding) - replaces legacy 'detail-2'
            [
                'replace_slug' => 'detail-2',
                'title' => 'Salwa Real Estate: From Brand Invisibility to Market Recognition',
                'slug' => 'salwa-real-estate-branding',
                'category' => 'branding',
                'badge' => 'Branding',
                'client_name' => 'Salwa Real Estate',
                'meta_title' => 'Salwa Real Estate Branding: From Invisible to Market Leader',
                'meta_description' => 'See how Salwa Real Estate built a cohesive brand identity, website, and social presence to generate 180+ qualified leads monthly. Free digital audit available.',
                'excerpt' => 'How Salwa Real Estate achieved a 400% increase in website traffic and 180+ qualified leads per month through cohesive branding and web presence.',
                'tagline' => 'Increase in website traffic',
                'percentage' => '400%',
                'hero_subtitle' => 'Building a cohesive brand identity, website, and social presence that generates 180+ qualified leads monthly.',
                'cta_title' => 'Is your real estate agency invisible online?',
                'cta_subtitle' => 'Schedule a free digital audit with our team and discover how we can build a brand and lead generation system that attracts premium clients.',
                'cta_button' => 'Schedule Free Audit',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>Salwa Real Estate is a reputable brokerage and advisory firm specializing in sales, leasing, off-plan, and property management across the UAE. With over eight years of experience in Dubai's dynamic real estate market, the firm had built a loyal client base through word-of-mouth and agent relationships. However, in an increasingly digital marketplace, they recognized that their traditional approach was no longer sufficient. Despite having knowledgeable agents and strong service capabilities, the firm had virtually no online presence, no cohesive brand identity, minimal social media engagement, and no systematic way to capture and nurture digital leads.</p>

<h3>Business Challenge</h3>
<p>Salwa Real Estate faced several critical challenges:</p>
<ul>
<li><strong>Weak Brand Identity:</strong> The firm operated without a distinct logo or consistent branding elements, making it difficult to stand out in Dubai's crowded real estate market.</li>
<li><strong>No Website:</strong> No website meant no central hub to showcase property listings, capture inquiries, or establish credibility with online-first buyers.</li>
<li><strong>Limited Social Media Presence:</strong> Low engagement meant they were invisible to the growing segment of buyers who discover properties through Instagram and Facebook.</li>
<li><strong>No Lead Generation Strategy:</strong> Most critically, they had no lead generation strategy, no paid advertising, no retargeting, and no systematic approach to converting the significant demand visible in the market.</li>
</ul>
<p>An internal assessment revealed that 70% of their competitors had an active digital presence while Salwa was losing potential clients to more visible agencies before they even had a chance to compete.</p>

<h3>Strategy / Solution</h3>
<p>We developed a comprehensive digital transformation strategy:</p>
<ul>
<li><strong>Logo Design &amp; Branding:</strong> We designed a sophisticated, modern logo reflecting the agency's professionalism and expertise in the Dubai real estate market. The branding included a color scheme and design elements conveying trust and luxury, essential for attracting high-net-worth clients.</li>
<li><strong>Website Development:</strong> A sleek, responsive website was developed featuring a comprehensive property listing section with high-resolution images and descriptions, advanced search filters, inquiry forms with WhatsApp integration, and SEO-optimized pages.</li>
<li><strong>Social Media Management:</strong> Social media pages were revamped with consistent branding, daily property showcases with high-quality visuals and videos, market insights, investment tips, and strategic content calendar planning.</li>
<li><strong>Facebook &amp; Instagram Advertising:</strong> Highly targeted ad campaigns were launched with custom audience segmentation, carousel and video ads showcasing premium properties, lead generation forms, and retargeting campaigns.</li>
</ul>

<h3>Execution</h3>
<p>The transformation rolled out over twelve weeks:</p>
<ul>
<li><strong>Weeks 1–3:</strong> Brand identity development, logo creation, and brand guidelines.</li>
<li><strong>Weeks 4–6:</strong> Website development with property listing integration and SEO optimization.</li>
<li><strong>Weeks 7–8:</strong> Social media page revamp and content calendar creation.</li>
<li><strong>Weeks 9–10:</strong> Paid advertising campaign setup and audience segmentation.</li>
<li><strong>Weeks 11–12:</strong> Full launch, agent training on the new systems, and performance baseline measurement.</li>
</ul>

<h3>Results / Impact</h3>
<p>After four months of execution, Salwa Real Estate achieved remarkable growth:</p>
<ul>
<li><strong>400% increase in website traffic</strong> as the SEO-optimized site began ranking for competitive Dubai real estate keywords.</li>
<li><strong>180+ qualified leads per month</strong>, up from virtually zero digital inquiries previously.</li>
<li><strong>30% growth in social media engagement and followers</strong>, establishing the brand as a trusted voice in Dubai real estate.</li>
<li><strong>25% increase in property inquiry conversion rates</strong> from digital ad campaigns.</li>
<li>Enhanced brand recognition in the competitive Dubai real estate market.</li>
</ul>

<h3>Conclusion</h3>
<p>Salwa Real Estate's transformation demonstrates that in Dubai's competitive real estate market, a strong digital presence is not optional—it's essential. By building a cohesive brand, establishing a professional web presence, and implementing systematic lead generation, the firm positioned itself for sustainable growth in an increasingly digital-first industry.</p>
HTML,
            ],

            // 3. Kelly's Cajun Grill (SEO)
            [
                'replace_slug' => null,
                'title' => 'Kelly\'s Cajun Grill (UAE): From Mall Footfall to Digital Dominance via SEO',
                'slug' => 'kellys-cajun-grill-uae-seo',
                'category' => 'seo',
                'badge' => 'SEO',
                'client_name' => 'Kelly\'s Cajun Grill',
                'meta_title' => 'Kelly\'s Cajun Grill SEO: From Invisible to #1 in Local Search',
                'meta_description' => 'See how SEO drove 250% more Google Maps searches and 40% more delivery orders for Kelly\'s Cajun Grill in Dubai. Free SEO audit available.',
                'excerpt' => 'How hyperlocal SEO drove 250% more Google Maps searches, 60% more organic traffic, and 40% more delivery orders in Dubai.',
                'tagline' => 'Increase in Google Maps searches',
                'percentage' => '250%',
                'hero_subtitle' => 'From mall footfall dependency to #1 local search and 40% more delivery orders across Dubai.',
                'cta_title' => 'Is your restaurant invisible online, despite a great location?',
                'cta_subtitle' => 'Book a free SEO restaurant audit today and learn how to dominate local search in your market.',
                'cta_button' => 'Book Free SEO Audit',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>Kelly's Cajun Grill is an established international brand bringing authentic Louisiana-style Cajun cuisine to the UAE. With flagship locations in Dubai Mall and Mall of the Emirates, two of the world's busiest shopping destinations, the restaurant serves signature dishes like spicy jambalaya, crispy po'boys, Cajun chicken, succulent shrimp, and flavorful salmon.</p>
<p>However, despite premium mall locations and a strong culinary offering, the brand suffered from a critical digital blind spot. Online search visibility was nearly nonexistent, and the restaurant failed to convert the vast digital audience searching for dining options into actual foot traffic or delivery orders.</p>

<h3>Business Challenge</h3>
<p>Kelly's Cajun Grill faced four interconnected SEO and discoverability challenges:</p>
<ul>
<li><strong>Over-Reliance on Walk-In Traffic:</strong> The brand depended almost entirely on mall footfall, leaving it vulnerable during off-peak hours and changing visitor patterns with no organic search funnel.</li>
<li><strong>Poor Local Search Visibility:</strong> Queries like "Cajun food Dubai," "best shrimp near Dubai Mall," or "Louisiana restaurant Mall of the Emirates" returned competitors instead of Kelly's.</li>
<li><strong>Underutilized Delivery Channels:</strong> Listed on Talabat and Deliveroo, orders were sporadic without SEO-driven traffic or internal menu optimization.</li>
<li><strong>No Customer Retention or Data Capture:</strong> Walk-in customers had no system to capture emails, phone numbers, or preferences for remarketing or loyalty incentives.</li>
</ul>

<h3>Strategy / Solution</h3>
<p>We implemented a comprehensive SEO-centric digital growth strategy:</p>
<ul>
<li><strong>1. Google Business Profile &amp; Hyperlocal SEO:</strong> Fully optimized Google Business Profiles for both Dubai Mall and Mall of the Emirates with accurate NAP data, keyword-tagged photos, rich keyword descriptions, regular GBP posts, and active review management.</li>
<li><strong>2. Location-Specific Landing Pages &amp; Content Marketing:</strong> Built two dedicated landing pages ("Dubai-mall-cajun-restaurant" and "Mall-of-emirates-seafood") with embedded Google Maps, menu highlights, delivery links, and Cajun cuisine guides.</li>
<li><strong>3. Review Generation &amp; Reputation SEO:</strong> Implemented a post-meal SMS/email review funnel and staff checkout prompts for Google and Zomato reviews.</li>
<li><strong>4. Delivery Channel SEO &amp; Menu Optimization:</strong> Restructured Talabat and Deliveroo menus with keyword-rich item titles, Signature Box bundles, and peak-hour promotions.</li>
<li><strong>5. WhatsApp Customer Engagement via QR Codes:</strong> Placed QR codes on tabletops and receipts linking to WhatsApp Business for exclusive discounts and weekly menu alerts.</li>
</ul>

<h3>Execution</h3>
<p>The project rolled out over ten weeks:</p>
<ul>
<li><strong>Weeks 1–2:</strong> Google Business Profile creation/optimization, keyword research, and initial review generation campaign.</li>
<li><strong>Weeks 3–4:</strong> Location-specific landing pages with on-page SEO, Restaurant Schema.org markup, and internal linking.</li>
<li><strong>Weeks 5–6:</strong> Delivery platform menu restructuring and backlink outreach to Dubai food bloggers and directories (Zomato, Time Out Dubai).</li>
<li><strong>Weeks 7–8:</strong> WhatsApp Business API setup with QR code printing and automated reservation/order workflows.</li>
<li><strong>Weeks 9–10:</strong> Full channel integration, staff training, and weekly SEO reporting.</li>
</ul>

<h3>Results / Impact</h3>
<p>After four months of execution, Kelly's Cajun Grill achieved significant SEO-driven growth:</p>
<ul>
<li><strong>250% increase in Google Maps searches</strong> for both locations, appearing in the Local Pack within 6 weeks.</li>
<li><strong>60% increase in organic website traffic</strong> to location landing pages, with average session duration of 2+ minutes.</li>
<li><strong>40% increase in delivery orders</strong> through Talabat and Deliveroo.</li>
<li><strong>35% increase in repeat customers</strong> at both locations via WhatsApp promotions and QR loyalty incentives.</li>
<li><strong>Average rating improved from 3.7 to 4.3</strong> across Google and Zomato, with review volume increasing by 80%.</li>
<li><strong>180+ WhatsApp opt-ins</strong> within two months, generating 50+ reservation inquiries per week and reducing no-shows by 60%.</li>
</ul>

<h3>Conclusion</h3>
<p>By shifting from passive reliance on mall footfall to an active, SEO-led digital strategy, Kelly's Cajun Grill reduced dependency on walk-in traffic by 45% and now attracts diners who search, discover, and choose them first.</p>
HTML,
            ],

            // 4. Al Hilal Restaurant (Print)
            [
                'replace_slug' => null,
                'title' => 'Al Hilal Restaurant (Frij Murar): From Local Gem to Deira\'s Go-To Dining Destination',
                'slug' => 'al-hilal-restaurant-print-media-design',
                'category' => 'print',
                'badge' => 'Print Media',
                'client_name' => 'Al Hilal Restaurant',
                'meta_title' => 'Al Hilal Restaurant Print Strategy: From Local to Citywide',
                'meta_description' => 'See how print media & design drove 200% more foot traffic and 60% more delivery orders for Al Hilal Restaurant in Deira. Free consultation available.',
                'excerpt' => 'How cohesive print media, redesigned menus, and QR delivery inserts drove 200% more foot traffic and 60% more delivery orders.',
                'tagline' => 'Increase in foot traffic',
                'percentage' => '200%',
                'hero_subtitle' => 'Transforming a neighborhood favorite in Frij Murar into Deira\'s go-to dining destination through print & design.',
                'cta_title' => 'Is your restaurant a hidden gem waiting to be discovered?',
                'cta_subtitle' => 'Schedule a free print-media and design consultation, and let us show you how to put your brand into people\'s hands.',
                'cta_button' => 'Schedule Consultation',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>Al Hilal Restaurant is a cherished dining landmark in Deira's Frij Murar area, renowned for authentic Desi (Pakistani) and Chinese cuisine—including biryani, karahi, handi, chow mein, fried rice, soups, and sizzling Chinese specials. Known for its family-friendly ambiance and 100% halal certification, Al Hilal had long been a favorite among local residents.</p>
<p>Yet, despite its strong neighborhood reputation, the restaurant remained virtually unknown beyond Frij Murar without a cohesive print and design strategy to communicate its identity and reach new audiences.</p>

<h3>Business Challenge</h3>
<ul>
<li><strong>Local Fame, Citywide Obscurity:</strong> Zero visibility among tourists, office workers from other Deira sub-districts, or Dubai residents from farther areas.</li>
<li><strong>No Brand Collateral:</strong> Operated without professional menus, flyers, posters, or branded takeaway materials.</li>
<li><strong>Underperforming Delivery Channels:</strong> Erratic Talabat delivery orders with no printed bag inserts, loyalty cards, or visual promotions.</li>
<li><strong>No Customer Retention Tools:</strong> No physical loyalty system, comment cards, or printed medium to capture contact details and drive repeat visits.</li>
</ul>

<h3>Strategy / Solution</h3>
<ul>
<li><strong>1. Brand Identity &amp; Menu Redesign:</strong> Overhauled Al Hilal's visual identity with a logo refresh, warm color palette, appetizing food photography, redesigned dine-in menus, and separate takeaway/delivery menus.</li>
<li><strong>2. Location-Based Print Distribution:</strong> Produced high-quality flyers and posters distributed across Deira, Naif, office buildings, and hotels with scannable QR codes linking to the menu and WhatsApp ordering.</li>
<li><strong>3. Delivery Insert Campaign:</strong> Added a branded loyalty card ("Buy 5 meals, get the 6th free") and double-sided daily specials flyer into every Talabat order.</li>
<li><strong>4. In-Restaurant Print Collateral:</strong> Installed table tents, wall posters, counter cards, a "Chef's Recommendation" board, and comment cards for feedback and promotion opt-ins.</li>
</ul>

<h3>Execution</h3>
<ul>
<li><strong>Weeks 1–2:</strong> Brand identity refresh, menu redesign, and dish photography session.</li>
<li><strong>Weeks 3–4:</strong> Production and distribution of flyers, posters, loyalty cards, and table tents across Deira and Naif.</li>
<li><strong>Weeks 5–6:</strong> Rollout of delivery inserts, in-restaurant collateral, and staff upselling training.</li>
<li><strong>Weeks 7–8:</strong> Launch of QR-code-driven WhatsApp loyalty program plus exterior signage and window decals.</li>
</ul>

<h3>Results / Impact</h3>
<ul>
<li><strong>200% increase in foot traffic</strong> from outside Frij Murar via flyers and posters in nearby office and hotel zones.</li>
<li><strong>60% increase in delivery orders</strong>, driven by loyalty cards and promotional bag inserts.</li>
<li><strong>40% increase in average order value</strong> from in-restaurant diners through table tent upsells and combo posters.</li>
<li><strong>120+ new WhatsApp loyalty sign-ups</strong> via QR codes within the first six weeks.</li>
<li><strong>4.6 average Google rating</strong>, boosted by comment cards reminding diners to leave reviews.</li>
<li>The delivery insert campaign generated <strong>25+ direct WhatsApp orders per week</strong>, increasing profit margins by 18%, with a 35% physical loyalty card redemption rate.</li>
</ul>

<h3>Conclusion</h3>
<p>By investing in print media and strategic design, Al Hilal transformed from a hidden local treasure into Deira's go-to destination for Desi and Chinese cuisine with tangible brand assets that travel beyond its four walls.</p>
HTML,
            ],

            // 5. UAE Offplan Real Estate (SMM)
            [
                'replace_slug' => null,
                'title' => 'UAE Offplan Real Estate Agency: From Scattered Inquiries to a Predictable 200+ Lead Pipeline',
                'slug' => 'uae-offplan-real-estate-smm',
                'category' => 'smm',
                'badge' => 'SMM',
                'client_name' => 'UAE Offplan',
                'meta_title' => 'UAE Offplan Real Estate: 200+ Qualified Leads/Month via SMM',
                'meta_description' => 'See how a Dubai offplan agency used social media ads + WhatsApp automation to scale from 50 to 200+ qualified leads monthly. 450% traffic boost. Free strategy call.',
                'excerpt' => 'How UAE Offplan scaled from 50 to 200+ qualified leads per month and achieved a 450% website traffic boost using social media ads and WhatsApp automation.',
                'tagline' => 'Increase in website traffic',
                'percentage' => '450%',
                'hero_subtitle' => 'Scaling from scattered inquiries to a predictable 200+ qualified leads per month in Dubai\'s off-plan market.',
                'cta_title' => 'Ready to turn your agency\'s off-plan leads into closed deals?',
                'cta_subtitle' => 'Schedule a free strategy call with our team to build a custom lead-generation and nurturing system.',
                'cta_button' => 'Schedule Strategy Call',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>UAE Offplan is a Dubai-based real estate agency specializing in off-plan property sales across residential towers, villas, and mixed-use developments from top-tier developers. Despite strong market insight, their website was static, social media was sporadic, and they lacked a systematic way to capture and nurture online investors.</p>

<h3>Business Challenge</h3>
<ul>
<li><strong>Inconsistent Lead Flow:</strong> Inquiries spiked during developer launches and dried up between them, making revenue forecasting impossible.</li>
<li><strong>Poor Lead Quality:</strong> Nearly 70% of inbound contacts were casual browsers or unqualified inquiries.</li>
<li><strong>No Follow-Up System:</strong> 60% of leads were abandoned within 48 hours because agents couldn't keep up with manual follow-ups over multi-month purchase cycles.</li>
</ul>

<h3>Strategy / Solution</h3>
<ul>
<li><strong>1. High-Intent Search Campaigns:</strong> Launched Google Ads targeting commercial keywords ("off-plan apartments Dubai", "buy off-plan 2026") driving to portfolio landing pages with interactive payment calculators and ROI projections.</li>
<li><strong>2. Social Media &amp; Retargeting:</strong> Segmented Facebook and Instagram campaigns by investor profiles using carousel ads, 360° video walkthroughs, drone footage, and retargeting pixels.</li>
<li><strong>3. WhatsApp Lead Management System:</strong> Consolidated all web, social, and offline inquiries into a shared WhatsApp Business inbox with an automated chatbot that greeted leads instantly, ran a qualification quiz (budget, timeline, preferred area), and booked consultations directly onto agent calendars.</li>
</ul>

<h3>Execution</h3>
<ul>
<li><strong>Weeks 1–2:</strong> Website overhaul with off-plan project showcase, enquiry forms, and WhatsApp click-to-chat buttons.</li>
<li><strong>Weeks 3–4:</strong> Google Ads and Meta campaign setup, ad creatives, and retargeting audiences.</li>
<li><strong>Weeks 5–6:</strong> WhatsApp Business API team inbox, automated greeting/qualification flow, and calendar booking integration.</li>
<li><strong>Weeks 7–8:</strong> HubSpot CRM lead scoring integration, staff training, and controlled launch.</li>
</ul>

<h3>Results / Impact</h3>
<ul>
<li><strong>200+ qualified leads per month</strong> (up from 50 pre-campaign), with WhatsApp capturing 70% directly.</li>
<li><strong>450% increase in website traffic</strong> from high-intent search ads and SEO improvements.</li>
<li><strong>Lead response time slashed from 5+ hours to under 2 minutes</strong> via automated WhatsApp engagement.</li>
<li><strong>Lead-to-viewing conversion jumped from 10% to 32%</strong> by filtering out unqualified browsers.</li>
<li><strong>12 off-plan unit sales</strong> directly attributed to the campaign in Q1, plus 8 more in advanced negotiation by month four.</li>
<li>Automated nurturing sequences re-engaged <strong>35+ cold leads</strong> into late-stage buyers.</li>
</ul>

<h3>Conclusion</h3>
<p>By pairing precision digital advertising with a fully automated WhatsApp lead-management system, UAE Offplan turned a chaotic, reactive sales process into a smooth, predictable engine feeding their pipeline every month.</p>
HTML,
            ],

            // 6. The Daily Grind (SMM)
            [
                'replace_slug' => null,
                'title' => 'Building an Engaged Community for The Daily Grind, a Dubai-Based F&B Brand',
                'slug' => 'the-daily-grind-dubai-smm',
                'category' => 'smm',
                'badge' => 'SMM',
                'client_name' => 'The Daily Grind',
                'meta_title' => 'The Daily Grind SMM: 180% Follower Growth in 4 Months',
                'meta_description' => 'See how a story-first social strategy grew engagement from 1.2% to 10.4% and drove 40% more foot traffic for this Dubai café. Get in touch.',
                'excerpt' => 'How a story-first social strategy grew followers by 180%, lifted engagement to 10.4%, and drove 40% more foot traffic across 3 Dubai café locations.',
                'tagline' => 'Growth in follower count',
                'percentage' => '180%',
                'hero_subtitle' => 'Growing engagement from 1.2% to 10.4% and driving 40% more foot traffic across JLT, Business Bay, and Dubai Marina.',
                'cta_title' => 'Want a social media presence that actually builds community and drives sales?',
                'cta_subtitle' => 'Get in touch with our SMM experts in Dubai to turn your social channels into real customer growth.',
                'cta_button' => 'Talk to SMM Experts',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>The Daily Grind is a homegrown café brand in Dubai with three locations across JLT, Business Bay, and Dubai Marina. Known for artisanal coffee, healthy all-day breakfast options, and Instagram-worthy interiors, the café wanted to grow beyond word-of-mouth and build a dedicated online community.</p>

<h3>Business Challenge</h3>
<p>Despite great food and a loyal in-store following, the brand's social presence was inconsistent, engagement was low (1.2%), posts were sporadic with no cohesive visual identity, and the brand had never run paid social campaigns to connect its online audience to actual foot traffic and orders.</p>

<h3>Strategy / Solution</h3>
<p>Our SMM specialists in Dubai developed a storytelling-led content calendar:</p>
<ul>
<li><strong>Behind-the-Scenes Reels:</strong> Featuring baristas crafting signature drinks and chefs preparing menu items.</li>
<li><strong>Customer Spotlights:</strong> Showcasing regulars and their favorite orders.</li>
<li><strong>Trend-Driven Posts:</strong> Leveraging viral audio and formats on Instagram and TikTok.</li>
<li><strong>Community Engagement Plan:</strong> Responding and building brand personality within 60 minutes of every comment and DM.</li>
</ul>

<h3>Execution</h3>
<p>We produced and scheduled a consistent mix of reels, stories, and posts backed by monthly content shoots, ran hyperlocal paid social campaigns targeting each café location, and tracked performance weekly to double down on top-performing formats.</p>

<h3>Results / Impact</h3>
<ul>
<li><strong>180% follower growth in 4 months</strong>, rising from 2,500 to over 7,000 followers.</li>
<li><strong>Engagement rate increased from 1.2% to 10.4%</strong>.</li>
<li><strong>40% increase in social-driven foot traffic</strong> and <strong>35% increase in online orders</strong>.</li>
<li>A signature latte art Reel reached <strong>250,000+ views</strong> and generated over 500 new followers in a single week.</li>
<li><strong>95% of DMs responded to within 30 minutes</strong>, building a reputation for genuine customer care.</li>
</ul>

<h3>Conclusion</h3>
<p>A consistent, story-first social strategy turned The Daily Grind's social pages from a quiet presence into a bustling community and a measurable driver of café footfall and online orders.</p>
HTML,
            ],

            // 7. UrbanCart (Mobile App)
            [
                'replace_slug' => null,
                'title' => 'Streamlining Retail with a Custom Shopping App — UrbanCart, Dubai',
                'slug' => 'urbancart-custom-shopping-mobile-app',
                'category' => 'mobile-app',
                'badge' => 'Mobile App',
                'client_name' => 'UrbanCart',
                'meta_title' => 'UrbanCart Mobile App: 5,000+ Downloads, 4.7-Star Rating',
                'meta_description' => 'See how a custom shopping app helped UrbanCart boost repeat purchases by 35% and save AED 15,000 monthly in commission fees. Free consultation.',
                'excerpt' => 'How a custom iOS & Android shopping app reached 5,000+ downloads, drove 40% of online sales, and saved AED 15,000 monthly in marketplace fees.',
                'tagline' => 'Of total online sales via app',
                'percentage' => '40%',
                'hero_subtitle' => '5,000+ downloads, 4.7-star rating, and 35% higher repeat purchases for a Dubai multi-brand retailer.',
                'cta_title' => 'Ready to turn your business idea into a high-performing mobile app?',
                'cta_subtitle' => 'Talk to our mobile app development experts in Dubai today.',
                'cta_button' => 'Talk to App Experts',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>UrbanCart, a growing multi-brand retail business with physical stores in two of Dubai's busiest malls, wanted to move beyond in-store sales and give customers a seamless mobile-first way to shop, track orders, and stay connected to the brand.</p>

<h3>Business Challenge</h3>
<p>Relying on foot traffic and a basic website left UrbanCart missing the UAE's mobile shopping audience (where smartphone penetration exceeds 98%). Customers had no easy way to save favorites or reorder, third-party marketplace commissions were eroding margins, and 70% of competitors already offered mobile apps.</p>

<h3>Strategy / Solution</h3>
<p>Our mobile app development Dubai team built a fast, native iOS and Android shopping application featuring:</p>
<ul>
<li><strong>Intuitive Product Browsing:</strong> Advanced search and filter capabilities.</li>
<li><strong>Secure Checkout:</strong> Multiple payment options including Apple Pay and Google Pay.</li>
<li><strong>Push Notifications:</strong> Personalized offers, flash sales, and abandoned cart reminders.</li>
<li><strong>Loyalty Rewards System:</strong> Points earned on every purchase, redeemable for discounts and exclusive products.</li>
<li><strong>Order Tracking &amp; Wishlist:</strong> Real-time delivery updates and saved favorites.</li>
</ul>

<h3>Execution</h3>
<p>Delivered over 14 weeks through structured UX research, wireframing, agile sprints, real-time inventory integration, and beta testing with 50 loyal customers prior to full launch.</p>

<h3>Results / Impact</h3>
<ul>
<li><strong>5,000+ downloads within 3 months</strong> with a <strong>4.7-star rating</strong> on both app stores.</li>
<li><strong>35% increase in repeat purchases</strong>, with push notifications achieving a 28% open rate (vs. 15–20% industry average).</li>
<li><strong>65% active loyalty participation</strong> among app users.</li>
<li><strong>40% of total online sales</strong> generated directly through the app.</li>
<li><strong>22% higher average order value</strong> on the app compared to the website.</li>
<li>Saved approximately <strong>AED 15,000 monthly</strong> in third-party marketplace commission fees.</li>
</ul>

<h3>Conclusion</h3>
<p>By putting the shopping experience directly in customers' hands, UrbanCart unlocked a high-converting direct sales channel, higher order values, and AED 15,000/month in commission savings.</p>
HTML,
            ],

            // 8. FS Advisory (Mobile App)
            [
                'replace_slug' => null,
                'title' => 'FS Advisory: Big Results Through Precision Lead Nurturing',
                'slug' => 'fs-advisory-lead-nurturing-mobile-app',
                'category' => 'mobile-app',
                'badge' => 'Mobile App',
                'client_name' => 'FS Advisory',
                'meta_title' => 'FS Advisory: 3x Faster Lead Response with Mobile App',
                'meta_description' => 'See how FS Advisory cut lead response time from 6+ hours to under 2 minutes and boosted deal closure rate. Free demo available.',
                'excerpt' => 'How a custom lead-management mobile app cut response times from 6+ hours to under 2 minutes and boosted consultation bookings by 40%.',
                'tagline' => 'Increase in consultation bookings',
                'percentage' => '40%',
                'hero_subtitle' => 'Cutting lead response time from 6+ hours to under 2 minutes with a custom-branded mobile CRM app.',
                'cta_title' => 'Is your team spending too much time on administrative follow-up?',
                'cta_subtitle' => 'Book a free consultation with our mobile app development experts to scale your advisory practice.',
                'cta_button' => 'Book Free Consultation',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>FS Real Estate Advisory is a Dubai-based investment advisory firm serving first-time buyers and multi-asset portfolio holders across the Gulf region. As demand grew, the founder and small advisory team were spending too much time on manual administrative follow-up instead of high-value client advisory work.</p>

<h3>Business Challenge</h3>
<ul>
<li><strong>Lead Response Delays:</strong> Off-hours inquiries waited an average of 6+ hours for a reply, causing prospects to contact competitors.</li>
<li><strong>Inconsistent Follow-Up:</strong> 45% of qualified inquiries were never followed up after initial contact due to the lack of a tracking system.</li>
<li><strong>No Visibility into Lead Performance:</strong> No centralized dashboard to track lead sources or conversion rates.</li>
</ul>

<h3>Strategy / Solution</h3>
<p>Our mobile app development team built a custom-branded lead management mobile application tailored for FS Advisory:</p>
<ul>
<li><strong>1. Unified Client Inquiry Dashboard:</strong> Centralized inbox consolidating website, social media, email, and offline event leads.</li>
<li><strong>2. Automated First-Response Engine:</strong> Instant acknowledgment within seconds, even outside business hours, with relevant property details.</li>
<li><strong>3. In-App Appointment Booking Module:</strong> Self-serve site visit and consultation scheduling synced with advisor availability.</li>
<li><strong>4. Built-In CRM &amp; Real-Time Analytics:</strong> Mobile dashboards tracking lead sources, response times, conversion rates, and deal closures.</li>
<li><strong>5. Push Notification Alerts:</strong> Instant mobile alerts for new inquiries and automated follow-up reminders.</li>
</ul>

<h3>Execution</h3>
<ul>
<li><strong>Weeks 1–2:</strong> UX research and workflow wireframing.</li>
<li><strong>Weeks 3–4:</strong> Native iOS &amp; Android app development with Firebase, WhatsApp Business API routing, and integrated CRM.</li>
<li><strong>Weeks 5–6:</strong> Internal beta testing with the advisory team.</li>
<li><strong>Weeks 7–8:</strong> Full deployment, data migration, team training, and go-live.</li>
</ul>

<h3>Results / Impact</h3>
<ul>
<li><strong>3x faster lead response:</strong> Cut from 6+ hours to under 2 minutes on average.</li>
<li><strong>95% of inquiries</strong> receiving immediate automated acknowledgment.</li>
<li><strong>40% increase in consultation bookings</strong> via self-serve in-app scheduling.</li>
<li><strong>30% reduction in administrative time</strong> spent on follow-up calls and scheduling.</li>
<li><strong>15% increase in deal closure rate</strong>—paying for the app within its first month.</li>
</ul>

<h3>Conclusion</h3>
<p>By investing in a custom-branded mobile lead management app, FS Advisory gained enterprise-level lead nurturing and pipeline visibility without the bloat of traditional CRM systems.</p>
HTML,
            ],

            // 9. Dubai Prime Real Estate (PPC)
            [
                'replace_slug' => null,
                'title' => 'Driving Qualified Leads for Dubai Prime Real Estate, a Dubai Real Estate Firm',
                'slug' => 'dubai-prime-real-estate-ppc',
                'category' => 'ppc',
                'badge' => 'PPC',
                'client_name' => 'Dubai Prime Real Estate',
                'meta_title' => 'Dubai Real Estate PPC: 50% Lower Cost-Per-Lead',
                'meta_description' => 'See how PPC optimization cut cost-per-lead from AED 350 to AED 175 and generated 220% more qualified inquiries. Connect with our experts.',
                'excerpt' => 'How precision Google & Meta PPC management cut cost-per-lead by 50%, lifted qualified inquiries by 220%, and improved ROAS by 400%.',
                'tagline' => 'Improvement in ad spend efficiency',
                'percentage' => '400%',
                'hero_subtitle' => 'Cutting cost-per-lead from AED 350+ to AED 175 and generating 220% more qualified inquiries in Dubai.',
                'cta_title' => 'Looking for ad campaigns that turn clicks into real customers?',
                'cta_subtitle' => 'Connect with our PPC experts in Dubai to eliminate wasted ad spend and scale qualified leads.',
                'cta_button' => 'Connect With PPC Experts',
                'body' => <<<'HTML'
<h3>Client / Project Overview</h3>
<p>Dubai Prime Real Estate, a well-established brokerage with a portfolio spanning luxury villas, off-plan properties, and commercial spaces, needed a reliable stream of qualified property leads without wasting budget on low-intent clicks.</p>

<h3>Business Challenge</h3>
<p>Previous ad campaigns were spending over AED 40,000 monthly across Google and Meta Ads with a high cost-per-lead of AED 350+ and only 2–3% of leads converting into viewings—with no conversion tracking, A/B testing, or channel ROI visibility.</p>

<h3>Strategy / Solution</h3>
<p>Our PPC experts in Dubai rebuilt the campaign structure from the ground up:</p>
<ul>
<li><strong>Audience Targeting:</strong> Custom and lookalike audiences built around high-net-worth buyer profiles.</li>
<li><strong>High-Intent Keyword Research:</strong> Focused on transactional search terms like "buy villa Dubai" and "off-plan investment 2026".</li>
<li><strong>Compelling Ad Copy:</strong> Highlighted unique selling propositions, payment plans, and developer credentials.</li>
<li><strong>Optimized Landing Pages:</strong> Built dedicated lead-capture landing pages with minimal friction.</li>
</ul>

<h3>Execution</h3>
<p>We launched a phased Google Ads and Meta Ads strategy with continuous A/B testing of ad creatives and landing pages, real-time bid adjustments, full conversion tracking, and lead scoring (hot, warm, cold) to focus budget on the highest-converting segments.</p>

<h3>Results / Impact</h3>
<ul>
<li><strong>50% lower cost-per-lead</strong> within 3 months, dropping from AED 350+ to AED 175.</li>
<li><strong>220% increase in qualified inquiries</strong>, jumping from 45 to 145 per month.</li>
<li><strong>400% improvement in overall ad spend efficiency (ROAS)</strong>.</li>
<li><strong>Property viewings rose from 12 to 38 per month</strong> directly from the new PPC campaigns.</li>
<li><strong>6 closed deals worth over AED 25 million</strong> within the first quarter of the new strategy.</li>
</ul>

<h3>Conclusion</h3>
<p>By focusing on buyer intent and conversion quality over raw clicks, Dubai Prime Real Estate transformed its AED 40,000+ monthly PPC spend from a cost center into a predictable, high-value revenue engine.</p>
HTML,
            ],
        ];

        foreach ($cases as $idx => $c) {
            $detailSections = [
                'card' => [
                    'tagline' => $c['tagline'],
                    'percentage' => $c['percentage'],
                    'image' => 'cs_image.png',
                ],
                'hero' => [
                    'is_active' => true,
                    'badge' => $c['badge'],
                    'title' => $c['title'],
                    'subtitle' => $c['hero_subtitle'],
                ],
                'content' => [
                    'is_active' => true,
                    'image' => 'cs_image.png',
                    'body' => $c['body'],
                ],
                'cta' => [
                    'is_active' => true,
                    'title' => $c['cta_title'],
                    'subtitle' => $c['cta_subtitle'],
                    'button_text' => $c['cta_button'],
                    'button_link' => '/contact',
                ],
                'long_content' => [
                    'is_active' => false,
                    'content' => '',
                ],
                'faqs' => [
                    'is_active' => false,
                    'title' => 'Frequently Asked Questions',
                    'subtitle' => '',
                    'items' => [],
                ],
            ];

            $payload = [
                'title' => $c['title'],
                'project_title' => $c['title'],
                'slug' => $c['slug'],
                'badge' => $c['badge'],
                'category' => $c['category'],
                'client_name' => $c['client_name'],
                'excerpt' => $c['excerpt'],
                'featured_image' => 'cs_image.png',
                'hero_image' => 'cs_image.png',
                'content' => $c['body'],
                'meta_title' => $c['meta_title'],
                'meta_description' => $c['meta_description'],
                'detail_sections' => json_encode($detailSections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_published' => true,
                'sort_order' => $idx + 1,
                'updated_at' => $now,
            ];

            if (! empty($c['replace_slug'])) {
                $existingReplace = DB::table('case_studies')->where('slug', $c['replace_slug'])->first();
                if ($existingReplace) {
                    DB::table('case_studies')->where('id', $existingReplace->id)->update($payload);
                    continue;
                }
            }

            $existing = DB::table('case_studies')->where('slug', $c['slug'])->first();
            if ($existing) {
                DB::table('case_studies')->where('id', $existing->id)->update($payload);
            } else {
                $payload['created_at'] = $now;
                DB::table('case_studies')->insert($payload);
            }
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

