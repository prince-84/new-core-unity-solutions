# Core Unity Solutions - Laravel CMS & Frontend

This project contains both the **Dynamic Frontend** and the **Filament CMS Admin Panel** built with Laravel 12.

---

## 🚀 Overview

The frontend website and backend CMS have been consolidated into Laravel:
1. **Filament CMS (`/admin`)**: A full-featured admin dashboard where administrators can create, edit, publish, and order dynamic pages, hero sections, posts, and case studies.
2. **Dynamic Frontend (`/`)**: Blade templates styled with Tailwind CSS, Outfit and Plus Jakarta Sans typography, dark mode glassmorphism, responsive navigation, and interactive sections.
3. **Dynamic Routing (`/{slug}`)**: Any page created in the CMS is immediately rendered live on the frontend with custom hero banners, rich text content, and configurable feature blocks.
4. **Dynamic Header Navigation**: When creating or editing a page in the CMS, toggle **"Show in Header Navigation Menu"** and specify the **"Navbar Order"** — the page link will automatically appear in both desktop and mobile navigation bars.

---

## ⚡ Filament Admin Structured Navigation & Multi-Page Sections Architecture

The Filament CMS Admin Panel (`http://127.0.0.1:8000/admin`) navigation has been upgraded into a clean parent-child and modular architecture with a strict separation between **Page-Unique Sections** and **Global / Reusable Sections**:

### 1. Sidebar Navigation Structure
1. **Pages Management (`/admin/pages`)**:
   - Registered at the top of the sidebar.
   - Strictly manages **Page-Unique Sections** via embedded RelationManagers:
     - **Home Page Sections**:
       - `Hero Section`: Main headline, Subtitle, Description, CTA button, Earth globe, Global presence locations, Client logo ticker.
       - `Services Highlights`: Digital Marketing Services badge, Agency scaling headline, Websites & Branding, Growth Strategy link pills, Digital Marketing card.
       - `Core Strengths`: Our Core Strengths badge, Stand Out headline, 6 key agency strength points (01 to 06), right background pattern, and center 6-image marketing collage.
     - **About Page Sections**:
       - `About Us Hero Section`: Top badge ("About Us") with glowing ping indicator, and main heading ("From Dubai's best minds to a global powerhouse").
       - `About Intro Section`: Creative Bold intro heading, 2 narrative paragraphs, team meeting image, floating badge.
       - `What Drives Us Forward (Values)`: Narrative copy, red glowing indicator, interactive values/mission accordion.
       - `Industries We Serve`: 8 industry cards grid with icons, titles, and descriptions.

2. **Global / Reusable Sections Group** (Directly beneath `Pages Management`):
   - In accordance with the **Automatic Audit & Auto-Exclusion Rule**, any section that repeats on 2 or more pages across the website is strictly excluded from single-page section tables and grouped into `Global / Reusable Sections`:
     - **`Footer & Newsletter`** (Sort 1): Shared across every page via `layouts/app.blade.php` and `home.blade.php`.
     - **`Our Clients Logos`** (Sort 2): Shared across Home, About, Services, 17 service detail pages, and 7 industry detail pages (27 total pages).
     - **`Team Members`** (Sort 3): Shared across Home and About pages.
     - **`Testimonials`** (Sort 4): Shared across Home, Services, all 8 Case Study templates, and subservice pages.
     - **`Client Reviews (Marquee)`** (Sort 5): Infinite marquee reviews component.
     - **`Our Work Showcase`** (Sort 6): Featured case study cards and category filters shared across Home, Services, Portfolio, and Industries.
     - **`Blog Showcase Section`** (Sort 7): Industry insights showcase section shared across Home and Blog partials.

3. **Content & Portfolio Group**:
   - **`Case Studies`** (Sort 1): Agency portfolio case studies.
   - **`Blog Posts`** (Sort 2): Marketing articles and insights.

### 2. Dynamic Global Sync (Single Source of Truth)
- **Zero Redundancy**: When an administrator updates content in `Global / Reusable Sections > [Section Name]`, the change immediately reflects across every single page that renders the component (Home, About, Services, Case Studies, etc.) in a single click.
- **Centralized Blade Partials**:
  - `resources/views/partials/our_clients.blade.php`: Single source of truth for the client logo grid and worldwide globe card.
  - `resources/views/partials/team.blade.php`: Single source of truth for leadership and team profile cards.
  - `resources/views/partials/testimonial_light.blade.php`: Single source of truth for testimonial quote, author spokesperson avatar, and credentials.
  - `resources/views/partials/footer.blade.php`: Single source of truth for newsletter bar, contact directory, and footer links.

### 2. Main Navbar Pages Seeded (`PageSeeder`)
All 6 primary pages have been seeded into the MySQL `coreunity` database with full SEO metadata, banner copy, and navbar flags:
| # | Page Title | Slug / Route | Navbar Order | In Header Navbar | Published |
|---|---|---|---|---|---|
| 1 | **Home** | `/home` | 1 | Yes | Yes |
| 2 | **About** | `/about` | 2 | Yes | Yes |
| 3 | **Services** | `/services` | 3 | Yes | Yes |
| 4 | **Case Study** | `/case-study` | 4 | Yes | Yes |
| 5 | **Blog** | `/blog` | 5 | Yes | Yes |
| 6 | **Contact** | `/contact` | 6 | Yes | Yes |

### 3. Section 1: Hero Section CRUD (`/admin/hero-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/hero-sections/1/edit`
- **Form Schema**: Rich headline textarea, subtitle, description, CTA button text, CTA link URL, button icon image, featured image, earth globe image, country repeater, and logo ticker multi-image upload.
- **Seeder (`HeroSectionSeeder`)**: Seeds/updates record `id = 1` in `coreunity` MySQL database.
- **Model (`App\Models\HeroSection`)**: URL accessors (`button_icon_url`, `image_url`, `globe_image_url`, `logo_ticker_urls`) with smart `public_path()` fallback.

### 4. Section 2: Services Highlights CRUD (`/admin/services-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/services-sections/1/edit`
- **Database Schema (`services_sections`)**:
  - `mini_title`: Section pill badge (e.g. "Digital Marketing Services")
  - `main_title`: Main section heading (e.g. "How Our Agency Helps You Scale")
  - `card_1_icon`, `card_1_title`, `card_1_description`, `card_1_image`: Card 1 (Websites & Branding)
  - `card_2_bg_image`, `card_2_title_highlight`, `card_2_title_main`, `card_2_links`: Card 2 (Growth Strategy with dynamic link pills)
  - `card_3_icon`, `card_3_title`, `card_3_description`, `card_3_image`: Card 3 (Digital Marketing)
  - `is_active`: Visibility toggle
- **Seeder (`ServicesSectionSeeder`)**: Seeds/updates default values for record `id = 1` matching the frontend design.
- **Model (`App\Models\ServicesSection`)**: Automatically appends resolved asset URLs: `card_1_icon_url`, `card_1_image_url`, `card_2_bg_image_url`, `card_3_icon_url`, `card_3_image_url`.

### 5. Section 3: Core Strengths CRUD (`/admin/core-strengths-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/core-strengths-sections/1/edit`
- **Database Schema (`core_strengths_sections`)**:
  - `mini_title`: Section badge (e.g. "Our Core Strengths")
  - `main_title`: Main heading (e.g. "What Makes Our Digital Marketing Agency Stand Out?")
  - `bg_image`: Right-side background pattern image
  - `points`: JSON array of 6 key strength points (number badge, title, description)
  - `collage_image_1` to `collage_image_6`: Center column marketing collage images
  - `is_active`: Section display toggle
