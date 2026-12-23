<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $bodyHtml = <<<'HTML'
<p><img src="/images/blog/ai-marketing-tools-2027.jpg" alt="AI Marketing Tools 2027: What Agencies Are Actually Using" style="width: 100%; border-radius: 16px;"></p>
<p>Most agency lists of AI marketing tools read like a shopping catalogue. Forty logos, a line of praise for each, and no clue which ones survive past the free trial.</p>
<p>This guide to AI marketing tools takes a narrower route. It looks at what recent agency surveys report, which jobs the software is doing, what the main products cost and how to pick a stack your team will still be using in six months.</p>

<h2>What agencies are actually doing with AI</h2>
<p>Owning AI marketing tools is no longer the story. Recent industry research suggests the vast majority of agencies now use generative AI, and around half have started using AI agents for marketing work. The everyday uses are unglamorous: summarising documents and messages, researching markets and keeping an eye on competitors.</p>
<p>Time savings show up too. Many agency professionals report getting several hours back each week, and reporting and performance summaries are often named as a bigger win than content creation.</p>
<p>The assistant market has shifted as well. ChatGPT remains widely used, but Claude has gained a lot of ground over the past year, so many teams now work with more than one. Treat that as a signal rather than a census.</p>
<p>There's a warning here as well. Very few organisations seem to judge their AI spending against clear benchmarks. Plenty of teams have embraced AI in digital marketing without a firm way to prove it pays.</p>

<h2>AI marketing tools for agencies, job by job</h2>
<p>The smartest way to compare AI marketing tools is by the job they do. Here's a practical map, with published prices where I could confirm them. Prices are in US dollars, exclude tax and can change quickly.</p>
<table class="table table-bordered">
<thead>
<tr><th>Job</th><th>Tool</th><th>Published starting price</th></tr>
</thead>
<tbody>
<tr><td>General assistant</td><td>ChatGPT Business</td><td>$20 per user a month, billed annually</td></tr>
<tr><td>General assistant</td><td>Claude Team</td><td>$20 per seat a month, billed annually</td></tr>
<tr><td>Brand content</td><td>Jasper Pro</td><td>$59 per seat a month, billed yearly</td></tr>
<tr><td>Design</td><td>Canva Business</td><td>$25 per person a month</td></tr>
<tr><td>SEO and AI visibility</td><td>Semrush One Starter</td><td>$199 billed monthly</td></tr>
<tr><td>Workflow automation</td><td>Zapier Professional</td><td>$19.99 a month, billed annually</td></tr>
</tbody>
</table>

<h2>General assistants: Your daily workhorses</h2>
<p>ChatGPT, Claude and Google's Gemini handle the messy middle of agency life. Think call summaries, first drafts, audience research, spreadsheet formulas, ad variations and a second opinion on a strategy deck.</p>
<p>Which one is best? It depends on the work. Give each the same three real briefs, strip out the names and let your team score the results. An afternoon of testing will tell you more than any leaderboard. Before pasting in client data, check the plan's privacy terms and your client contracts.</p>
<p>Among generative AI marketing tools, these are the most flexible. They're also the easiest to use badly. A vague prompt gets you vague copy, so supply the brief, the audience, examples of good work and the facts that must not change.</p>

<h2>AI content creation tools</h2>
<h3>Jasper</h3>
<p>Jasper is built around marketing work, with brand voice settings and campaign workflows. Note the catch for agencies: the Pro plan includes only one seat, and adding teammates means talking to sales about the Business plan.</p>
<h3>Canva</h3>
<p>Canva covers the visual side. Its Business plan adds team controls, approvals and up to 100 brand kits, which helps when you're juggling many clients. AI features draw on usage allowances that vary by plan, so heavy video or image work needs watching.</p>
<h3>Descript, HeyGen and Synthesia</h3>
<p>For video and audio, teams often look at products such as Descript for editing, or HeyGen and Synthesia for presenter-style clips. Always get written consent before cloning anyone's voice or face.</p>
<p>Whatever you choose, treat output as a draft. Many agencies have added more human review of AI work and raised their quality bar to cut generic output.</p>

<h2>SEO and AI search visibility</h2>
<p>Search is where client pressure is sharpest. A majority of agencies appear to be seeing more demand for optimisation aimed at AI-driven search.</p>
<p>Semrush One bundles classic SEO features with AI visibility tracking. Its Starter plan lists at $199 a month, or $165.17 a month on annual billing, with 50 tracked prompts a day. Additional users start at $45 a month. Ahrefs offers a rival product called Brand Radar, worth comparing if your team already works there.</p>
<p>Read visibility scores with care. AI answers vary between users and sessions, so look for direction over weeks, not a single reading. Solid SEO fundamentals still apply to AI-generated search results.</p>

