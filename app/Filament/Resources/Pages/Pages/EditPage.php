<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\Pages\PageResource;
use App\Models\AboutHeroSection;
use App\Models\AboutIndustriesSection;
use App\Models\AboutIntroSection;
use App\Models\AboutValuesSection;
use App\Models\BlogHeroSection;
use App\Models\CaseStudyHeroSection;
use App\Models\ContactDetailsSection;
use App\Models\ContactHeroSection;
use App\Models\CoreStrengthsSection;
use App\Models\FaqSection;
use App\Models\HeroSection;
use App\Models\LongContentSection;
use App\Models\ServicesHeroSection;
use App\Models\ServicesIndustriesSection;
use App\Models\ServicesListSection;
use App\Models\ServicesSection;
use App\Models\ServicesSmmSection;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditPage extends EditRecord
{
    use HasPageHeaderActions;

    protected static string $resource = PageResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Pages';
    }

    protected function livePageUrl(): ?string
    {
        $slug = ltrim((string) ($this->record->slug ?? ''), '/');
        if ($slug === 'home') {
            return url('/');
        }

        return $slug !== '' ? url('/' . $slug) : null;
    }

    /** Home, Industries & Services: har section ka apna Save hai, neeche wala duplicate Save nahi. */
    protected function getFormActions(): array
    {
        if (in_array($this->record->slug ?? null, ['home', 'industries', 'services'], true)) {
            return [$this->getCancelFormAction()];
        }
        return parent::getFormActions();
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $slug = $this->record->slug ?? null;

        if ($slug === 'home') {
            // Hero text shown on the UI must always be present in the CMS for CRUD.
            // Defaults below are the exact current UI texts (identical fallbacks in home.blade.php).
            $heroDefaults = [
                'title' => 'We are a bold and innovative digital agency based in the UAE.',
                'is_active' => true,
                'button_text' => 'Schedule a call',
                'button_link' => '#contact',
                'global_presence_label' => 'Our Global Presence',
                'global_presence' => [
                    ['country' => 'USA'],
                    ['country' => 'UAE'],
                    ['country' => 'Saudi Arabia'],
                    ['country' => 'Pakistan'],
                ],
                'media_logos' => HeroSection::defaultMediaLogos(),
            ] + \App\Support\CmsImageDefaults::hero();
            $hero = HeroSection::first();
            $data['hero_section'] = array_merge($heroDefaults, array_filter($hero?->toArray() ?? [], fn ($value) => $value !== null && $value !== '' && $value !== []));
            // CMS text fields never show HTML tags.
            $data['hero_section']['title'] = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<br\s*\/?>/i', ' ', (string) $data['hero_section']['title']))));
            unset($data['hero_section']['subtitle'], $data['hero_section']['description'], $data['hero_section']['image'], $data['hero_section']['logo_ticker']);
            $data['hero_section'] = \App\Support\ImageUrl::normalizeArray(\App\Support\CmsImageDefaults::fillScalars($data['hero_section'], \App\Support\CmsImageDefaults::hero()));
            $data['hero_section']['media_logos'] = \App\Support\CmsImageDefaults::fillItems($data['hero_section']['media_logos'] ?? null, HeroSection::defaultMediaLogos(), ['image'], ['title']);
            // Services Highlights (UI section below hero) and Core Strengths
            // (next UI section): fill exact current UI texts as defaults when
            // the record/fields are empty, so every UI text is present in the
            // CMS for CRUD. Existing DB values always win over defaults.
            $servicesDefaults = [
                'mini_title' => 'Digital Marketing Services',
                'main_title' => 'How Our Agency Helps You Scale',
                'card_1_title' => "WEBSITES &\nBRANDING",
                'card_1_description' => 'From branding to websites, every design is built to attract, engage, and convert.',
                'card_2_title_highlight' => 'GROWTH',
                'card_2_title_main' => 'STRATEGY',
                'card_2_links' => [
                    ['label' => 'Signature Growth System'],
                    ['label' => 'Venture Marketing'],
                    ['label' => 'Marketing Strategy'],
                    ['label' => 'Marketing Advisory'],
                    ['label' => 'SEO Consulting'],
                ],
                'card_3_title' => 'DIGITAL MARKETING',
                'card_3_description' => 'Intent-driven marketing across SEO, CRO, social media, and PR that attracts attention and drives results.',
                'card_3_badge_text' => "Don't Settle For Slow Growth!",
                'is_active' => true,
            ];
            $services = ServicesSection::first();
            $data['services_section'] = array_merge($servicesDefaults, array_filter($services?->toArray() ?? [], fn ($value) => $value !== null && $value !== '' && $value !== []));
            $data['services_section']['cards'] = $services?->orderedCards() ?? ServicesSection::defaultCards();
            unset($data['services_section']['card_1_order'], $data['services_section']['card_2_order'], $data['services_section']['card_3_order']);

            $strengthsDefaults = [
                'mini_title' => 'Our Core Strengths',
                'main_title' => 'What Makes Our Digital Marketing Agency Stand Out?',
                'points' => [
                    ['number' => '01', 'title' => 'Results-Driven Approach', 'description' => 'We focus on strategies that deliver scalable outcomes.'],
                    ['number' => '02', 'title' => 'Transparent Communication', 'description' => 'We keep everything clear, honest, and updated.'],
                    ['number' => '03', 'title' => 'Customized Solutions', 'description' => 'We tailor every solution to fit your unique needs.'],
                    ['number' => '04', 'title' => 'Affordable & Scalable Services', 'description' => 'We provide cost-effective solutions that grow with your business.'],
                    ['number' => '05', 'title' => 'Full-Service Team', 'description' => 'We handle everything from content creation to ads to seo under one roof.'],
                    ['number' => '06', 'title' => 'Client-Centric Mindset', 'description' => 'Your goals guide everything we do, we treat your brand as our own.'],
                ],
                'is_active' => true,
            ];
            $strengths = CoreStrengthsSection::first();
            $data['core_strengths_section'] = array_merge($strengthsDefaults, array_filter($strengths?->toArray() ?? [], fn ($value) => $value !== null && $value !== '' && $value !== []));
            $data['core_strengths_section'] = \App\Support\CmsImageDefaults::fillScalars($data['core_strengths_section'], \App\Support\CmsImageDefaults::coreStrengths());

            // Long Content + FAQs (next UI sections after Core Strengths,
            // with Our Work/Clients/Team/Testimonials/Blog in between on
            // the page). Defaults are the exact current UI texts.
            $longContent = Schema::hasTable('long_content_sections') ? LongContentSection::first() : null;
            $data['long_content_section'] = [
                'content' => $longContent?->content_html ?? LongContentSection::defaultContentHtml(),
                'is_active' => $longContent?->is_active ?? true,
            ];
            $faqs = Schema::hasTable('faq_sections') ? FaqSection::first() : null;
            $data['faq_section'] = [
                'title' => $faqs?->title ?: FaqSection::DEFAULT_TITLE,
                'description' => $faqs?->description ?: FaqSection::DEFAULT_DESCRIPTION,
                'items' => !empty($faqs?->items) ? $faqs->items : FaqSection::defaultItems(),
                'is_active' => $faqs?->is_active ?? true,
            ];
        } elseif ($slug === 'about') {
            if ($m = AboutHeroSection::first()) $data['about_hero'] = $m->toArray();
            if ($m = AboutIntroSection::first()) {
                $arr = $m->toArray();
                if (! empty($arr['title_highlight']) || ! empty($arr['title_suffix'])) {
                    $prefix = e((string) ($arr['title_prefix'] ?? 'We are a'));
                    $highlight = e((string) ($arr['title_highlight'] ?? 'Creative Bold'));
                    $suffix = e((string) ($arr['title_suffix'] ?? 'Digital Agency based In UAE'));
                    $arr['headline'] = trim($prefix . ' <span style="color: #BE1C2A">' . $highlight . '</span><br>' . $suffix);
                } else {
                    $arr['headline'] = (string) ($arr['title_prefix'] ?? '');
                }

                $p1 = trim((string) ($arr['paragraph_1'] ?? ''));
                $p2 = trim((string) ($arr['paragraph_2'] ?? ''));
                if ($p2 !== '') {
                    $wrapP = static fn (string $t): string => preg_match('/^<(?:p|div|ul|ol|h[1-6])\b/i', $t) ? $t : "<p>{$t}</p>";
                    $arr['content'] = ($p1 !== '' ? $wrapP($p1) : '') . $wrapP($p2);
                } else {
                    $arr['content'] = $p1;
                }

                if (empty($arr['main_image'])) {
                    $arr['main_image'] = 'id-9.png';
                }
                if (empty($arr['floating_logo'])) {
                    $arr['floating_logo'] = 'logo1.png';
                }

                $data['about_intro'] = $arr;
            }
            if ($m = AboutValuesSection::first()) $data['about_values'] = $m->toArray();
            if ($m = AboutIndustriesSection::first()) {
                $ind = $m->toArray();
                if (is_array($ind['items'] ?? null)) {
                    foreach ($ind['items'] as $idx => $item) {
                        if (($item['icon'] ?? '') === 'restaurant_combo') {
                            $ind['items'][$idx]['icon'] = 'res_table_img.png';
                        }
                    }
                }
                $data['about_industries'] = $ind;
            }
        } elseif ($slug === 'services') {
            $defaults = \App\Models\Page::defaultServicesSections();
            $saved = is_array($data['services_sections'] ?? null) ? $data['services_sections'] : [];
            $merged = [];
            foreach ($defaults as $secKey => $secDefaults) {
                $merged[$secKey] = array_merge($secDefaults, is_array($saved[$secKey] ?? null) ? $saved[$secKey] : []);
            }
            $data['services_sections'] = \App\Support\ImageUrl::normalizeArray($merged);
        } elseif ($slug === 'case-study') {
            if ($m = CaseStudyHeroSection::first()) $data['case_study_hero'] = $m->toArray();
            $savedFaqs = is_array($data['sections']['faqs'] ?? null) ? $data['sections']['faqs'] : [];
            $savedItems = is_array($savedFaqs['items'] ?? null) ? array_values(array_filter($savedFaqs['items'], fn ($i) => !empty($i['question']) || !empty($i['answer']))) : [];
            if (! empty($savedItems)) {
                $data['case_study_faqs'] = $savedFaqs;
            } else {
                $data['case_study_faqs'] = [
                    'is_active' => ($savedFaqs['is_active'] ?? true) !== false,
                    'title' => !empty($savedFaqs['title']) ? $savedFaqs['title'] : FaqSection::DEFAULT_TITLE,
                    'subtitle' => !empty($savedFaqs['subtitle']) ? $savedFaqs['subtitle'] : FaqSection::DEFAULT_DESCRIPTION,
                    'items' => FaqSection::defaultItems(),
                ];
            }
        } elseif ($slug === 'blog') {
            if ($m = BlogHeroSection::first()) $data['blog_hero'] = $m->toArray();
        } elseif ($slug === 'contact') {
            if ($m = ContactHeroSection::first()) $data['contact_hero'] = $m->toArray();
            if ($m = ContactDetailsSection::first()) {
                $cd = $m->toArray();
                $prefix = trim((string) ($cd['title_prefix'] ?? ''));
                $highlight = trim((string) ($cd['title_highlight'] ?? ''));
                $suffix = trim((string) ($cd['title_suffix'] ?? ''));
                if ($highlight !== '' || $suffix !== '') {
                    $parts = array_filter([
                        e($prefix),
                        $highlight !== '' ? '<span style="color: rgb(190, 28, 42);"><b>' . e($highlight) . '</b></span>' : '',
                        e($suffix),
                    ], fn ($v) => $v !== '');
                    $cd['heading'] = implode(' ', $parts);
                } else {
                    $cd['heading'] = $prefix !== '' ? $prefix : 'Get <span style="color: rgb(190, 28, 42);"><b>with</b></span> us';
                }
                $data['contact_details'] = $cd;
            }
        } elseif ($slug === 'industries') {
            $defaults = \App\Models\Page::defaultIndustriesSections();
            $saved = is_array($data['industries_sections'] ?? null) ? $data['industries_sections'] : [];
            $merged = [];
            foreach ($defaults as $secKey => $secDefaults) {
                $merged[$secKey] = is_array($saved[$secKey] ?? null)
                    ? array_replace($secDefaults, $saved[$secKey])
                    : $secDefaults;
            }
            foreach ($merged['steps']['items'] ?? [] as $idx => $stepItem) {
                if (empty($stepItem['icon']) && isset($defaults['steps']['items'][$idx]['icon'])) {
                    $merged['steps']['items'][$idx]['icon'] = $defaults['steps']['items'][$idx]['icon'];
                }
            }
            $data['industries_sections'] = $merged;
        }

        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $slug = $this->record->slug ?? null;

        if ($slug === 'home') {
            if (isset($data['hero_section']) && is_array($data['hero_section'])) {
                // Create the hero record if it does not exist yet, so CMS edits always save.
                if (! Schema::hasColumn('hero_sections', 'global_presence_label')) {
                    unset($data['hero_section']['global_presence_label']);
                }
                if (! Schema::hasColumn('hero_sections', 'is_active')) {
                    unset($data['hero_section']['is_active']);
                }
                unset($data['hero_section']['subtitle'], $data['hero_section']['description'], $data['hero_section']['image'], $data['hero_section']['logo_ticker']);
                $data['hero_section'] = \App\Support\ImageUrl::normalizeArray(\App\Support\CmsImageDefaults::fillScalars($data['hero_section'], \App\Support\CmsImageDefaults::hero()));
                $data['hero_section']['media_logos'] = \App\Support\CmsImageDefaults::fillItems($data['hero_section']['media_logos'] ?? null, HeroSection::defaultMediaLogos(), ['image'], ['title']);
                if (isset($data['hero_section']['title'])) {
                    $data['hero_section']['title'] = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<br\s*\/?>/i', ' ', (string) $data['hero_section']['title']))));
                }
                $hero = HeroSection::first() ?? new HeroSection();
                $hero->fill(\App\Support\ImageUrl::normalizeArray($data['hero_section']))->save();
                unset($data['hero_section']);
            }
            if (isset($data['services_section']) && is_array($data['services_section'])) {
                // Create the record if it does not exist yet, so CMS edits always save.
                if (! Schema::hasColumn('services_sections', 'card_3_badge_text')) {
                    unset($data['services_section']['card_3_badge_text']);
                }
                $data['services_section'] = \App\Support\ImageUrl::normalizeArray($data['services_section']);
                if (!empty($data['services_section']['cards'])) {
                    $data['services_section']['cards'] = \App\Support\CmsImageDefaults::fillItems($data['services_section']['cards'], ServicesSection::defaultCards(), ['icon', 'image'], ['design']);
                }
                if (! Schema::hasColumn('services_sections', 'cards')) {
                    unset($data['services_section']['cards']);
                }
                $services = ServicesSection::first() ?? new ServicesSection();
                $services->fill($data['services_section']);
                $services->syncLegacyCards();
                foreach (['card_1_order', 'card_2_order', 'card_3_order'] as $orderColumn) {
                    if (! Schema::hasColumn('services_sections', $orderColumn)) {
                        unset($services->{$orderColumn});
                    }
                }
                $services->save();
                unset($data['services_section']);
            }
            if (isset($data['core_strengths_section']) && is_array($data['core_strengths_section'])) {
                // Create the record if it does not exist yet, so CMS edits always save.
                $strengths = CoreStrengthsSection::first() ?? new CoreStrengthsSection();
                $strengths->fill(\App\Support\CmsImageDefaults::fillScalars(\App\Support\ImageUrl::normalizeArray($data['core_strengths_section']), \App\Support\CmsImageDefaults::coreStrengths()))->save();
                unset($data['core_strengths_section']);
            }

            if (isset($data['long_content_section']) && is_array($data['long_content_section'])) {
                // Create the record if it does not exist yet, so CMS edits always save.
                if (Schema::hasTable('long_content_sections')) {
                    if (! Schema::hasColumn('long_content_sections', 'content')) {
                        unset($data['long_content_section']['content']);
                    }
                    $longContent = LongContentSection::first() ?? new LongContentSection();
                    $longContent->fill($data['long_content_section'])->save();
                }
                unset($data['long_content_section']);
            }
            if (isset($data['faq_section']) && is_array($data['faq_section'])) {
                // Create the record if it does not exist yet, so CMS edits always save.
                if (Schema::hasTable('faq_sections')) {
                    // Repeater state keys (uuid) hata kar saaf list save karo,
                    // taake add/edit/delete/reorder hamesha DB + UI par dikhe.
                    $items = [];
                    foreach ((array) ($data['faq_section']['items'] ?? []) as $item) {
                        $q = trim((string) ($item['question'] ?? ''));
                        $a = trim((string) ($item['answer'] ?? ''));
                        if ($q !== '' && $a !== '') {
                            $items[] = ['question' => $q, 'answer' => $a];
                        }
                    }
                    $faqs = FaqSection::first() ?? new FaqSection();
                    $faqs->fill([
                        'title' => trim((string) ($data['faq_section']['title'] ?? '')) ?: FaqSection::DEFAULT_TITLE,
                        'description' => trim((string) ($data['faq_section']['description'] ?? '')) ?: FaqSection::DEFAULT_DESCRIPTION,
                        'items' => $items,
                        'is_active' => (bool) ($data['faq_section']['is_active'] ?? true),
                    ])->save();
                }
                unset($data['faq_section']);
            }
            // Home edit form shows only 6 tabs (General, Hero Section,
            // Services Highlights, Core Strengths, Long Content, FAQs).
            // Content Blocks and
            // SEO & Meta are hidden for Home, so never overwrite their
            // existing data when saving the Home page.
            unset($data['blocks'], $data['content'], $data['sections'], $data['meta_title'], $data['meta_description']);
        } elseif ($slug === 'about') {
            if (isset($data['about_hero']) && is_array($data['about_hero'])) {
                AboutHeroSection::first()?->update($data['about_hero']);
                unset($data['about_hero']);
            }
            if (isset($data['about_intro']) && is_array($data['about_intro'])) {
                $introPayload = $data['about_intro'];
                if (array_key_exists('headline', $introPayload)) {
                    $introPayload['title_prefix'] = \App\Models\CityPage::inlineHtml($introPayload['headline'] ?? '');
                    $introPayload['title_highlight'] = '';
                    $introPayload['title_suffix'] = '';
                    unset($introPayload['headline']);
                }
                if (array_key_exists('content', $introPayload)) {
                    $introPayload['paragraph_1'] = (string) ($introPayload['content'] ?? '');
                    $introPayload['paragraph_2'] = '';
                    unset($introPayload['content']);
                }
                AboutIntroSection::first()?->update($introPayload);
                unset($data['about_intro']);
            }
            if (isset($data['about_values']) && is_array($data['about_values'])) {
                AboutValuesSection::first()?->update($data['about_values']);
                unset($data['about_values']);
            }
            if (isset($data['about_industries']) && is_array($data['about_industries'])) {
                AboutIndustriesSection::first()?->update(\App\Support\ImageUrl::normalizeArray($data['about_industries']));
                unset($data['about_industries']);
            }
        } elseif ($slug === 'services') {
            if (isset($data['services_sections']) && is_array($data['services_sections'])) {
                foreach (['strategy_agency', 'proprietary_tools', 'services_grid'] as $colorKey) {
                    if (isset($data['services_sections'][$colorKey]['title']) && is_string($data['services_sections'][$colorKey]['title'])) {
                        $data['services_sections'][$colorKey]['title'] = \App\Models\CityPage::inlineHtml($data['services_sections'][$colorKey]['title']);
                    }
                }
                $data['services_sections'] = \App\Support\ImageUrl::normalizeArray($data['services_sections']);
            }
        } elseif ($slug === 'case-study') {
            if (isset($data['case_study_hero']) && is_array($data['case_study_hero'])) {
                CaseStudyHeroSection::first()?->update($data['case_study_hero']);
                unset($data['case_study_hero']);
            }
            if (isset($data['case_study_faqs']) && is_array($data['case_study_faqs'])) {
                $sections = is_array($this->record->sections) ? $this->record->sections : [];
                $sections['faqs'] = $data['case_study_faqs'];
                $data['sections'] = $sections;
                unset($data['case_study_faqs']);
            }
        } elseif ($slug === 'blog') {
            if (isset($data['blog_hero']) && is_array($data['blog_hero'])) {
                BlogHeroSection::first()?->update($data['blog_hero']);
                unset($data['blog_hero']);
            }
        } elseif ($slug === 'contact') {
            if (isset($data['contact_hero']) && is_array($data['contact_hero'])) {
                ContactHeroSection::first()?->update($data['contact_hero']);
                unset($data['contact_hero']);
            }
            if (isset($data['contact_details']) && is_array($data['contact_details'])) {
                if (array_key_exists('heading', $data['contact_details'])) {
                    $data['contact_details']['title_prefix'] = (string) ($data['contact_details']['heading'] ?? '');
                    $data['contact_details']['title_highlight'] = '';
                    $data['contact_details']['title_suffix'] = '';
                    unset($data['contact_details']['heading']);
                }
                ContactDetailsSection::first()?->update($data['contact_details']);
                unset($data['contact_details']);
            }
        }

        return $data;
    }

    /**
     * Per-section Save: persists ONLY the given Home section.
     *
     * ROOT-CAUSE FIX (FAQ CRUD "work nahi kar raha"): pehle ye poori form
     * par getState() chalata tha, jo TAMAM sections validate karta hai.
     * Kisi doosre section mein ek bhi required field khaali ho (press logo
     * name, country, strength point, card link...) to validation wahin ruk
     * jati thi aur is section ka save hota hi nahi tha — error bhi aksar
     * band tab mein chhupa rehta tha. Ab: validation error sirf is section
     * ka ho to rukega; doosre section ka error is save ko nahi rokega.
     */
    public function saveHomeSection(string $key): void
    {
        $map = [
            'hero' => 'hero_section',
            'services' => 'services_section',
            'strengths' => 'core_strengths_section',
            'long_content' => 'long_content_section',
            'faqs' => 'faq_section',
        ];
        $prefixes = match ($key) {
            'general' => ['data.title', 'data.slug', 'data.show_in_navbar', 'data.navbar_order', 'data.is_published'],
            'seo' => ['data.meta_title', 'data.meta_description'],
            default => str_starts_with($key, 'industries_')
                ? ['data.industries_sections.' . substr($key, 11)]
                : (str_starts_with($key, 'services_')
                    ? ['data.services_sections.' . substr($key, 9)]
                    : (isset($map[$key]) ? ['data.' . $map[$key]] : [])),
        };

        try {
            $state = $this->form->getState();
        } catch (ValidationException $e) {
            $ownErrors = collect(array_keys($e->errors()))->filter(
                fn ($errorKey) => collect($prefixes)->contains(
                    fn ($prefix) => $errorKey === $prefix || str_starts_with($errorKey, $prefix . '.')
                )
            );
            if ($ownErrors->isNotEmpty()) {
                throw $e; // is section ki apni ghalti: user ko dikhao
            }
            // Doosre section ki validation is save ko nahi rokegi.
            $state = $this->storeTemporaryUploads(is_array($this->data ?? null) ? $this->data : []);
        }

        if ($key === 'general') {
            $this->record->fill([
                'title' => $state['title'] ?? $this->record->title,
                'slug' => $state['slug'] ?? $this->record->slug,
                'show_in_navbar' => $state['show_in_navbar'] ?? $this->record->show_in_navbar,
                'navbar_order' => $state['navbar_order'] ?? $this->record->navbar_order,
                'is_published' => $state['is_published'] ?? $this->record->is_published,
            ])->save();
        } elseif ($key === 'seo') {
            $this->record->fill([
                'meta_title' => $state['meta_title'] ?? null,
                'meta_description' => $state['meta_description'] ?? null,
            ])->save();
        } elseif (str_starts_with($key, 'industries_')) {
            $sectionKey = substr($key, 11);
            $sections = is_array($this->record->industries_sections) ? $this->record->industries_sections : [];
            $incoming = is_array($state['industries_sections'][$sectionKey] ?? null) ? $state['industries_sections'][$sectionKey] : [];
            if ($sectionKey === 'software' && isset($incoming['title']) && is_string($incoming['title'])) {
                $incoming['title'] = \App\Models\CityPage::inlineHtml($incoming['title']);
            }
            $sections[$sectionKey] = \App\Support\ImageUrl::normalizeArray($incoming);
            $this->record->industries_sections = $sections;
            $this->record->save();
        } elseif (str_starts_with($key, 'services_')) {
            $sectionKey = substr($key, 9);
            $sections = is_array($this->record->services_sections) ? $this->record->services_sections : [];
            $incoming = is_array($state['services_sections'][$sectionKey] ?? null) ? $state['services_sections'][$sectionKey] : [];
            if (in_array($sectionKey, ['strategy_agency', 'proprietary_tools', 'services_grid'], true)
                && isset($incoming['title'])
                && is_string($incoming['title'])) {
                $incoming['title'] = \App\Models\CityPage::inlineHtml($incoming['title']);
            }
            $sections[$sectionKey] = \App\Support\ImageUrl::normalizeArray($incoming);
            $this->record->services_sections = $sections;
            $this->record->save();
        } elseif ($key === 'faqs') {
            $faq = is_array($state['faq_section'] ?? null) ? $state['faq_section'] : [];
            foreach ((array) ($faq['items'] ?? []) as $item) {
                if (trim((string) ($item['question'] ?? '')) === '' || trim((string) ($item['answer'] ?? '')) === '') {
                    \Filament\Notifications\Notification::make()
                        ->title('Har question aur answer likhna zaroori hai')
                        ->danger()
                        ->send();
                    return;
                }
            }
            $this->mutateFormDataBeforeSave(['faq_section' => $faq]);
        } elseif (isset($map[$key]) && isset($state[$map[$key]]) && is_array($state[$map[$key]])) {
            $this->mutateFormDataBeforeSave([$map[$key] => $state[$map[$key]]]);
        }

        \Filament\Notifications\Notification::make()
            ->title('Saved')
            ->success()
            ->send();
    }

    /** Raw state mein reh gayi temporary uploads ko public disk par save karo. */
    protected function storeTemporaryUploads(array $data): array
    {
        foreach ($data as $k => $v) {
            if ($v instanceof TemporaryUploadedFile) {
                // Public folder mein save karo (storage symlink ke baghair bhi chalega)
                $dir = public_path('cms-uploads');
                if (!is_dir($dir)) mkdir($dir, 0775, true);
                copy($v->getRealPath(), $dir . DIRECTORY_SEPARATOR . $v->getClientOriginalName());
                $data[$k] = 'cms-uploads/' . $v->getClientOriginalName();
            } elseif (is_array($v)) {
                $data[$k] = $this->storeTemporaryUploads($v);
            }
        }
        return $data;
    }
}