- **Seeder (`CoreStrengthsSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design.
- **Model (`App\Models\CoreStrengthsSection`)**: URL accessors for `bg_image_url` and `collage_image_1_url` through `collage_image_6_url` with smart `public_path()` fallback.

### 6. Section 4: Our Work CRUD (`/admin/our-work-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/our-work-sections/1/edit`
- **Database Schema (`our_work_sections`)**:
  - `mini_title`: Section badge (e.g. "OUR WORK")
  - `main_title`: Main heading (e.g. "10+ yrs of expertise in providing innovative solutions")
  - `categories`: JSON array of category filter pills (`label`, `url`)
  - `card_1_title`, `card_1_stat_number`, `card_1_stat_desc`, `card_1_button_text`, `card_1_button_link`, `card_1_image`, `card_1_bg_image`: Case Study Card 1 (Website Development)
  - `card_2_title`, `card_2_stat_number`, `card_2_stat_desc`, `card_2_button_text`, `card_2_button_link`, `card_2_image`, `card_2_bg_image`: Case Study Card 2 (Mobile Development)
  - `is_active`: Section display toggle
- **Seeder (`OurWorkSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design.
- **Model (`App\Models\OurWorkSection`)**: URL accessors for `card_1_image_url`, `card_1_bg_image_url`, `card_2_image_url`, `card_2_bg_image_url` with smart `public_path()` fallback.

### 7. Section 5: Our Clients CRUD (`/admin/our-clients-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/our-clients-sections/1/edit`
- **Database Schema (`our_clients_sections`)**:
  - `mini_title`: Section badge (e.g. "Our Clients")
  - `main_title`: Main heading (e.g. "5-Star Rated, Works with CoreUnity Solutions")
  - `bg_image`: Background pattern grid image
  - `client_logos`: Multi-file upload / array of partner brand logos
  - `globe_image`: Globe / feature icon image
  - `globe_text`: Worldwide clients description text
  - `is_active`: Section display toggle
- **Seeder (`OurClientsSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design.
- **Model (`App\Models\OurClientsSection`)**: URL accessors for `bg_image_url`, `globe_image_url`, and `resolved_client_logos` with smart `public_path()` fallback.

### 8. Section 6: Passionate Team CRUD (`/admin/team-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/team-sections/1/edit`
- **Database Schema (`team_sections`)**:
  - `mini_title`: Section badge (e.g. "Our Passionate Team")
  - `main_title`: Main heading (e.g. "The Brilliant Minds Behind Our Success")
  - `badge_logo`: Corner agency logo badge overlaid on member portraits
  - `members`: Repeater JSON array of team members (`name`, `role`, `image`)
  - `is_active`: Section display toggle
- **Seeder (`TeamSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design with exact original images (`farazbhai_image.png`, `osama_image.png`, `babar_image.png`, `jawed_image.png`).
- **Model (`App\Models\TeamSection`)**: URL accessors for `badge_logo_url` and `resolved_members` with distinct Port 3000 original image mappings (`farazbhai_image.png`, `osama_image.png`, `babar_image.png`, `jawed_image.png`) and full CMS dynamic file upload support.

### 9. Section 7: Testimonials CRUD (`/admin/testimonial-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/testimonial-sections/1/edit`
- **Database Schema (`testimonial_sections`)**:
  - `mini_title`: Section badge (e.g. "Our Clients")
  - `main_title`: Main heading (e.g. "Amazing Software Services")
  - `review_text`: Full quote testimonial review narrative
  - `author_name`: Client spokesperson name (e.g. "Alex Hales")
  - `author_role`: Client spokesperson title (e.g. "Managing Partner")
  - `author_image`: Client spokesperson portrait image upload
  - `is_active`: Section display toggle
- **Seeder (`TestimonialSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design.
- **Model (`App\Models\TestimonialSection`)**: URL accessors for `author_image_url` with smart `public_path()` fallback.

### 10. Section 8: Our Blog CRUD (`/admin/blog-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/blog-sections/1/edit`
- **Database Schema (`blog_sections`)**:
  - `mini_title`: Section badge (e.g. "Our Blog")
  - `main_title`: Main heading (e.g. "What's going on in the\nindustry?")
  - `overlay_text`: Hover button label inside the circular overlay (e.g. "View Full\nBlog")
  - `date_icon`: Custom date meta icon upload (default: `calendar_image.png`)
  - `category_icon`: Custom category meta icon upload (default: `file_image.png`)
  - `posts`: JSON repeater array of featured blog articles (`title`, `category`, `date`, `slug`, `excerpt`, `image`)
  - `is_active`: Section display toggle
- **Seeder (`BlogSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design with 3 featured industry articles.
- **Model (`App\Models\BlogSection`)**: URL accessors for `date_icon_url`, `category_icon_url`, and `resolved_cards` with full CMS image upload support and slug link routing.

### 11. Section 9: Client Reviews CRUD (`/admin/client-reviews-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/client-reviews-sections/1/edit`
- **Database Schema (`client_reviews_sections`)**:
  - `mini_title`: Section badge (e.g. "Client Testimonials")
  - `main_title`: Main heading (e.g. "Loved by your best customers")
  - `description`: Subtitle narrative text
  - `bg_image`: Background ambient texture upload (default: `white_bg.png`)
  - `reviews`: JSON repeater array of client testimonial cards (`service`, `name`, `role`, `rating`, `review`)
  - `is_active`: Section display toggle
- **Seeder (`ClientReviewsSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design with 8 verified client reviews.
- **Model (`App\Models\ClientReviewsSection`)**: URL accessors for `bg_image_url` and `resolved_reviews` with rating numbers and avatar initials fallback.

### 12. Section 10: Footer & Newsletter CRUD (`/admin/footer-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/footer-sections/1/edit`
- **Database Schema (`footer_sections`)**:
  - `newsletter_title`, `newsletter_subtitle`, `newsletter_button_text`, `newsletter_is_active`: Red banner newsletter subscription block
  - `logo`, `address`, `email`, `phone`: Agency brand identity and Dubai physical contact information
  - `facebook_url`, `instagram_url`, `youtube_url`, `linkedin_url`, `tiktok_url`: Social media channels
  - `col_2_title`, `col_2_links`: Smart Technology Solutions directory navigation links
  - `col_3_title`, `col_3_links`: Digital Growth & Marketing directory navigation links
  - `col_4_title`, `col_4_links`: Industry directory navigation links
  - `copyright_text`, `privacy_policy_url`, `terms_conditions_url`: Bottom bar legal copyright and policy URLs
  - `is_active`: Global footer display toggle
- **Seeder (`FooterSectionSeeder`)**: Seeds/updates default record `id = 1` matching the frontend design.
- **Model (`App\Models\FooterSection`)**: URL accessors for `logo_url`, `resolved_col_2_links`, `resolved_col_3_links`, `resolved_col_4_links` with smart fallback.

### 13. Zero-Hardcoding Frontend Live Parity (Port 8000)
- [`HomeController.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Http/Controllers/HomeController.php): Queries `HeroSection`, `ServicesSection`, `CoreStrengthsSection`, `OurWorkSection`, `OurClientsSection`, `TeamSection`, `TestimonialSection`, `BlogSection`, `ClientReviewsSection`, and `FooterSection` from MySQL `coreunity` and passes all 10 section records to `home.blade.php`.
- [`home.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/home.blade.php) & [`partials/footer.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/partials/footer.blade.php):
  - **Section 1 (Hero)**: Live headline `{!! $hero?->title !!}`, subtitle, description, CTA button text & icon, globe, global presence loop, logo ticker loop.
  - **Section 2 (Services Highlights)**: Live pill badge `{{ $servicesSection?->mini_title }}`, headline, Card 1 icon & copy, Card 2 highlight & links loop, Card 3 icon & copy.
  - **Section 3 (Core Strengths)**: Live pill badge `{{ $coreStrengths?->mini_title }}`, headline `{{ $coreStrengths?->main_title }}`, points `$p1` to `$p6` dynamic loop, 6 collage images, and active toggle condition.
  - **Section 4 (Our Work)**: Live pill badge `{{ $ourWork?->mini_title }}`, headline `{{ $ourWork?->main_title }}`, categories `$workCategories` loop, Card 1 & Card 2 titles, stat numbers, descriptions, CTA buttons, mockup images, background textures, and active toggle condition.
  - **Section 5 (Our Clients)**: Live pill badge `{{ $ourClients?->mini_title }}`, headline `{!! nl2br(e($ourClients?->main_title)) !!}`, dynamic `$logosList` loop, background grid pattern, globe image, globe text, and active toggle condition.
  - **Section 6 (Passionate Team)**: Live pill badge `{{ $teamSection?->mini_title }}`, headline `{!! nl2br(e($teamSection?->main_title)) !!}`, dynamic `$teamMembers` loop (names, roles, portrait images), overlay badge logo, and active toggle condition.
  - **Section 7 (Testimonials)**: Live pill badge `{{ $testimonialSection?->mini_title }}`, headline `{!! nl2br(e($testimonialSection?->main_title)) !!}`, dynamic `{!! nl2br(e($testimonialSection?->review_text)) !!}`, client author name, role, portrait image, and active toggle condition.
  - **Section 8 (Our Blog)**: Live pill badge `{{ $blogSection?->mini_title }}`, headline `{!! nl2br(e($blogSection?->main_title)) !!}`, dynamic `$blogSection->resolved_cards` loop (article title, date with dynamic icon, category with dynamic icon, excerpt, destination link, cover image with dynamic upload support), circular hover button label, and active toggle condition.
  - **Section 9 (Client Reviews)**: Live pill badge `{{ $clientReviewsSection?->mini_title }}`, headline `{{ $clientReviewsSection?->main_title }}`, description `{{ $clientReviewsSection?->description }}`, dynamic background texture `{{ $clientReviewsSection?->bg_image_url }}`, infinite continuous marquee cards loop (`$clientReviewsSection->resolved_reviews`), dynamic service tags, star ratings, quotes, names, roles, and active toggle condition.
  - **Section 10 (Footer & Newsletter)**: Live newsletter bar headline `{{ $footer->newsletter_title }}`, subtitle `{{ $footer->newsletter_subtitle }}`, CTA button text `{{ $footer->newsletter_button_text }}`, dynamic logo `{{ $footer->logo_url }}`, Dubai address, phone, email, social links (Facebook, Instagram, YouTube, LinkedIn, TikTok), dynamic columns 2, 3, 4 links loops, copyright text, privacy and terms URLs.

---

## 🏛️ About Us Page Modular CMS Architecture (`/about`)

Following the exact modular sections paradigm established for the Home Page, the About Us page (`/about`) has been converted into a modular CMS architecture:

### 1. Navigation Flow (No Extra Sidebar Groups)
- **Flow**: `Pages Management > Pages > Edit About Us > About Page Sections Table`
- Clicking **"Manage Sections"** on the **About Us** page row directly opens `/admin/pages/2/edit` where the **About Page Sections** RelationManager table is displayed.
- The RelationManager displays each section's order, name, feature overview, active state, and a direct **"Edit Section"** action button.
- All section resources have `protected static bool $shouldRegisterNavigation = false;` to keep the left sidebar clean and focused.

### 2. Section 1: About Us Hero Section CRUD (`/admin/about-hero-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/about-hero-sections/1/edit`
- **Database Schema (`about_hero_sections`)**:
  - `mini_title`: Top badge title (Default: `'About Us'`)
  - `main_title`: Main section headline (Default: `"From Dubai's best minds to\na global powerhouse"`)
  - `is_active`: Section display toggle
- **Seeder (`AboutHeroSectionSeeder`)**: Seeds/updates default record `id = 1` in `coreunity` MySQL database.
- **Model (`App\Models\AboutHeroSection`)**: Model with boolean cast for `is_active`.
- **Frontend Integration (`about.blade.php`)**: Top hero section (`<main class="h-[600px] ...">`) dynamically renders `{!! nl2br(e($hero->main_title)) !!}` and `{{ $hero->mini_title }}` with active toggle condition.

### 3. Section 2: About Intro Section CRUD (`/admin/about-intro-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/about-intro-sections/1/edit`
- **Database Schema (`about_intro_sections`)**:
  - `title_prefix`: Headline prefix (Default: `'We are a'`)
  - `title_highlight`: Highlighted red text (Default: `'Creative Bold'`)
  - `title_suffix`: Headline suffix (Default: `'Digital Agency based In UAE'`)
  - `paragraph_1`: First narrative paragraph with rich formatting / HTML support
  - `paragraph_2`: Second narrative paragraph explaining global expansion and emerging tech
  - `main_image`: Team meeting photo upload (Default fallback: `image.png`)
  - `floating_bg_image`: Floating badge background texture upload (Default fallback: `Rectangle.png`)
  - `floating_logo`: Floating brand logo upload (Default fallback: `logo1.png`)
  - `is_active`: Section display toggle
- **Seeder (`AboutIntroSectionSeeder`)**: Seeds/updates default record `id = 1` in `coreunity` MySQL database.
- **Model (`App\Models\AboutIntroSection`)**: Includes `main_image_url`, `floating_bg_image_url`, and `floating_logo_url` URL accessors.
- **Frontend Integration (`about.blade.php`)**: Section 2 (`<section class="bg-white text-black ...">`) dynamically renders title parts, formatted paragraphs, meeting image, and floating logo overlay with active toggle condition.

### 4. Section 3: What Drives Us Forward CRUD (`/admin/about-values-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/about-values-sections/1/edit`
- **Database Schema (`about_values_sections`)**:
  - `headline`: Main section heading supporting linebreaks (Default: `"What Drives Us\nForward"`)
  - `bg_image`: Background pattern overlay file upload (Default: `bg_image.png`)
  - `arrow_icon`: Collapsible accordion chevron icon upload (Default: `arrow.png`)
  - `items`: JSON repeater for accordion entries (title, description), reorderable and expandable.
  - `is_active`: Section display toggle
- **Seeder (`AboutValuesSectionSeeder`)**: Seeds/updates default record `id = 1` with 3 core pillars (Our Mission, Our Vision, Our Values).
- **Model (`App\Models\AboutValuesSection`)**: Includes `bg_image_url`, `arrow_icon_url`, and `resolved_items` attribute accessors.
- **Frontend Integration (`about.blade.php`)**: Section 3 renders dynamic headline `{!! nl2br(e($values->headline)) !!}`, left background texture `bg_image.png`, bottom red radial glow, and interactive accordion items loop with butter-smooth expand/collapse animation.

### 5. Section 4: Industries We Serve CRUD (`/admin/about-industries-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/about-industries-sections/1/edit`
- **Database Schema (`about_industries_sections`)**:
  - `badge_text`: Section pill label (Default: `'Serving Diverse Sectors Across the UAE'`)
  - `main_title`: Main section heading (Default: `'Industries We Serve'`)
  - `bg_image`: Subtle background texture upload (Default: `white_bg.png`)
  - `items`: JSON repeater for 8 industry cards (title, description, icon filename/asset)
  - `is_active`: Section display toggle
- **Seeder (`AboutIndustriesSectionSeeder`)**: Seeds/updates default record `id = 1` with 8 industry cards: Real Estate, Retail & eCommerce, Healthcare & Wellness, Food & Beverage, Tech Startups, Education, Hospitality & Tourism, and Restaurant.
- **Model (`App\Models\AboutIndustriesSection`)**: Includes `bg_image_url` and `resolved_items` with smart asset URL resolution for icons.
- **Frontend Integration (`about.blade.php`)**: Section 4 renders dynamic badge label, main title, subtle background texture, and an 8-card responsive grid featuring 3D double-square badge icons (`redbg.png` + `blackbg.png`), industry titles, and descriptions.

---

## 🛠️ Services Page Modular CMS Architecture (`/services`)

Following the modular sections paradigm established for Home and About pages, the Services page (`/services`) has been fully converted into a dynamic CMS architecture:

### 1. Navigation Flow (No Extra Sidebar Groups)
- **Flow**: `Pages Management > Pages > Edit Services > Services Page Sections Table`
- In accordance with the **Automatic Audit & Auto-Exclusion Rule**, repeating sections (`Our Clients`, `Testimonials`, `Footer`) are strictly excluded from single-page section tables and dynamically linked to `Global / Reusable Sections`.
- Only page-unique sections reside in `ServicesPageSection` (managed via `ServicesPageSectionsRelationManager`).
- Clicking **"Edit Section"** on any row directly navigates to that section's dedicated Filament edit form.
- All section resources have `protected static bool $shouldRegisterNavigation = false;` to keep the sidebar uncluttered.

### 2. Section 1: Services Hero Section CRUD (`/admin/services-hero-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/services-hero-sections/1/edit`
- **Database Schema (`services_hero_sections`)**:
  - `mini_title`: Top badge title (Default: `'Services We Offer'`)
  - `main_title`: Main section headline (Default: `"From Dubai's best minds to\na global powerhouse"`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\ServicesHeroSection`
- **Seeder**: `ServicesHeroSectionSeeder`

### 3. Section 2: What We Offer (Services List) CRUD (`/admin/services-list-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/services-list-sections/1/edit`
- **Database Schema (`services_list_sections`)**:
  - `mini_title`: Pill badge label (Default: `'What We Offer'`)
  - `main_title`: Section headline (Default: `"Save time and grow your business\nwith our expert solutions"`)
  - `services`: JSON repeater for service cards (`num`, `title`, `desc`, `href`)
  - `button_text`: Bottom button label (Default: `'View all services'`)
  - `button_url`: Target URL (Default: `'/services/all'`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\ServicesListSection` (with `getResolvedServicesAttribute()`)
- **Seeder**: `ServicesListSectionSeeder`

### 4. Section 3: Industries We Serve & CTA Banner CRUD (`/admin/services-industries-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/services-industries-sections/1/edit`
- **Database Schema (`services_industries_sections`)**:
  - `mini_title`: Pill badge label (Default: `'Serving Diverse Sectors Across the UAE'`)
  - `main_title`: Section headline (Default: `'Industries We Serve'`)
  - `industries`: JSON repeater for 8 industry cards (`title`, `desc`, `icon`, `link`)
  - `cta_title`: Red banner headline (Default: `'Ready to grow your brand?'`)
  - `cta_subtitle`: Red banner subtitle (Default: `"Let's build a strategy that delivers real results."`)
  - `cta_button_text`: Red banner button text (Default: `'Connect with us'`)
  - `cta_button_url`: Red banner button URL (Default: `'/contact'`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\ServicesIndustriesSection` (with `getResolvedIndustriesAttribute()` & smart asset path resolver)
- **Seeder**: `ServicesIndustriesSectionSeeder`

### 5. Section 4: Experience Growth with Leading SMM (Stats) CRUD (`/admin/services-smm-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/services-smm-sections/1/edit`
- **Database Schema (`services_smm_sections`)**:
  - `main_title`: Section headline (Default: `"Experience Growth\nwith Leading SMM"`)
  - `description`: Narrative copy
  - `stats`: JSON repeater for 4 performance metrics (`stat_number`, `stat_label`, `is_highlighted`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\ServicesSmmSection` (with `getResolvedStatsAttribute()`)
- **Seeder**: `ServicesSmmSectionSeeder`

### 6. Zero Hardcoding Dynamic Blade Integration
- [`pages/services.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/services.blade.php) renders 100% dynamically from database models passed by `PageController`:
  - Hero badge and heading from `$servicesHero`
  - Services list cards, interactive hover transitions, and catalog button from `$servicesList`
  - Client logos from global partial `@include('partials.our_clients')`
  - Industries cards and CTA banner from `$servicesIndustries`
  - SMM heading, narrative copy, and 4 metric cards from `$servicesSmm`
  - Testimonial from global partial `@include('partials.testimonial_light')`

---

## 💼 Case Study Page Modular CMS Architecture (`/case-study` & `/portfolio`)

Following the modular sections paradigm and the **Multiple/Repeating Section Auto-Exclusion Rule**:

### 1. Navigation Flow & Single Source of Truth
- **Flow**: `Pages Management > Pages > Edit Case Study > Case Study Page Sections Table`
- URL: `http://127.0.0.1:8000/admin/pages/4/edit`
- **Multiple Section Exclusion Rule**:
  - `Our Work Showcase` (`OurWorkSection`) is a multi-page repeating component (shared across Home, Portfolio, and Services).
  - As instructed, it is strictly excluded from the single-page sections table and remains centrally managed under `Global / Reusable Sections > Our Work Showcase`.
  - Only the page-unique section (`Case Studies Hero Section`) resides in `CaseStudyPageSection`.
- Clicking **"Edit Section"** directly opens `/admin/case-study-hero-sections/1/edit`.
- Section resource has `protected static bool $shouldRegisterNavigation = false;` to maintain a clean left sidebar.

### 2. Section 1: Case Studies Hero Section CRUD (`/admin/case-study-hero-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/case-study-hero-sections/1/edit`
- **Database Schema (`case_study_hero_sections`)**:
  - `mini_title`: Top badge title (Default: `'Case Studies'`)
  - `main_title`: Main section headline (Default: `"Stories of strategy,\ncreativity, and measurable impact."`)
  - `description`: Sub-description / intro paragraph (Default: `"Real brands, real challenges, real transformations. Explore how we help teams grow with design, data, and intelligent marketing."`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\CaseStudyHeroSection`
- **Seeder**: `CaseStudyHeroSectionSeeder`

### 3. Zero-Hardcoding Frontend Integration
- **Blade Views**: [`pages/portfolio.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/portfolio.blade.php) and [`pages/case-study.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/case-study.blade.php):
  - Section 1 (Hero): Dynamically renders `{!! nl2br(e($caseStudyHero->main_title)) !!}`, badge `{{ $caseStudyHero->mini_title }}`, and description `{!! nl2br(e($caseStudyHero->description)) !!}` with active condition toggle.
  - Section 2 (Our Work Showcase): Dynamically renders via global reusable partial `@include('partials.our_work', ['maxRows' => 4])`.
- **Controller**: `PageController.php` provides automatic data binding for both `/case-study` and `/portfolio` slugs.

---

## 📰 Blog Page Modular CMS Architecture (`/blog`)

Following the modular sections paradigm and the **Multiple/Repeating Section Auto-Exclusion Rule**:

### 1. Navigation Flow & Single Source of Truth
- **Flow**: `Pages Management > Pages > Edit Blog > Blog Page Sections Table`
- URL: `http://127.0.0.1:8000/admin/pages/5/edit`
- **Multiple Section Exclusion Rule**:
  - `Blog Showcase Section` (`BlogSection`) is a multi-page repeating component (shared across Home and Blog pages).
  - As instructed, it is strictly excluded from the single-page sections table and remains centrally managed under `Global / Reusable Sections > Blog Showcase Section`.
  - Individual blog articles are managed under `Content & Portfolio > Blog Posts`.
  - Only the page-unique section (`Blog Hero Section`) resides in `BlogPageSection`.
- Clicking **"Edit Section"** directly opens `/admin/blog-hero-sections/1/edit`.
- Section resource has `protected static bool $shouldRegisterNavigation = false;` to maintain a clean left sidebar.

### 2. Section 1: Blog Hero Section CRUD (`/admin/blog-hero-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/blog-hero-sections/1/edit`
- **Database Schema (`blog_hero_sections`)**:
  - `mini_title`: Top badge title (Default: `'Our Blogs'`)
  - `main_title`: Main section headline (Default: `"Stories of strategy,\ncreativity, and measurable impact."`)
  - `description`: Sub-description / intro paragraph (Default: `"Real brands, real challenges, real transformations. Explore how we help teams grow with design, data, and intelligent marketing."`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\BlogHeroSection`
- **Seeder**: `BlogHeroSectionSeeder`

### 3. Zero-Hardcoding Frontend Integration & Real-Time Global Sync
- **Shared Partial Component** ([`partials/blog_section.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/partials/blog_section.blade.php)):
  - Centralized single source of truth for the Blog Showcase Section across the entire application.
  - Dynamically renders `$blogSection->mini_title`, `$blogSection->main_title`, hover overlay button label, custom calendar/file icons, and the full `$blogSection->resolved_cards` repeater.
- **Blade Views Integration**:
  - Home Page ([`home.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/home.blade.php)): Replaced duplicate inlined markup with `@include('partials.blog_section', ['blogSection' => $blogSection])`.
  - Blog Page ([`pages/blog.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/blog.blade.php)): Renders Section 1 Hero followed by `@include('partials.blog_section', ['blogSection' => $blogSection])`.
- **Controllers Alignment**:
  - `HomeController.php`: Queries `$blogSection = BlogSection::where('is_active', true)->latest('updated_at')->first() ...` and passes it to `home.blade.php`.
  - `PageController.php`: Queries `$blogSection` and passes it to `pages.blog.blade.php`.
- **Synchronized Parity**:
  - Both Home (`/`) and Blog (`/blog`) render the exact same cards without discrepancy.
  - Updating `Global / Reusable Sections > Blog Showcase Section` in the Filament sidebar (`/admin/blog-sections/1/edit`) updates both pages simultaneously.

---

## 📞 Contact Page Modular CMS Architecture (`/contact`)

Following the modular sections paradigm and the **Multiple/Repeating Section Auto-Exclusion Rule**:

### 1. Navigation Flow & Single Source of Truth
- **Flow**: `Pages Management > Pages > Edit Contact > Contact Page Sections Table`
- URL: `http://127.0.0.1:8000/admin/pages/6/edit`
- **Multiple Section Exclusion Rule**:
  - Multi-page repeating elements (Navbar, Footer, consultation modals) are excluded from the single-page sections table.
  - As instructed, only sections unique to the Contact page are managed here.
- Clicking **"Edit Section"** directly opens the corresponding section's edit form.
- Section resources have `protected static bool $shouldRegisterNavigation = false;` to maintain a clean left sidebar without redundant entries.

### 2. Section 1: Contact Hero Section CRUD (`/admin/contact-hero-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/contact-hero-sections/1/edit`
- **Database Schema (`contact_hero_sections`)**:
  - `mini_title`: Top badge title (Default: `'Contact Us'`)
  - `main_title`: Main section headline (Default: `"Lets get in touch and build something great together"`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\ContactHeroSection`
- **Seeder**: `ContactHeroSectionSeeder`

### 3. Section 2: Contact Details & Form Section CRUD (`/admin/contact-details-sections`)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/contact-details-sections/1/edit`
- **Database Schema (`contact_details_sections`)**:
  - `title`: Section headline (Default: `'Get with us'`)
  - `description`: Narrative copy / intro text
  - `phone`: Customer contact phone (Default: `'+971 50 555 9646'`)
  - `email`: Customer support email (Default: `'contact@coreunitysolutions.com'`)
  - `address`: Physical office location (Default: `'Churchill Tower, Business Bay, Dubai, UAE'`)
  - `form_button_text`: Submit button label (Default: `'Submit Message'`)
  - `is_active`: Section display toggle
- **Model**: `App\Models\ContactDetailsSection`
- **Seeder**: `ContactDetailsSectionSeeder`

### 4. Zero-Hardcoding Frontend Integration
- **Blade View**: [`pages/contact.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/contact.blade.php):
  - Section 1 (Hero): Dynamically renders `{!! nl2br(e($contactHero->main_title)) !!}` and badge `{{ $contactHero->mini_title }}` with active condition toggle.
  - Section 2 (Details & Form): Dynamically renders headline, narrative description, interactive phone/email cards, office address, and submit button label from `$contactDetails`.
  - AJAX Lead Submission: Directly submits inquiries to `lead.submit` with immediate feedback and spinner state.
- **Controller**: `PageController.php` provides automatic data binding for `$contactHero` and `$contactDetails` when routing `/contact`.

---

## 🚀 100% Dynamic Detail Pages Architecture (Portfolio & Dynamic Content)

A completely unified, dynamic architecture has been implemented for all detail pages across the website (Services, Case Studies, and Blogs) with zero hardcoding.

### 1. 📂 Filament Admin Sidebar (`Portfolio & Dynamic Content`)
Located right beneath `Pages Management`, this navigation group provides central control over all individual dynamic items:
- **Services** (`/admin/services`): Full CRUD for all 16 digital services with dynamic hero, highlights, stats, FAQs, and media galleries.
- **Case Studies** (`/admin/case-studies`): Full CRUD for client case studies with project challenge, solution, quantifiable results, highlights, and gallery mockups.
- **Blogs** (`/admin/posts`): Full CRUD for in-depth articles, tutorials, and insights with author, category, key takeaways, stats, and FAQs.

### 2. 🗄️ Database Tables & Schema

#### A. Services Table (`services`)
- `title`: Service title (e.g. `Web Development & Engineering`)
- `slug`: Unique endpoint slug (e.g. `web-development`)
- `badge`: Pill badge (Default: `Your Digital Partner`)
- `category`: Service domain (e.g. `Engineering`, `Marketing`, `Design`)
- `client_info`: Target audience / client profile
- `excerpt`: Hero subheading / brief summary
- `featured_image` & `hero_banner`: Featured visual assets
- `content`: Full rich text body editor
- `highlights`: JSON repeater (`icon`, `title`, `description`)
- `stats`: JSON repeater (`number`, `label`)
- `faqs`: JSON repeater (`question`, `answer`)
- `gallery`: JSON array of media attachments
- `meta_title`, `meta_description`, `og_image`: Full SEO metadata suite
- `is_published`: Visibility toggle
- `sort_order`: Ordering integer

#### B. Case Studies Table (`case_studies`)
- Enhanced with complete dynamic attributes: `title`, `project_title`, `slug`, `badge`, `category`, `client_name`, `excerpt`, `featured_image`, `hero_image`, `challenge_text`, `solution_text`, `content`, `metrics`, `highlights`, `stats`, `faqs`, `gallery`, `meta_title`, `meta_description`, `og_image`, `is_published`, `sort_order`.

#### C. Blog Posts Table (`posts`)
- Enhanced with complete dynamic attributes: `user_id`, `title`, `slug`, `badge`, `category`, `author_name`, `excerpt`, `featured_image`, `hero_banner`, `content`, `status`, `highlights`, `stats`, `faqs`, `gallery`, `meta_title`, `meta_description`, `og_image`, `is_published`, `sort_order`, `published_at`.

### 3. 🌐 Dynamic Routes & Zero-Hardcoded Blade Templates

| Page Type | Dynamic Route | Legacy Route Fallback | Dynamic Blade View |
| :--- | :--- | :--- | :--- |
| **Services Detail** | `/services/{slug}` | `/services/{subservice}` | [`pages/service-detail.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/service-detail.blade.php) |
| **Case Studies Detail** | `/case-studies/{slug}` | `/case-study/{slug}` & `/{slug}` | [`pages/case-study-detail.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/case-study-detail.blade.php) |
| **Blog Articles Detail** | `/blogs/{slug}` | `/blog/{slug}` | [`pages/blog-detail.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/blog-detail.blade.php) |

### 4. 🛡️ Graceful UI Conditionals
- Every block (Highlights, Stats, FAQs/Accordions, Gallery, Rich Content) is protected with `@if(!empty(...))` conditionals. If an item does not have FAQs or Gallery images attached, no empty white spaces, broken tags, or empty containers are rendered.

---

## 🛠️ Key Changes & Implementation Summary

### 1. Database & Migrations
- Added migration `add_cms_fields_to_pages_table`:
  - `title`: Page title
  - `slug`: Unique URL slug (e.g. `about`, `careers`, `our-approach`)
  - `hero_badge`: Top pill badge (e.g. "DIGITAL AGENCY", "GLOBAL EXPANSION")
  - `hero_headline`: Main banner heading
  - `hero_subheadline`: Sub-headline or introductory summary
  - `hero_cta_text` & `hero_cta_url`: Action button configuration
  - `hero_image`: Custom uploaded hero banner image
  - `content`: Full rich text / HTML content
  - `sections`: Flexible repeater JSON schema for adding feature blocks (badge, title, description, image, button text & URL)
  - `global_presence`: Array of global office locations
  - `meta_title` & `meta_description`: SEO metadata tags
  - `show_in_navbar`: Boolean flag to automatically display page in header navigation
  - `navbar_order`: Sorting integer for header navigation
  - `is_published`: Publishing toggle

### 2. Filament CMS Page Builder (`PageForm` & `PagesTable`)
- **PageForm**:
  - **General Information**: Title, Slug, Show in Navbar toggle, Navbar Order, Published toggle.
  - **Hero Banner**: Badge, Headline, Subheadline, CTA Button Text, CTA Button URL, Hero Image file upload.
  - **Page Content**: Rich text editor for body content + Dynamic Sections Repeater (blocks with headings, body copy, images, and links).
  - **SEO & Meta Information**: Meta Title and Description.
- **PagesTable**:
  - Displays Title, URL Slug badge, Headline preview, "In Navbar" boolean status, Navbar Order, Published status, and Updated timestamp.

### 3. Frontend Blade Architecture
- **`resources/views/layouts/app.blade.php`**: Master layout with SEO tags, Tailwind CSS styling, Google fonts, Flash alerts, and "Speak to an Expert" consultation modal.
- **`resources/views/partials/navbar.blade.php`**: Header navigation matching Core Unity brand style, with active route highlighting, mobile drawer, and dynamic menu items queried from published CMS pages where `show_in_navbar = true`.
- **`resources/views/partials/footer.blade.php`**: Newsletter subscription bar, Core Unity branding, quick links, services directory, and contact details.
- **`resources/views/pages/dynamic.blade.php`**: Universal dynamic page renderer displaying the CMS hero banner, rich text, alternating dynamic feature blocks, global presence bar, and bottom consultation CTA banner.
- **`resources/views/pages/about.blade.php`**: Converted high-fidelity About Us page from Next.js into Blade, featuring the Dubai agency story, interactive accordion (Mission, Vision, Values), UAE industries grid, and leadership team.
- **`resources/views/home.blade.php`**: Updated with dynamic navbar and expert modal integration.

### 4. Routing & Controllers
- **`PageController.php`**:
  - `show($slug)`: Dispatches dynamic pages. If a dedicated blade view exists (e.g. `pages.about`), it renders it with `$page`; otherwise renders `pages.dynamic`.
  - `submitLead(Request $request)`: Validates and processes consultation requests.
  - `subscribeNewsletter(Request $request)`: Validates newsletter subscriptions.
- **`routes/web.php`**:
  - `/` -> `HomeController@index`
  - `/lead` -> `PageController@submitLead`
  - `/newsletter` -> `PageController@subscribeNewsletter`
  - `/{slug}` -> `PageController@show`

### 5. Static Assets
- Synchronized all 112 visual assets, logos, and illustrations from frontend into `backend/public/`.
- Created storage symlink via `php artisan storage:link`.

---

## 💻 How to Run

### Option 1: 1-Click Batch Runner (Easiest)
Simply double click or run:
```bash
run_server.bat
```
or from the root folder:
```bash
..\run_backend.bat
```

### Option 2: Terminal Command
```bash
cd backend
php artisan serve
```

> [!TIP]
> **Agar terminal me `php` recognize na ho:**
> `C:\xampp\php` ko permanent Windows Environment PATH me register kar diya gaya hai aur Composer ke files bhi wahan sync kar diye gaye hain.
> Jo terminal pehle se khula tha usme purana PATH cache hota hai. Sirf **New Terminal** open karein (Ctrl + Shift + \`), aur `php -v` & `composer --version` smoothly kaam karenge!

### Step 2: Open in Browser
- **Frontend Website**: `http://127.0.0.1:8000`
- **About Page**: `http://127.0.0.1:8000/about`
- **Services Catalog**: `http://127.0.0.1:8000/services`
- **All 16 Service Detail Pages**:
  - `http://127.0.0.1:8000/services/web-development`
  - `http://127.0.0.1:8000/services/ui-ux-design`
  - `http://127.0.0.1:8000/services/ecommerce-web-development`
  - `http://127.0.0.1:8000/services/mobile-app-development`
  - `http://127.0.0.1:8000/services/artificial-intelligence`
  - `http://127.0.0.1:8000/services/chatbot-development`
  - `http://127.0.0.1:8000/services/virtual-reality-development`
  - `http://127.0.0.1:8000/services/augmented-reality-development`
  - `http://127.0.0.1:8000/services/digital-marketing`
  - `http://127.0.0.1:8000/services/search-engine-optimization`
  - `http://127.0.0.1:8000/services/generative-engine-optimization`
  - `http://127.0.0.1:8000/services/pay-per-click-advertising`
  - `http://127.0.0.1:8000/services/social-media-marketing`
  - `http://127.0.0.1:8000/services/influencer-marketing`
  - `http://127.0.0.1:8000/services/branding-and-creative-design`
  - `http://127.0.0.1:8000/services/ai-development-company`
- **All 7 Industry Pages**:
  - `http://127.0.0.1:8000/industries/real-estate`
  - `http://127.0.0.1:8000/industries/government`
  - `http://127.0.0.1:8000/industries/healthcare`
  - `http://127.0.0.1:8000/industries/education`
  - `http://127.0.0.1:8000/industries/hospitality`
  - `http://127.0.0.1:8000/industries/legal-and-law`
  - `http://127.0.0.1:8000/industries/fintech`
- **Case Studies (Portfolio)**: `http://127.0.0.1:8000/portfolio`
- **Case Studies Individual**:
  - Website: `http://127.0.0.1:8000/case-study/website`
  - Mobile App: `http://127.0.0.1:8000/mobile-app`
  - SMM: `http://127.0.0.1:8000/smm`
  - PPC: `http://127.0.0.1:8000/ppc`
  - PRINT: `http://127.0.0.1:8000/print`
  - SEO: `http://127.0.0.1:8000/seo`
  - BRANDING: `http://127.0.0.1:8000/branding`
- **Blog Page**: `http://127.0.0.1:8000/blog`
- **Contact Us Page**: `http://127.0.0.1:8000/contact`
- **Privacy Policy**: `http://127.0.0.1:8000/privacy-policy`
- **Terms & Conditions**: `http://127.0.0.1:8000/terms-and-conditions`
- **Dynamic Careers Page**: `http://127.0.0.1:8000/careers`
- **CMS Admin Panel**: `http://127.0.0.1:8000/admin`

---

## 📱 Mobile Responsiveness & Parity
- **Zero Horizontal Overflow**: Constrained all glows and background radial elements (`w-full max-w-[800px]`, `w-full max-w-5xl`), ensuring perfect rendering on 360px - 400px mobile viewports.
- **Fixed Navbar**: Pinned logo and action icons (`WhatsApp` + `Mobile Menu Toggle`) within viewport with `shrink-0` and `left-0 right-0`.
- **Form & Content Fluidity**: Responsive inputs, UAE selector dropdown, and adaptive card padding across all service Blade views.
- **Mobile Modal Responsiveness**:
  - `speak_expert_modal.blade.php` and `scheduleCallModal` updated with `overflow-y-auto overscroll-contain` on root containers.
  - Replaced rigid centering with a non-clipping flex layout (`min-h-full flex justify-center items-center py-6 sm:py-10` with `my-auto` on the dialog card), ensuring that on viewports with short heights (e.g. 400x642), the header, badge, and close button are 100% visible and the submit button is fully reachable via scrolling.
- **Mobile Navbar Parity**:
  - Logo on mobile updated to `h-10` (40px) exactly matching Port 3000 Next.js `Image`.
  - Action buttons wrapper set to `gap-3` (12px).
  - WhatsApp and Hamburger buttons sized to `w-10 h-10` (40px) circle buttons with `border border-gray-700`.
  - Hamburger icon synchronized to exact Lucide Menu path geometry (`M4 5h16`, `M4 12h16`, `M4 19h16`) with `w-5 h-5` stroke icon.
  - Active navigation highlights on desktop and mobile matching Next.js.
- **AJAX Leads**: Contact page form, Service Inquiry form, and Expert modal with asynchronous submissions, validation, and instantaneous success feedback.
- **Mobile Navbar Color Harmonization & Smooth Unfold Animation**:
  - **Unified `<header id="mainNav">` Architecture**: Both the top navbar bar (logo and action buttons) and the mobile dropdown are wrapped inside the same fixed parent header. This completely eliminates any color seam or hero background glow discrepancy (`rgba(160, 20, 25, 0.35)`), guaranteeing that the top bar and dropdown menu share the exact same `bg-black` background when open.
  - **CSS `grid-template-rows` Butter-Smooth Unfold**: Built using CSS `grid-template-rows: 0fr` to `1fr` transition combined with `opacity` and subtle `translate-y` easing. This provides fluid, hardware-accelerated 60fps expansion and collapse with zero pixel jumps.
  - **Rotating Icon Crossfade**: The mobile menu button smoothly rotates and crossfades between the Lucide Menu (3 bars) and the Close (`X`) icon (`opacity-0 -rotate-90 scale-75` to `opacity-100 rotate-0 scale-100`).
  - **Backdrop & Outside Dismiss**: Includes a smooth dark blur backdrop (`bg-black/75 backdrop-blur-sm`), dismissing gracefully on backdrop click or `Escape` key press.
- **Blog Detail Pages 100% Dicto Match Parity (`pages/blog/`)**:
  - **All 4 Dedicated Blog Detail Views Created**:
    - `local-business-on-google-maps.blade.php`: Full 10-step guide, summary table, FAQ list, and banner image (`blog1_img_584x348.png`).
    - `google-ads-vs-meta-ads.blade.php`: In-depth comparison, 4 responsive comparison tables (Core differences, Cost, Small business, Ecommerce), FAQ list, and banner (`blog2_resized_584x348.png`).
    - `daily-manual-tasks.blade.php`: Automation breakdown for invoicing, scheduling, and lead follow-up, tool recommendations, FAQ list, and banner (`blog3_resized_584x348.png`).
    - `business-website-features.blade.php`: 5 must-have website features checklist, detailed subsections, FAQ list, and banner (`blog4.png`).
    - `detail.blade.php`: Alias forwarder to `local-business-on-google-maps.blade.php` to prevent broken links from legacy references.
  - **Shared Reusable Partials**:
    - `partials/blog_sidebar.blade.php`: "Contact With Us Now !" card (CoreUnity logo, Customer Support phone, Call & WhatsApp buttons) and Airtel Case Study card (airtel logo, app store buttons, 3D phone frame mockup, 4 floating team avatars).
    - `partials/blog_related.blade.php`: 3-post card grid with circular hover overlay "View Full Blog" (`bg-[#8c1c24]/90`).
  - **Routing & Controller**:
- **Case Study (Portfolio) Mobile Card Parity & Lucide Menu Lines**:
  - **Card Padding Synchronized**: Updated card padding in `partials/our_work.blade.php` from `p-6 sm:p-8 lg:p-10` to exact `p-8 lg:p-10`, identical to Port 3000 Next.js `OurWorkSection.tsx`. This eliminates the tighter spacing on mobile viewports and ensures consistent breathing room around "WEBSITE DEVELOPMENT" and statistics.
  - **Image Alignment Matching**: Changed the image container on mobile from `justify-center sm:justify-end` to `justify-end z-10`, positioning Burj Khalifa (`dpworld_image.png`) on the right side of the card rather than centered, matching Port 3000 pixel-for-pixel.
  - **Exact Lucide React Menu Coordinates**: Updated hamburger icon in `partials/navbar.blade.php` to exact Lucide line coordinates (`<line x1="4" x2="20" y1="6" y2="6"></line>`, `y1="12"`, `y1="18"`) for identical line thickness and 6px equidistant spacing.
- **Navbar Scroll White Line Removal (`partials/navbar.blade.php`)**:
  - **Identified Cause**: The navbar dynamically injected `border-b border-white/5` classes upon scrolling (`scrollY > 20`), which rendered a noticeable 1px light horizontal line across the screen beneath the navbar, disrupting the dark aesthetic.
  - **Resolution**: Completely removed all `border-b` and `border-white/5` classes from both initial Blade rendering and JavaScript scroll / mobile menu toggle handlers.
  - **Added `border-none`**: Applied explicit `border-none` on `<nav id="mainNav">` to ensure a seamless, clean black background with smooth `shadow-lg` elevation during scroll and zero bottom borders.
- **Sidebar Customer Support Logo Size Parity (`partials/blog_sidebar.blade.php`, `partials/case_study_sidebar.blade.php`)**:
  - **Identified Discrepancy**: The circular emblem container had nested `p-1` padding on both wrapper and `<img>`, causing the CoreUnity logo to appear significantly smaller with excessive white margins (Image 1).
  - **Resolution**: Refined the container padding to `p-0.5` and removed `p-1` from the `<img>` tag (`w-full h-full object-contain`), allowing the red & black logo to expand and fill the circular badge with a clean 2px boundary margin, achieving 100% dicto parity with Image 2.

---

## 🔄 Real-Time UI Sync & Caching Fix (`Port 8000`)

### 1. Root Causes Diagnosed
- **Stale Record Selection via Default `latest()`**:
  - `HeroSection` table had two records (ID 1 and ID 2).
  - The Filament CMS relation manager specifically routed edits to ID 1 (`/admin/hero-sections/1/edit`), updating ID 1's `updated_at` timestamp.
  - However, `HomeController.php` was querying `$hero = HeroSection::latest()->first()`. In Laravel Eloquent, `latest()` without parameters defaults to `orderBy('created_at', 'desc')`. Because ID 2 had a newer `created_at` timestamp, `HeroSection::latest()->first()` perpetually loaded the unedited ID 2, causing the frontend UI to display stale data despite database saves succeeding.
- **Port 8000 Socket Collision**:
  - Two parallel `php artisan serve` instances (PID 17976/28300 and PID 20096/23728) were simultaneously listening on port 8000, causing socket deadlocks and intermittent request hangs.

### 2. Solutions Implemented
1. **Query Update to `latest('updated_at')`**:
   - Updated `HomeController.php` across all sections (`Hero`, `Services`, `CoreStrengths`, `OurWork`, `OurClients`, `Team`, `Testimonials`, `Blog`, `ClientReviews`, `Footer`) to explicitly order by `latest('updated_at')->first()`.
   - Updated `PageController.php` and `pages/about.blade.php` to query `AboutHeroSection` and `AboutIntroSection` using `latest('updated_at')->first()`.
2. **Database Record De-duplication**:
   - Removed orphaned ID 2 record from `hero_sections`, leaving the active, edited ID 1 record as the single source of truth.
3. **Cache Invalidation**:
   - Cleared all application caches: `php artisan cache:clear`, `php artisan view:clear`, `php artisan route:clear`, and `php artisan config:clear`.
4. **Process Cleanup**:
   - Terminated colliding background PHP server processes and launched a single, healthy `php artisan serve --port=8000` process.
5. **Zero Hardcoding Enforcement in `partials/our_work.blade.php`**:
   - Connected `partials/our_work.blade.php` directly to the `OurWorkSection` model so that badge, main headline, and categories update dynamically.

---

## 🛠️ Performance & 60s Execution Timeout Resolution (`/admin/blog-sections/1/edit`)

### 1. Root Cause Identified
- **PHP Built-in Server Worker Collision & Stale View Cache**:
  - The built-in PHP development server (`php artisan serve`) on Windows is single-threaded.
  - When background connections or multiple simultaneous browser tabs (Livewire polling, assets, multiple open admin tabs) hold sockets, requests to heavy Filament forms (e.g. `BlogSectionForm` with repeaters and file upload previews) were queued behind unreleased sockets.
  - After accumulating high CPU cycles on long-running worker processes, web requests exceeded the 60-second execution/input limit (`Symfony\Component\ErrorHandler\Error\FatalError: Maximum execution time of 60 seconds exceeded in base.blade.php:1`).
  - Stale compiled Blade views in `storage/framework/views` further compounded hydration overhead.

### 2. Solutions Implemented
1. **Cache Purge & View Recompilation**:
   - Executed full application cache flush via `php artisan optimize:clear` (clearing config, route, view, blade-icons, and filament caches).
2. **Zombie Process Termination & Clean Server Daemon**:
   - Terminated orphan background PHP processes holding socket locks on port 8000.
   - Initialized a clean, dedicated dev server instance on `http://127.0.0.1:8000`.
3. **Sidebar Navigation Harmonization**:
   - Synchronized `AdminPanelProvider.php` navigation groups order (`Pages Management` -> `Portfolio & Dynamic Content` -> `Global / Reusable Sections`) to guarantee fast, clean sidebar tree hydration without orphaned groups.
4. **Verified Performance**:
   - Livewire edit component (`EditBlogSection`) rendering verified in under **1.5 seconds**, and HTTP status returns clean **200 OK**.

---

## 🛠️ Filament Schema Utilities TypeError Resolution (`Get` & `Set`)

### 1. Root Cause Diagnosed
- **Namespace Mismatch between Forms & Schemas Utilities**:
  - In Filament's unified schema architecture, form field closures (`afterStateUpdated`, `live(onBlur: true)`) inject schema utility instances:
    `Filament\Schemas\Components\Utilities\Get` and `Filament\Schemas\Components\Utilities\Set`.
  - When typing closures with legacy `Filament\Forms\Get` and `Filament\Forms\Set` in:
    - `CaseStudyForm.php`
    - `ServiceForm.php`
    - `PostForm.php`
  - Any Livewire field update request (`POST /livewire-dfc0b9fc/update`) triggered a fatal PHP `TypeError`:
    `App\Filament\Resources\CaseStudies\Schemas\CaseStudyForm::{closure}(): Argument #1 ($get) must be of type Filament\Forms\Get, Filament\Schemas\Components\Utilities\Get given`.

### 2. Solutions Implemented
- Updated imports in `CaseStudyForm.php`, `ServiceForm.php`, and `PostForm.php`:
  ```php
  use Filament\Schemas\Components\Utilities\Get;
  use Filament\Schemas\Components\Utilities\Set;
  ```
- Tested all three forms using Livewire test harness (`EditCaseStudy`, `EditService`, `EditPost`). All state updates and automatic slug generations completed with zero errors.

---

## 🚀 Full Dynamic Builder Mode & Drag-and-Drop Block Engine

CMS ko 100% Full Dynamic Builder Mode par upgrade kiya gaya hai jismein koi bhi section ya layout static ya restricted nahi hai.

### 1. Universal Creation, Editing, Cloning & Deletion
- **Resources**: `Pages`, `Services`, `Case Studies`, `Blogs`.
- **Full CRUD & Clone**:
  - `CreateAction` (New dynamic pages, services, case studies, blogs from scratch).
  - `EditAction` (In-place live editing of content and visual blocks).
  - `ReplicateAction` ("Clone" feature with auto-generated unique slug suffix `-copy-{timestamp}`).
  - `DeleteAction` (Safe deletion with database cascading).
- **Core Governance Fields**:
  - Auto-generated, real-time editable URL Slugs.
  - Visibility / Publishing toggle (`is_published`).
  - Search Engine Optimization (Meta Title, Meta Description, OG Image).

### 2. Modular Drag-and-Drop Block Builder Architecture (`App\Filament\Components\BlocksBuilder`)
Sabhi resource forms (`PageForm`, `ServiceForm`, `CaseStudyForm`, `PostForm`) mein Drag-and-Drop sortable `BlocksBuilder` integrated hai:
1. **Hero / Banner Block (`hero_banner`)**: Badge, Headline (with multi-line support), Sub-headline, Primary & Secondary CTA link buttons, Alignment (Center vs Left Grid), and visual upload.
2. **Text & Media Block (`text_media`)**: Split-layout (Media Right, Media Left, Full Width Narrative), Rich Text formatting, Image or YouTube video embed.
3. **Features / Grid Cards Block (`features_grid`)**: Configurable 2, 3, or 4 columns grid with card icon, title, description, and link pill.
4. **Dynamic Repeater Block (`dynamic_repeater`)**: 4 built-in layout presets:
   - `accordion_faqs`: Collapsible question/answer accordion with smooth Alpine/Blade interaction.
   - `key_stats`: High-impact metric counters with gradient numerals.
   - `testimonials`: Client quote cards with star ratings and spokesperson avatars.
   - `team_members`: Team and leadership profile cards.
5. **CTA (Call to Action) Block (`cta_block`)**: Radial red ambient glow, high-converting copy, and action button links.
6. **Global Shared Component Block (`global_component`)**: Central components (`our_clients`, `our_work`, `team`, `testimonials`, `client_reviews`, `blog_showcase`, `contact_details`, `footer`) attach karne ke liye with single source of truth sync.

### 3. Dynamic Template & Router Engine (Zero Hardcoding)
- **Central Blocks Renderer**: `resources/views/partials/blocks_renderer.blade.php`.
- **Modular Views**:
  - `resources/views/blocks/hero_banner.blade.php`
  - `resources/views/blocks/text_media.blade.php`
  - `resources/views/blocks/features_grid.blade.php`
  - `resources/views/blocks/dynamic_repeater.blade.php`
  - `resources/views/blocks/cta_block.blade.php`
  - `resources/views/blocks/global_component.blade.php`
- **Dynamic Detail Views**:
  - `resources/views/pages/page.blade.php` & `dynamic.blade.php`
  - `resources/views/pages/service-detail.blade.php`
  - `resources/views/pages/case-study-detail.blade.php`
  - `resources/views/pages/blog-detail.blade.php`
- **Active Routes**:
  - Dynamic Catch-All Pages: `/{slug}`
  - Dynamic Services: `/services/{slug}`
  - Dynamic Case Studies: `/case-studies/{slug}` (and `/case-study/{slug}`)
  - Dynamic Blogs: `/blogs/{slug}` (and `/blog/{slug}`)

### 4. Storage Link & Dynamic Block Image Resolution Fix
- **Issue**:
  - In Laravel 11/12, when `FILESYSTEM_DISK=local` in `.env`, uploaded files were stored by default in `storage/app/private` which is not exposed through the web symlink `/storage`.
  - On the frontend (`/services/ai-solutions` and other dynamic pages), uploaded icons and banner thumbnails in the Grid Cards block (`features_grid`) showed broken image icons.
- **Root Cause & Fixes Implemented**:
  1. **Filesystem Disk Configuration**:
     - Configured `.env` with `FILESYSTEM_DISK=public`.
     - Explicitly specified `->disk('public')` across all `FileUpload` fields in `App\Filament\Components\BlocksBuilder` (`banner_image`, `media_image`, `icon`, `image`, `bg_image`).
     - Migrated previously uploaded assets from `storage/app/private/` to `storage/app/public/` so no existing media was lost.
  2. **Storage Symlink**:
     - Verified and linked public storage via `php artisan storage:link` (`public/storage` junction pointing to `storage\app\public`).
  3. **Universal Blade Image Path Normalizer**:
     - Standardized URL resolution across all modular block Blade templates (`features_grid.blade.php`, `hero_banner.blade.php`, `text_media.blade.php`, `dynamic_repeater.blade.php`, `cta_block.blade.php`):
       - If absolute URL (`http://`, `https://`, `//`): rendered as-is.
       - If prefixed with `storage/`: wrapped with `asset($path)`.
       - If file exists directly in `public/`: wrapped with `asset($path)`.
       - For standard disk uploads: wrapped with `asset('storage/' . ltrim($path, '/'))`.
  4. **Cache Invalidation & Verification**:
     - Cleared compiled views and application caches via `php artisan optimize:clear` (`view:clear` and `cache:clear`).
     - Verified rendered `<img>` tags on `/services/ai-solutions` load with HTTP 200 OK.

### 5. Global SEO Indexing Control (Default-Off Security Feature)
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/global-seo-settings`
- **Sidebar Group**: `Global Settings` > `Global SEO & Indexing` (Sort 1)
- **Model**: `App\Models\GlobalSeoSetting` (`global_seo_settings` table)
- **Default-Off Safety Rule**:
  - `site_indexing_enabled` field is set to **`false` (0) by default** in database migration, model casting, and seeder.
  - On new deployments or staging setups, search engines are strictly blocked from indexing until an administrator explicitly toggles indexing ON.
- **Dynamic Meta Tag Injection**:
  - In `resources/views/layouts/app.blade.php` and `resources/views/home.blade.php`:
    - **When ON (`site_indexing_enabled = true`)**:
      ```html
      <meta name="robots" content="index, follow">
      ```
    - **When OFF (`site_indexing_enabled = false` or missing record)**:
      ```html
      <meta name="robots" content="noindex, nofollow">
      ```
- **Fallback Metadata Support**:
  - Form also supports setting `meta_title_default`, `meta_description_default`, and `canonical_base_url`.
- **Cache Management**:
  - Automatically flushed using `php artisan config:clear` and `php artisan view:clear`.

### 6. Our Work Showcase Drag-and-Drop Card Reordering
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/our-work-sections/1/edit`
- **Sidebar Group**: `Global / Reusable Sections` > `Our Work Showcase` (Sort 6)
- **Model**: `App\Models\OurWorkSection` (`our_work_sections` table)
- **Drag-and-Drop Reordering Handle (Zero Data Loss)**:
  - Form migrated from static sections to a sortable, collapsible `Repeater::make('cards')` featuring the native grab handle (`:::`) on each card header.
  - **Zero Data Loss**: All existing database columns (`card_1_title`, `card_1_stat_number`, `card_1_stat_desc`, `card_1_button_text`, `card_1_button_link`, `card_1_image`, `card_1_bg_image`, `card_2_title`, `card_2_stat_number`, etc.) and all fields are 100% preserved.
  - Added JSON column `cards` to `our_work_sections` table with two-way accessor/mutator synchronization.
  - When reordering cards via drag-and-drop, the new order updates both the `cards` JSON array and the respective `card_1_*` and `card_2_*` columns automatically on save.
- **Frontend Sync**:
  - [resources/views/partials/our_work.blade.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/partials/our_work.blade.php) dynamically reflects the reordered card sequence.

### 7. Pages Table Clean-Up (Removal of Redundant Manage Sections Action)
- In [PagesTable.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Filament/Resources/Pages/Tables/PagesTable.php), removed the redundant orange `Manage Sections` action button from Home and About rows.
- The Pages management list now has a uniform, clutter-free action bar across all pages: `Edit`, `Clone`, and `Delete`.

### 8. Home Page Hero Media / Press Logos Strip CMS (CRUD)
- **Direct Edit URLs**:
  - Hero Section Resource: `http://127.0.0.1:8000/admin/hero-sections/1/edit`
  - Pages Resource (Home): `http://127.0.0.1:8000/admin/pages/1/edit`
- **Model**: `App\Models\HeroSection` (`hero_sections` table) & `App\Models\Page` (`pages` table)
- **Features Implemented**:
  - Added `media_logos` JSON column to `hero_sections` and `pages` tables.
  - Added drag-and-drop sortable Repeater (`reorderableWithDragAndDrop()`) in `HeroSectionForm.php` and `PageForm.php`.
  - Repeater fields per logo:
    - `Logo Image` (FileUpload with `public` disk directory `hero/logos`)
    - `Title / Brand Name` (TextInput, e.g. Khaleej Times, Al Jazeera)
    - `Optional Redirect Link / URL` (TextInput)
  - **Dynamic Blade Rendering with Fallback**:
    - [home.blade.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/home.blade.php) and [partials/hero.blade.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/partials/hero.blade.php) loop through `$hero->media_logos_list` dynamically.
    - If CMS has custom uploaded logos, they render seamlessly with optional external links and branded `alt`/`title` tags; otherwise, standard default press logos (Al Jazeera, Zaaya, Gulf News, Khaleej Times, Arabian Business) render as a fallback.

### 9. Our Clients Logos Full CRUD Repeater System
- **Direct Edit URL**: `http://127.0.0.1:8000/admin/our-clients-sections/1/edit`
- **Sidebar Group**: `Global / Reusable Sections` > `Our Clients Logos` (Sort 2)
- **Model**: `App\Models\OurClientsSection` (`our_clients_sections` table)
- **Features Implemented**:
  - Upgraded `client_logos` field from simple file upload to sortable `Repeater::make('client_logos')` with `.reorderableWithDragAndDrop()`.
  - Repeater fields per client partner:
    - `Logo Image` (FileUpload with image preview & `public` disk directory `clients`)
    - `Client / Brand Name` (TextInput, e.g., Salwa Real Estate)
    - `Website / Redirect URL` (TextInput, optional link)
  - `EditOurClientsSection.php` auto-normalizes legacy string entries into full objects seamlessly.
  - **Grid View Sync**:
    - [our_clients.blade.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/partials/our_clients.blade.php) loops through the dynamic `client_logos` in the exact visual sequence set in the CMS admin panel, with optional redirect links and branded tooltips.

### 10. Automated Seeding, Media Attachment & Nullable Validation Fixes
- **Nullable FileUpload Validation**:
  - In [HeroSectionForm.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Filament/Resources/HeroSections/Schemas/HeroSectionForm.php), [PageForm.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Filament/Resources/Pages/Schemas/PageForm.php), and [OurClientsSectionForm.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Filament/Resources/OurClientsSections/Schemas/OurClientsSectionForm.php), made the `FileUpload` fields nullable (`->nullable()`) to prevent required-field validation errors when updating existing records.
- **Automated Storage Media Sync & Seeding**:
  - [OurClientsSectionSeeder.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/database/seeders/OurClientsSectionSeeder.php): Automatically copies client logos from `public/` into `storage/app/public/clients/` and seeds the relative paths (`clients/salwa.png`, etc.) directly into the database.
  - [HeroSectionSeeder.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/database/seeders/HeroSectionSeeder.php): Automatically copies press logos from `public/` into `storage/app/public/hero/logos/` and seeds the relative paths (`hero/logos/al-jazeera.png`, etc.).
  - [EditOurClientsSection.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Filament/Resources/OurClientsSections/Pages/EditOurClientsSection.php) and [EditHeroSection.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/app/Filament/Resources/HeroSections/Pages/EditHeroSection.php): Form fill hooks automatically resolve relative paths so all existing images show up pre-attached with thumbnails in the Filament repeater without requiring manual re-uploading.

### 11. 100% Modular & Flexible Page Builder Architecture
- **CMS Location**: `Pages Management` > `Pages` (`/admin/pages/{id}/edit`).
- **Dynamic Block Builder (`BlocksBuilder.php`)**:
  - Registered website's core global and reusable sections as first-class Drag-and-Drop Block Components:
    1. **Hero Section Block (`hero_section`)**: Embeds global hero configuration or overrides headline, badge, CTA, globe visual, presence tags, and press logo strip.
    2. **Our Clients Logos Block (`our_clients`)**: Embeds global client partner grid or customizable partner logo repeater with drag-and-drop ordering.
    3. **Our Work Showcase Block (`our_work`)**: Embeds global portfolio showcase or custom project case study cards with metrics.
    4. **Team Members Block (`team`)**: Embeds global team section or custom leadership grid with member photos and LinkedIn links.
    5. **Testimonials / Reviews Block (`testimonials`)**: Embeds global testimonial showcase or custom quote cards with 5-star ratings and avatars.
    6. **Accordion / FAQ Block (`accordion_faq`)**: Interactive collapsible questions & answers accordion with expand/collapse animations and plus/minus icons.
    7. **Custom Rich Text Block (`custom_rich_text`)**: Full WYSIWYG editor with themes (dark, light, glow) and custom container widths.
- **Frontend Sequence Rendering**:
  - Frontend views ([`pages/dynamic.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/dynamic.blade.php), [`pages/page.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/pages/page.blade.php), and [`page.blade.php`](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/page.blade.php)) iterate over `@foreach($page->blocks as $block)` in the exact drag-and-drop order arranged in the CMS admin panel.

### 12. Port 3000 Exact Matching Footer & Navbar, Modular Block Builder & SoftDeletes
- **1. Port 3000 Reference Footer Architecture**:
  - **Direct Edit URL**: `http://127.0.0.1:8000/admin/footer-sections/1/edit`
  - **Sidebar Group**: `Global / Reusable Sections` > `Footer Section`
  - **Model**: `App\Models\FooterSection` (`footer_sections` table).
  - **Structure Matching Next.js Frontend Exactly**:
    - **Newsletter Bar**: Red `#cc2936` banner with title ("Join Our Newsletter"), subtitle, Name, Email, and Subscribe action.
    - **Column 1 (Left Brand & Contact)**: CoreUnity logo, physical Dubai address, email, phone, and social icons: Facebook (`fb_image.png`), Instagram (`insta_logo.png`), YouTube (`youtube_logo.png`), LinkedIn (`linkdin_image.png`), TikTok (SVG).
    - **Column 2**: `Smart Technology Solutions` (Web Development, UI/UX Design, Ecommerce, Mobile Apps, AI, Chatbots, VR, AR).
    - **Column 3**: `Digital Growth & Marketing` (Digital Marketing, SEO, GEO, PPC, Social Media, Influencer, Branding, AI Company).
    - **Column 4**: `Industry` (Real Estate, Government, Healthcare, Education, Hospitality, Legal & Law, FinTech).
    - **Bottom Bar**: `© 2026. CoreUnity Solutions`, Privacy Policy (`/privacy-policy`) and Terms & Conditions (`/terms-and-conditions`).
- **2. Port 3000 Exact Matching Navbar**:
  - [partials/navbar.blade.php](file:///c:/Users/Administrator/Desktop/coreunity/backend/resources/views/partials/navbar.blade.php):
  - Clean Port 3000 links: Home (`/`), About (`/about`), Services (`/services`), Case Study (`/portfolio`), Blog (`/blog`), Contact (`/contact`).
  - Active route highlighting, Consultation Modal trigger, WhatsApp button, Phone hotline, and mobile dropdown drawer.
- **3. Complete Section-Level Block Builder**:
  - `BlocksBuilder.php` includes all 10 modular blocks with rich `helperText()` and `placeholder()` on all fields:
    1. Hero Section Block (`hero_section`)
    2. Press & Media Logos Block (`press_media_logos`)
    3. Work Showcase / Case Studies Grid (`our_work`)
    4. Services Cards & Capabilities Grid (`services_cards`)
    5. Our Clients & 5-Star Reviews (`our_clients`)
    6. Team Members & Leadership Grid (`team`)
    7. Testimonials & Client Reviews (`testimonials`)
    8. Accordion & FAQs Block (`accordion_faq`)
    9. Rich Text & Custom HTML Free-Block (`custom_rich_text`)
    10. Call To Action (CTA Banner) (`cta_block`)
- **4. SoftDeletes on Critical Models**:
  - Added `deleted_at` timestamp migration and `SoftDeletes` trait to `Page`, `Service`, `CaseStudy`, and `Post`.
  - Added `TrashedFilter`, `RestoreAction`, and `ForceDeleteAction` to all corresponding Filament Tables to prevent accidental permanent data loss.

### 13. Filament FileUpload Performance Optimization & Zero-Lag Previews
- **Problem Resolved**:
  - Filament FileUpload components previously suffered from slow loading or infinite spinners when attempting to preview uploaded media.
  - Root cause was identified: `config/filesystems.php` defaulted to an absolute `APP_URL` (`http://localhost/storage`), causing cross-origin requests to hit port 80 (returning 404 Not Found) instead of the active artisan serve port `8000`.
- **Architectural Fixes Applied**:
  1. **Relative Public Storage URL**:
     - Configured `config/filesystems.php` public disk URL to `/storage`, making asset previews completely host-and-port agnostic across all local ports and production domains.
     - Updated `.env` with `APP_URL=http://127.0.0.1:8000`.
  2. **Standardized High-Performance FileUpload Configuration**:
     - Across all Filament resources and `BlocksBuilder.php`, configured every `FileUpload` field with:
       - `->image()`: Native image file validation.
       - `->preserveFilenames()`: Retains clear human-readable original filenames.
       - `->maxSize(2048)`: 2MB payload ceiling to prevent oversized payloads from causing memory spikes or timeouts.
       - `->imageEditor()`: Enables lightweight in-browser cropping and rotation.
       - `->disk('public')`: Explicitly binds to the public disk.
       - `->visibility('public')`: Guarantees direct URL resolution without expensive PHP signed-stream roundtrips.
  3. **Symlink Verification**:
     - Confirmed `public/storage` NTFS directory junction directly maps to `storage/app/public` (`Mode: d----l`, target `storage/app/public`).
     - Verified images return HTTP 200 OK directly from the web server.

---

### 14. Figma Pixel-Perfect Home Page Layout Alignment, Universal Navbar/Footer Sync & Favicon Cache Invalidation

- **1. Favicon Fix & Cache Busting**:
  - **Issue**: The browser displayed an old cached building/skyline icon from previously hosted projects on `127.0.0.1:8000` because the SVG icon tag (`Core Unity Logo-05.svg`) overrode `favicon.ico` and lacked cache-busting headers.
  - **Fix**: Replaced the SVG override in [`resources/views/layouts/app.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/layouts/app.blade.php) and [`resources/views/home.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/home.blade.php) with direct links to `favicon.ico` (Core Unity red/black circular logo matching Image 2) accompanied by dynamic `filemtime` cache-busting query strings (`?v=...`) for `rel="icon"`, `rel="shortcut icon"`, and `rel="apple-touch-icon"`.
- **2. Universal Navbar & Footer Synchronization Across All Pages**:
  - As per the global layout requirement, [`partials/navbar.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/partials/navbar.blade.php) and [`partials/footer.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/partials/footer.blade.php) were aligned with the Figma/PDF specification and are uniformly shared across the homepage and all inner pages via `layouts/app.blade.php`.
  - **Navbar Refinements**: Nav links matching PDF (`Home`, `About`, `Services`, `Case Study`, `Blog`, `Contact`), clean active pill background (`bg-[#cc2936] text-white rounded-full font-semibold px-4 py-2`), `backdrop-blur-md bg-black/60` container, red pill "Speak to an expert" CTA, and circular outline contact buttons (WhatsApp & Phone).
  - **Pre-Footer Brand Section**: Light pre-footer strip with concentric circles watermark (`bg_image.png`), Core Unity logo, narrative copy, 5 red square social icons (Facebook, Instagram, YouTube, LinkedIn, TikTok), and quick contact details (`CALL +971 50 555 9646`, `Contact Us • About Us`).
  - **Main Black Footer**: Deep black background with ambient red radial glow, prominent centered headline **"Growing Businesses Since 2005"**, 4 location columns (`MIAMI`, `MINNEAPOLIS`, `PHOENIX`, `NEW ORLEANS`, `ORLANDO` / `CLEVELAND`, `DALLAS`, `DENVER`, `HOUSTON`, `JACKSONVILLE`), and bottom copyright bar with boiler connectivity, terms, privacy policy, sitemap, and contact links.

---

### 15. PDF Pixel-Perfect Home Page Content & Minimal Underline FAQ Implementation

- **Strict Scope**: **UI Only** — strictly no database migrations, backend model, or controller modifications.
- **1. "Off-Plan Properties in Dubai" Comprehensive Editorial Section**:
  - Implemented the exact Figma text copy, typography (`text-[13px] sm:text-[14px] text-gray-700 leading-[1.7]`), and padding in [`resources/views/home.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/home.blade.php) matching the provided high-resolution screenshot:
    1. **Off-Plan Properties in Dubai**: Full 3-paragraph editorial covering launch pricing, offplans.com verified inventory of 2,000+ live projects, and guidance catalogue.
    2. **Why Buy Off-Plan Property in Dubai?**: Detailed bullet points (*Lower entry price.*, *Staged payments.*, *Favourable tax environment.*, *Golden Visa eligibility.*, *Escrow-protected payments.*) followed by the concluding statutory protection paragraph.
    3. **How to Buy an Off-Plan Property in Dubai**: 5 numbered progressive steps (*1. Shortlist and compare.*, *2. Reserve the unit.*, *3. Sign the Sales & Purchase Agreement (SPA).*, *4. Register with the Dubai Land Department.*, *5. Complete the payment plan and take handover.*).
    4. **Off-Plan vs. Ready Property in Dubai**: Analytical comparison covering immediate rental cash flow vs. appreciation potential.
    5. **Popular Off-Plan Areas in Dubai**: Clean vertical list with standard bullet styling (*Dubai Marina*, *Business Bay*, *Downtown Dubai*, *Dubai Creek Harbour*, *Dubai Hills Estate*, *Jumeirah Village Circle (JVC)*, *Dubai South*, *Palm Jumeirah*).
    6. **Leading Off-Plan Developers in Dubai**: Exact bulleted list of Dubai's top tier developers (*Emaar*, *DAMAC*, *Sobha*, *Binghatti*, *Nakheel*, *Danube*).
- **2. "Digital Strategy Development FAQs" (Minimal Underline 2-Column Accordion)**:
  - Replaced the boxed card styling with the exact minimal horizontal underline layout shown in the Figma/PDF design:
    - **Typography & Header**: Centered red headline `Digital Strategy Development FAQs` with subtitle: `"Answers To The Most Common Questions About Digital Marketing — From Our Services And Strategies To Content Creation, Social Media Management, Paid Advertising, And What To Consider Before Partnering With A Digital Media Agency."`.
    - **Layout, Height & Font Size**: Refined row padding (`py-4`) and comfortable font size (`text-[13px] sm:text-[14px] font-normal text-gray-700`) with subtle bottom dividing borders (`border-b border-gray-200/90`).
    - **Questions Matching Screenshot**: All 10 questions exactly matched to Figma screenshot.
    - **Minimal Interactive Indicators**: Clean `+` and `−` state toggles with smooth disclosure logic (`toggleFaqRow(button)`).
- **3. Pre-Footer Logo & Styling Fix (Black & Red Logo, Large Height & bg-footer.png Watermark)**:
  - **Logo & Watermark**: Updated [`partials/footer.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/partials/footer.blade.php) to use `asset('logo1.png')` (prominent `h-12 sm:h-14 md:h-16` black & red logo). Replaced watermark with user-supplied `public/bg-footer.png` anchored as a large `w-[700px] md:w-[780px]` concentric circle pattern behind the logo and copy matching Figma exactly.
  - **Large Height & Padding**: Restored generous, tall breathing room with `py-20 md:py-28 px-6 md:px-12 lg:px-24` on the pre-footer and `pt-16 md:pt-20 pb-10 md:pb-12` on the black footer directory.
  - **Right-side Footer Pattern**: Positioned `public/bg-footer.png` on the right side of the black footer with red radial ambient backglow.
  - **4 Locations Matrix**: Bold white uppercase styling (`text-white font-bold tracking-[0.14em]`) in a spacious `max-w-[1050px]` grid.
  - **Copy & Links**: Pre-footer mission copy, red social squares, hotline, and chevron links (`Contact Us ›` / `About Us ›`).
  - **Footer Slashes Bar**: Aligned bottom copyright bar with exact slashes: `© 2026 - CoreUnity Solutions / Refer CoreUnity / Terms / Privacy Policy / Sitemap / Contact Us`.
- **4. Performance & Verification**:
  - Cleared and re-cached Blade templates (`php artisan view:clear` && `php artisan view:cache`).
  - Verified live endpoint `http://127.0.0.1:8000/` returns HTTP 200 OK with all sections cleanly rendered.

---

### 16. City Details Pages Architecture (100% Figma Pixel-Perfect Implementation)

- **Strict Scope**: **UI Only** — strictly no database migrations, backend model, or controller modifications.
- **1. Clean Multi-Section Architecture ([resources/views/pages/city-detail.blade.php](file:///c:/Users/Administrator/Desktop/core/resources/views/pages/city-detail.blade.php))**:
  - Implemented the master city details template matching every single section of the high-resolution screenshots provided by the user:
    1. **Hero Section & Inbound Proposal Form Card**:
       - Left column: Dynamic headline (`CoreUnity Solutions Marketing Agency`), value proposition subtext (`Thrive combines human expertise with AI SEO to help {City} businesses grow their leads and revenue. Packages start at $500.`), "See More" underline link, and key metrics proof bar (`20+ years in business • 95% client retention • 7× Inc. 5000 • #1 in Google, Google Maps and ChatGPT search`).
       - Right column: Clean white card (`Get your free proposal`, `Tell us a little about your business. We'll follow up within one business day.`, First/Last name, Work email, Phone/Company, Monthly budget dropdown, `Get my proposal` solid red CTA, call center hotline text `Prefer to talk? Call 866-9084454 and reach a real person.`).
       - Attached Red Badge: `ℹ How It Works` bottom pill bar (`STEP 1 Complete form` → `STEP 2 Free Consultation` → `STEP 3 Get Proposal`).
    2. **Red CTA Strip ("Ready to grow your business?")**:
       - Red banner `#cc2936` with concentric circles watermark (`asset('bg-footer.png')`) on the right.
       - `FREE PROPOSAL` pill badge, `Ready to grow your business?` headline, `Get a free proposal for CoreUnity marketing services.` subtext, white button `GET ACTIONABLE INSIGHTS ↗`, and `Call +971 50 555 9646`.
    3. **Review Proof Strip**:
       - Clean white strip showcasing `150+ Google reviews`, `100+ Clutch reviews`, and `★★★★★ 1,000+ client reviews`.
    4. **CoreUnity Proprietary Tools (4 Cards Grid - Screenshot 2)**:
       - Header: `CoreUnity Proprietary Tools for Streamlined`, `{City} Digital Marketing`, `Driving growth across every industry`, and descriptive narrative.
       - Sub-row: `The CoreUnity advantage` / `Four tools. One clearer path forward.` / `From diagnosis to reporting, AI visibility and local growth, the Thrive suite turns complex marketing signals into practical next steps.`.
       - 2x2 Grid with exact color coding:
         - **Card 1 (Red)**: Gauge icon • `DIAGNOSE` • `Thrive Score` • `A digital health diagnostic that evaluates 150+ factors...` • `✓ Know what to fix next` • `01`.
         - **Card 2 (Black)**: Bar chart icon • `REPORT` • `Thrive Stats` • `A centralized dashboard that brings campaign data together...` • `✓ See the whole picture` • `02`.
         - **Card 3 (Black)**: AI icon • `OPTIMIZE` • `ThriveAI` • `An exclusive tech stack that tracks brand mentions...` • `✓ Build AI visibility` • `03`.
         - **Card 4 (Red)**: Growth chart icon • `GROW LOCAL` • `Thrive Local` • `Pay-for-performance software for online reputation, local SEO...` • `✓ Turn presence into growth` • `04`.
    5. **Services Section (3x3 Grid on Dark Background - Screenshot 3)**:
       - Dark gradient background with red radial glow, header `{City} Digital Marketing Services` and subtitle `Flexible Solutions Tailored to Your Business Goals`.
       - 9 White rounded cards each featuring a red header banner:
         - `01 Search Engine Optimization`
         - `02 Web Design & Development`
         - `03 Social Media Marketing`
         - `04 Pay-Per-Click (PPC)`
         - `05 Online Reputation Management`
         - `06 Content Writing`
         - `07 Video Production`
         - `08 Conversion Rate Optimization`
         - `09 AI SEO`
         - All body copy matched verbatim to the design.
    6. **"Get My FREE Digital Marketing Proposal" (Screenshot 4 Top)**:
       - Dark section with subtle wave background texture (`public/bg_image.png`).
       - Left: `— START THE CONVERSATION`, `Get My FREE Digital Marketing Proposal` headline, and intro text.
       - Right: Full lead capture form (First/Last name, Email, Phone, Company, Website `https://`, Monthly Budget, Company Size, Message, Referral source, solid red `SUBMIT` button, and SMS consent notice).
    7. **"What Our Clients Say" Testimonial (Screenshot 4 Bottom)**:
       - Dark section with `🔴 Our Clients`, `What Our Clients Say`, `Business owners in {City}, Texas on working with our team.`.
       - 5 Red stars `★★★★★`.
       - Client quote: `"I am amazed at the professionalism this company has shown over the years. My business, A1 Committed Autocare in {City}, has increased manyfold due to the website and Google hits. This just didn't happen overnight. It is because of Mr. Matt Bowman and his staff, who have done atremendous job with suggestions and constant updates of our website."`.
       - Author bio with avatar: `Deepak Bhatia`, `President, A1 Committed Autocare / {City}, Texas`.
    8. **"Why Choose CoreUnity As Your Digital Marketing Agency" (Screenshot 5)**:
       - Clean white section with red subtitle `Boost Your Revenue Growth Rate And Achieve Online Success` and introductory paragraph.
       - 6 Light cards (3x2 grid) with distinct icons:
         - `Data-Driven Marketing Solutions`
         - `Industry Experts`
         - `No Long-Term Commitment`
         - `Human-Driven AI`
         - `Cross-Industry Expertise`
         - `Competitive Pricing`
       - Solid red pill CTA button: `BUILD MY DIGITAL SUCCESS`.
    9. **Editorial SEO Content Section ("Off-Plan Properties in Dubai")**:
       - Complete Dubai real estate investment guide matched to the home page editorial style.
    10. **"Digital Strategy Development FAQs" Section**:
        - 10-Question clean underline 2-column accordion with animated disclosure toggle.
    11. **Universal Footer & Location Links**:
        - Unified footer included with concentric watermark `bg-footer.png`, black & red logo, social squares, and interactive links for all footer cities (`/miami`, `/dallas`, `/cleveland`, etc.).
- **2. Dedicated Karachi City Route (`/city/karachi`)**:
  - Registered dedicated route `Route::get('/city/karachi', ...)` in `routes/web.php` rendering `pages.city-detail` with `city => 'Karachi'`.
  - Completely removed `/city/arlington`, `/city/miami`, and legacy `/arlington` (which now correctly return 404 Not Found as requested).
  - Updated all 4 footer location columns in `partials/footer.blade.php` to link cleanly to `/city/karachi`.
- **3. Interactive Hero "See More" / "See Less" Feature**:
  - Implemented interactive toggle `toggleHeroSeeMore()`:
    - Default/Collapsed view: Shows short value narrative + `See More` link + metrics proof bar.
    - Expanded view: Reveals the complete 4-paragraph agency deep-dive (human expertise, AI SEO capabilities, $500 pricing packages, startup/enterprise narrative, and 20+ years track record) matching Image 1 with `See Less` link.
- **4. Left & Right Wave Background Assets Integration (`bg-l.png` & `bg-r.png`) & Card Spacing**:
  - Replaced procedural wave pattern with dedicated high-resolution assets provided in `public/`:
    - **"Get My FREE Digital Marketing Proposal" Section**: Positioned inside a centered rounded black card (`max-w-[1240px] mx-auto bg-black rounded-2xl sm:rounded-3xl shadow-2xl`) sitting on a clean white background (`bg-white py-12 md:py-20 px-4 md:px-12`) with white margins on all sides matching Image 2 exactly. `bg-l.png` is anchored on the left (`object-cover object-left`) inside the card.
    - **"What Our Clients Say" Section**: Uses `asset('bg-r.png')` anchored to the right (`object-cover object-right`), wrapping the client review and avatar with smooth wave contours.
- **5. Single Universal Footer Enforcement & Watermark Half-Dome Alignment**:
  - Removed duplicate `@include('partials.footer')` from inside `city-detail.blade.php`.
  - The universal layout [`resources/views/layouts/app.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/layouts/app.blade.php) now exclusively renders the single, global footer across all pages.
  - **Pre-Footer Background & Watermark Alignment (Matching Image 2)**:
    - Updated background to pure seamless white (`bg-white`) without artificial dividing border lines.
    - Repositioned and resized `bg-footer.png` to anchor at the bottom edge and bleed directly off the left screen border (`-left-20 sm:-left-28 md:-left-36 lg:-left-40 bottom-0 translate-y-1/2 w-[620px] sm:w-[680px] md:w-[720px] h-[620px] sm:h-[680px] md:h-[720px]`), ensuring the outer circular watermark arcs touch and enter from the left screen boundary matching Image 1 exactly.
- **6. Verification & Testing**:
  - Cleared routes and compiled views (`php artisan route:clear` && `php artisan view:clear`).
  - Verified `http://127.0.0.1:8001/city/karachi` returns HTTP 200 OK with exactly **1** `<footer` tag.
  - Verified `http://127.0.0.1:8001/city/arlington`, `http://127.0.0.1:8001/city/miami`, and `http://127.0.0.1:8001/arlington` return 404 Not Found.

---

## 🏢 17. Industries & Pay-for-Performance Software Solutions Page (`/industries`)

Built the dedicated **Industries Page** located at [`resources/views/pages/industries.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/pages/industries.blade.php) matching the 5 Figma design screenshots pixel-for-pixel with 100% mobile responsiveness across all viewports:

- **1. Dedicated Routing (`http://127.0.0.1:8001/industries`)**:
  - Automatically resolved via `Route::get('/{slug}', [PageController::class, 'show'])` or direct template discovery.
- **2. Sections Architecture (Matching Screenshots 1 to 5)**:
  - **Hero Section**: Dark gradient header with radial red glow, large bold typography (`Pay-for-Performance`, `Software & Service Solutions`), value narrative, and solid red pill CTA button (`GET MY FREE DEMO`).
  - **Red Breadcrumb Banner**: Full-width high-contrast red bar displaying `Home / CoreUnity / Industries`.
  - **Proposal Form Card**: Centered rounded black card (`max-w-[1240px] mx-auto bg-black rounded-2xl md:rounded-3xl shadow-2xl p-6 md:p-14`) with `bg-l.png` anchored on the left side and generous white margins on all sides matching screenshot 1.
  - **"All-in-One Software Solution for Local Businesses"**: High-impact two-column layout with 11-point bullet checklist, value copy, red pill CTA button (`DRIVE LOCAL BUSINESS GROWTH`), and the smartphone review graphic (`public/mobile-image.png`).
  - **"Speaking Of Online Reviews: Hear From Our Delighted Clients"**: Dark testimonial section with `bg-r.png` waves on the right, 5 red stars, client quote from Deepak Bhatia (President, All Committed Autocare), and red pill CTA button (`DISCOVER MORE`).
  - **"All-in-One Online Reputation Management Software"**: 12 feature cards grid with distinct category icons (Review Generation, White-Label Reputation, Employee Review Management, SMS Marketing, Paid Ads, Customer Experience Analytics, Social Media Management, Insights Software, etc.) and red CTA button (`EXPLORE THE SOFTWARE`).
  - **"Get Started in 3 Easy Steps:"**: 3 step badges with numbered circular icons and descriptions (`Request A Demo`, `Customize Your Strategy`, `Launch And Grow`).
  - **"Thrive Local's Pay-for-Performance Software & Small Business Marketing Services"**: 16 soft pink/red-tinted cards grid with red pill CTA button (`SCHEDULE A DEMO`).
  - **"Affordable Marketing Services for Small Business"**: 3 feature cards (`Save Time and Money`, `Scale Effortlessly`, `All-in-One Local Business Solutions`).
  - **"Why Choose Thrive Local..."**: 6 feature cards and solid red pill CTA button (`TAKE CONTROL OF MY CAMPAIGNS`).
  - **Editorial SEO Content Section ("Off-Plan Properties in Dubai")**: Consistent with the home and city page editorial layout.
  - **"Digital Strategy Development FAQs" Section**: 10-Question clean underline 2-column accordion with animated disclosure toggle.
  - **Single Universal Footer**: Seamless white pre-footer with left-touching concentric watermark and uniform footer navigation.
- **3. Visual Polish & Fidelity Refinements**:
  - **Lightened Hero Atmospheric Red**: Replaced heavy saturated crimson with a subtle, soft, and balanced radial glow (`rgba(130, 20, 30, 0.35)` to black with softened blur spheres) matching Image 3.
  - **Enlarged Mobile Visual Layout**: Expanded right column from `col-span-5` to `col-span-6` with container width up to `680px` and responsive scaling (`scale-105` to `scale-110`), seamlessly integrated with no dark drop-shadow box.
  - **Single-Column Vertical Checklist with 3D Spheres**: Rendered 11 checklist points in a clean single vertical column matching Image 2 dicto with custom 3D red gradient sphere bullet icons.

---

## 🌟 18. Industry Detail & Reputation Management Software Page (`/industries/detail`)

Created the dedicated **Industry Detail** view at [`resources/views/pages/industries/detail.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/pages/industries/detail.blade.php) matching the uploaded design layout:

- **1. Route Accessibility**:
  - Live on `http://127.0.0.1:8000/industries/detail` and `http://127.0.0.1:8000/industries/reputation-management-software`.
- **2. Sections Architecture**:
  - **Hero Section**: Soft ambient red and black atmospheric gradient, title `Reputation Management Software`, subtitle `Gain Actionable Insights and Enhance Your Customer Experience`, and red pill button `GET MY FREE DEMO`.
  - **Red Breadcrumb Bar**: `Home / CoreUnity / Reputation Management Software`.
  - **Local Reputation Software Section**: Two-column layout featuring `<span class="text-[#cc2936]">CoreUnity</span> Local Reputation Software`, subtitle `The Best Tool To Establish a Positive Brand Image`, detailed descriptive copy, red button `GROW MY BUSINESS NOW`, and the speaker image with rounded corners using `public/id-1.png`.
  - **Review & Trust Metrics Strip**: Clean white border bar featuring `150+ Google reviews`, `100+ Clutch reviews`, and `★★★★★ 1,000+ client reviews`.
  - **"Get My FREE Digital Marketing Proposal" Card Section**: Positioned directly beneath with the centered rounded black card container (`max-w-[1240px]`), inner left wave pattern (`bg-l.png`), and complete interactive proposal form with generous matching height (`min-h-[740px]`).
  - **"Your All-in-One Business Reputation Management Software" Section**: Two-column layout featuring the man with smartphone review graphic (`public/id-2.png`), comprehensive feature copy, followed by the centered "What Are the Features of the Best Reputation Management Platform?" section with a 2-column checklist and red CTA `BUILD MY DIGITAL SUCCESS`.
  - **"Protect Your Online Identity With Online Reputation Software" Banner**: High-impact full-width solid red section with 3 white bullet points and white button `MANAGE MY ONLINE REVIEWS EFFORTLESSLY`.
  - **"Why Your Business Needs Reputation Management Platform" Section**: Clean white section with 4 feature cards in a 2x2 grid (`Earn Customer Trust`, `Leverage Business Opportunities`, `Grow Your Online Presence`, `Quickly Resolve Negative Reviews`) and solid red CTA button `IMPROVE MY BRAND PERCEPTION`.
  - **"Why Our Reputation Management Software Is Better Than the Rest" Section**: Comprehensive comparison section featuring:
    - Centered headline and narrative paragraphs (`Retain Customers and Secure Repeat Business`).
    - **Intuitive Interface Row**: Left column with pink pill badge, narrative, and 6-item checklist; right column with clean UI mockup card (`public/id-3.png`).
    - **Personalized Dashboard Row**: Left column with clean analytics dashboard mockup card (`public/id-4.png`); right column with pink pill badge, narrative, and 4-item checklist.
    - **Smart Analytics Row**: Left column with pink pill badge, narrative, and 7-item checklist (`Integrations with 100+ major review sites`, `CRM & POS integrations`, etc.); right column with review platforms integration card (`public/id-6.png`).
    - **Review Triggers & Alerts Row**: Left column with automated email/SMS templates & tracking graph mockup card (`public/id-5.png`); right column with pink pill badge, narrative, and 4-item checklist (`Schedule email alerts`, `Track CTRs`, etc.).
    - **Custom Review Widget Row**: Left column with pink pill badge, narrative, and 5-item checklist (`Custom design options`, `Multiple widget embedding functions`, etc.); right column with review widgets showcase mockup (`public/id-7.png`).
    - **Scheduled Reports Row**: Left column with comprehensive performance & sentiment reports mockup card (`public/id-8.png`); right column with pink pill badge, narrative, and 8-item checklist (`Total reviews`, `Average star ratings`, `Sentiment over time`, etc.).
    - **Prominent Section CTA**: Red pill CTA button `GET THE BEST ONLINE REPUTATION SOFTWARE`.
  - **"We Analyze and Manage Your Customer Feedback" 4-Step Process Section**: Horizontal timeline connecting four circular step badges (01 Red, 02 Black, 03 Red, 04 Black) through a central red bar, followed by 4 distinct process cards:
    - `WATCH` (Red header banner card)
    - `ATTACK` (Black header banner card)
    - `ACCUMULATE` (Red header banner card)
    - `STRATEGIZE` (Black header banner card)
    - Red pill CTA button: `OPTIMIZE MY REPUTATION MANAGEMENT SYSTEM`.
  - **"Why Choose CoreUnity As Your Digital Marketing Agency" Section**: High-impact 6-card grid (3x2) with icons and detailed copy (`Data-Driven Marketing Solutions`, `Industry Experts`, `No Long-Term Commitment`, `Human-Driven AI`, `Cross-Industry Expertise`, `Competitive Pricing`) and red CTA `BOOST YOUR ONLINE AUTHORITY`.
  - **Editorial SEO Content Section ("Off-Plan Properties in Dubai")**: Complete editorial SEO guide consistent with home and main industries pages.
  - **Digital Strategy Development FAQs**: 10-Question clean underline 2-column accordion with animated disclosure toggle.
  - **Universal Footer**: Global master layout footer.

---

## 👥 19. About Us Page Visual Fix (`/about`)

Resolved missing team meeting visual in the "Creative Bold Digital Agency based In UAE" intro section:
- Connected `public/id-9.png` directly into [`resources/views/pages/about.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/pages/about.blade.php).
- Updated model accessor fallback in [`app/Models/AboutIntroSection.php`](file:///c:/Users/Administrator/Desktop/core/app/Models/AboutIntroSection.php) to `id-9.png`.
- Replicated asset to `public/image.png` for robust backward-compatibility.
- Verified live rendering at `http://127.0.0.1:8000/about` returning HTTP 200 with no broken image placeholders.

---

## 🚀 20. Services Page Full Implementation (`/services`)

Fully implemented all sections from Figma artboard (`public/Services.jpg`):
- **Hero Section**: Atmospheric mixed radial red/black glow (`rgba(130, 20, 30, 0.35)` to `#000000`), title `Digital Marketing Services`, subtitle, and `GET MY FREE PROPOSAL` CTA button.
- **Red Breadcrumb Banner**: Full-width `#cc2936` bar (`Home / Digital Marketing Services`).
- **A Strategy-First Digital Marketing Agency**: 2-column layout with value proposition copy, `GROW MY BUSINESS NOW` CTA, and `public/s-1.png` video testimonial card (Pedro Ribeiro).
- **Review & Trust Metrics Strip**: 150+ Google reviews, 100+ Clutch reviews, ★★★★★ 1,000+ client reviews.
- **Centered Proposal Card on White**: High-converting lead form with `public/bg-l.png` wavy background, full 7-row inputs connected to `/lead`.
- **How Internet Marketing Services Drive Business Growth**: 2-column section with checklist and `public/s-2.png` laptop working visual.
- **What Our Clients Say**: Dark wave background testimonial featuring Deepak Bhatia (`public/deepak-bhatia.png`), 5 red stars, and client quote.
- **CoreUnity Proprietary Tools**: 4-card interactive grid (CoreScore, CoreStats, CoreAI, CoreLocal) with diagnostic badges and watermarks.
- **9 Services Cards**: 3x3 grid with red rounded title headers and white card bodies.
- **Why Your Business Should Be Using Digital Marketing Services**: 2-column checklist with red bullet spheres + `BUILD MY DIGITAL SUCCESS` CTA.
- **Why Choose CoreUnity As Your Digital Marketing Agency**: 6 feature cards on subtle gray background.
- **Editorial SEO Content**: Dubai off-plan real estate editorial copy.
- **Digital Strategy Development FAQs**: 10-question clean underline accordion.

---

## 🧭 21. Navbar Mega Dropdown Menu

Added responsive hover mega dropdown menu for **Services** in [`resources/views/partials/navbar.blade.php`](file:///c:/Users/Administrator/Desktop/core/resources/views/partials/navbar.blade.php):
- **Desktop Mega Menu**: Smooth hover transition with debounce handling, 4-column layout covering all 12 service categories with soft light-pink pill badge headers and bulleted service items matching Figma artboard exactly.
- **Touch & Mobile Ready**: Full accessibility and backdrop handling.

---

## 🚀 23. Service Detail Page Full Implementation (`/services/detail` & `/services/digital-marketing`)

Fully implemented the Service Detail Page based on Figma artboard (`public/Sevice Details.jpg`) using assets `public/sd-1.png`, `public/sd-3.png`, `public/sd-4.png`, `public/sd-bg.png`, and extracted visual `public/sd-video.png`:
- **Hero Section**: Atmospheric red/black glow background with headline "Digital Marketing Services", "Grow Your Client Base With Data-Driven and Targeted Strategies", and "CONTACT US NOW" CTA.
- **Strategy Intro Section**: Two-column layout with headline "You Know What You Want, But You're Not Sure How To Get There", narrative copy, high-res video card with play badge (`public/sd-video.png`), and bottom 3 critical questions box.
- **ROI Driven Social Media Advertising & Management**: Dark wavy textured background (`public/sd-bg.png`) with 4 interactive platform accordions (Facebook, X/Twitter, Instagram, LinkedIn).
- **Our Work (Case Studies)**: "10+ Years of Proven Excellence", tab navigation filters (All, Digital Marketing, SEO, Social Media, Web Design), and 2 detailed case study cards:
  - Engineered DP World card (+120% conversion metric, Burj Khalifa visual `public/sd-4.png`).
  - University of Sharjah card (+103% conversion metric, university logo visual `public/sd-3.png`).
- **Experience Growth with Leading SMM**: Dark container with 4 key agency impact stats (100+ satisfied clients, 325+ campaigns, 15+ awards, 98% satisfaction).
- **Why You Need to Start With Strategy**: Clear strategic narrative explaining why strategy precedes execution.
- **2 Comparison Cards**: Side-by-side comparison featuring green checkmark card ("Strategic Approach") versus red cross card ("Random Execution").
- **Proposal Lead Form**: Centered high-converting card on white with `public/bg-l.png` wavy background, matching Home and Services pages.
- **Social Media Process**: 4 step cards (01 Discovery & Strategy, 02 Concept Development, 03 Identity Design, 04 Guidelines & Handoff).
- **Our Clients Logos**: Seamlessly embedded via `@include('partials.our_clients')`.
- **Editorial SEO Content ("Off-Plan Properties in Dubai")**: Verbatim copy, font size, font weight, and container width from `home.blade.php`.
- **Digital Strategy Development FAQs**: Verbatim 10-question FAQ accordion structure and JavaScript from `home.blade.php`.
- **Global Footer**: Universal standard footer via `@extends('layouts.app')`.
- **Routing**: Connected in `PageController::showService()` to map `/services/detail` and `/services/digital-marketing` directly to `pages.services.detail`.

---

## 🚀 24. Blog Main Page Full Implementation (`/blog`)

Fully implemented the Blog Main Page based on Figma artboard (`public/Blog Main Page.jpg`) using uploaded assets `public/b-1.png` through `public/b-7.png`:
- **Page Hero & Intro**: Breadcrumb (`Home / Insights`), headline ("Marketing insights for growing businesses"), and intro copy.
- **Featured Article Card**: High-impact card featuring `public/b-1.png` on the left, "Featured · Thrive Local" badge in `#cc2936`, headline ("How Do I Get More Google Reviews for My Business?"), description, author metadata, and underlined CTA link ("Read the article").
- **Editor's Picks (3x2 Grid)**: 6 cards featuring `public/b-2.png` through `public/b-7.png`, author metadata, article titles, and light gray footer bar with "EDITOR'S PICKS" label and red arrow button.
- **Get The Weekly Briefing (Newsletter Banner)**: Full-width red card (`#cc2936`) with newsletter copy and email subscription form.
- **Latest Articles Section**: Category filter pills (All, SEO, Reputation, Paid Media, Content, Web Design), search input, and outer bordered card containing 6 article rows with thumbnails, category tags, headlines, author, and dates, followed by centered "Show More Articles" button.
- **Digital Strategy Development FAQs**: Verbatim 10-question FAQ accordion structure and JavaScript from `home.blade.php`.
- **Global Header & Footer**: Integrated via `@extends('layouts.app')` with active Blog navigation indicator.

---

## 🚀 26. Contact Us Page Lead Proposal Form Redesign (`/contact`)

Updated the right-side form container on `resources/views/pages/contact.blade.php` to match the dark lead proposal card design:
- **Container Styling**: Dark graphite container (`bg-[#18181b] border border-white/10 rounded-[28px] p-6 sm:p-8 lg:p-9 shadow-2xl`).
- **Input Fields**:
  - Row 1: `First Name` & `Last Name` (2 columns).
  - Row 2: `Company / Organization*` & `Website` (2 columns).
  - Row 3: `Email Address*` & Phone input with placeholder `UAE +1 · 236-236-2333` (2 columns).
  - Row 4: Custom dropdown selects for `Monthly Marketing Budget*` & `Company Size*` (2 columns) with custom chevrons.
  - Row 5: `How did you hear about CoreUnity?` dropdown select.
  - Row 6: `Tell us about your business` textarea.
  - Row 7: Checkbox consent `☑ I consent to receive notifications and promotional messages`.
  - Row 8: Action button `SEND MY FREE PROPOSAL` in brand red (`#cc2936 hover:bg-[#b0222e]`).
  - Row 9: Urgent call footnote `In a hurry? Give us a call now at +971 50 555 9646`.
- **Backend & State Integration**:
  - Connected to `route('lead.submit')` with AJAX handling and automated lead details compilation.
  - Polished dark success state and responsive layouts.

---

## 🚀 27. Case Study Main Page & Navigation Alignment (`/case-study`)

Fully implemented the Case Study page based on `public/Case Study.png` and aligned all navigation and routing exclusively to `/case-study`:
- **Navbar Text & URL Updated**: Replaced "Portfolio" (`/portfolio`) with **"Case Study"** (`/case-study`) across both desktop and mobile navigation menus with active state highlighting.
- **Single Canonical Route (`/case-study`)**:
  - `http://127.0.0.1:8000/case-study` is the only active endpoint for the Case Study main page.
  - Old/redundant endpoints `/portfolio` and `/case-studies` have been blocked with explicit `404 Not Found` responses to prevent duplicate content or routing confusion.
- **View File Consolidation**: Master view consolidated into `resources/views/pages/case-study.blade.php`.
- **Atmospheric Dark Hero Banner**: Red ping indicator with "Case Studies", headline ("Stories of strategy, creativity, and measurable impact."), and narrative description.
- **"OUR WORK" & 6 Innovation Cards Grid**:
  - Section header: Centered red dot with "OUR WORK" and headline ("10+ Years Exp but Countless Innovations").
  - Category filter pills: `Website`, `Mobile App` (active in brand red `#cc2936`), `SMM`, `PPC`, `PRINT`, `SEO`, `BRANDING`.
  - 6 Cards Grid (3 Rows x 2 Columns):
    - Each card styled with subtle wave background `public/sd-bg.png`.
    - DP World cards (Cards 1, 3, 5): Headline ("Engineered DP World for Global Reach"), metric ("120 %" in `#cc2936`), subtext ("A surge in wbsite visitors during key events."), red button "View Case Study", and Burj Khalifa graphic `public/sd-4.png`.
    - University of Sharjah cards (Cards 2, 4, 6): Headline ("Seamless User Experience for University of Sharjah"), metric ("103 %" in `#cc2936`), subtext ("boost in customer engagement and user journey."), red button "View Case Study", and dome logo `public/sd-3.png`.
- **"START THE CONVERSATION / Get My FREE Digital Marketing Proposal" Section**:
  - Reusable partial `partials/get_free_proposal_form.blade.php` matching `/services` dicto with `public/bg-l.png` wave background.
  - Left column: Label "— START THE CONVERSATION", multiline headline with red text highlights (`Get`, `My FREE`, `Digital`, `Marketing`, `Proposal`).
  - Right column: Clean white form fields with `First Name*`, `Last Name*`, `Email Address*`, `Phone*`, `Company/Organization`, `Website`, `Monthly Marketing Budget`, `Company Size`, `Message`, `How did you hear about US?`, red `SUBMIT` button, and AJAX submission.
- **Digital Strategy Development FAQs**: Verbatim 10-question FAQ accordion structure and JavaScript from `home.blade.php`.
- **Global Header & Footer**: Universal standard header and footer via `@extends('layouts.app')`.

### 28. Dedicated Case Study Detail Page (`/case-study/{slug}`)
- **Design & Layout**:
  - Implemented based on `public/Case Study Detail.png` and mockup visual `public/cs_image.png`.
  - **Atmospheric Dark Hero**: Pill badge "Case Studies" with animated red pulse, title "Stories of strategy, creativity, and measurable impact."
  - **Main 2-Column Content**:
    - **Left Column (8 cols)**: Main mockup visual (`public/cs_image.png`), structured headings and bullet points for Project Overview, Project Goal, The Challenge, Our Approach, The Outcomes, plus social share icons (Facebook, Instagram, YouTube, LinkedIn, X).
    - **Right Column (4 cols, Sticky Sidebar)**:
      - Quick Contact Card with `Core Unity Logo-05.svg`, phone `+971 50 555 9646`, direct Call button and WhatsApp button.
      - "Experience Growth with Leading SMM" dark poster card with 2x2 statistics grid (100+ Brands Transformed, 300+ Wins Delivered, 15+ Years of Innovation, 98% Client Satisfaction).
  - **Red CTA Strip**: "Ready to grow your brand? / Contact with us &rarr;".
  - **Testimonial Section**: "Amazing Software Services" by Alex Hales (`partials.testimonial_light`).
  - **Off-Plan Properties in Dubai Section**: Verbatim text and structure matching `home.blade.php`.
  - **Digital Strategy Development FAQs**: 10-question accordion grid with interactive JavaScript toggle.
- **Routing & Link Integration**:
  - All cards on `/case-study` link to their respective clean slugs (e.g., `/case-study/engineered-dp-world-for-global-reach`, `/case-study/seamless-user-experience-for-university-of-sharjah`).
  - Handled dynamically via `PageController::showCaseStudy($slug)`, returning the unified detail template with full HTTP 200 response.

### 29. Services Navbar Dropdown Dynamic Slugs (`/services/{slug}`)
- **Static `/services/detail` Removed**: Visiting `/services/detail` strictly aborts with a 404 response to eliminate generic static URLs.
- **Dynamic Endpoints**: All service links and category badges inside the navbar mega menu dropdown now point to unique dynamic slugs under `http://127.0.0.1:8000/services/{slug}` (e.g., `/services/ecommerce-web-development`, `/services/local-seo`, `/services/google-ads-management`).
- **Dynamic View Rendering**: `PageController::showService($subservice)` dynamically formats the slug into human-readable titles (e.g., "E-Commerce Web Development | CoreUnity Solutions Dubai") and serves the dedicated detail page template with HTTP 200 OK.

### 30. Homepage "OUR WORK" Interactive Category Tabs Filter
- **Zero Page Reload / Redirect**: Replaced static category links with interactive `<button type="button">` elements powered by `switchOurWorkCategory(categoryId, button)`.
- **Active Tab Styling**: The currently selected tab highlights in brand red with an underline (`text-[#cc2936] font-bold border-b-2 border-[#cc2936] pb-1`), while inactive tabs remain muted gray.
- **Instant Client-Side Filtering**: Cards seamlessly filter based on the active category (`website`, `mobile-app`, `smm`, `ppc`, `print`, `seo`, `branding`).
- **Targeted Navigation**: Card containers and visuals do not trigger page navigation; a new page is opened strictly when the user clicks the dedicated 'View Case Study' button.

### 33. Universal Blog Detail Page UI Standardization (`/blog/{slug}`)
- **Unified Master Template (`resources/views/pages/blog/detail.blade.php`)**:
  - All blog cards across the website (Blog Listing page `/blog`, Homepage blog section, and Related Articles at the bottom of blog detail pages) now strictly render the exact same high-fidelity Figma layout.
  - Replaced legacy disparate templates (`business-website-features`, `daily-manual-tasks`, `google-ads-vs-meta-ads`, `pages/blog-detail.blade.php`) with the standardized master view.
  - **Standardized Features Across All Slugs**:
    - Atmospheric dark hero banner ("Our Blogs" glowing pill, "Stories of strategy, creativity, and measurable impact.").
    - 8-column main article area featuring guide headings, `bd-1.png` graphic, step-by-step numbered instructions, summary comparison table with red header, and social share bar (Facebook, Instagram, YouTube, LinkedIn, X, Copy Link).
    - 4-column sticky sidebar featuring CoreUnity phone card with direct Call & WhatsApp buttons, plus the Airtel Case Study poster banner (`bd-2.png`).
    - 10-question "Digital Strategy Development FAQs" accordion grid.
    - 3-card Related Articles grid seamlessly linking back into the unified template.

### 34. Case Study Detail Page Social Share & Red CTA Strip UI Alignment
- **Social Share Icons Alignment**:
  - Replaced generic inline grayscale SVGs with high-fidelity asset badges (`fb.png`, `insts.png`, `yt.png`, `link.png`), an X icon badge with hover scaling, and an interactive Copy Link button (`alert('Link copied to clipboard!')`).
- **Red CTA Strip Button & Typography Parity**:
  - Replaced the generic black pill (`rounded-full bg-white text-black`) with the exact rectangular rounded-xl card (`rounded-xl bg-white text-[#cc2936] font-bold`) and arrow indicator (`Contact with us →`), fully matching the Figma aesthetic shown in Image 1.

### 35. Unified "Get My FREE Digital Marketing Proposal" Section Across All Pages
- **Standardized Single Shared Partial (`resources/views/partials/get_free_proposal_form.blade.php`)**:
  - Updated the left-side heading typography to the large, bold font style:
    `text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.08] tracking-tight mb-6`
  - Text markup structure matching design:
    `Get<br>My FREE<br><span class="text-[#cc2936]">Digital<br>Marketing</span><br>Proposal`
- **100% Elimination of Inline Duplication**:
  - Replaced inline duplicate sections across all pages with `@include('partials.get_free_proposal_form')`:
    - `resources/views/pages/case-study.blade.php`
    - `resources/views/pages/services.blade.php`
    - `resources/views/pages/services/detail.blade.php`
    - `resources/views/pages/industries.blade.php`
    - `resources/views/pages/industries/detail.blade.php`
    - `resources/views/pages/city-detail.blade.php`
  - Guarantees complete design and typography parity across every single page with zero style drift or maintenance overhead.

### 36. Blog Page "Latest Articles" Interactive Category Filter & Live Search
- **Dynamic Category Tabs (`All`, `SEO`, `Reputation`, `Paid Media`, `Content`, `Web Design`)**:
  - Clicking any tab switches active state styling (active red pill `bg-[#cc2936] text-white font-bold shadow-sm`) without page reload.
  - Instantly filters the articles list to show only articles belonging to the selected category.
- **Real-Time Live Search Input**:
  - Typing in the "Search Articles" input field instantly filters articles by matching keywords against titles, categories, and author names.
  - Integrates seamlessly with category selection for compound filtering.
- **Dynamic Count & Empty State Handling**:
  - Dynamically updates the article counter indicator (`X Articles` / `20 Articles`).
  - Displays a clean, user-friendly empty state with a "Reset Filters" button when no articles match the active search or category.
  - "Show More Articles" button smoothly expands or contracts items based on filter context.

### 37. Blog Page Top Navbar Header Band Height Alignment
- **Fixed Height Mismatch**:
  - Replaced the oversized background header band (`min-h-[140px] md:min-h-[155px]`) in `resources/views/pages/blog.blade.php` with the standard navbar height `h-[76px] md:h-[80px]`.
  - Ensures the top navbar on `http://127.0.0.1:8000/blog` renders with the exact same compact height and vertical spacing as `http://127.0.0.1:8000/services` and all other pages.

### 38. Global Footer Bottom Copyright & Navigation Links Bold Styling
- **Typography & Weight Alignment**:
  - Updated the bottom bar links and divider slashes in `resources/views/partials/footer.blade.php` (`Refer CoreUnity`, `Terms`, `Privacy Policy`, `Sitemap`, `Contact Us`, and `/`) to bold, high-contrast pure white text (`font-bold text-white hover:text-[#cc2936] transition-colors`).
  - Styled `© 2026 - CoreUnity Solutions` with refined `text-gray-300 font-medium`, matching Figma and screenshot Image 3 pixel-for-pixel.





### 39. CMS Light Theme + Home Page CMS Cleanup (10 Dec 2026)
- **UI unchanged**: No public UI design/content change. Home hero renders the exact same text; only the "Our Global Presence" label is now read from the CMS with the identical fallback text.
- **CMS global theme (very light)**: Filament panel font changed to **Poppins**, primary color changed from Indigo to brand **Red (#C02330 accent)**, gray changed to Neutral (`app/Providers/Filament/AdminPanelProvider.php`). `public/css/filament-custom.css` purple/indigo gradients replaced with white/#fafafa surfaces and light red tints (#fdf2f3); active sidebar item is light red with red text; Save/primary button is brand red. Admin-only section views (`resources/views/filament/pages/section-tab-pane.blade.php`, `sections-table.blade.php`) indigo classes changed to red.
- **Horizontal section tabs**: `.fi-sc-tabs` / `.fi-tabs` forced to one horizontal row with sideways scroll in `filament-custom.css`, so General / Content Blocks / Hero Section / Services Highlights / Core Strengths / SEO & Meta stay horizontal.
- **Home CMS labels cleaned** (`app/Filament/Resources/Pages/Schemas/PageForm.php`, General + Content Blocks + Hero + Services Highlights + Core Strengths + SEO tabs): section descriptions and helper texts removed; input labels now simply name the input (e.g. "Page Title", "Page Slug", "Title", "Button Text"). Note: General/Content Blocks/SEO tabs are shared, so their labels are also cleaner when editing other pages — CMS only, no data/UI change. About/Services/Blog/Contact tabs untouched.
- **Hero CRUD guaranteed**: Home hero text already came from the `hero_sections` table via Pages > Home > Hero Section. Now `EditPage` fills the exact current UI texts as defaults when the record/fields are empty (title, "Schedule a call", "Our Global Presence", USA/UAE/Saudi Arabia/Pakistan) and **creates** the hero record on save if it does not exist (previously save did nothing when no record existed).
- **New editable hero label**: `hero_sections.global_presence_label` (migration `2026_12_10_000001_add_global_presence_label_to_hero_sections_table`, default `Our Global Presence`) added to CMS Hero tab and `HeroSection` fillable; `home.blade.php` prints it with identical fallback.
- **Live step (senior)**: run `php artisan migrate` on live (adds the one column), then clear caches. See the senior PDF delivered with this update. No other migration/table change.

### 40. Home CMS — Total 4 Sections, Full CRUD (10 Dec 2026)
- **Supersedes the 6-tab Home layout in Section 39.** Home page edit (Pages > Home > Edit) now shows **total 4 horizontal tabs, in UI order**: 1) **General**, 2) **Hero Section**, 3) **Services Highlights** (the white-cards UI section below the hero: Websites & Branding / Growth Strategy / Digital Marketing), 4) **Core Strengths** (the next dark UI section: "What Makes Our Digital Marketing Agency Stand Out?" with 6 points + collage images).
- **Hidden for Home only**: Content Blocks and SEO & Meta tabs are hidden when editing the Home page (`->visible(fn (?Page $record) => $record?->slug !== 'home')` in `PageForm.php`). No data/schema deleted; other pages keep both tabs. Note: Home SEO meta can no longer be edited from Pages > Home while this 4-tab layout is in place; existing meta values are preserved (save explicitly unsets `blocks`, `content`, `sections`, `meta_title`, `meta_description` for Home in `EditPage` so hidden-tab data is never overwritten).
- **Full CRUD for the 4 sections**: Hero (title, subtitle, description, button text/link/icon, hero/globe images, Global Presence label + countries repeater, logo ticker, press logos repeater), Services Highlights (badge/title/active, Card 1 icon/title/description/image, Card 2 background image/title/links repeater, Card 3 icon/title/description/badge text/image), Core Strengths (badge/title/background image/active, 6 strength points repeater with number/title/description, 6 collage images). All render from CMS in `home.blade.php` with identical fallback texts, so the final UI design/text is unchanged.
- **Defaults + create-on-save**: `EditPage` fills exact current UI texts as defaults when a section record/field is empty (existing DB values always win) and **creates** the Services/Core Strengths record on save if it does not exist (previously save did nothing when no record existed; hero already worked this way from Section 39).
- **New editable Card 3 badge + image**: `services_sections.card_3_badge_text` (migration `2026_12_10_000002_add_card_3_badge_text_to_services_sections_table`, nullable, default `Don't Settle For Slow Growth!`, rollback drops the column) added to CMS Card 3, `ServicesSection` fillable, and `home.blade.php` with identical fallback. Card 3 image in `home.blade.php` now uses the CMS `card_3_image` when set, otherwise the same `laptop_chart.png` as before.
- **Labels**: short input names only in the 4 Home tabs, no helper/description text (unchanged from Section 39 cleanup). Light CMS theme from Section 39 kept.
- **Live step (senior)**: pull code, run `php artisan migrate --force` (adds `hero_sections.global_presence_label` from Section 39 + `services_sections.card_3_badge_text`), then `php artisan optimize:clear`. See the v2 senior PDF, which covers both Section 39 and Section 40 changes together.

### 41. Home CMS — Long Content + FAQs Sections Added, Total 6 Sections (10 Dec 2026)
- **Supersedes the 4-tab Home layout in Section 40.** Home page edit (Pages > Home > Edit) now shows **total 6 horizontal tabs, in order**: 1) **General**, 2) **Hero Section**, 3) **Services Highlights**, 4) **Core Strengths**, 5) **Long Content**, 6) **FAQs**. Content Blocks and SEO & Meta remain hidden for Home only (data kept, other pages unchanged, Home SEO meta preserved on save as in Section 40).
- **True UI order note**: On the Home page UI, Long Content (editorial/Off-Plan content) and FAQs are **not** immediately after Core Strengths — Our Work, Our Clients, Passionate Team, Testimonials and Blog sections come in between, then Long Content, then FAQs, then the footer. The two new CMS tabs were added after Core Strengths as requested; the UI section order itself is unchanged.
- **Long Content CRUD** (new table `long_content_sections`, model `App\Models\LongContentSection`): content blocks repeater — Heading, Text (blank line = new paragraph), List Style (No List / Bullets / Numbers / Simple List), List Items repeater (Bold Text + Text, reorderable), Closing Text — plus Active toggle. Blocks can be added, removed and reordered from the CMS.
- **FAQs CRUD** (new table `faq_sections`, model `App\Models\FaqSection`): Title, Description, Active toggle, Questions repeater (Question + Answer, add/remove/reorder). Items render in the same 2-column layout (first half left, second half right).
- **Home only**: `HomeController` passes the Long Content/FAQ records only to the Home page. Both sections are shared partials (`partials/editorial_seo_section`, `partials/digital_strategy_faqs`) also used on Services/Blog/Case Study/Industries/City pages — those pages receive no CMS record and keep showing the exact previous hardcoded texts (now the model defaults), so only the Home page content changes when edited in the CMS.
- **Defaults + create-on-save**: `LongContentSection::defaultBlocks()` and `FaqSection::defaultItems()` hold the exact current UI texts (6 long-content blocks, 10 FAQ items). `EditPage` fills them as CMS defaults when no record exists and **creates** the record on save. Rendering fallbacks use the same defaults, so the final UI design/text is unchanged until edited. Table-existence guards (`Schema::hasTable`) in `HomeController`/`EditPage` keep the site working before the migration runs.
- **Migration**: `2026_12_10_000003_create_long_content_and_faq_sections_tables` creates `long_content_sections` (`blocks` json, `is_active`) and `faq_sections` (`title`, `description`, `items` json, `is_active`). No existing table/data changed; rollback drops both new tables.
- **Labels**: short input names only in the new tabs, no helper/description text. Light CMS theme from Section 39 kept.
- **Live step (senior)**: pull code, run `php artisan migrate --force` (adds `hero_sections.global_presence_label`, `services_sections.card_3_badge_text`, and the two new tables), then `php artisan optimize:clear`. See the v3 senior PDF, which covers Sections 39–41 together.

### 42. Home CMS — Left Section List + Right Form Layout (10 Dec 2026)
- **Supersedes the horizontal-tabs layout note in Sections 39–41.** Home page edit (Pages > Home > Edit) now shows the 6 sections as a **vertical list on the left** (1) General, 2) Hero Section, 3) Services Highlights, 4) Core Strengths, 5) Long Content, 6) FAQs) with the selected section's form on the **right**, using Filament's native vertical tabs (`->vertical(fn (?Page $record): bool => $record?->slug === 'home')` in `app/Filament/Resources/Pages/Schemas/PageForm.php`).
- **Home only**: the vertical layout applies only when editing the Home page. Other pages keep Filament's default horizontal tabs. Content Blocks and SEO & Meta remain hidden for Home only (data kept, Home SEO meta preserved on save as in Section 40).
- **Styling**: `public/css/filament-custom.css` no longer forces tabs into one horizontal row; tab items are styled as a light section list and the active item gets a light red tint (#fdf2f3) with brand-red (#C02330) text/icon. Light CMS theme (Poppins, brand red) from Section 39 unchanged. On small screens Filament's vertical tabs stack.
- **No other change in this pass**: no field/CRUD/data/schema change, no new migration, public UI untouched.
- **Live step (senior)**: same as Section 41 — pull code, run `php artisan migrate --force` (adds `hero_sections.global_presence_label`, `services_sections.card_3_badge_text`, and the `long_content_sections` / `faq_sections` tables), then `php artisan optimize:clear`. See the v4 senior PDF, which covers Sections 39–42 together.

### 43. Global Sections — Our Clients Logos + Our Team CRUD (10 Dec 2026)
- **Already global, now completed**: The Home "Our Clients / 5-Star Rated, Works with CoreUnity Solutions" logos section and the "Our Passionate Team / The Brilliant Minds Behind Our Success" team section were already separate entries under CMS **Global Section** (`Our Clients Logos`, and `Team Members` now renamed **Our Team**). This pass completes and guarantees their CRUD; no new section/table was needed.
- **Our Clients Logos CRUD**: Badge, Title, Active, Globe Image, Globe Text ("500+ Clients worldwide"), Background Image, and Logos repeater (Image, Name, Link; add/remove/drag-reorder). Defaults are the exact current UI texts/logos (`OurClientsSection::defaultLogos()`), filled in the form when the record/fields are empty.
- **Our Team CRUD**: Badge, Title, Active, Badge Image (red overlay icon), and Members repeater (Name, Role, Image; add/remove/reorder). Defaults are the exact current UI texts/members (`TeamSection::defaultMembers()`), filled in the form when empty. The no-record fallback roles in `partials/team.blade.php` were aligned to the current UI (Managing Partner / Sr. Developer / Marketing Manager).
- **Create fixed**: Both resources now register a Create page (`CreateOurClientsSection`, `CreateTeamSection`), so the list-page Create button works and a record can be created from the CMS if none exists; saving redirects to Edit.
- **One edit updates everywhere**: All UI usages render the same global record via `OurClientsSection::current()` / `TeamSection::current()` (active record, latest updated; `Schema::hasTable` guarded) — Home, About, 18 service pages (incl. detail/all), 7 industry pages, and the `blocks/our_clients`, `blocks/team`, `blocks/global_component` block renderers. The clients block previously passed the record under the wrong variable name (`clientSection`); fixed to `ourClients`. Note: page-builder blocks explicitly set to non-global (`use_global = false`) keep their own custom variant by design.
- **Labels**: short input names only in both forms, descriptions/placeholders removed. Light CMS theme unchanged. Public UI design/text unchanged.
- **No migration in this pass**: existing `our_clients_sections` / `team_sections` tables are reused. Cumulative live step remains: pull code, `php artisan migrate --force` (Sections 39–41 migrations), `php artisan optimize:clear`. See the v5 senior PDF, which covers Sections 39–43 together.

### 44. Global Section — Simple & Friendly Cleanup (10 Dec 2026)
- **All 6 Global Section entries renamed to plain names** so they are understood at first open: Our Work Showcase → **Our Work**, Our Clients Logos → **Our Clients**, Client Reviews (Marquee) → **Client Reviews**, Blog Showcase Section → **Blog**, **Our Team** (unchanged), **Testimonials** (unchanged). Menu, page titles and model labels use the same short names.
- **No faltu text**: every description, helper text and example placeholder was removed from all Global Section forms (verified by grep — zero left). Field labels are short plain words only (Badge, Title, Text, Photo, Name, Role, Link, Image, Active), section headings are short (Heading, Cards, Reviews, Posts, Members, Logos), and fields follow the UI top-to-bottom order.
- **Friendly repeaters**: each repeater item shows its own name/title (category, card, review, post, logo, member) and the add button says exactly what it adds (Add Category, Add Card, Add Review, Add Post, Add Logo, Add Member).
- **Simple list tables**: ID column removed; columns are Badge / Title / Active (Testimonials: Title / Name / Role / Active), Last Updated hidden by default, empty state is just "Nothing here yet".
- **Create entry fixed for the remaining sections**: Our Work, Client Reviews, Blog and Testimonials now register Create pages (like Our Clients / Our Team in Section 43), so the list Create button works everywhere and saving redirects to Edit. No records or routes were deleted.
- **No other change in this pass**: labels/names/layout text only — no field-name, data, schema or CRUD-behaviour change, no new migration, public UI untouched.
- **Live step (senior)**: same cumulative step as Section 43 — pull code, `php artisan migrate --force` (Sections 39–41 migrations only), `php artisan optimize:clear`. See the v6 senior PDF, which covers Sections 39–44 together.

### 45. Global Testimonials — Multiple Cards, Auto-Rotate Slider, BG Left (10 Dec 2026)
- **Cards in Global Section > Testimonials**: the dark "Our Clients" testimonial section now holds **multiple cards** in one global record. CMS form is simple: Badge, Active, and a **Cards** repeater (Title, Subtitle, Rating 0–5, Review, Photo, Name, Role, Location). SEO can **add** a card (Add Card), **delete** a card, and **drag-drop reorder** cards — the CMS order is the UI order (first card shows first, then the next, and so on). Short labels only, no helper text.
- **Auto-move**: cards rotate automatically **every 5 seconds** with a fade, loop back to the first, and pause on hover/focus/touch. Single card = no rotation. Respects `prefers-reduced-motion`.
- **Default cards** (exact current UI, nothing invented): 1) "Amazing Software Services" — Alex Hales, Managing Partner. 2) "What Our Clients Say" — Deepak Bhatia, President A1 Committed Autocare, Arlington, Texas, 5 stars. An old single-card record automatically shows both cards until saved from the CMS.
- **One edit updates everywhere**: shared partials `partials/testimonial_dark` (Home, Services, City pages) and `partials/testimonial_light` (service/industry/case-study detail pages + global block) render the same global cards in the same order. City pages keep their city name inside the card text (Arlington is replaced with the city name).
- **BG fix (only UI change)**: the wave background is now on the **left** side on every card/page, like the Home design. The right-side background (`bg-r.png`) on City and Industries pages was changed to left (`bg-l.png` / left gradient); no `bg-r.png` usage remains. Industries keeps its own heading/button text — only its background side changed. No other UI design/text change.
- **Migration**: `2026_12_10_000004_add_cards_to_testimonial_sections_table` adds nullable `cards` json to `testimonial_sections` (guarded, rollback drops the column). Old single-card columns stay and are synced from the first card on save, so nothing breaks before/after migration.
- **Live step (senior)**: pull code, run `php artisan migrate --force` (now Sections 39–41 + this `cards` column), then `php artisan optimize:clear`. See the v7 senior PDF, which covers Sections 39–45 together.

