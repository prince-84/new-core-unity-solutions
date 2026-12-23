<?php

namespace App\Filament\Resources\CityPages\Schemas;

use App\Filament\Components\ImageField;
use App\Filament\Components\SummernoteEditor;
use App\Models\CityPage;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/**
 * City detail editor, bilkul Home page jaisa (PageForm.php):
 * section list left, form right, har section ke uper Active/Hide
 * toggle. Save Changes + Cancel section ke ANDAR nahi hain: dono
 * ek hi row mein sab se neeche right side hain (Create/EditCityPage
 * ke form actions), is liye har section par wohi ek row dikhti hai.
 * City ek hi record hai, is liye wohi ek Save poori city page save
 * kar deta hai (Home ki tarah alag tables nahi hain).
 *
 * GLOBAL RULE (11 Dec 2026): nayi city ke SAB fields khaali hote hain
 * -- koi prefilled text, card, SEO ya title nahi, repeaters zero
 * items se shuru hote hain. Sirf Status by default Draft hota hai,
 * Slug title se auto banta hai (badla ja sakta hai), aur section
 * Active/Hide toggles Active par hote hain. Karachi ka seeded record
 * apne poore texts ke saath Public hai.
 *
 * Sirf wohi fields hain jo UI par hain. Dono proposal forms static
 * hain (hero card form + "Get My FREE Digital Marketing Proposal"),
 * Testimonials Global Section se aata hai -- in ke koi fields nahi.
 * Card numbers, SVG icons aur card colours position se bante hain,
 * is liye un ke bhi koi fields nahi.
 *
 * Corrections round 2 (11 Dec 2026): SEO sab se LAST section hai
 * (FAQs ke neeche), General mein sirf City Title / Slug / Status.
 * Hero Metrics khatam (Karachi ke numbers Hero Long Content ke text
 * mein hain). Heading ke tukre khatam -- Title (Red), Heading End,
 * Bold Word jaisay fields nahi hain: ek hi field hai, uper sirf
 * Color ka button, text select karke colour badal do. CMS mein koi
 * helper text / note / placeholder nahi hai, sirf saaf labels hain
 * (ye comments code ke liye hain, CMS par nazar nahi aate).
 */
class CityPageForm
{
    /** Small Active/Hide toggle shown at the top of a section. */
    protected static function activeToggle(string $path): Toggle
    {
        return Toggle::make($path)
            ->label('Active')
            ->default(true)
            ->inline(true)
            ->extraFieldWrapperAttributes(['class' => 'cms-active-row'])
            ->columnSpanFull();
    }

    /**
     * Section card. $key sirf pehchan ke liye rehta hai: Save Changes
     * yahan footer mein NAHI hai, woh Cancel ke barabar sab se neeche
     * wali ek hi row mein hai (page ke form actions).
     */
    protected static function section(string $title, string $key, array $schema, int $columns = 2): Section
    {
        return Section::make($title)
            ->schema($schema)
            ->columns($columns);
    }

    /**
     * Ek hi heading/description field, uper sirf Color ka button
     * (Summernote ki baqi toolbar band). Text select karke colour
     * badal do; Enter se nayi line. Save par CityPage::inlineHtml()
     * isay saaf inline HTML bana deta hai (sirf colour spans, <br>,
     * pehle se maujood bold), is liye UI ka design nahi tootta.
     */
    protected static function colorField(string $path, string $label, int $height = 90): SummernoteEditor
    {
        return SummernoteEditor::make($path)
            ->label($label)
            ->colorOnly()
            ->height($height)
            ->columnSpanFull();
    }