<h2>Paid media and analytics</h2>
<p>Some AI marketing tools are already built into the ad platforms. Google's Performance Max and Meta's Advantage+ products automate parts of targeting, bidding and creative delivery.</p>
<p>Your job moves upstream. Feed the system clean conversion data, give it varied creative, set sensible limits and check where the money went. Automation pointed at the wrong goal simply wastes budget faster.</p>
<p>For analysis, an assistant can explain why cost per lead moved or draft the commentary for a monthly report. Check every number against the source dashboard before a client sees it.</p>

<h2>AI marketing automation and agents</h2>
<p>Zapier, Make and n8n connect the apps you already use. A simple workflow might capture a form lead, have a model summarise the enquiry, add it to the CRM and alert the right account manager.</p>
<p>Zapier's free plan includes 100 tasks a month, while Professional starts with 750. Model-powered steps can use more than one task, so estimate volume before you commit. n8n appeals to technical teams that want to host it themselves.</p>
<p>CRM-based options go further. HubSpot builds content and customer agents into its platform, though the more powerful ones need higher-tier plans and use paid credits.</p>
<p>Agentic work is real but uneven. Some agencies already use it to automate internal workflows, while others have no plans to yet. Start AI marketing automation with a task that is frequent, dull and easy to check. Keep a person approving anything that spends money, publishes content or contacts a customer.</p>
<p>That rule applies to all AI marketing software: the more it can do on its own, the more you need logs, limits and an off switch.</p>

<h2>Free AI marketing tools worth testing</h2>
<p>You can learn a lot before paying. These free AI marketing tools and plans are sensible places to begin:</p>
<ul>
<li>ChatGPT, Claude and Gemini: free tiers for drafting and brainstorming, with usage limits.</li>
<li>Canva Free: design basics with limited AI access.</li>
<li>Zapier Free: small automations within the monthly task cap.</li>
<li>Semrush Free: one demo project and a daily report limit.</li>
<li>HubSpot Campaign Assistant: quick copy for emails, ads and landing pages.</li>
</ul>
<p>Free has a price of its own. Limits arrive at awkward moments, team controls are thin and data terms may differ from business plans. Use free plans for learning and low-risk work, then upgrade the ones that earn a place.</p>

<h2>How to choose AI marketing tools for your stack</h2>
<p>Start with the bottleneck, not the demo. If account managers lose Fridays to reporting, fix reporting. If creative requests pile up, fix production. Buying AI marketing tools before naming the problem is how agencies end up with six subscriptions and no new habits.</p>
<p>Score each candidate against five questions:</p>
<ol>
<li>Does it solve a job we do every week?</li>
<li>Does it connect to our CRM, ad accounts and project system?</li>
<li>What happens to client data, and is it used for training?</li>
<li>Can a reviewer see and correct what it produced?</li>
<li>What will it cost at double our current usage?</li>
</ol>
<p>When shortlisting AI tools for digital marketing agency work, add two more checks: client separation and brand controls. Mixing one client's voice or data into another's campaign is an avoidable disaster.</p>

<h3>Three sample stacks</h3>
<table class="table table-bordered">
<thead>
<tr><th>Team</th><th>Sensible starting point</th><th>Add later</th></tr>
</thead>
<tbody>
<tr><td>Freelancer</td><td>One assistant, Canva, free automation</td><td>SEO platform</td></tr>
<tr><td>Small agency</td><td>Business assistant seats, Canva Business, Zapier</td><td>AI visibility tracking, brand content platform</td></tr>
<tr><td>Larger agency</td><td>Governed assistants, SEO suite, CRM automation</td><td>Custom agents with approval steps</td></tr>
</tbody>
</table>
<p>Treat these mixes of AI marketing tools as starting points, not rules. A paid media shop and a content studio will spend very differently.</p>
<p>The best AI marketing tools 2027 buyers can pick are the ones that fit their clients, data and people. A famous name that nobody opens is just overhead.</p>

<h2>A 30-day rollout that doesn't collapse</h2>
<ul>
<li><strong>Week 1:</strong> choose one workflow and time how long it takes now. Note the error rate and who signs it off.</li>
<li><strong>Week 2:</strong> test two AI marketing tools on real, non-sensitive work. Save the prompts that perform.</li>
<li><strong>Week 3:</strong> write a one-page policy covering approved apps, banned data, review steps and client disclosure.</li>
<li><strong>Week 4:</strong> compare time, quality and cost with your baseline. Keep it, change it or cancel it.</li>
</ul>
<p>Here's an illustration. Suppose a report takes four hours and the new process takes two and a half, including checks. Across 20 clients, that's 30 hours saved a month. Now subtract subscription and setup costs, and ask what the team did with the time.</p>
<p>That last question matters. Many agencies still treat AI mainly as a cost of doing business. Saved hours only help if they turn into better thinking, more testing or new services.</p>