### 46. Global Footer — FAQ Ke Neeche Wala Section Global Section Mein (10 Dec 2026)
- **What is below FAQs on Home**: directly the **footer** (white top strip: logo, about text, social icons, CALL number, Contact Us / About Us links; then black area: "Growing Businesses Since 2005", city columns, copyright + bottom links). There is no separate visible form section below FAQs on Home (the Schedule a Call form is a hidden modal, unchanged).
- **Moved to Global Section**: the existing Footer resource moved from Site Settings > "Footer & Newsletter" to **Global Section > Footer** (sort 7, after Testimonials). One edit there updates the footer everywhere it appears (Home, all pages using the app layout, and the global page-builder block) via `FooterSection::current()`.
- **Simple friendly form** (short labels, no descriptions/helper/placeholder text, UI top-to-bottom order): Top (Active, Logo, Text), Social (Facebook, Instagram, YouTube, LinkedIn, TikTok links; clear a link to hide its icon), Call (Label, Phone), Links repeater (Contact Us / About Us; add/delete/drag-drop), Bottom (Heading, Cities 1–4 repeaters, Copyright, Bottom Links repeater). Create page registered; list table simplified (Phone / Active).
- **Previously hardcoded, now CMS-wired with identical defaults**: about text, logo (default `logo1.png`), CALL label, Contact/About links, heading, the 4 city columns (dummy city names and their `/city/karachi` links kept exactly as before by default), copyright ("© 2026 - CoreUnity Solutions"), and bottom links (Refer CoreUnity, Terms, Privacy Policy, Sitemap, Contact Us). Old unused fields (newsletter, address, email, service/industry columns) are no longer shown in the form; their data/columns are kept, not deleted.
- **Migration**: `2026_12_10_000005_add_global_footer_fields_to_footer_sections_table` adds nullable `about_text`, `call_label`, `top_links`, `heading`, `city_col_1`–`city_col_4`, `bottom_links` to `footer_sections` (guarded, rollback drops them). Defaults in the model keep the UI identical before/after migration and before any CMS save.
- **Live step (senior)**: pull code, run `php artisan migrate --force` (Sections 39–46 together), then `php artisan optimize:clear`. See the v8 senior PDF.
- **Hero press logos verified + defaults gap fixed**: the hero ticker logos (Al Jazeera, Zaaya, Gulf News, Khaleej Times, Arabian Business) are editable in **Pages > Home > Hero Section > Press Logos** — each logo has Image, Name (alt/title) and Link, with Add Logo, delete and drag-drop reorder; the ticker renders from CMS in that order. Previously the 5 current logos did not fill the CMS form when the DB field was empty (only UI fallback), so they could not be updated in place; now `HeroSection::defaultMediaLogos()` fills the form with the exact current logos in both the Home Hero tab and the standalone Hero Section form (short labels Image/Name/Link, no helper text there). No migration for this.