    public static function configure(Schema $schema): Schema
    {
        // GLOBAL RULE: nayi city bilkul khaali khulti hai -- yahan koi
        // ->default() text/card/SEO nahi hai. Sirf Status = Draft,
        // section Active toggles, aur repeaters ->defaultItems(0).

        return $schema
            ->components([
                Tabs::make('City')
                    ->columnSpanFull()
                    ->vertical(true)
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::Cog6Tooth)
                            ->schema([
                                self::section('General Information', 'general', [
                                    // Page status dropdown: top-right par (jahan pehle
                                    // toggle tha), by default Draft (UI par 404),
                                    // Public = live. DB mein status column waisa hi
                                    // rehta hai ('draft' / 'public').
                                    Select::make('status')
                                        ->hiddenLabel()
                                        ->options([
                                            'draft' => 'Draft',
                                            'public' => 'Public',
                                        ])
                                        ->default('draft')
                                        ->selectablePlaceholder(false)
                                        ->required()
                                        ->native(false)
                                        ->extraFieldWrapperAttributes(['class' => 'cms-active-row cms-status-select-row'])
                                        ->columnSpanFull(),
                                    TextInput::make('title')
                                        ->required()
                                        ->label('City Title')
                                        ->live(debounce: 250)
                                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state, ?string $old, string $operation) {
                                            // Create par title ke sath slug auto update hota hai
                                            // jab tak user slug ko manually change na kare.
                                            // Edit par sirf tab auto banta hai jab slug khaali ho.
                                            $currentSlug = (string) ($get('slug') ?? '');
                                            $oldSlug = Str::slug((string) ($old ?? ''));

                                            if ($operation === 'create' ? ($currentSlug === '' || $currentSlug === $oldSlug) : $currentSlug === '') {
                                                $set('slug', Str::slug((string) ($state ?? '')));
                                            }
                                        }),
                                    TextInput::make('slug')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->label('Slug'),
                                ]),
                            ]),

                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->schema([
                                self::section('Hero Section', 'hero', [
                                    self::activeToggle('hero.is_active'),
                                    Textarea::make('hero.title')
                                        ->label('Title')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    // Dono wohi Summernote editor jo Home
                                    // par hai (toolbar, image upload, table
                                    // cursor wali jagah par, auto wrap).
                                    // "See More" / "See Less" ke koi inputs
                                    // nahi: UI par auto aate hain.
                                    SummernoteEditor::make('hero.short_content')
                                        ->label('Short Content')
                                        ->columnSpanFull(),
                                    SummernoteEditor::make('hero.long_content')
                                        ->label('Long Content')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('CTA Banner')
                            ->icon(Heroicon::Sparkles)
                            ->schema([
                                self::section('CTA Banner', 'cta', [
                                    self::activeToggle('cta.is_active'),
                                    TextInput::make('cta.badge')
                                        ->label('Badge'),
                                    Textarea::make('cta.title')
                                        ->label('Title')
                                        ->rows(2),
                                    self::colorField('cta.description', 'Description'),
                                    TextInput::make('cta.button_link')
                                        ->label('Button Link')
                                        ->columnSpanFull(),
                                    Repeater::make('review_strip.items')
                                        ->label('Review Strip')
                                        ->defaultItems(0)
                                        ->addActionLabel('Add Review')
                                        ->schema([
                                            TextInput::make('value')->label('Value'),
                                            TextInput::make('label')->label('Text'),
                                            Toggle::make('show_stars')->label('Stars')->default(false),
                                        ])
                                        ->columns(3)
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => trim(($state['value'] ?? '') . ' ' . ($state['label'] ?? '')) ?: 'Review')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Tools')
                            ->icon(Heroicon::Squares2x2)
                            ->schema([
                                self::section('Tools', 'tools', [
                                    self::activeToggle('tools.is_active'),
                                    self::colorField('tools.title', 'Title'),
                                    TextInput::make('tools.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    Textarea::make('tools.description')
                                        ->label('Description')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                    TextInput::make('tools.advantage_label')
                                        ->label('Small Label')
                                        ->columnSpanFull(),
                                    self::colorField('tools.heading', 'Heading'),
                                    Textarea::make('tools.side_text')
                                        ->label('Side Text')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                    Repeater::make('tools.cards')
                                        ->label('Cards')
                                        ->defaultItems(0)
                                        ->addActionLabel('Add Card')
                                        ->schema([
                                            TextInput::make('label')->label('Label'),
                                            TextInput::make('title')->label('Card Title'),
                                            Textarea::make('description')->label('Card Description')->rows(3)->columnSpanFull(),
                                            TextInput::make('footer_text')->label('Bottom Text')->columnSpanFull(),
                                        ])
                                        ->columns(2)
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Services')
                            ->icon(Heroicon::ListBullet)
                            ->schema([
                                self::section('Services', 'services', [
                                    self::activeToggle('services.is_active'),
                                    self::colorField('services.title', 'Title'),
                                    TextInput::make('services.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    Repeater::make('services.cards')
                                        ->label('Cards')
                                        ->defaultItems(0)
                                        ->addActionLabel('Add Card')
                                        ->schema([
                                            TextInput::make('title')->label('Card Title')->columnSpanFull(),
                                            Textarea::make('description')->label('Card Description')->rows(4)->columnSpanFull(),
                                        ])
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Why Choose')
                            ->icon(Heroicon::ShieldCheck)
                            ->schema([
                                self::section('Why Choose', 'why_choose', [
                                    self::activeToggle('why_choose.is_active'),
                                    TextInput::make('why_choose.title')
                                        ->label('Title')
                                        ->columnSpanFull(),
                                    TextInput::make('why_choose.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    self::colorField('why_choose.description', 'Description', 130),
                                    Repeater::make('why_choose.cards')
                                        ->label('Cards')
                                        ->defaultItems(0)
                                        ->addActionLabel('Add Card')
                                        ->schema([
                                            TextInput::make('title')->label('Card Title')->columnSpanFull(),
                                            Textarea::make('description')->label('Card Description')->rows(4)->columnSpanFull(),
                                        ])
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                        ->columnSpanFull(),
                                    TextInput::make('why_choose.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('why_choose.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                self::section('Long Content', 'long_content', [
                                    self::activeToggle('long_content.is_active'),
                                    SummernoteEditor::make('long_content.content')
                                        ->label('Content')
                                        ->columnSpanFull(),
                                ], 1),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::ChatBubbleLeftRight)
                            ->schema([
                                self::section('FAQs', 'faqs', [
                                    self::activeToggle('faqs.is_active'),
                                    TextInput::make('faqs.title')
                                        ->label('Title')
                                        ->columnSpanFull(),
                                    Textarea::make('faqs.description')
                                        ->label('Description')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                    Repeater::make('faqs.items')
                                        ->label('Questions')
                                        ->defaultItems(0)
                                        ->addActionLabel('Add Question')
                                        ->schema([
                                            TextInput::make('question')->label('Question')->columnSpanFull(),
                                            Textarea::make('answer')->label('Answer')->rows(3)->columnSpanFull(),
                                        ])
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->columnSpanFull()
                                        ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'Question'),
                                ], 1),
                            ]),

                        // SEO sab se last section, FAQs ke neeche.
                        Tab::make('SEO')
                            ->icon(Heroicon::MagnifyingGlass)
                            ->schema([
                                self::section('SEO', 'seo', [
                                    TextInput::make('meta_title')
                                        ->label('SEO Title')
                                        ->columnSpanFull(),
                                    Textarea::make('meta_description')
                                        ->label('Meta Description')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ], 1),
                            ]),
                    ]),
            ]);
    }

    /**
     * Save se pehle saaf data: repeater ki uuid keys hata kar saaf list,
     * bilkul khaali card/question drop, slug hamesha saaf slug.
     */
    public static function cleanData(array $data): array
    {
        if (! empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        }

        // Status sirf Draft ya Public; kuch aur aaye to Draft (page
        // ghalti se live na ho jaye).
        $data['status'] = in_array($data['status'] ?? 'draft', ['public', true], true) ? 'public' : 'draft';

        // Purane tukre / Metrics keys kabhi wapas save na hon (agar
        // koi purana record edit ho raha ho to bhi).
        foreach ([
            'hero' => ['metrics'],
            'cta' => ['description_bold'],
            'tools' => ['title_red', 'heading_red', 'heading_end'],
            'services' => ['title_red'],
            'why_choose' => ['description_bold'],
        ] as $section => $keys) {
            foreach ($keys as $key) {
                unset($data[$section][$key]);
            }
        }

        // Color wale fields saaf inline HTML mein save hote hain:
        // Summernote ke <p> nayi line (<br>) ban jate hain, sirf
        // colour spans aur pehle se maujood bold rehta hai, aur
        // khaali editor ("<p><br></p>") khaali hi save hota hai.
        foreach ([
            'cta' => ['description'],
            'tools' => ['title', 'heading'],
            'services' => ['title'],
            'why_choose' => ['description'],
        ] as $section => $keys) {
            foreach ($keys as $key) {
                if (isset($data[$section][$key]) && is_string($data[$section][$key])) {
                    $data[$section][$key] = CityPage::inlineHtml($data[$section][$key]);
                }
            }
        }

        $lists = [
            'review_strip' => ['items'],
            'tools' => ['cards'],
            'services' => ['cards'],
            'why_choose' => ['cards'],
            'faqs' => ['items'],
        ];

        foreach ($lists as $section => $keys) {
            foreach ($keys as $key) {
                if (! isset($data[$section][$key]) || ! is_array($data[$section][$key])) {
                    continue;
                }
                $items = [];
                foreach ($data[$section][$key] as $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $hasText = false;
                    foreach ($item as $value) {
                        if (is_string($value) && trim($value) !== '') {
                            $hasText = true;
                            break;
                        }
                    }
                    if ($hasText) {
                        $items[] = $item;
                    }
                }
                $data[$section][$key] = $items;
            }
        }

        return $data;
    }
}
