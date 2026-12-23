<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'badge',
        'category',
        'author_name',
        'excerpt',
        'featured_image',
        'hero_banner',
        'content',
        'blocks',
        'status',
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
        'published_at',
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
            'highlights' => 'array',
            'stats' => 'array',
            'faqs' => 'array',
            'gallery' => 'array',
            'detail_sections' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get the user that wrote the post.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function resolveImageUrl(?string $path, string $default): string
    {
        return \App\Support\ImageUrl::resolve($path, $default);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->featured_image ?: $this->hero_banner, 'blog_image.png');
    }

    public function getHeroBannerUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->hero_banner ?: $this->featured_image, 'blog_image.png');
    }

    public function detailSection(string $key): array
    {
        $saved = is_array($this->detail_sections[$key] ?? null) ? $this->detail_sections[$key] : [];

        return array_merge(['is_active' => true], $saved);
    }

    public static function defaultDetailSections(): array
    {
        $bodyHtml = <<<'HTML'
<p>If you run a local business and you're not showing up on Google Maps, you're handing customers straight to competitors who are. Most people don't flip through a phone book anymore, they type "plumber near me" or "coffee shop open now" into Google and pick from whatever pops up on the map. If your business isn't there, you're invisible at the exact moment someone is ready to buy.</p>
<p>The good news is that getting listed doesn't cost anything, and it isn't complicated once you know the order of operations. This guide walks through how to create a Google Business Profile from scratch, get it verified, and set it up so it actually helps you win local customers instead of sitting there half-finished and ignored.</p>
<p><img src="/bd-1.png" alt="Google Business Profile on Google Maps" style="width: 100%; border-radius: 16px;"></p>
<h3>Why This Matters More Than People Think</h3>
<p>Local search isn't a "nice to have" anymore. It's often the first impression a customer gets of your business. A well-built profile does more than drop a pin on a map. It's a key component for local SEO, as it affects your local search visibility and is a factor in whether you make it into the coveted "local 3-pack" at the top of search results. Companies with complete, accurate, and active profiles consistently outperform those with thin or neglected ones. This isn't about Google playing favourites, but a full profile provides Google (and customers) with more reasons to trust you. You will need to take the following steps to increase visibility:</p>
<h3>Step 1: Check If A Listing Already Exists</h3>
<p>Before you rush into building something new, search your business name on Google. Sometimes Google auto-generates a basic listing from public data even if nobody at your company ever touched it. If you go straight to trying to build one from scratch, you risk creating a duplicate, which can hurt rather than help your rankings.</p>
<p>This step is really about the Google Maps add business process starting on the right foot. If a listing pops up that isn't managed by anyone at your company, you'll need to claim it. If nothing shows up, you're free to build a brand-new one.</p>
<h3>Step 2: How To Create A Google Business Profile</h3>
<p>This is the core of the whole process, so let's slow down here. Here's how to create a Google Business Profile the right way:</p>
<ul>
<li>Go to google.com/business and sign in with a Google account (ideally one tied to your business email).</li>
<li>Type in your exact business name. Use the same one that appears on your storefront, invoices, and website. Don't stuff in extra keywords like "best" or "affordable"; Google's guidelines prohibit it and it can get your listing suspended.</li>
<li>Choose the most accurate business category. This single field carries a lot of weight in how Google decides which searches to match you with.</li>
<li>Add your address, or if you're a service-area business without a public storefront, list the areas you serve instead.</li>
<li>Add a phone number and website URL.</li>
</ul>
<p>Once these basics are filled in, you'll land inside the Google Business Profile Manager, which is the dashboard you'll return to again and again to make edits, check insights, and respond to activity. Learning how to create a Google Business Profile is really just learning your way around this one dashboard, and everything else builds from there.</p>
<h3>Step 3: Claim Google Business Profile Listings That Already Exist</h3>
<p>If your search in Step 1 turned up an existing listing, you don't get to build a new one. You need to claim Google Business Profile ownership instead. Click "Claim this business" and follow the prompts. If the listing shows it's already being managed by someone else (a former employee, an old agency, a previous owner), you'll need to request access instead of a straight claim.</p>
<p>To claim Google Business Profile access from another manager, click "Request access," explain your relationship to the business, and wait. The current manager typically has a few days to respond before Google may allow the claim to go through automatically.</p>
<h3>Step 4: Verify Google Business Profile Ownership</h3>
<p>You can fill out every field perfectly, but none of it goes live until you complete verification. This is Google's way of confirming a real business is behind the listing, not a bot or a competitor trying to hijack your name.</p>
<p>To verify Google Business Profile ownership, Google will offer you one or more of the following depending on your business type and location:</p>
<ul>
<li><strong>Phone:</strong> A text or automated call with a code</li>
<li><strong>Email:</strong> A code sent to your business email</li>
<li><strong>Postcard by Mail:</strong> A physical card with a code, usually arriving within one to two weeks</li>
<li><strong>Video Verification:</strong> A short recorded walkthrough of your premises, signage, and proof of operation</li>
</ul>
<p>This range of Google Business verification (phone/email/postcard/video) options means most businesses can get verified within days, though postcard verification takes the longest. Don't skip this step or put it off, because an unverified profile won't show up in Maps or the local pack no matter how well you've filled it out.</p>
<h3>Step 5: Get Your NAP (Name, Address, Phone) Accuracy Right</h3>
<p>Once verified, double-check every detail against your other listings: your website footer, Yelp, Facebook, industry directories, everywhere. NAP (name, address, phone) accuracy across the web is one of the most overlooked ranking signals in local search. If your phone number on Google doesn't match the phone number on your website, or your address is formatted a bit differently across platforms, it creates confusion that can very quietly drag down your rankings.</p>
<p>You need to set a recurring reminder to audit your NAP (name, address, phone) accuracy and you need to do this every few months, especially if you've moved locations, changed phone providers, or rebranded.</p>
<h3>Step 6: Write A Business Description That Actually Sells</h3>
<p>Your business description Google profile field is prime real estate. You need up to 750 characters to explain what you do, who you serve, and what makes you different. Just skip the generic filler, things like ("We are a family-owned business dedicated to excellence") and instead be very specific about services, specialties, and neighborhoods you cover. This will greatly help both customers and Google's algorithm understand exactly what you offer.</p>
<h3>Step 7: Add Photos That Do The Talking</h3>
<p>Listings with photos get dramatically more clicks and direction requests than listings without them. Add Google Business Profile photos of your storefront, interior, team, and products or completed work. Upload a fresh batch every month or two. You will need recent, real photos (not stock images) to signal to both Google and customers that your business is active and legitimate.</p>
<h3>Step 8: Optimize Google Business Profile For Rankings</h3>
<p>This is where most businesses stop too early. To optimize Google Business Profile performance long-term, fill out every attribute Google offers: services, products, business hours (including holiday hours), accessibility features, and payment options. Each completed field is another signal that helps determine your local business ranking when someone searches nearby.</p>
<p>Google weighs three main factors for ranking: <strong>Relevance</strong>, <strong>Distance</strong>, <strong>Prominence</strong>.</p>
<p>You can't move your address, but you can absolutely improve relevance (through category and description accuracy) and prominence (through reviews, photos, and activity), which is exactly what it means to optimize Google Business Profile completeness over time.</p>
<h3>Step 9: Post Regularly With Google Posts</h3>
<p>Google Posts function like mini social media updates that appear directly on your profile. Things like Promotions, events, new products, seasonal updates. Regularly posting Google Posts helps keep your business looking more active and engaged, which affects how fresh and trustworthy your listing appears to Google and searchers.</p>
<h3>Step 10: Build A Steady Stream Of Google Reviews</h3>
<p>Google reviews for business listings are one of the strongest trust signals you can build. A handful of five-star reviews from three years ago won't cut it because Google and customers both favor recent, ongoing feedback.</p>
<p>If you're wondering how to get Google reviews flowing consistently, the simplest method is also the most effective: ask. Send a direct link when a job or purchase is completed, add a QR code at checkout, or include a request in follow up emails. Timing is everything so ask right after a positive interaction while it is still fresh.</p>
<p>Just as important is how you respond to Google reviews, both good and bad. A short, genuine reply to a five-star review shows you're paying attention. A calm, solution-focused reply to a negative one shows future customers how you handle problems, often more persuasively than the glowing reviews do.</p>
<h3>Summary Table: How To Get Your Local Business On Google Maps</h3>
<table class="table table-bordered">
<thead><tr><th>Step</th><th>Action</th><th>Key Focus</th></tr></thead>
<tbody>
<tr><td>1</td><td>Check if a listing already exists</td><td>Avoid duplicates</td></tr>
<tr><td>2</td><td>Create the profile via google.com/business</td><td>Business name, category, address</td></tr>
<tr><td>3</td><td>Claim or request access if one exists</td><td>Ownership control</td></tr>
<tr><td>4</td><td>Verify ownership</td><td>Phone, email, postcard, or video</td></tr>
<tr><td>5</td><td>Confirm NAP accuracy</td><td>Match name/address/phone everywhere</td></tr>
<tr><td>6</td><td>Write the business description</td><td>Clear, specific, keyword-relevant</td></tr>
<tr><td>7</td><td>Upload photos</td><td>Storefront, team, products/work</td></tr>
<tr><td>8</td><td>Fill out all attributes</td><td>Hours, services, payment options</td></tr>
<tr><td>9</td><td>Post regular updates</td><td>Promotions, events, news</td></tr>
<tr><td>10</td><td>Collect and respond to reviews</td><td>Build trust, ongoing engagement</td></tr>
</tbody>
</table>
<h3>Treat It Like Ongoing Business Listing Management</h3>
<p>A profile isn't "set it and forget it." Real business listing management means checking in monthly: updating hours around holidays, refreshing photos, replying to new reviews, posting updates, and correcting any information that's changed. Businesses that treat business listing management as an ongoing habit and not a one-time task, are the ones that consistently outrank competitors who built their profile once and walked away.</p>
<h3>Conclusion</h3>
<p>At this point, you've gone from a blank search result to a fully built, verified, and active presence on Maps. Knowing how to create a Google Business Profile is only the starting line, because the businesses that win the local search game are the ones that keep showing up, keep collecting reviews, and keep their information accurate month after month.</p>
<p>If you take one thing away from this guide, let it be this: how to create a Google Business Profile correctly matters less than what you do with it afterward. Build it right, verify it, and then treat it like the living, breathing storefront it actually is.</p>
HTML;

        return [
            'hero' => [
                'is_active' => true,
                'badge' => 'Our Blogs',
                'title' => "Stories of strategy,\ncreativity, and measurable impact.",
                'subtitle' => 'Real brands, real challenges, real transformations. Explore how we help teams grow with design, data, and intelligent marketing.',
            ],
            'content' => [
                'is_active' => true,
                'article_title' => "How To Get Your Local Business On Google\nMaps (Step-By-Step)",
                'body' => $bodyHtml,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => \App\Models\FaqSection::DEFAULT_TITLE,
                'description' => \App\Models\FaqSection::DEFAULT_DESCRIPTION,
                'items' => \App\Models\FaqSection::defaultItems(),
            ],
        ];
    }
}