### 47. CMS Fix Pass — Local Check Issues (10 Dec 2026)
- **Images missing / not changing**: new shared `App\Support\ImageUrl` resolver used by all section models. CMS image values may be uploaded storage paths (`hero/logos/x.png`), legacy public-root filenames (`zaaya.png`, `svg2.png`) or URLs; resolver checks `public/`, `public/images/` and `storage/app/public/` so the file is found wherever it actually lives. Press-logo ticker shows the logo name as text if the image file is missing instead of a broken icon; Services card images hide instead of showing broken icons. Note: public image files are not in the zip — restore them from backup locally (they already exist on live).
- **Footer logo invisible**: default footer logo changed from white `logo1.png` to dark `logo2.png` on the white footer strip (a CMS-uploaded logo still wins).
- **Per-section Save, right side**: every Home section (General, Hero, Services Highlights, Core Strengths, Long Content, FAQs) has its own Save button in the section header (right side) that persists only that section's record. Every Global Section form section also has its own Save button in its header; the main form Save/Cancel actions are right-aligned via CSS.
- **Hero sidebar**: Hero Section now has an inner left sidebar — Content / Button / Global Presence / Press Logos — only UI-visible parts.
- **No HTML tags in CMS text**: hero title is plain text in CMS (existing `<br className=...>` values are stripped on fill and on save); the line break is handled in Blade. Defaults audited — no tags in CMS text defaults.
- **Nothing in CMS that is not on UI**: Hero Subtitle, Description, Hero Image, Globe Image and Logo Ticker removed from Home Hero and standalone Hero forms (DB columns/data kept). Global Section forms audited the same way (descriptions/helper/placeholder text zero).
- **Global Presence compact**: countries are a compact 4-column grid of small inputs with add/delete/drag-drop, not huge cards. Footer city/link repeaters are compact 2-column grids.
- **Services Highlights**: card images resolve via the shared resolver (uploads actually change); Card 2 links drag-drop reorder; each card has a Position number to change card order on UI.
- **Long Content = one rich editor**: single Filament RichEditor (bold/italic/underline/strike/link, H2/H3, bullet/numbered lists, blockquote, image attach, undo/redo) + Active toggle. Default content is the exact previous long content as HTML; legacy `blocks` data kept untouched for rollback. New nullable `long_content_sections.content` column.
- **Black line between FAQ and footer fixed**: stray `@endphpp` typo in footer partial printed a "p" on a black bar; fixed to `@endphp`.
- **FAQs**: duplicate questions removed from defaults (8 unique), accordion/order/active verified in code; per-section Save + Active toggle.
- **Active/Hide toggle per section**: small Active toggle at the top of each Home/Global section, default Active; hiding removes that section from the UI. Hero gained `hero_sections.is_active` (default true).
- **Migration**: `2026_12_10_000006_add_section_active_and_long_content_editor` adds `hero_sections.is_active`, `long_content_sections.content`, `services_sections.card_1_order/card_2_order/card_3_order` (guarded, rollback drops them).
- **Live step (senior)**: pull code, run `php artisan migrate --force` (Sections 39–47 together), then `php artisan optimize:clear`. See the v9 senior PDF.