<h2>Skills your team needs now</h2>
<p>Getting access to AI marketing tools is easy. The harder part is judgement: writing a clear brief, spotting a confident wrong answer, reading data and knowing when an idea is bland.</p>
<p>Share working prompts in one place. Run a short weekly show-and-tell where someone demonstrates a win and a failure. AI tools for marketers improve outcomes only when people know what good looks like.</p>
<p>Give one person ownership of the stack, too. That owner reviews seats, cost and usage every quarter and removes whatever isn't pulling its weight. Reviewing AI marketing software this way keeps spending honest.</p>

<h2>Final thoughts</h2>
<p>The agencies getting value from AI marketing tools aren't necessarily the ones with the most of them. The sensible pattern is simple: pick a real problem, measure it, keep humans accountable and expand slowly.</p>
<p>So choose one workflow this week. Time it, test it and see what changes. You'll learn more from that than from another list of AI marketing tools.</p>
HTML;

        $detailSections = [
            'hero' => [
                'is_active' => true,
                'badge' => 'Content · CoreUnity Solutions',
                'title' => 'AI Marketing Tools 2027: What Agencies Are Actually Using',
                'subtitle' => 'See which AI marketing tools agencies really use in 2027, with industry trends, current prices, free options and a simple plan for choosing your stack.',
                'bg_image' => 'images/blog/ai-marketing-tools-2027.jpg',
            ],
            'content' => [
                'is_active' => true,
                'article_title' => 'AI Marketing Tools 2027: What Agencies Are Actually Using',
                'body' => $bodyHtml,
            ],
            'faqs' => [
                'is_active' => true,
                'title' => 'Frequently asked questions',
                'description' => 'Answers to common questions about AI marketing tools, agency stacks, pricing and safe adoption in 2027.',
                'items' => [
                    ['question' => 'What are AI marketing tools?', 'answer' => 'They\'re products that use artificial intelligence to help research, create, target, automate or measure marketing.'],
                    ['question' => 'Which are the best AI marketing tools 2027 has for agencies?', 'answer' => 'No single winner exists. Choose by job, budget, data rules and fit with your current systems.'],
                    ['question' => 'Which AI tools for digital marketing agency teams should come first?', 'answer' => 'Usually a business-grade assistant, a design platform and one automation tool.'],
                    ['question' => 'How is AI in digital marketing used day to day?', 'answer' => 'Common uses include research, summaries, drafting, reporting, ad optimisation and workflow automation.'],
                    ['question' => 'Will AI tools for marketers replace jobs?', 'answer' => 'They can replace some tasks. Strategy, judgement, client trust and accountability still need people.'],
                    ['question' => 'Are AI content creation tools safe for SEO?', 'answer' => 'They can be, when content is accurate, original, useful and reviewed. Mass-produced filler is risky.'],
                    ['question' => 'What are generative AI marketing tools?', 'answer' => 'They create new text, images, audio or video from prompts and source material.'],
                    ['question' => 'How much should a small agency budget for AI marketing tools?', 'answer' => 'Add up seats and usage fees for your chosen jobs. Start with one workflow before expanding.'],
                    ['question' => 'How do you measure the return?', 'answer' => 'Compare time, quality, cost and business results against a baseline taken before launch.'],
                    ['question' => 'Should agencies tell clients they use AI?', 'answer' => 'Yes, it\'s wise. Follow your contracts and explain where people check the work.'],
                ],
            ],
        ];

        $payload = [
            'title' => 'AI Marketing Tools 2027: What Agencies Are Actually Using',
            'slug' => 'ai-marketing-tools-2027-what-agencies-are-actually-using',
            'badge' => 'Content · CoreUnity Solutions',
            'category' => 'Content',
            'author_name' => 'CoreUnity',
            'excerpt' => 'See which AI marketing tools agencies really use in 2027, with industry trends, current prices, free options and a simple plan for choosing your stack.',
            'featured_image' => 'images/blog/ai-marketing-tools-2027.jpg',
            'hero_banner' => 'images/blog/ai-marketing-tools-2027.jpg',
            'content' => $bodyHtml,
            'meta_title' => 'AI Marketing Tools 2027: What Agencies Actually Use',
            'meta_description' => 'See which AI marketing tools agencies really use in 2027, with industry trends, current prices, free options and a simple plan for choosing your stack.',
            'detail_sections' => json_encode($detailSections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'is_published' => true,
            'published_at' => '2026-12-03 00:00:00',
            'updated_at' => $now,
        ];

        $existing = DB::table('posts')
            ->where('slug', 'ai-solutions')
            ->orWhere('slug', 'ai-marketing-tools-2027-what-agencies-are-actually-using')
            ->first();

        if ($existing) {
            DB::table('posts')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = $now;
            DB::table('posts')->insert($payload);
        }
    }

    public function down(): void
    {
        // Data migration; no destructive rollback
    }
};