### 48. Correction Pass 2 — Hero Vertical, One Save, Drag-Drop Cards (10 Dec 2026)
- **Hero vertical**: inner Hero sidebar/sub-sections (Content/Button/Global Presence/Press Logos) removed from Home Hero and standalone Hero form. All hero fields now come one below another: Active, Title, Button Text/Link/Icon, Global Presence Label + compact Countries, Press Logos. This supersedes the Section 47 hero-sidebar note.
- **One Save Changes button per section**: Home sections (General, Hero, Services Highlights, Core Strengths, Long Content, FAQs) each have exactly one right-side Save Changes button; duplicate saves inside cards/subsections removed. Home edit bottom duplicate Save removed (Cancel kept). Each Global Section (Our Work, Our Clients, Client Reviews, Blog, Our Team, Testimonials, Footer, Hero) has exactly one right-side Save Changes button; duplicate subsection saves and bottom duplicate Save removed (Cancel kept). This supersedes Section 47 per-subsection save note.
- **Services cards drag-drop**: Position input deleted. The 3 designed cards (Websites & Branding white, Growth Strategy dark, Digital Marketing white) are now one reorderable Cards repeater — drag a card up/down with the mouse; CMS order is UI order, each card keeps its design. Add/delete are disabled (3 fixed designs). Stored in existing `services_sections.cards` json; legacy `card_*` columns and order columns are synced on save for rollback. This supersedes Section 47 Position note.
- **`[object Object]` icon fix**: upload values are normalized (string/array/object/json) on fill, save and render via `App\Support\ImageUrl::normalize()` / `normalizeArray()` for Services, Hero press logos and all Global Section image fields, so FileUpload never receives an object.
- **No new migration** in this pass (cards json column already existed). Cumulative migrations remain 2026_12_10_000001–000006.
- **Live step (senior)**: pull code, run `php artisan migrate --force` (Sections 39–48 together), then `php artisan optimize:clear`. See the v10 senior PDF. GitHub push last, after local re-check.

### 49. Correction Pass 3 — Edit Page Heading + Delete Button Removed (10 Dec 2026)
- **Heading removed**: the big page heading (e.g. "Edit Home") is removed from all CMS edit pages (Pages/Home edit, Global Section edit pages, and every other resource edit page) via `getHeading(): string { return ''; }`. Small breadcrumbs remain.
- **Delete button removed**: the top-right Delete header action is removed from all CMS edit pages (`getHeaderActions()` returns `[]`). List pages and table row actions are unchanged. Save/Cancel behaviour is unchanged (one Save Changes per section, right side, from Section 48).
- **No other change**: no field/data/schema change, no new migration. Cumulative migrations remain 2026_12_10_000001–000006.
- **Live step (senior)**: pull code, run `php artisan migrate --force` (Sections 39–49 together), then `php artisan optimize:clear`. See the v11 senior PDF. GitHub push last, after local re-check.

### 50. UI Images Auto-Saved in CMS + Summernote Editor (10 Dec 2026)
- **Har UI image CMS mein apni position par**: Home + Global sections ki tamam images ab CMS field mein current UI image ke saath khulti hain (preview dikhta hai), khaali field form load par auto-fill hota hai, Save par wahi path DB mein save ho jata hai, aur image change karne se UI badal jati hai. Shared `App\Support\CmsImageDefaults` (current UI paths) + `App\Filament\Components\ImageField` (legacy public-root filename ka bhi preview, `[object Object]` nahi). Image remove karne par current UI default wapas save ho jata hai; repeater item delete karna kaam karta hai.
- **Hero**: Button Icon (`Core Unity Logo-05.svg`), **Globe Image wapas add** (`earth_globe.png` — ye UI par hai), Press Logos 5 (`al-jazeera.png`, `zaaya.png`, `gulf_logo.png`, `khaleej_logo.png`, `arabian_logo.png`). Hero vertical hi hai, koi inner section nahi.
- **Services Highlights**: har card ka Icon + Image auto-filled — Websites `webnbrand_logo.png`/`digital_image.png`, Growth background `growth_bg.png`, Digital `digi_logo.png`/`laptop_chart.png`. Cards drag-drop reorder waisa hi hai.
- **Core Strengths**: Background `bg_image.png` + Collage 1–6 (`clip_1_group.png` … `clip_6_group.png`).
- **Our Work (Global)**: pehle UI ke 14 cards (7 categories × 2) hardcoded thay aur CMS se change nahi hotay thay. Ab `OurWorkSection::defaultCards()`/`defaultCategories()` se saare 14 cards CMS Cards repeater mein hain (Category, Title, Number, Text, Button, Image `dpworld_image.png`/`sd-4.png`/`sd-3.png`, Background `white_bg.png`) aur UI CMS se render hoti hai. Categories bhi CMS se (Name + Category ID).
- **Our Clients**: Background `grid_bg.png`, Globe `World.png`, Logos repeater 11 logos auto-filled. **Client Reviews**: Background `white_bg.png` ab UI par bhi wired hai (reviews par avatar UI par nahi hai, is liye avatar field nahi). **Our Team**: Badge `red_logoimage.png` + 4 member photos. **Testimonials**: card photos (`managingpart_image.png`, `babar_image.png`) + naya Background Image field (`white_bg.png`, light testimonial). **Blog**: Date Icon `calendar_image.png`, Category Icon `file_image.png`, post images `blog_image.png`.
- **Footer + Navbar (Global > Footer)**: Logo `logo2.png`, Background/Watermark `bg-footer.png` (dono jagah), aur naya Navbar section — Navbar Logo `logo.png`, WhatsApp Icon `whatsapp_logo.png`, Phone Icon `phone_logo.png`. Navbar ab inhi CMS values se render hoti hai.
- **CMS mein nahi (code icons)**: inline SVG icons (Core Strengths point icons, navbar dropdown/menu icons, footer social icons, FAQ +/−, stars), CSS gradients/glows/star background, favicon — ye image files nahi hain. Long Content ki images editor ke andar hi hain (neeche Summernote).
- **Migration**: `2026_12_10_000007_auto_save_current_ui_images_to_cms` — naye columns `footer_sections.navbar_logo/whatsapp_icon/phone_icon/watermark_image`, `testimonial_sections.light_bg_image` (nullable, guarded, rollback sirf ye columns drop karta hai) + tamam sections ke khaali image columns/repeater JSON ki idempotent backfill current UI paths se (existing CMS values nahi badaltin; Our Work ke purane 2 legacy cards, jo UI par render nahi hotay thay, UI wale 14 cards se replace hotay hain).
- **Summernote editor**: Long Content ka limited editor asal **Summernote** se replace — Style dropdown (Normal, Quote, Code, Header 1–6), Bold, Italic, Underline, Strikethrough, Clear, Font, Size, Color/Highlight, Lists, Alignment, Table, Link, Image insert/upload, Horizontal Line, Fullscreen, Code View, Help. Assets bundled local hain (`public/vendor/summernote/`, Summernote Lite 0.8.20 + jQuery 3.7.1) — admin mein internet/CDN nahi chahiye, composer/npm bhi nahi. Editor image upload auth-protected endpoint `POST /admin/summernote/upload` (`SummernoteUploadController`) se `storage/app/public/summernote/Y/m/` mein save ho kar URL insert hota hai (max 5MB, image types only). Wahi editor baaki rich-text fields par bhi hai: Page Content, Blog Post content, Service content, Case Study content/challenge/solution, Blocks Builder rich text. Ek Save per section waisa hi hai. UI par Long Content H1–H6, table, quote, code, hr styles add kiye taake editor wala content sahi dikhe.
- **Live step (senior)**: pull code, `php artisan migrate --force` (Sections 39–50, migrations 000001–000007), `php artisan optimize:clear`. Public image files zip mein nahi hain (sirf paths) — live par pehle se hain, local par backup se restore karo. See the v12 senior PDF. GitHub push last, after local re-check.

### 51. Active Uper, Save Neeche + FAQ CRUD / Drag-Drop Fix (10 Dec 2026)
- **Active toggle uper right**: har Home section (General = Published, Hero, Services Highlights, Core Strengths, Long Content, FAQs) aur har Global Section (Our Work, Our Clients, Client Reviews, Blog, Our Team, Testimonials, Footer, Hero) mein Active/Hide toggle ab section ke sab se uper right side par hai, jahan pehle Save button aata tha.
- **Save Changes sirf ek, sab se neeche right**: poore section mein Save Changes button sirf 1 dafa aata hai aur wo bhi section ke sab se neeche right side par. Header wala Save aur duplicate Save khatam. Home par har section ka apna neeche wala Save sirf usi section ko save karta hai; Global Section mein ek hi Save Changes poore form ke neeche right side par hai.
- **FAQ CRUD root-cause fix**: pehle per-section Save poori form validate karta tha — kisi doosre section mein ek bhi required field khaali ho (press logo name, country, strength point, card link) to save wahin ruk jata tha aur FAQ change save hi nahi hota tha, error bhi band tab mein chhupa rehta tha. Ab doosre section ki validation is section ke save ko nahi rokti; sirf is section ki apni ghalti (khali question/answer) par save rukta hai aur message dikhta hai. FAQ items saaf list (bina repeater keys) mein save hotay hain — add/edit/delete/reorder, Title, Description, Active sab DB mein save ho kar Home UI par render hotay hain.
- **Drag-drop root-cause fix**: FAQ Questions समेत 30 repeaters sirf `reorderable()` par thay, jo sirf up/down button deta hai, mouse drag nahi. Ab tamam repeaters `reorderableWithDragAndDrop()` par hain — FAQ questions, Core Strengths points, Our Work categories/cards, Our Clients logos, Team members, Testimonials cards, Blog posts, Client Reviews, footer links, countries, press logos, services cards sab mouse se pakar kar uper-neeche hotay hain. CMS order hi UI order hai.
- **No new migration** in this pass. Cumulative migrations remain 2026_12_10_000001–000007. Purani zip/cache par screenshot liya gaya ho to pehle nayi zip lagao, phir `php artisan optimize:clear` aur `php artisan view:clear` chalao.
- **Live step (senior)**: pull code, `php artisan migrate --force` (Sections 39–51, migrations 000001–000007), `php artisan optimize:clear`, `php artisan view:clear`. See the v13 senior PDF. GitHub push last, after local re-check.

### 52. Press Logos / Images Path Fix — Images Public Mein Kahin Bhi Hon, Auto UI + CMS Par (10 Dec 2026)
- **Issue**: hero ke end par press logos ki jagah naam text mein aa rahe thay (Zaaya, Gulf News, Khaleej Times, Arabian Business, Al Jazeera). Wajah: image file stored path par nahi mili to purana code naam text dikha deta tha — UI change ho gayi thi, jo nahi hona chahiye tha.
- **Fix 1 — naam wala fallback khatam**: press strip hamesha asal logo `<img>` render karti hai (alt = naam), bilkul pehle jaisi UI. Stored path khaali/galti wala ho to asal logo filename use hota hai.
- **Fix 2 — resolver auto-dhoondta hai**: `App\Support\ImageUrl` ab sirf `public/` root aur `public/images/` nahi dekhta — poori `public/` (har subfolder) aur `storage/app/public/` mein **filename se** image dhoondta hai. Case farq (`World.png`/`world.png`), spaces/underscore/hyphen farq, aur extension farq bhi handle hota hai. Matlab unzip karke images jahan bhi restore karo, UI aur CMS preview par auto aa jayengi.
- **Images kis folder mein dalni hain (exact)**: asal project mein images **`public/` folder ke root** mein thi (maslan `public/al-jazeera.png`, `public/earth_globe.png`) — wahi asal jagah hai, wahan dalna best hai. Lekin ab `public/images/` ya kisi bhi `public/` subfolder mein hon to bhi auto mil jayengi. CMS se upload ki hui images `storage/app/public/` mein jati hain, wo bhi auto milti hain.
- **Press logo filenames (exact)**: `al-jazeera.png` (Al Jazeera), `zaaya.png` (Zaaya), `gulf_logo.png` (Gulf News), `khaleej_logo.png` (Khaleej Times), `arabian_logo.png` (Arabian Business). CMS mein Pages > Home > Hero Section > Press Logos mein har logo ki image preview ke saath dikhti hai; wahan se change karne se UI badal jati hai.
- **Migration**: `2026_12_10_000008_fix_stored_image_paths_to_filenames` — DB mein galat folder ke saath save hue known UI image paths (maslan `hero/logos/al-jazeera.png`) ko asal filename par le aata hai; press logos title se exact filename set hotay hain agar image khaali/galti wali ho. User ki apni upload ki hui images nahi badaltin. Idempotent hai, rollback kuch nahi karta.
- **Zip note**: zip mein image files nahi hoti, sirf unke naam/paths hotay hain jahan call ho rahi hai. Unzip ke baad backup se images `public/` mein wapas rakho (root best hai), phir `php artisan migrate`, `php artisan optimize:clear`, `php artisan view:clear` — images auto UI + CMS par aa jayengi.
- **Live step (senior)**: pull code, `php artisan migrate --force` (Sections 39–52, migrations 000001–000008), `php artisan optimize:clear`, `php artisan view:clear`. See the v14 senior PDF. GitHub push last, after local re-check.

### 53. Runtime Error Fix — Filament v5 FileUpload Preview + Summernote Placeholder (10 Dec 2026)
- **Error 1**: `BadMethodCallException: Method Filament\Forms\Components\FileUpload::getUploadedFileUrlUsing does not exist` (`app/Filament/Components/ImageField.php:26`) on Pages > Home > Edit. Project Filament is **v5.9.0** (composer.lock, Laravel 12.69.3, PHP 8.2.12) — that method does not exist in Filament v5.
- **Fix 1**: `ImageField` now uses the supported Filament v5 `getUploadedFileUsing()` callback, returning the preview file-info array (`name`, `size`, `type`, `url`) with the URL from `App\Support\ImageUrl::resolve()`. CMS preview of legacy public-root images still shows, and upload/change still works (new uploads to public disk as before). Preview was not removed.
- **Error 2**: `SummernoteEditor::placeholder does not exist` (BlocksBuilder). Fixed two ways: the placeholder line was removed from `BlocksBuilder.php`, and `SummernoteEditor` now has a real `placeholder()` / `getPlaceholder()` method (its Blade view already called `$getPlaceholder()`), so the remaining `->placeholder(...)` calls in Case Study / Post / Service forms also work and show placeholder text in the editor.
- **Full method audit**: all chained Filament methods in `app/Filament` were grepped and checked against Filament v5 — FileUpload (`image`, `preserveFilenames`, `maxSize`, `disk`, `visibility`, `directory`, `fetchFileInformation`, `nullable`, `imageEditor`), Repeater (`reorderableWithDragAndDrop`, `grid`, `itemLabel`, `addActionLabel`, `addable`, `deletable`, `cloneable`, `collapsible`, `collapsed`, `defaultItems`, `minItems`), Toggle (`inline`, `onColor`, `offColor`), Tabs/Section (`vertical`, `footerActions`, `columns`, `columnSpanFull`), field methods (`label`, `placeholder` on TextInput/Textarea/Select, `helperText`, `required`, `default`, `live`, `reactive`, `visible`, `extraFieldWrapperAttributes`, `formatStateUsing`, `dehydrated`), Actions (`label`, `icon`, `color`, `action`, `getSaveFormAction`, `getCancelFormAction`) and table methods (`sortable`, `searchable`, `toggleable`, `defaultImageUrl`, `trueIcon`, `recordActions`, `bulkActions`, `toolbarActions`). No other non-existent method found; the two above were the only ones. Several of these (vertical tabs, footerActions Save, extraFieldWrapperAttributes, grid, reactive) already ran on the local check before the placeholder error, confirming they exist in this Filament version.
- **No new migration**, no UI change, no data change. Cumulative migrations remain 2026_12_10_000001–000008.
- **Live step (senior)**: pull code, `php artisan migrate --force` (Sections 39–53, migrations 000001–000008), `php artisan optimize:clear`, `php artisan view:clear`. See the v15 senior PDF. GitHub push last, after local re-check.


## Section 54 — Image upload fix, Save right, click-to-change (10 Dec 2026)
- Root cause: uploads storage disk par jati thi; unzip/restore ke baad `public/storage` symlink na ho to uploaded + global (clients/team) images UI par broken aati thi. Ab nayi uploads `public/cms-uploads/<section>/` mein save hoti hain, aur purani storage wali images `/cms-media/...` route se serve hoti hain (symlink zaroori nahi).
- Press logo delete karke dobara add + upload ab UI par aayega; Button Icon `[object Object]` fix (name hamesha filename string).
- Save Changes har section ke bottom RIGHT par (Cancel wali side), footerActionsAlignment End.
- Image preview par click karne se image change ho jati hai, cross bhi kaam karta hai.
- Services Highlights card form: left column text, right column icon+image.
- Koi nayi migration nahi. Cumulative 2026_12_10_000001–000008.

## Section 55 — Client Reviews Complete Removal (11 Dec 2026)
- Client Reviews nayi UI par kahin render nahi hota tha, is liye complete remove: CMS resource (`app/Filament/Resources/ClientReviewsSections/`), model, policy, `resources/views/blocks/client_reviews.blade.php` aur seeder delete.
- Migration `2026_12_11_000001_drop_client_reviews_sections_table.php` purani `client_reviews_sections` table drop kar deti hai. **NOTE: us table ka purana data khatam ho jayega** (down sirf khaali table wapas banata hai).
- Purani migrations (2026_10_08, 2026_12_10_000007/000008) history ke liye waisay hi rehti hain.

## Section 56 — City Detail CMS (11 Dec 2026)
- Sidebar: **Content > City** (Pages ke bilkul neeche). City ki koi main/listing UI page nahi hai, sirf detail pages hain: `/city/{slug}` (maslan `/city/karachi`, purana route naam `city.karachi` bhi chalta hai).
- City par click = saari city detail pages ki list (City, URL, **Status** Public/Draft badge, View, Edit, Delete with confirm; "Showing 1 to 1 of 1 results" wali line nahi hai, pagination band hai). **Add City** se nayi city banti hai aur list mein aa jati hai.
- Title likhne par Slug auto banta hai; Slug haath se bhi badla ja sakta hai, unique hona zaroori hai, aur edit par pehle se likha slug kabhi overwrite nahi hota. Slug badalne se URL bhi badal jata hai (purana URL 404 dega).
- Editor bilkul Home page jaisa: section list left, form right, har section ke uper Active/Hide toggle, aur **Save Changes + Cancel ek hi row mein sab se neeche right side** (section ke andar/upar koi alag Save nahi; ye row tabs ke neeche hai, is liye har section par wohi ek row dikhti hai). Sections: General (sirf City Title, Slug, **Status: Draft/Public**), Hero Section, CTA Banner, Review Strip, Tools, Services, Why Choose, Long Content, FAQs, **SEO sab se last** (SEO Title, Meta Description). CMS mein koi helper text/note/placeholder nahi, sirf saaf English labels hain. City ek hi record hai, is liye wohi ek Save poori page save kar deta hai.
- **Static (CMS mein nahi):** dono proposal forms — hero wala "Get your free proposal" card form aur neeche wala "Get My FREE Digital Marketing Proposal" form. Testimonials Global Section se aata hai, har city par wohi.
- Cards drag-drop reorder + add/delete hote hain. Card number (01, 02...), SVG icons aur card colours position se bante hain, is liye design hamesha wohi rehta hai: Tools red-wide, black, black, red-wide (4 ke baad repeat), Why Choose ke 6 icons repeat. Sirf ek asal image hai (CTA Banner ki Pattern Image, `bg-footer.png`) — woh CMS mein preview + click-to-change ke saath hai.
- Long Content har city ka apna hai: wohi Summernote editor (image upload, table cursor wali jagah par, auto wrap) aur wohi UI styling. FAQs bhi har city ke apne hain.
- **Page Status (11 Dec 2026 correction):** Active Yes/No khatam. Har city ka **Status = Draft ya Public** hai, **by default Draft**. Draft city UI par 404 deti hai, Public live hoti hai. Karachi seeded record **Public** hai (warna live page 404 ho jati). Section-level Active/Hide toggles waisay hi rehte hain. DB mein `city_pages.status` string column hai (default `draft`); purana `is_active` page column bana hi nahi, kyun ke city migration abhi chali nahi thi.
- **GLOBAL RULE — nayi city bilkul khaali:** Add City par SAB fields khaali hote hain (koi prefilled text, card, SEO, title ya image nahi; saare repeaters zero items, Long Content aur FAQs khaali). Sirf Status = Draft default hai, Slug title se auto banta hai (badla ja sakta hai), aur section Active toggles Active par hote hain. Karachi defaults na form mein, na edit fill mein, na UI rendering mein merge hote hain — khaali city khaali hi rehti hai, aur khaali section UI par aata hi nahi (tooti khaali cards/bands nahi; bhara section bilkul wohi design). Do choti batain: SEO Title/Meta khaali hon to browser title city ke naam se auto banta hai, aur CTA Pattern Image khaali ho to UI par designed pattern (`bg-footer.png`) fallback rehta hai. Hero section khaali ho to bhi static proposal form card rehta hai (section Hide karne par form bhi jata hai).
- **Hero Section (11 Dec 2026, round 2):** fields sirf **Title, Short Content (Summernote), Long Content (Summernote)** hain — See More/See Less ke inputs nahi (auto hain) aur **Metrics khatam** hai: Karachi ke numbers (20+ years in business, 95% client retention, 7× Inc. 5000, #1 in Google, Google Maps and ChatGPT search) Hero Long Content ke andar simple text lines hain, is liye woh See More kholne par dikhte hain. UI order: Title, Short Content, auto **See More**, gradient line, phir **Long Content ki sirf 2 lines** (CSS line-clamp). See More click = poora Long Content + aakhir mein **See Less**; See Less = wapas 2 lines. Long Content khaali ho to See More, line aur Long Content teeno nahi aate. Static proposal form waisa hi hai.
- **Heading ke tukre khatam (11 Dec 2026, round 2):** Title (Red) / Heading (Red) / Heading End / Bold Word fields nahi hain. CTA Description, Tools Title, Tools Heading, Services Title aur Why Choose Description ek hi field hain, uper sirf **Color** ka button (`SummernoteEditor->colorOnly()`, baqi toolbar band; Home waghera ke editors ki poori toolbar waisi hi hai) — text select karke colour badal do, Enter se nayi line. Save aur UI dono jagah `CityPage::inlineHtml()` sirf colour spans / `<br>` / pehle se maujood bold rakhta hai, is liye design nahi tootta. Karachi ke red hisse pehle se UI ke asal red `#BE1C2A` span mein seeded hain, bold words text ke andar hain. Nayi city par ye fields bhi khaali hain.
- Migration `2026_12_11_000002_create_city_pages_table.php`: ek table `city_pages` (har section ka JSON column), aur Karachi exact current UI texts ke saath **Public** auto seed ho jata hai (idempotent). Migration chalne se pehle bhi `/city/karachi` purane texts ke saath chalta rehta hai.
- Permissions: City wohi `pages` permissions use karti hai jo Pages ki hain, nayi permissions seed karne ki zaroorat nahi.
- Live step: push ke baad server par `php artisan migrate` zaroor chalana hai (2026_12_11_000001 + 000002), warna CMS mein City table nahi milegi.

## Section 57 — City CMS FINAL (11 Dec 2026, approved)
- Ye Section 55 (Client Reviews removal) + Section 56 (City Detail CMS) ki final, approved halat hai. Section order: General, Hero Section, CTA Banner, Review Strip, Tools, Services, Why Choose, Long Content, FAQs, aur **SEO sab se last section** hai.
- **Hero Metrics khatam:** koi metrics strip ya metrics fields nahi hain. Karachi ke numbers (20+ years in business, 95% client retention, 7× Inc. 5000, #1 in Google, Google Maps and ChatGPT search) Hero Long Content ke text ke andar simple lines hain, wahin se edit hote hain.
- **Ek heading + sirf Color button:** Title (Red) / Heading End / Bold Word jaisay tukra fields nahi hain. CTA Description, Tools Title, Tools Heading, Services Title aur Why Choose Description ek hi field hain, uper sirf **Color** ka button hai (baqi toolbar band) — text select karke colour badal do, Enter se nayi line. CMS mein koi helper text / note / placeholder nahi hai, sirf saaf English labels hain.
- **Draft/Public toggle top right:** General section ke uper right side par simple toggle hai (section Active toggle wali jagah), dropdown nahi. Off = **Draft** (label "Draft", UI par 404), On = **Public** (label "Public", live). DB mein `city_pages.status` waisa hi hai (`draft` / `public`).
- **Nayi city bilkul khaali Draft:** Add City par SAB input fields khaali hote hain (koi prefilled text, card, SEO, title ya image nahi; saare repeaters zero items se shuru), Status by default Draft (toggle off), Slug title se auto banta hai (badla ja sakta hai), aur section **Active toggles ON** hote hain. Khaali section UI par aata hi nahi. Karachi seeded record apne exact purane UI texts ke saath **Public** hai.
- **Drag-drop cards:** Review Strip, Tools, Services, Why Choose aur FAQs — paanchon repeaters drag-drop reorder + add/delete hote hain; card numbers, SVG icons aur card colours position se bante hain, design hamesha wohi rehta hai.
- **See More / See Less:** Hero mein Short Content, auto **See More**, gradient line, phir Long Content ki sirf 2 lines. See More click = poora Long Content + aakhir mein **See Less**; See Less = wapas 2 lines. Long Content khaali ho to See More, line aur Long Content teeno nahi aate.
- **Proposal static:** dono proposal forms (hero "Get your free proposal" card form + "Get My FREE Digital Marketing Proposal") static hain, CMS mein in ke koi fields nahi. Testimonials Global Section se aata hai.
- Client Reviews complete removed hai (resource, model, policy, block blade, seeder delete). Migrations: `2026_12_11_000001_drop_client_reviews_sections_table.php` (purani table + us ka data khatam) aur `2026_12_11_000002_create_city_pages_table.php` (`city_pages` table + Karachi Public seed, idempotent).
- **Deploy commands (server par, push ke baad):**
  ```
  php artisan migrate
  php artisan optimize:clear
  ```
  `php artisan migrate` zaroor chalana hai, warna CMS mein City table nahi milegi aur Client Reviews table drop nahi hogi. Koi naya seeder ya permission seed karne ki zaroorat nahi (City wohi `pages` permissions use karti hai).

## Section 58 — Auto-Slug Fix (All Pages) + City Status Dropdown (14 Dec 2026)
- **Live Auto-Slug across all CMS pages/content (`Create` & `Edit`):**
  - Updated `CityPageForm`, `PageForm`, `PostForm`, `ServiceForm`, and `CaseStudyForm` to use `->live(debounce: 250)` on the title field.
  - On **Create**, typing or editing the title continuously auto-updates the `slug` field in real time — unless the user manually edits the `slug` to a custom value (custom slugs are preserved and never overwritten).
  - On **Edit**, existing slugs are preserved so live URLs do not break; if the slug is cleared, it auto-generates from the title.
- **City Page Status Dropdown (`CityPageForm`):**
  - Replaced the `Draft / Public` toggle button in `General Information` with a **Status dropdown** (`Select::make('status')`) in the exact same top-right header position (`.cms-status-select-row`), with options `Draft` (`draft`) and `Public` (`public`).
  - Default value remains **`Draft`** (`draft`), keeping new city pages unpublished until explicitly set to `Public`.
- **No new migration / no database table changes:** `city_pages.status` already stores `'draft' | 'public'` (default `'draft'`).
- **Updated Backend Files:**
  - `app/Filament/Concerns/HasPageHeaderActions.php` (New)
  - `app/Filament/Resources/CityPages/Schemas/CityPageForm.php`
  - `app/Filament/Resources/CityPages/Pages/CreateCityPage.php`
  - `app/Filament/Resources/CityPages/Pages/EditCityPage.php`
  - `app/Filament/Resources/Pages/Schemas/PageForm.php`
  - `app/Filament/Resources/Pages/Pages/CreatePage.php`
  - `app/Filament/Resources/Pages/Pages/EditPage.php`
  - `app/Filament/Resources/Posts/Schemas/PostForm.php`
  - `app/Filament/Resources/Posts/Pages/CreatePost.php`
  - `app/Filament/Resources/Posts/Pages/EditPost.php`
  - `app/Filament/Resources/Services/Schemas/ServiceForm.php`
  - `app/Filament/Resources/Services/Pages/CreateService.php`
  - `app/Filament/Resources/Services/Pages/EditService.php`
  - `app/Filament/Resources/CaseStudies/Schemas/CaseStudyForm.php`
  - `app/Filament/Resources/CaseStudies/Pages/CreateCaseStudy.php`
  - `app/Filament/Resources/CaseStudies/Pages/EditCaseStudy.php`
  - `public/css/filament-custom.css`
  - `resources/views/pages/city-detail.blade.php`
  - `README.md`
- **Top-Right Header Actions (`Create` & `Edit`):**
  - Added `Back to [Pages/Cities/Blogs/Services/Case Studies]` on both Create and Edit pages, and `View Live Page` (opens in new tab) on Edit pages, aligned top-right and styled with the Core Unity CMS theme (`#C02330` accent).
- **City CTA Banner Cleanup (`CityPageForm` & `city-detail.blade.php`):**
  - Removed `Button Text`, `Phone Text`, and `Pattern Image` fields from `City > CTA Banner`, keeping `Badge`, `Title`, `Description`, and `Button Link`.
  - Updated `city-detail.blade.php` so the CTA button (`GET ACTIONABLE INSIGHTS`, linked to `Button Link` or `#proposal-form`), phone text (`CALL +971 50 555 9646`), and pattern image (`bg-footer.png`) always render statically on the UI whenever the CTA Banner section is active/populated.
  - Merged the `Review Strip` repeater directly into the end of the `CTA Banner` section with a single top `Active` toggle (when no reviews are added, the strip automatically stays hidden on the UI).
- **Mobile Responsive Typography (Global Partials & City Page):**
  - Adjusted mobile (`< 640px`) font sizes, line spacing, and vertical section padding across `testimonial_dark.blade.php`, `testimonial_light.blade.php`, `why_choose_coreunity.blade.php`, `editorial_seo_section.blade.php`, `digital_strategy_faqs.blade.php`, and `city-detail.blade.php` so headings and body copy fit mobile screens proportionally without affecting desktop layout.
  - Changed Tools `side_text` in `city-detail.blade.php` from `sm:text-right` to `text-left` so English copy starts cleanly from the left.
  - Updated `CityPage::inlineHtml()` (`app/Models/CityPage.php`) to convert raw `\n` newlines (from Summernote `pre-wrap`) into `<br>` tags so line breaks entered in the CMS render identically on the frontend UI.
- **Footer Logo Fix (`logo1.png`):**
  - Updated `resources/views/partials/footer.blade.php`, `app/Models/FooterSection.php`, and `app/Support/CmsImageDefaults.php` to use `public/logo1.png` (black + red logo) on the white footer strip instead of the white-text `logo.png` / `logo2.png` / `formimage.png`.
- **Summernote Bulleted & Numbered Lists Fix:**
  - Restored `ul`, `ol`, and `li` `list-style-type` and `padding-left` inside `.note-editor .note-editable` in `resources/views/filament/components/summernote-editor.blade.php` (overriding Tailwind Preflight's global list reset).
- **SEO Section Added Below FAQs on Home (`PageForm`, `EditPage`, `home.blade.php`):**
  - Enabled the `SEO` tab (`SEO Title` + `Meta Description` with `Save Changes`) on the Home page right below `FAQs`, matching the City detail page's SEO section.
  - Wired `EditPage::saveHomeSection('seo')` and `resources/views/home.blade.php` `<title>` / `<meta name="description">` to `pages.meta_title` and `pages.meta_description` with existing defaults as fallback.
- **Undefined Variable Fix in Global Partials (`digital_strategy_faqs.blade.php`, `editorial_seo_section.blade.php`):**
  - Added `$faqSection = $faqSection ?? null;` and `$longContentSection = $longContentSection ?? null;` so `/industries` and any page including these partials without passing variables render cleanly without `Undefined variable` errors.
- **Industries Main Page CMS (`/industries`, `Pages > Industries > Edit`):**
  - Added migration `2026_12_14_000001_add_industries_sections_to_pages_table.php` (adds nullable `industries_sections` JSON column on `pages` and idempotently seeds the `Industries` main page record with exact current UI defaults).
  - Updated `app/Models/Page.php` (`industries_sections` fillable/cast, `industriesSection()`, `defaultIndustriesSections()`), `app/Filament/Resources/Pages/Schemas/PageForm.php` (vertical section tabs for `Hero Section`, `Software Solution` with Title + full Summernote + Button Text/Link + Side Image, `Reputation Software`, `3 Easy Steps` with pre-filled `public/images/industries/step-1.svg`..`step-3.svg` previews and editable upload, `Marketing Services`, `Affordable Services`, `Why Choose`, `Long Content` with full Summernote editor, `FAQs`, plus `General` & `SEO`, each with `Active` toggle and per-section `Save Changes`), `app/Filament/Resources/Pages/Pages/EditPage.php`, `resources/views/partials/why_choose_coreunity.blade.php`, and `resources/views/pages/industries.blade.php` (100% CMS-wired, using small `icon.png` CoreUnity logo bullets in Software Solution `<ul>` list, while keeping global partials `get_free_proposal_form` and `testimonial_dark`).
- **Industry Detail Pages CMS (`Content > Industries`, `/industries/{slug}`):**
  - Added migration `2026_12_14_000002_create_industry_pages_table.php` (`industry_pages` table with `title`, `slug`, `status` default `'draft'`, `meta_title`, `meta_description`, `hero`, `roi`, `cta`, `stats`, `process`, and seeded all 7 existing industry detail pages `real-estate`, `healthcare`, `fintech`, `hospitality`, `education`, `legal-and-law`, `government` as `public` with their exact UI texts).
  - Created `app/Models/IndustryPage.php`, `app/Policies/IndustryPagePolicy.php`, `app/Filament/Resources/IndustryPages/` (Resource, Table, Form, List/Create/Edit pages), and `resources/views/pages/industry-detail.blade.php`.
  - Registered `IndustryPageResource` in `app/Providers/Filament/AdminPanelProvider.php` directly below `City`, and wired `app/Http/Controllers/PageController.php` (`showIndustry()`) so `public` records render `industry-detail.blade.php` and `draft` records return 404.
  - Added migration `2026_12_14_000003_add_detail_sections_to_industry_pages_table.php` (`detail_sections` JSON column on `industry_pages`, seeding `Reputation Management Software` with slug `detail` as `public`, editable in `Content > Industries` with its own vertical tabs `Hero Section`, `Local Software`, `Trust Strip`, `All-in-One Platform`, `Platform Features`, `Red CTA Banner` (Summernote editor), `Why Needed`, `Software Comparison`, `Feedback Steps`, `Why Choose`, `Long Content` (Summernote editor), `FAQs`, `SEO` and wired to `resources/views/pages/industries/detail.blade.php` via `PageController::showIndustry()`).
  - Added migration `2026_12_14_000004_remove_legacy_industry_pages_keep_detail.php` removing the 7 legacy industry rows (`real-estate`, `healthcare`, `fintech`, `hospitality`, `education`, `legal-and-law`, `government`) from `industry_pages` so only `detail` (`Reputation Management Software`) and newly added Industry Detail pages appear in `Content > Industries`. Draft pages return `404` on the UI, and empty sections on new pages do not render on the UI (same Global Rule as City Pages).
  - Added `IndustryPage::richHtml()` (`app/Models/IndustryPage.php`) and wired it across Summernote content blocks in `resources/views/pages/industries/detail.blade.php` (with `[&_p]:m-0` so single Enter goes directly to the next line without extra gap, matching the CMS editor, and double Enter adds a blank line, plus light-red pill badge titles and bullet spacing on `Software Comparison` rows, and alternating red/black stepper timeline cards with `Top Intro Content` / `Bottom Content` on `Feedback Steps`).
  - Updated `EditIndustryPage::mutateFormDataBeforeFill()` and `IndustryPage::detailSection()` so the seeded `detail` record automatically pre-fills any newly added default sections (`Why Choose`, `Long Content`, `Platform Features`, `Feedback Steps` intro/outro) in CMS while newly created Industry Detail pages remain completely empty until filled.
  - Added migration `2026_12_14_000005_seed_missing_detail_sections_on_detail_industry_page.php` to populate empty/inactive `why_choose` (`BOOST YOUR ONLINE AUTHORITY`), `long_content`, and `faqs` on the `detail` slug record only (leaving all newly created Industry Detail pages empty).
  - Replaced the `Clone` row action in `PagesTable` (`app/Filament/Resources/Pages/Tables/PagesTable.php`) with a `View` action that opens each page's live URL (`/` for `home`, `/{slug}` for other pages) in a new tab.
  - Updated `PageForm` (`app/Filament/Resources/Pages/Schemas/PageForm.php`), `EditPage` (`app/Filament/Resources/Pages/Pages/EditPage.php`), and `resources/views/pages/about.blade.php` so the `About` page (`slug = 'about'`) uses the same clean vertical section tabs (`General`, `About Hero`, `About Intro`, `Values & Mission`, `Industries We Serve`, `SEO`), hides the unused `Content Blocks` tab, shows a single `Save changes` button without a duplicate section-level `Save Changes` on `General`/`SEO`, places a clean `Active` toggle at the top-right of each About section (`self::activeToggle`), simplifies `About Intro` into one section with `Headline` (`colorOnly()` Summernote), `Content` (Summernote), `Main Image` (`id-9.png`), and `Floating Logo` (`logo1.png`) pre-stored via migration `2026_12_14_000006_seed_about_intro_images.php`, and uses `ImageField` upload/preview for `Industries We Serve` card icons so existing logos preview and new/updated logos can be uploaded directly.
- **Services Main Page CMS (`/services`, `Pages > Services > Edit`):**
  - Added migration `2026_12_14_000007_add_services_sections_to_pages_table.php` (adds nullable `services_sections` JSON column on `pages` and seeds `services` page with exact UI defaults).
  - Updated `app/Models/Page.php` (`services_sections` fillable/cast, `servicesSection()`, `defaultServicesSections()`), `app/Filament/Resources/Pages/Schemas/PageForm.php` (clean vertical tabs for `General`, `Hero Section`, `Strategy Agency`, `Trust Strip`, `Drive Growth`, `Proprietary Tools`, `Marketing Services`, `Why Use Services`, `Why Choose`, `Long Content`, `FAQs`, `SEO` — each with top-right `Active` toggle and per-section `Save Changes`, hiding `Content Blocks` and duplicate bottom Save), `app/Filament/Resources/Pages/Pages/EditPage.php`, and `resources/views/pages/services.blade.php` (100% CMS-wired with `[&_p]:m-0` so Summernote line breaks/spacing match 1-to-1 on the UI, while keeping global `get_free_proposal_form` and `testimonial_dark` partials).
- **Service Detail Pages CMS (`Content > Services`, `/services/{slug}`):**
  - Added migration `2026_12_14_000008_reset_services_keep_detail_only.php` (adds nullable `detail_sections` JSON column on `services`, force-deletes all 16 legacy seeded services, and seeds only `Digital Marketing Strategy Development` with slug `detail` as `Public`).
  - Updated `app/Models/Service.php` (`detail_sections`, `detailSection()`, `defaultDetailSections()`), `app/Filament/Resources/Services/Schemas/ServiceForm.php` (clean vertical tabs for `General`, `Hero Section`, `Intro Strategy`, `ROI Social Media` with `sd-bg.png` default background pattern, `SMM Growth`, `Why Strategy` with compact Summernote editors for Green/Red cards, `Our Process`, `Long Content`, `FAQs`, `SEO`), `CreateService.php`, `EditService.php`, `ServicesTable.php` (`View` action), `app/Http/Controllers/PageController.php` (`showService()` renders `pages.services.detail` for published services and `404` for Draft/missing), and `resources/views/pages/services/detail.blade.php` (100% CMS-wired; newly created services start empty and Draft returns 404).
  - Updated `public/js/summernote-editor.js` (`?v=fix6` in `summernote-editor.blade.php`) so `SummernoteEditor` syncs directly to `$wire.set(..., false)` on keyup, paste, input, change, blur, and form submit capture phase — ensuring multiple editors in the same tab (such as `Why Strategy` Green/Red card editors) always persist on `Save changes`.
- **Menu & Services Mega Menu CMS (`Menu` top-level sidebar item):**
  - Added migration `2026_12_15_000001_create_menu_sections_table.php` (`menu_sections` table with `logo`, `cta_text`, `cta_link`, `whatsapp_url`, `phone_url`, `nav_links` JSON, `mega_menu_categories` JSON, `is_active`, seeded with all 7 navbar links and all 12 4-column Services Mega Menu categories + links).
  - Created `app/Models/MenuSection.php` (`internalLinkOptions()` searchable dropdown across Pages, Services, Industries, Cities, Blogs, and Case Studies; `resolveHref()`; `categoryIconSvg()`), `app/Policies/MenuSectionPolicy.php`, and `app/Filament/Resources/MenuSections/` (`MenuSectionResource`, `MenuSectionForm` with vertical tabs `Top Navbar & CTA`, `Main Menu Links`, `Services Mega Menu`, plus `ListMenuSections`, `CreateMenuSection`, `EditMenuSection`).
  - Registered `Menu` as a dedicated top-level sidebar item in `app/Providers/Filament/AdminPanelProvider.php` (outside `Global Section`) and wired `resources/views/partials/navbar.blade.php` 100% dynamically to `MenuSection::current()`.
- **Blog Detail (`/blog/detail`) & Sticky Sidebar:**
  - Enabled `/blog/detail` in `app/Http/Controllers/PageController.php` (`showBlog()`) and updated `resources/views/pages/blog.blade.php` links from `automated-review-responses-vs-manual-review-responses-1` to `detail`.
  - Updated `resources/views/layouts/app.blade.php` (`overflow-x: clip` on `html`/`body` and wrapper) and `resources/views/pages/blog/detail.blade.php` (`lg:sticky lg:top-28 self-start` on the right sidebar and removed the bottom `Share:` social icons bar).
- **Blog Detail Pages CMS (`Content > Blogs`, `/blog/{slug}`):**
  - Added migration `2026_12_15_000002_reset_posts_keep_detail_only.php` (adds nullable `detail_sections` JSON column on `posts`, force-deletes legacy seeded posts, and seeds only `How to Get Your Local Business on Google Maps (Step-by-Step)` with slug `detail` as `Public`).
  - Updated `app/Models/Post.php` (`detail_sections`, `detailSection()`, `defaultDetailSections()`), `app/Filament/Resources/Posts/Schemas/PostForm.php` (clean vertical tabs for `General` with `Category` dropdown `SEO`/`Reputation`/`Paid Media`/`Content`/`Web Design`, `Hero Section` with `Cover Image` upload, `Content`, `FAQs`, `SEO`), `CreatePost.php`, `EditPost.php` (auto-sets `published_at = now()` whenever created as `Public` or transitioned from `Draft` to `Public` via the status dropdown), `PostsTable.php` (`View` action + `/blog/` URL), `app/Http/Controllers/PageController.php` (`showBlog()` renders `pages.blog.detail` for published posts and `404` for Draft/missing), `resources/views/pages/blog/detail.blade.php` (100% CMS-wired; adding Content on any new blog automatically renders the sticky right sidebar, optional Hero Cover Image background, and dynamic `Related Articles` from published CMS posts), `resources/views/pages/blog.blade.php` (kept `/blog` main page and wired `Editor's picks` + `Latest Articles` dynamically to published `Post` records), `resources/views/partials/blog_section.blade.php` & `resources/views/partials/blog_related.blade.php` (Home page dynamically shows the latest 3 `Public` blogs with their Cover Image, `published_at` date, selected `Category`, and excerpt), and `public/css/filament-custom.css` (black `#111827` text color for Filament Select dropdown options).
  - Deleted legacy static blog detail Blade views (`resources/views/pages/blog/business-website-features.blade.php`, `daily-manual-tasks.blade.php`, `google-ads-vs-meta-ads.blade.php`, `local-business-on-google-maps.blade.php`) so only CMS-published blog detail pages are accessible (static detail URLs now return `404`, while `/blog` main page remains intact).
  - Added migration `2026_12_15_000003_remove_blog_from_pages_table.php` removing the `blog` row from `pages` (`Content > Pages`), while `/blog` continues rendering cleanly via `PageController::show()`'s `pages.blog` view fallback.
- **Case Study Main Page CMS (`Pages > Case Study > Edit`):**
  - Added migration `2026_12_21_000002_seed_case_study_page_faqs_to_pages_table.php` seeding `Case Study` (`slug = 'case-study'`) `sections['faqs']` and SEO metadata directly into `pages` so every section on `/case-study` has full DB-backed CRUD (`General`, `Hero Section`, `FAQs`, `SEO`; global `our_work` and `get_free_proposal_form` remain shared).
- **Contact Page CMS (`Pages > Contact > Edit`):**
  - Updated [app/Filament/Resources/Pages/Schemas/PageForm.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Resources/Pages/Schemas/PageForm.php), [app/Filament/Resources/Pages/Pages/EditPage.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Resources/Pages/Pages/EditPage.php), and [resources/views/pages/contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php) so `Contact` (`slug = 'contact'`) uses clean vertical section tabs (`General`, `Hero Section`, `Contact Details`, `SEO`), hides `Content Blocks`, `Show in Navbar`, and `Navbar Order`, uses top-right `Active` toggles (`self::activeToggle`), and merges `Title Prefix` + `Highlighted Word (Red)` + `Title Suffix` into a single `Heading` (`SummernoteEditor::make()->colorOnly()`).
- **Global Draft / Public Dropdown (`PageForm`, `PostForm`, `ServiceForm`, `CaseStudyForm`):**
  - Replaced all remaining `is_published` toggle buttons with a `Draft` / `Public` dropdown (`Select::make('is_published')`, defaulting to `Draft` on create, matching `CityPageForm`, and placed in the exact top-right `.cms-status-select-row` position on `PageForm`).
  - Updated [AppServiceProvider.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Providers/AppServiceProvider.php) with `CreateRecord::disableCreateAnother()` so `Create & create another` is hidden across all CMS Create pages.
- **Global Website & CMS Typography Unification + Sidebar Navigation Fix:**
  - Removed `CrmFormResource`, `FormSubmissionResource`, `OurWorkSectionResource`, and `BlogSectionResource` from the Filament sidebar navigation in [AdminPanelProvider.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Providers/Filament/AdminPanelProvider.php) (with `$shouldRegisterNavigation = false`) since `Our Work` and `Blog` cards are now dynamically driven by `Case Studies` and `Blogs`.
  - Added unified global `.long-content` typography rules in [resources/views/layouts/app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php) (`Poppins`, `15px` body / `14px` mobile, `font-weight: 400` body & lists, `font-weight: 600` headings & `strong`/`b`, overriding pasted foreign fonts and `white-space: nowrap`) and removed duplicate heavy inline styles from [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php).
  - Updated [summernote-editor.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/filament/components/summernote-editor.blade.php) and [public/css/filament-custom.css](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/css/filament-custom.css) to match the same clean `Poppins` font family and lighter `400`/`500`/`600` weights across the CMS and editor.
- **Case Study Detail Pages CMS & Sidebar Cleanup (`2026_12_21_000001_reset_case_studies_keep_detail_only.php`):**
  - Hidden `CRM (Forms List)` ([CrmFormResource.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Resources/CrmForms/CrmFormResource.php)) and `All Submissions / Leads` ([FormSubmissionResource.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Resources/FormSubmissions/FormSubmissionResource.php)) from the Filament sidebar via `$shouldRegisterNavigation = false`.
  - Added migration `2026_12_21_000001_reset_case_studies_keep_detail_only.php` adding `detail_sections` (nullable json) to `case_studies`, removing the 7 legacy rows, and seeding `detail` (`Stories of strategy, creativity, and measurable impact.`, `is_published = true`).
  - Updated [CaseStudyForm.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Resources/CaseStudies/Schemas/CaseStudyForm.php) (`General` tab includes `Category` dropdown `WEBSITE`/`MOBILE APP`/`SMM`/`PPC`/`PRINT`/`SEO`/`BRANDING`, `Tagline`, `Percentage`, and SVG/PNG `Card Image` alongside `Case Study Title` and `Slug`), [HasPageHeaderActions.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Concerns/HasPageHeaderActions.php) (`canCreateAnother()` returns `false` across all Create pages), [our_work.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/our_work.blade.php) (Home & Case Study main page dynamically render published CMS `CaseStudy` cards with automatic `white_bg.png` background and category filtering), and [case-study.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study.blade.php).
- **Footer CMS Vertical Tabs (`Global Section > Footer`):**
  - Updated [FooterSectionForm.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Filament/Resources/FooterSections/Schemas/FooterSectionForm.php) into clean vertical tabs (`Footer Branding`, `Contact & Links`, `Social Media`, `Cities Directory`, `Bottom Bar`, `Header Icons`) with collapsible repeaters.
- **Home Page & Global SEO Content Update (`2026_12_22_000001_update_home_and_global_seo_content.php`):**
  - Updated Home (`pages` `slug = 'home'`) `meta_title` and `meta_description`, `hero_sections`, `services_sections`, `core_strengths_sections`, `our_work_sections` (heading only; cards remain dynamic from Case Studies), `our_clients_sections`, `team_sections`, `testimonial_sections` (`Software That Delivers` + 8 Dubai `Client Stories` cards), `blog_sections` (heading only; cards remain dynamic from Blogs), `long_content_sections`, and `faq_sections` (10 Dubai/Global SEO FAQs) across both DB records and fallback defaults in [resources/views/home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [ServicesSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/ServicesSection.php), [TestimonialSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/TestimonialSection.php), [LongContentSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/LongContentSection.php), and [FaqSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/FaqSection.php) without altering UI layout or CMS functionality.
- **Testimonials English Names & Matching Headshots (`2026_12_22_000002_update_testimonials_english_names_and_photos.php`):**
  - Updated `testimonial_sections` `Client Stories` cards with English names (`James Carter`, `Emily Brooks`, `Oliver Bennett`, `Sophia Turner`, `Daniel Thomas`, `Liam Anderson`, `Charlotte Evans`, `Noah Mitchell`) and generated matching studio headshot portraits in `public/images/testimonials/*.jpg` (keeping `Alex Hales` intact).
- **Our Clients Heading Typography Alignment:**
  - Updated `h2` in [resources/views/partials/our_clients.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/our_clients.blade.php) from `lg:text-[54px] font-bold` to `text-2xl sm:text-3xl lg:text-[34px] font-semibold tracking-tight leading-tight` so it matches `Our Core Strengths` and all other home/global section headings.
- **City Page (`city/lahore`) SEO Content Update (`2026_12_22_000003_update_lahore_city_page_seo_content.php`):**
  - Updated `city_pages` record (`slug = 'lahore'`, status `public`) with the Arlington SEO copy across `meta_title`, `meta_description`, `hero`, `cta`, `review_strip`, `tools` (4 systems), `services` (9 services), `why_choose` (6 cards), `long_content`, and `faqs` (10 Q&As).
- **City Page (`city/karachi`) SEO Content Update (`2026_12_22_000004_update_karachi_city_page_seo_content.php`):**
  - Updated `city_pages` record (`slug = 'karachi'`, status `public`) with the NYC SEO copy across `meta_title`, `meta_description`, `hero`, `cta`, `review_strip`, `tools` (4 systems), `services` (9 services), `why_choose` (6 cards), `long_content`, and `faqs` (10 Q&As), skipping the non-existent case study & Google/Maps/ChatGPT mockup blocks.
- **Services Main Page (`/services`) SEO Content Update (`2026_12_22_000005_update_services_main_page_seo_content.php`):**
  - Updated `pages` (`slug = 'services'`) and `Page::defaultServicesSections()` + [services.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/services.blade.php) meta fallbacks across `hero`, `strategy_agency`, `trust_strip`, `drive_growth`, `proprietary_tools` (`Global Index`, `Solid Metrics`, `Personalised AI`, `Regional Hub`), `services_grid` (16 digital & AI services), `why_use` (10 bullets), `why_choose` (6 cards), `long_content`, and `faqs` (10 Q&As).
- **City Pages Titles & Slugs (`2026_12_22_000006_update_city_pages_titles_and_slugs_arlington_nyc.php`):**
  - Renamed `lahore` → `Arlington` (`slug = 'arlington-digital-marketing-agency'`) and `karachi` → `NYC` (`slug = 'nyc-digital-marketing-agency'`).
- **Testimonials Fixed Slot Alignment:**
  - Updated [testimonial_dark.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/testimonial_dark.blade.php) and [testimonial_light.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/testimonial_light.blade.php) (`h-full justify-between`, reserved `min-h` slots for subtitle/stars/author, `flex-1` review) so headings and author rows stay in a fixed position across all rotating cards.
- **Kate Thorne Global Testimonial Added (`2026_12_22_000007_add_kate_thorne_testimonial_card.php`):**
  - Appended `Kate Thorne` (`What Businesses Say`, `Founder, Nexus Retail Group`, `Dallas, Texas`, `public/images/testimonials/kate-thorne.jpg`) to `testimonial_sections` and `TestimonialSection::defaultCards()`.
- **Service Detail Page (`web-development-service-in-dubai`) & Mega Menu Link (`2026_12_22_000008_update_web_dev_service_detail_and_links.php`):**
  - Updated `services` (`detail` → `web-development-service-in-dubai`, `title = 'Web Development Service in Dubai'`, `is_published = true`) and `Service::defaultDetailSections()` with all 8 Web Development SEO sections (`hero`, `intro`, `roi_social` 3 accordions, `smm_growth` 4 stats, `why_strategy` 14+14 points, `process` 4 steps, `long_content`, `faqs` 10 Q&As).
  - Updated internal Mega Menu link in [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php) and `menu_sections` table from `/services/detail` to `/services/web-development-service-in-dubai`.
- **UX Design & E-Commerce Service Detail Pages (`2026_12_22_000009_create_ux_and_ecommerce_service_details.php`):**
  - Added & published `UX Design Services` (`/services/ux-design-services-in-dubai`) and `E-Commerce Development Services` (`/services/ecommerce-development-company-in-dubai`) with full SEO sections (`hero`, `intro`, `roi_social`, `smm_growth`, `why_strategy`, `process`, `long_content`, `faqs`) and linked both inside `MenuSection` Mega Menu (`UX Design Services` under `Web Design & Development`, `eCommerce Web Design` under `eCommerce Marketing`).
- **Mobile App Development & Custom AI Development Service Pages (`2026_12_22_000010_create_mobile_app_and_ai_service_details.php`):**
  - Added & published `Mobile App Development Company in UAE` (`/services/mobile-app-development-company-in-uae`) and `Custom AI Development` (`/services/custom-ai-development-company-in-dubai`) with full SEO sections and linked both inside `MenuSection` Mega Menu under `Web Design & Development`.
- **VR Solutions & AI Chatbot Development Service Pages (`2026_12_22_000011_create_vr_and_chatbot_service_details.php`):**
  - Added & published `Virtual Reality Development` (`/services/vr-solutions-in-dubai`) and `AI Chatbot Development Services` (`/services/ai-chatbot-development-services`) with full SEO sections and linked both inside `MenuSection` Mega Menu under `Web Design & Development`.
- **AR, Digital Marketing, SEO & GEO Service Pages (`2026_12_22_000012_create_ar_dm_seo_geo_service_details.php`):**
  - Added & published `Augmented Reality Development` (`/services/augmented-reality-development-services`), `Best Digital marketing agency in UAE` (`/services/best-digital-marketing-agency-in-uae`), `Best SEO agency in Dubai` (`/services/best-seo-agency-in-dubai`), and `Generative Engine Optimization Services` (`/services/generative-engine-optimization-services`) with full SEO sections and linked all four inside `MenuSection` Mega Menu.
- **PPC, SMM, Influencer, Branding & AI Business Solutions Pages (`2026_12_22_000013_create_ppc_smm_influencer_branding_ai_biz_services.php`):**
  - Added & published `PPC Campaign Management` (`/services/ppc-campaign-management`), `Social Media Marketing Agency Dubai` (`/services/social-media-marketing-agency-dubai`), `Influencer Marketing Consultant` (`/services/influencer-marketing-consultant`), `Creative Design Agency in Dubai` (`/services/creative-design-agency-in-dubai`), and `AI Development Company` (`/services/ai-business-solutions`) with full SEO sections and linked all five inside `MenuSection` Mega Menu.
- **Legacy `detail-2` Cleanup (`2026_12_22_000014_force_delete_legacy_detail_2_service.php`):**
  - Permanently deleted the unused test `detail-2` record from `services`.
- **Industries Main Page (`/industries`) & Global Testimonial (`2026_12_22_000015_update_industries_main_page_and_testimonial.php`):**
  - Updated `pages` (`slug = 'industries'`) and `Page::defaultIndustriesSections()` with the new industry software SEO copy across `hero`, `software`, `reputation` (12 capabilities), `steps` (3 steps), `marketing_services` (15 industry cards), `affordable` (3 cards), `why_choose` (6 cards), `long_content`, and `faqs` (10 Q&As).
  - Appended `Dr. Imran Qureshi` (`Speaking Of Great Software`, `Director of Operations, Meridian Care Clinics`, `Dubai, UAE`, `public/images/testimonials/dr-imran-qureshi.jpg`) to `testimonial_sections` and `TestimonialSection::defaultCards()`.
- **Real Estate Industry Detail Page (`2026_12_22_000016_create_real_estate_industry_detail_page.php`):**
  - Added & published `Real Estate Marketing Services` (`/industries/real-estate-marketing-services`) in `industry_pages` with all 11 sections (`hero`, `local_software`, `trust_strip`, `all_in_one`, `platform_features`, `red_cta`, `why_needed`, `comparison`, `feedback_steps`, `why_choose`, `long_content`, `faqs` 10 Q&As).
- **6 Industry Detail Pages & Dummy Cleanup (`2026_12_22_000017_create_six_industry_detail_pages.php`):**
  - Replaced legacy dummy `detail` & `reputation-management-software` rows and published all 6 SEO Industry Detail pages in `industry_pages` (`status = 'public'`): `Government Software Development Company` (`/industries/government-software-development-company`), `Healthcare Digital Marketing Services` (`/industries/healthcare-digital-marketing-services`), `Education Marketing Agency in Dubai` (`/industries/education-marketing-agency-in-dubai`), `Hospitality Digital Marketing` (`/industries/hospitality-digital-marketing`), `Digital Marketing for Law Firms` (`/industries/digital-marketing-for-law-firms`), and `Fintech Software Development Company` (`/industries/fintech-software-development-company`).
- **Blog Main Page (`/blog`) SEO Content Update:**
  - Updated [blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php) hero (`Insights That Drive Business Growth`), featured article card (`SEO Dubai 2027: How UAE Businesses Can Rank on Google`, `CoreUnity • Dec 2, 2026`, image `images/blog/seo-dubai-2027.jpg`), and `CoreUnity Blog FAQs` (10 Q&As via `partials.digital_strategy_faqs`).
- **Blog Detail Page (`seo-dubai-2027-how-uae-businesses-can-rank-on-google`) Content & Image Update (`2026_12_22_000018_update_blog_detail_seo_dubai_2027.php`):**
  - Replaced legacy `detail` post in `posts` with `SEO in Dubai 2027: How UAE Businesses Can Rank on Google` (`/blog/seo-dubai-2027-how-uae-businesses-can-rank-on-google`), saved banner image to `public/images/blog/seo-dubai-2027.jpg`, and populated `hero`, `content` (full guide + 2 tables), and `faqs` (10 Q&As).
- **Blog Detail Page (`ai-marketing-tools-2027-what-agencies-are-actually-using`) Content & Image Update (`2026_12_22_000019_update_blog_detail_ai_marketing_tools_2027.php`):**
  - Replaced legacy `ai-solutions` post in `posts` with `AI Marketing Tools 2027: What Agencies Are Actually Using` (`/blog/ai-marketing-tools-2027-what-agencies-are-actually-using`, category `Content`), saved banner image to `public/images/blog/ai-marketing-tools-2027.jpg`, and populated `hero`, `content` (full guide + 2 tables), and `faqs` (10 Q&As).
- **Remaining 6 Blog Detail Pages & Hero Banner Cleanup (`2026_12_22_000020_create_remaining_six_blog_posts_and_fix_hero_bg.php`):**
  - Removed `bg_image` from `detail_sections.hero` on existing blog posts so every blog detail hero keeps the clean dark-red radial glow while the article banner displays inside `content.body` and on `/blog` cards.
  - Added & published the remaining 6 blog detail pages with cropped banner images (`public/images/blog/*.jpg`), matching `/blog` categories (`Paid Media`, `Content`, `Web Design`, `Reputation`), tables, and 10 FAQs each: `Google Ads Cost UAE 2027`, `Instagram Reels Marketing for Dubai Brands`, `Website Redesign Cost in 2027`, `Conversion Rate Optimization for Service Businesses`, `WhatsApp Marketing UAE`, and `Branding for Startups in the UAE`.
- **10 New City Detail Pages (`2026_12_22_000021_create_city_pages_batch_one.php`, `2026_12_22_000022_create_city_pages_batch_two.php`):**
  - Added & published all 10 remaining City Detail pages in `city_pages` (`status = 'public'`) using `{city-name}-digital-marketing-agency` slugs: `Las Vegas`, `California`, `Chicago`, `Miami`, `Atlanta`, `Orlando`, `San Diego`, `Minneapolis`, `Portland`, and `Los Angeles` (alongside existing `Arlington` and `NYC` for 12 total public city pages).
- **9 Case Study Detail Pages (`2026_12_23_000001_create_nine_case_study_detail_pages.php`):**
  - Replaced legacy `detail` & `detail-2` rows in `case_studies` and published all 9 Case Study detail pages (`is_published = true`) across every category (`website`, `branding`, `seo`, `print`, `smm`, `mobile-app`, `ppc`): `DentalZorg`, `Salwa Real Estate`, `Kelly's Cajun Grill`, `Al Hilal Restaurant`, `UAE Offplan`, `The Daily Grind`, `UrbanCart`, `FS Advisory`, and `Dubai Prime Real Estate`.
- **Case Study Card 2-Line Heading Limit & Nano Banana Images (`2026_12_23_000002_update_case_study_images_from_nano_banana.php`):**
  - Added `line-clamp-2 min-h-[2.6em]` to Case Study card headings in [our_work.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/our_work.blade.php) so card titles stay within 2 lines.
  - Generated 8 bespoke case study images (`public/images/case-studies/*.jpg`) via Nano Banana (`dentalzorg.jpg`, `salwa-real-estate.jpg`, `kellys-cajun-grill.jpg`, `uae-offplan.jpg`, `the-daily-grind.jpg`, `urbancart.jpg`, `fs-advisory.jpg`, `dubai-prime-real-estate.jpg`) and linked them to `detail_sections.card.image`, `detail_sections.content.image`, `featured_image`, and `hero_image` (`Al Hilal Restaurant` hit Nano Banana 429 quota limit and awaits generation after quota reset).
- **About & Case Study Main Page Meta Tags (`2026_12_23_000003_update_about_and_case_study_page_meta.php`):**
  - Updated `pages` (`about` and `case-study`) `meta_title` and `meta_description` from the Google Doc (`About Us` and `Our Work — Case Studies` tabs).
- **Dynamic XML Sitemaps ([SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php)):**
  - Added `/sitemap.xml` sitemap index + 6 child sitemaps: `/sitemap/page-sitemap.xml`, `/sitemap/service-sitemap.xml`, `/sitemap/industry-sitemap.xml`, `/sitemap/blog-sitemap.xml`, `/sitemap/case-study-sitemap.xml`, and `/sitemap/city-sitemap.xml` (dynamically pulling all published pages/details; global indexing remains OFF).
  - Removed obsolete static `public/sitemap*.xml` files (`sitemap.xml`, `sitemap-pages.xml`, `sitemap-services.xml`, `sitemap-industries.xml`, `sitemap-blogs.xml`) and legacy `/mobile-app` redirect so `/sitemap.xml` serves the live dynamic sitemaps cleanly.
- **Canonical & Open Graph Meta Tags ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added dynamic `<link rel="canonical">` (`url()->current()`, with trailing `/` on home), `og:type`, `og:site_name`, `og:title`, `og:description`, and `og:url` inheriting each page's CMS `meta_title` and `meta_description`.
- **Privacy Policy & Terms and Conditions Content Update ([privacy-policy.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/privacy-policy.blade.php), [terms-and-conditions.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/terms-and-conditions.blade.php)):**
  - Updated both legal pages with full Google Doc copy (Sections 1–13 + Contact on Privacy Policy; Sections 1–17 + Contact on Terms & Conditions), Meta Titles & Meta Descriptions, keeping the existing hero and sticky Quick Contents (removed `Section XX` labels, divider lines, and FAQs).
- **2-Column Services Mega Menu ([navbar.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/navbar.blade.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), `2026_12_23_000004_update_mega_menu_two_columns.php`):**
  - Replaced the 4-column legacy mega menu with a clean 2-column layout (`Services` showing all 16 service page titles, `Industries` showing all 7 industry page titles) rendered as plain non-linked text (`custom_url = '#'`).
- **Global Proposal Form Mobile 2-Line Heading ([get_free_proposal_form.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/get_free_proposal_form.blade.php)):**
  - Updated `Get My FREE Digital Marketing Proposal` heading to display in 2 clean lines on mobile (`text-[21px]`, hiding extra `<br>` tags below `sm:`) while keeping the desktop stacked layout unchanged across all pages.
- **Case Study Cards Mobile Horizontal Slider ([our_work.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/our_work.blade.php)):**
  - Converted the mobile Case Study cards grid into a horizontal snap-scroll slider (`flex overflow-x-auto snap-x snap-mandatory`, `w-[88%] shrink-0`) below `md:`, with mobile pagination dots (`#ourWorkDots`) showing the active card, 4-second auto-slide with loop & touch pause, and `scrollLeft`/dots reset on category switch while keeping the desktop 2-column grid untouched.
- **Service Detail Hero Dot Mobile Alignment ([detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/services/detail.blade.php)):**
  - Placed the red glowing dot inline inside the `<h1>` (`inline-block align-middle mr-2 -mt-0.5`) so it sits right next to the first word of the heading on both wrapped mobile lines and single-line desktop.
- **Global Paragraph Spacing ([detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/services/detail.blade.php), [services.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/services.blade.php), [industries/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/industries/detail.blade.php)):**
  - Replaced `[&_p]:m-0` with `[&_p]:mb-4 [&_p:last-child]:mb-0` across rich-text prose blocks so every paragraph break has clean 1-line vertical breathing room.
- **Open Graph Meta Double-Escaping Fix ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Decoded yielded `title` / `meta_description` / `og_title` / `og_description` once before rendering via `{{ ... }}` so `&` and `'` no longer double-escape into `&amp;amp;` or `&amp;#039;` on `/services` and all other pages.
- **Footer City Directory Links Removed ([footer.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/footer.blade.php)):**
  - Replaced `<a href="...">` with plain `<span>` in the 4-column city directory under "Growing Businesses Since 2005" so city labels render as plain text without internal links.
- **Global Long Content Fixed Image Size ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php)):**
  - Updated `.long-content img` to `width: 100%; height: 420px; object-fit: cover` (`240px` on mobile `<= 640px`) so CMS-uploaded images in long content render at a uniform fixed height.
- **Global Long Content Table Mobile Responsiveness ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php)):**
  - Changed `.long-content table` from `table-layout: fixed` with mid-word breaking to `table-layout: auto` + `word-break: normal`, and enabled horizontal scroll (`display: block; overflow-x: auto; min-width: 110px` on `th`/`td`) on mobile (`<= 640px`) so table columns wrap cleanly without splitting words mid-letter.
- **Blog Detail Mobile Sidebar Hidden ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Added `hidden lg:block` to the right `<aside>` ("Contact With Us Now !" + Call/WhatsApp card + promo banner) so it stays hidden on mobile and visible/sticky on desktop.
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Global Long Content Table Mobile Responsiveness ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php)):**
  - Changed `.long-content table` from `table-layout: fixed` with mid-word breaking to `table-layout: auto` + `word-break: normal`, and enabled horizontal scroll (`display: block; overflow-x: auto; min-width: 110px` on `th`/`td`) on mobile (`<= 640px`) so table columns wrap cleanly without splitting words mid-letter.
- **Blog Detail Mobile Sidebar Hidden ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Added `hidden lg:block` to the right `<aside>` ("Contact With Us Now !" + Call/WhatsApp card + promo banner) so it stays hidden on mobile and visible/sticky on desktop.
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Open Graph Meta Double-Escaping Fix ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Decoded yielded `title` / `meta_description` / `og_title` / `og_description` once before rendering via `{{ ... }}` so `&` and `'` no longer double-escape into `&amp;amp;` or `&amp;#039;` on `/services` and all other pages.
- **Footer City Directory Links Removed ([footer.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/footer.blade.php)):**
  - Replaced `<a href="...">` with plain `<span>` in the 4-column city directory under "Growing Businesses Since 2005" so city labels render as plain text without internal links.
- **Global Long Content Fixed Image Size ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php)):**
  - Updated `.long-content img` to `width: 100%; height: 420px; object-fit: cover` (`240px` on mobile `<= 640px`) so CMS-uploaded images in long content render at a uniform fixed height.
- **Global Long Content Table Mobile Responsiveness ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php)):**
  - Changed `.long-content table` from `table-layout: fixed` with mid-word breaking to `table-layout: auto` + `word-break: normal`, and enabled horizontal scroll (`display: block; overflow-x: auto; min-width: 110px` on `th`/`td`) on mobile (`<= 640px`) so table columns wrap cleanly without splitting words mid-letter.
- **Blog Detail Mobile Sidebar Hidden ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Added `hidden lg:block` to the right `<aside>` ("Contact With Us Now !" + Call/WhatsApp card + promo banner) so it stays hidden on mobile and visible/sticky on desktop.
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Global Long Content Table Mobile Responsiveness ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [editorial_seo_section.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/editorial_seo_section.blade.php)):**
  - Changed `.long-content table` from `table-layout: fixed` with mid-word breaking to `table-layout: auto` + `word-break: normal`, and enabled horizontal scroll (`display: block; overflow-x: auto; min-width: 110px` on `th`/`td`) on mobile (`<= 640px`) so table columns wrap cleanly without splitting words mid-letter.
- **Blog Detail Mobile Sidebar Hidden ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Added `hidden lg:block` to the right `<aside>` ("Contact With Us Now !" + Call/WhatsApp card + promo banner) so it stays hidden on mobile and visible/sticky on desktop.
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Blog Main Page Mobile Article Slider ([blog.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog.blade.php)):**
  - Converted `#articlesListContainer` below `sm:` into a horizontal snap-scroll slider (`w-[88%] shrink-0`) with pagination dots (`#blogSliderDots`), 4-second auto-slide, and filter/search/Show More sync while keeping the desktop vertical list untouched.
- **Global FAQPage JSON-LD Schema ([faq_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/faq_schema.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Added reusable `FAQPage` (`https://schema.org`) JSON-LD structured data partial pushed into `<head>` via `@stack('head')` across [digital_strategy_faqs.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/digital_strategy_faqs.blade.php), [accordion_faq.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/blocks/accordion_faq.blade.php), and [case-study-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-study-detail.blade.php).
- **Global Search Verification & GA4 in `<head>` ([head_tracking.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/head_tracking.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php)):**
  - Added Google Site Verification, Bing (`msvalidate.01`), Yandex verification meta tags, and GA4 (`G-X33301KPBN`) script globally inside `<head>` on both Home and all inner pages.
- **Navbar Mega-Menu Internal Links & Singular Detail Routes ([web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php)):**
  - Updated Service and Industry detail URLs to `/service/{slug}` and `/industry/{slug}` (with 301 redirects from `/services/{slug}` and `/industries/{slug}` while keeping `/services` and `/industries` main pages unchanged).
  - Linked all 16 Services and 7 Industries items in the navbar mega-menu to their detail pages via `2026_12_28_000001_update_mega_menu_internal_links.php`.
- **City Detail Hero Static Stats & See More Toggle ([city-detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/city-detail.blade.php)):**
  - Added static 2-line stats (`#hero-static-stats`) globally to all city detail pages below the divider line; clicking `See More` hides the divider, reveals `long_content`, and keeps the 2-line stats positioned at the end after `long_content`, with `text-base sm:text-lg` matching `short_content` across all hero copy.
- **Legacy Service/Industry Cleanup (404) & Referral Param Cleanup ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [StripTrackingQueryParams.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Middleware/StripTrackingQueryParams.php), [bootstrap/app.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/bootstrap/app.php)):**
  - Deleted all old static Blade views under `resources/views/pages/services/`, `resources/views/pages/industries/`, and `resources/views/pages/case-studies/` (keeping only `detail.blade.php`) and removed legacy slug redirects so old static URLs return `404`.
  - Added `StripTrackingQueryParams` web middleware to `301`-redirect `GET` URLs containing `el_ref` (such as `/?el_ref=profile_visit`) to their clean canonical URL.
- **Root-Level City Detail URLs ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [routes/web.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/routes/web.php), [SitemapController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/SitemapController.php), [MenuSection.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Models/MenuSection.php)):**
  - Moved all existing and future City Detail pages to root-level `/{slug}` (e.g., `/nyc-digital-marketing-agency`) with `404` on `/city/{slug}`, and updated city sitemap, Filament links, and internal link options.
- **Canonical Trailing Slash Removal ([home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php)):**
  - Removed the trailing `/` from the homepage canonical / `og:url` (`https://coreunitysolutions.com` instead of `https://coreunitysolutions.com/`).
- **Custom Branded 404 Page ([errors/404.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/errors/404.blade.php)):**
  - Styled `404.blade.php` to match CoreUnity's exact UI (Poppins font, `#000000` grid background + `#BE1C2A` radial glow, live `partials.navbar` + `partials.speak_expert_modal`, pill CTAs, `noindex, follow`, and no footer).
- **Latest `llms.txt` Added ([public/llms.txt](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/llms.txt)):**
  - Added updated SEO-provided `llms.txt` (with UAE & USA phone numbers) at `/llms.txt`.
- **Complete Open Graph & Twitter Meta Tags + `og-default.png` ([app.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/layouts/app.blade.php), [home.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/home.blade.php), [blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php), [public/og-default.png](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/public/og-default.png)):**
  - Added `og:image` (`1200x630`), `og:image:alt`, and `twitter:card` / `twitter:title` / `twitter:description` / `twitter:image` / `twitter:image:alt` globally in `<head>`, set `og:type="article"` on blog posts (`website` everywhere else), and generated `public/og-default.png` (`1200x630`).
- **Complete `@graph` JSON-LD Schema System ([page_schema.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/partials/page_schema.blade.php)):**
  - Implemented `Organization` + `ProfessionalService` (`#organization` with UAE `+971505559646` & USA `+17869924808`) + `WebSite` on Home; `WebPage` + `BreadcrumbList` + `Service` (`+17869924808`) on all 12 City pages; `WebPage` + `BreadcrumbList` + `Service` (`+971505559646`) on all 16 Service pages; `BlogPosting` (author `#organization`) + `BreadcrumbList` on all 8 Blog posts; and `AboutPage`/`ContactPage`/`WebPage` + `BreadcrumbList` on inner & case-study pages while preserving existing `FAQPage` schemas without duplication.
- **Blog Detail Duplicate Heading Removed ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Removed the duplicate `article_title` heading below the hero so the blog title appears only as `<h1>` in the Hero section.
- **Blog Detail Sidebar Latest Links ([blog/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/blog/detail.blade.php)):**
  - Replaced the static Airtel promo banner in the right sidebar with one unified directory card (`CITIES`, `SERVICES`, `INDUSTRIES` header bands in CoreUnity `#fef2f2` / `#BE1C2A` styling) showing the latest 10 items of each without dots or arrows.
- **Case Study Detail Hero `<h1>` Fix ([case-studies/detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/case-studies/detail.blade.php)):**
  - Changed the top pill badge (`Website`) from `<h1>` to `<span>` and promoted the main hero title to `<h1>`.
- **Site-Wide Phone Number Update (`+1 786 992 4808`):**
  - Replaced all `+971 50 555 9646` / `971505559646` / `866-9084454` occurrences across `app/`, `resources/views/`, and CMS database tables (via `2026_12_31_000001_update_phone_number_to_us.php`) with `+1 786 992 4808` (`+17869924808`).
- **Mandatory Name, Email & Phone Across All Lead Forms ([PageController.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/app/Http/Controllers/PageController.php), [contact.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/contact.blade.php)):**
  - Enforced `required` on `name`, `email`, and `phone` in `submitLead()` backend validation (removing the empty-name fallback) and added `required` on `phone` in `contact.blade.php` (matching `get_free_proposal_form`, `city-detail`, `service_inquiry_form`, and `speak_expert_modal`).
- **Service Detail Our Process Font Alignment ([detail.blade.php](file:///c:/Users/Administrator/Downloads/core-cms-city-final-2026-12-11/resources/views/pages/services/detail.blade.php)):**
  - Adjusted Section 9 (Our Process) typography to match the home page scale: `font-sans`, card heading `text-[18px] sm:text-[20px] font-semibold leading-snug`, body copy `text-[13.5px] sm:text-[14px] text-gray-600 leading-relaxed`, and step badge `text-base font-semibold`.
