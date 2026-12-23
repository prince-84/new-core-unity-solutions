<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Components\BlocksBuilder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use App\Models\Page;
use Illuminate\Support\Str;

class PageForm
{

    /** Per-section Save Changes: section ke sab se neeche, right side (footer). */
    protected static function saveAction(string $key, string $label): Action
    {
        return Action::make('save_' . $key)
            ->label($label)
            ->icon(Heroicon::Check)
            ->color('primary')
            ->action(fn ($livewire) => method_exists($livewire, 'saveHomeSection') ? $livewire->saveHomeSection($key) : $livewire->save());
    }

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

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Page')
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    // Home, Industries, About, Services, Contact & Case Study edit: section list on the left, form on the right.
                    // Other pages keep the default horizontal tabs.
                    ->vertical(fn (?Page $record): bool => in_array($record?->slug, ['home', 'industries', 'about', 'services', 'contact', 'case-study'], true))
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::Cog6Tooth)
                            ->schema([
                                Section::make('General Information')
                                    ->footerActions([
                                        self::saveAction('general', 'Save Changes')
                                            ->visible(fn (?Page $record): bool => in_array($record?->slug, ['home', 'industries', 'services'], true)),
                                    ])
                                    ->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        Select::make('is_published')
                                            ->hiddenLabel()
                                            ->options([
                                                0 => 'Draft',
                                                1 => 'Public',
                                            ])
                                            ->default(0)
                                            ->selectablePlaceholder(false)
                                            ->required()
                                            ->native(false)
                                            ->formatStateUsing(fn (mixed $state): int => $state ? 1 : 0)
                                            ->dehydrateStateUsing(fn (mixed $state): bool => (bool) (int) $state)
                                            ->extraFieldWrapperAttributes(['class' => 'cms-active-row cms-status-select-row'])
                                            ->columnSpanFull(),
                                        TextInput::make('title')
                                            ->required()
                                            ->label('Page Title')
                                            ->live(debounce: 250)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, ?string $old, string $operation) {
                                                $currentSlug = (string) ($get('slug') ?? '');
                                                $oldSlug = Str::slug((string) ($old ?? ''));

                                                if ($operation === 'create' ? ($currentSlug === '' || $currentSlug === $oldSlug) : $currentSlug === '') {
                                                    $set('slug', Str::slug((string) ($state ?? '')));
                                                }
                                            }),
                                        TextInput::make('slug')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->label('Page Slug'),
                                        Toggle::make('show_in_navbar')
                                            ->default(false)
                                            ->label('Show in Navbar')
                                            ->visible(fn (?Page $record): bool => ! in_array($record?->slug, ['home', 'industries', 'about', 'services', 'contact', 'case-study'], true)),
                                        TextInput::make('navbar_order')
                                            ->numeric()
                                            ->default(0)
                                            ->label('Navbar Order')
                                            ->visible(fn (?Page $record): bool => ! in_array($record?->slug, ['home', 'industries', 'about', 'services', 'contact', 'case-study'], true)),
                                    ])->columns(2),
                            ]),

                        Tab::make('Content Blocks')
                            ->icon(Heroicon::Squares2x2)
                            ->visible(fn (?Page $record) => ! in_array($record?->slug, ['home', 'industries', 'about', 'services', 'contact', 'case-study'], true))
                            ->schema([
                                Section::make('Content Blocks')
                                    ->schema([
                                        BlocksBuilder::make('blocks')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Page Content')
                                    ->schema([
                                        \App\Filament\Components\SummernoteEditor::make('content')
                                            ->label('Content')
                                            ->columnSpanFull(),
                                        Repeater::make('sections')
                                            ->label('Sections')
                                            ->schema([
                                                TextInput::make('badge')
                                                    ->label('Badge'),
                                                TextInput::make('title')
                                                    ->required()
                                                    ->label('Title'),
                                                Textarea::make('description')
                                                    ->rows(3)
                                                    ->label('Description'),
                                                \App\Filament\Components\ImageField::make('image', 'Image', 'sections')
                                                    ->label('Image'),
                                                TextInput::make('button_text')
                                                    ->label('Button Text'),
                                                TextInput::make('button_url')
                                                    ->label('Button URL'),
                                            ])
                                            ->columns(2)
                                            ->columnSpanFull()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Section Block'),
                                    ]),
                            ]),

                        // Home Page Individual Section Tabs with Direct Inline Form Fields
                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'home' || $record === null)
                            ->schema([
                                // Hero: sab vertical, ek ke neeche ek. No inner sidebar.
                                Section::make('Hero Section')
                                    ->footerActions([self::saveAction('hero', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('hero_section.is_active'),
                                        Textarea::make('hero_section.title')
                                            ->label('Title')
                                            ->default('We are a bold and innovative digital agency based in the UAE.')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('hero_section.button_text')
                                            ->default('Schedule a call')
                                            ->label('Button Text'),
                                        TextInput::make('hero_section.button_link')
                                            ->default('#contact')
                                            ->label('Button Link'),
                                        \App\Filament\Components\ImageField::make('hero_section.button_icon', 'Button Icon', 'hero', 'Core Unity Logo-05.svg')
                                            ->label('Button Icon'),
                                        TextInput::make('hero_section.global_presence_label')
                                            ->label('Global Presence Label')
                                            ->default('Our Global Presence')
                                            ->columnSpanFull(),
                                        Repeater::make('hero_section.global_presence')
                                            ->label('Countries')
                                            ->addActionLabel('Add Country')
                                            ->schema([
                                                TextInput::make('country')
                                                    ->required()
                                                    ->label('Country'),
                                            ])
                                            ->grid(4)
                                            ->reorderableWithDragAndDrop()
                                            ->extraAttributes(['class' => 'compact-repeater'])
                                            ->columnSpanFull(),
                                        Repeater::make('hero_section.media_logos')
                                            ->label('Press Logos')
                                            ->default(\App\Models\HeroSection::defaultMediaLogos())
                                            ->addActionLabel('Add Logo')
                                            ->schema([
                                                \App\Filament\Components\ImageField::make('image', 'Image', 'hero/logos'),
                                                TextInput::make('title')
                                                    ->label('Name')
                                                    ->required(),
                                                TextInput::make('url')
                                                    ->label('Link'),
                                            ])
                                            ->columns(3)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Press Logo')
                                            ->columnSpanFull(),
                                    ])->columns(3),
                            ]),

                        Tab::make('Services Highlights')
                            ->icon(Heroicon::Sparkles)
                            ->visible(fn (?Page $record) => $record?->slug === 'home' || $record === null)
                            ->schema([
                                Section::make('Services Highlights')
                                    ->footerActions([self::saveAction('services', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_section.is_active'),
                                        TextInput::make('services_section.mini_title')
                                            ->label('Badge')
                                            ->default('Digital Marketing Services'),
                                        TextInput::make('services_section.main_title')
                                            ->label('Title')
                                            ->default('How Our Agency Helps You Scale'),
                                        // Cards: mouse se pakar kar uper neeche (drag-drop).
                                        // Teen designed cards hain, is liye add/delete band hai.
                                        Repeater::make('services_section.cards')
                                            ->label('Cards')
                                            ->default(\App\Models\ServicesSection::defaultCards())
                                            ->schema([
                                                \Filament\Forms\Components\Hidden::make('design'),
                                                // Left column: text. Right column: images.
                                                \Filament\Schemas\Components\Grid::make(1)
                                                    ->schema([
                                                        TextInput::make('title_highlight')
                                                            ->label('Title Highlight')
                                                            ->visible(fn (Get $get): bool => $get('design') === 'growth'),
                                                        TextInput::make('title')
                                                            ->label('Card Title'),
                                                        Textarea::make('description')
                                                            ->label('Card Description')
                                                            ->rows(4)
                                                            ->visible(fn (Get $get): bool => $get('design') !== 'growth'),
                                                        TextInput::make('badge_text')
                                                            ->label('Badge Text')
                                                            ->visible(fn (Get $get): bool => $get('design') === 'digital'),
                                                        Repeater::make('links')
                                                            ->label('Links')
                                                            ->schema([
                                                                TextInput::make('label')
                                                                    ->label('Text')
                                                                    ->required(),
                                                            ])
                                                            ->grid(2)
                                                            ->reorderableWithDragAndDrop()
                                                            ->extraAttributes(['class' => 'compact-repeater'])
                                                            ->visible(fn (Get $get): bool => $get('design') === 'growth')
                                                            ->columnSpanFull(),
                                                    ]),
                                                \Filament\Schemas\Components\Grid::make(1)
                                                    ->schema([
                                                        \App\Filament\Components\ImageField::make('icon', 'Card Icon', 'services')
                                                            ->visible(fn (Get $get): bool => $get('design') !== 'growth'),
                                                        \App\Filament\Components\ImageField::make('image', 'Image', 'services'),
                                                    ]),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->addable(false)
                                            ->deletable(false)
                                            ->itemLabel(fn (array $state): ?string => trim(str_replace("\n", ' ', (string) ($state['title'] ?? 'Card'))))
                                            ->columnSpanFull(),
                                    ])->columns(3),
                            ]),

                        Tab::make('Core Strengths')
                            ->icon(Heroicon::ShieldCheck)
                            ->visible(fn (?Page $record) => $record?->slug === 'home' || $record === null)
                            ->schema([
                                Section::make('Section Header')
                                    ->schema([
                                        self::activeToggle('core_strengths_section.is_active'),
                                        TextInput::make('core_strengths_section.mini_title')
                                            ->label('Badge')
                                            ->default('Our Core Strengths'),
                                        TextInput::make('core_strengths_section.main_title')
                                            ->label('Title')
                                            ->default('What Makes Our Digital Marketing Agency Stand Out?')
                                            ->columnSpan(2),
                                        \App\Filament\Components\ImageField::make('core_strengths_section.bg_image', 'Background Image', 'strengths', 'bg_image.png'),
                                    ])->columns(2),

                                Section::make('Strength Points')
                                    ->schema([
                                        Repeater::make('core_strengths_section.points')
                                            ->label('Strength Points')
                                            ->schema([
                                                TextInput::make('number')
                                                    ->label('Number')
                                                    ->required(),
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->required()
                                                    ->rows(2)
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Collage Images')
                                    ->footerActions([self::saveAction('strengths', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        \App\Filament\Components\ImageField::make('core_strengths_section.collage_image_1', 'Collage Image 1', 'strengths', 'clip_1_group.png'),
                                        \App\Filament\Components\ImageField::make('core_strengths_section.collage_image_2', 'Collage Image 2', 'strengths', 'clip_2_group.png'),
                                        \App\Filament\Components\ImageField::make('core_strengths_section.collage_image_3', 'Collage Image 3', 'strengths', 'clip_3_group.png'),
                                        \App\Filament\Components\ImageField::make('core_strengths_section.collage_image_4', 'Collage Image 4', 'strengths', 'clip_4_group.png'),
                                        \App\Filament\Components\ImageField::make('core_strengths_section.collage_image_5', 'Collage Image 5', 'strengths', 'clip_5_group.png'),
                                        \App\Filament\Components\ImageField::make('core_strengths_section.collage_image_6', 'Collage Image 6', 'strengths', 'clip_6_group.png'),
                                    ])->columns(3),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::DocumentText)
                            ->visible(fn (?Page $record) => $record?->slug === 'home' || $record === null)
                            ->schema([
                                Section::make('Long Content')
                                    ->footerActions([self::saveAction('long_content', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('long_content_section.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('long_content_section.content')
                                            ->label('Content')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::ChatBubbleLeftRight)
                            ->visible(fn (?Page $record) => $record?->slug === 'home' || $record === null)
                            ->schema([
                                Section::make('FAQs')
                                    ->footerActions([self::saveAction('faqs', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('faq_section.is_active'),
                                        TextInput::make('faq_section.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('faq_section.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Repeater::make('faq_section.items')
                                            ->label('Questions')
                                            ->addActionLabel('Add Question')
                                            ->schema([
                                                TextInput::make('question')
                                                    ->label('Question')
                                                    ->required()
                                                    ->columnSpanFull(),
                                                Textarea::make('answer')
                                                    ->label('Answer')
                                                    ->required()
                                                    ->rows(3)
                                                    ->columnSpanFull(),
                                            ])
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->columnSpanFull()
                                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'Question'),
                                    ]),
                            ]),

                        // ==========================================
                        // About Page Section Tabs
                        // ==========================================
                        Tab::make('About Hero')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'about')
                            ->schema([
                                Section::make('About Us Hero Header')
                                    ->schema([
                                        self::activeToggle('about_hero.is_active'),
                                        TextInput::make('about_hero.mini_title')
                                            ->label('Badge / Mini Title')
                                            ->default('About Us')
                                            ->required()
                                            ->columnSpanFull(),
                                        Textarea::make('about_hero.main_title')
                                            ->label('Main Section Headline')
                                            ->default("From Dubai's best minds to\na global powerhouse")
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('About Intro')
                            ->icon(Heroicon::InformationCircle)
                            ->visible(fn (?Page $record) => $record?->slug === 'about')
                            ->schema([
                                Section::make('About Intro')
                                    ->schema([
                                        self::activeToggle('about_intro.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('about_intro.headline')
                                            ->label('Headline')
                                            ->colorOnly()
                                            ->height(90)
                                            ->columnSpanFull(),
                                        \App\Filament\Components\SummernoteEditor::make('about_intro.content')
                                            ->label('Content')
                                            ->height(240)
                                            ->columnSpanFull(),
                                        \App\Filament\Components\ImageField::make('about_intro.main_image', 'Main Image', 'about'),
                                        \App\Filament\Components\ImageField::make('about_intro.floating_logo', 'Floating Logo', 'about'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Values & Mission')
                            ->icon(Heroicon::Heart)
                            ->visible(fn (?Page $record) => $record?->slug === 'about')
                            ->schema([
                                Section::make('Section Header & Visual Settings')
                                    ->schema([
                                        self::activeToggle('about_values.is_active'),
                                        Textarea::make('about_values.headline')
                                            ->label('Section Headline')
                                            ->rows(2)
                                            ->default("What Drives Us\nForward")
                                            ->required()
                                            ->columnSpanFull(),
                                        \App\Filament\Components\ImageField::make('about_values.bg_image', 'Background Pattern Image', 'about'),
                                        \App\Filament\Components\ImageField::make('about_values.arrow_icon', 'Accordion Arrow Icon', 'about'),
                                    ])->columns(2),

                                Section::make('Interactive Accordion Items')
                                    ->description('Manage Mission, Vision, Values, or add custom accordion entries.')
                                    ->schema([
                                        Repeater::make('about_values.items')
                                            ->label('Accordion Tabs')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Tab Title')
                                                    ->required()
                                                    ->placeholder('e.g. Our Mission, Our Vision, Our Values'),
                                                Textarea::make('description')
                                                    ->label('Tab Description Copy')
                                                    ->rows(3)
                                                    ->required(),
                                            ])
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Industries We Serve')
                            ->icon(Heroicon::BuildingOffice2)
                            ->visible(fn (?Page $record) => $record?->slug === 'about')
                            ->schema([
                                Section::make('Section Header & Atmosphere')
                                    ->schema([
                                        self::activeToggle('about_industries.is_active'),
                                        TextInput::make('about_industries.badge_text')
                                            ->label('Badge Text')
                                            ->default('Serving Diverse Sectors Across the UAE')
                                            ->required(),
                                        TextInput::make('about_industries.main_title')
                                            ->label('Main Title')
                                            ->default('Industries We Serve')
                                            ->required(),
                                        \App\Filament\Components\ImageField::make('about_industries.bg_image', 'Background Texture', 'about')
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Section::make('Industry Cards Grid')
                                    ->schema([
                                        Repeater::make('about_industries.items')
                                            ->label('Industries')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Industry Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Subtitle / Tagline')
                                                    ->rows(2)
                                                    ->required(),
                                                \App\Filament\Components\ImageField::make('icon', 'Icon / Logo', 'about'),
                                            ])
                                            ->columns(3)
                                            ->reorderableWithDragAndDrop()
                                            ->addActionLabel('Add Industry')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // ==========================================
                        // Services Main Page Section Tabs (/services)
                        // ==========================================
                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('Hero Section')
                                    ->footerActions([self::saveAction('services_hero', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.hero.is_active'),
                                        TextInput::make('services_sections.hero.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('services_sections.hero.subtitle')
                                            ->label('Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.hero.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('services_sections.hero.button_link')
                                            ->label('Button Link'),
                                        TextInput::make('services_sections.hero.breadcrumb_text')
                                            ->label('Breadcrumb Bar Text')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Strategy Agency')
                            ->icon(Heroicon::Sparkles)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('Strategy-First Agency')
                                    ->footerActions([self::saveAction('services_strategy_agency', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.strategy_agency.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.strategy_agency.title')
                                            ->label('Title')
                                            ->colorOnly()
                                            ->height(90)
                                            ->columnSpanFull(),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.strategy_agency.content')
                                            ->label('Content')
                                            ->height(240)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.strategy_agency.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('services_sections.strategy_agency.button_link')
                                            ->label('Button Link'),
                                        \App\Filament\Components\ImageField::make('services_sections.strategy_agency.image', 'Side Image', 'services')
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.strategy_agency.image_caption')
                                            ->label('Image Caption')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Trust Strip')
                            ->icon(Heroicon::Star)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('Trust & Review Metrics Strip')
                                    ->footerActions([self::saveAction('services_trust_strip', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.trust_strip.is_active'),
                                        Repeater::make('services_sections.trust_strip.items')
                                            ->label('Metrics')
                                            ->schema([
                                                TextInput::make('value')->label('Value (e.g. 150+)')->required(),
                                                TextInput::make('label')->label('Label')->required(),
                                                Toggle::make('show_stars')->label('Show 5 Stars')->default(false),
                                            ])
                                            ->columns(3)
                                            ->reorderableWithDragAndDrop()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Drive Growth')
                            ->icon(Heroicon::ArrowTrendingUp)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('How Services Drive Growth')
                                    ->footerActions([self::saveAction('services_drive_growth', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.drive_growth.is_active'),
                                        TextInput::make('services_sections.drive_growth.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.drive_growth.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.drive_growth.content')
                                            ->label('Content')
                                            ->height(260)
                                            ->columnSpanFull(),
                                        \App\Filament\Components\ImageField::make('services_sections.drive_growth.image', 'Side Image', 'services')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Proprietary Tools')
                            ->icon(Heroicon::CpuChip)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('CoreUnity Proprietary Tools')
                                    ->footerActions([self::saveAction('services_proprietary_tools', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.proprietary_tools.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.proprietary_tools.title')
                                            ->label('Title')
                                            ->colorOnly()
                                            ->height(90)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.proprietary_tools.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Textarea::make('services_sections.proprietary_tools.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.proprietary_tools.intro_badge')
                                            ->label('Sub-heading Label'),
                                        TextInput::make('services_sections.proprietary_tools.intro_title')
                                            ->label('Sub-heading Title'),
                                        Textarea::make('services_sections.proprietary_tools.intro_description')
                                            ->label('Sub-heading Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Repeater::make('services_sections.proprietary_tools.cards')
                                            ->label('Tool Cards (4)')
                                            ->schema([
                                                TextInput::make('badge')->label('Badge'),
                                                TextInput::make('title')->label('Title')->required(),
                                                TextInput::make('footer_note')->label('Footer Note'),
                                                Textarea::make('description')->label('Description')->rows(2)->columnSpanFull(),
                                            ])
                                            ->columns(3)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Tool')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Marketing Services')
                            ->icon(Heroicon::Squares2x2)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('9 Services Cards Grid')
                                    ->footerActions([self::saveAction('services_services_grid', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.services_grid.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.services_grid.title')
                                            ->label('Title')
                                            ->colorOnly()
                                            ->height(90)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.services_grid.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Repeater::make('services_sections.services_grid.cards')
                                            ->label('Services Cards')
                                            ->schema([
                                                TextInput::make('title')->label('Title')->required(),
                                                Textarea::make('description')->label('Description')->rows(3)->required(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Service')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Why Use Services')
                            ->icon(Heroicon::CheckCircle)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('Why Use Digital Marketing Services')
                                    ->footerActions([self::saveAction('services_why_use', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.why_use.is_active'),
                                        TextInput::make('services_sections.why_use.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.why_use.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.why_use.intro_content')
                                            ->label('Intro Content')
                                            ->height(200)
                                            ->columnSpanFull(),
                                        Repeater::make('services_sections.why_use.bullets')
                                            ->label('Checklist Bullets')
                                            ->schema([
                                                TextInput::make('text')->label('Point')->required(),
                                            ])
                                            ->reorderableWithDragAndDrop()
                                            ->columnSpanFull(),
                                        Textarea::make('services_sections.why_use.outro_text')
                                            ->label('Bottom Text')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.why_use.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('services_sections.why_use.button_link')
                                            ->label('Button Link'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Why Choose')
                            ->icon(Heroicon::ShieldCheck)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('Why Choose CoreUnity')
                                    ->footerActions([self::saveAction('services_why_choose', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.why_choose.is_active'),
                                        Textarea::make('services_sections.why_choose.heading')
                                            ->label('Title')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.why_choose.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Textarea::make('services_sections.why_choose.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Repeater::make('services_sections.why_choose.cards')
                                            ->label('Cards')
                                            ->schema([
                                                TextInput::make('title')->label('Title')->required(),
                                                Textarea::make('description')->label('Description')->rows(3)->required(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                            ->columnSpanFull(),
                                        TextInput::make('services_sections.why_choose.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('services_sections.why_choose.button_link')
                                            ->label('Button Link'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::DocumentText)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('Long Content')
                                    ->footerActions([self::saveAction('services_long_content', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.long_content.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('services_sections.long_content.content')
                                            ->label('Content')
                                            ->height(420)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::ChatBubbleLeftRight)
                            ->visible(fn (?Page $record) => $record?->slug === 'services')
                            ->schema([
                                Section::make('FAQs')
                                    ->footerActions([self::saveAction('services_faqs', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('services_sections.faqs.is_active'),
                                        TextInput::make('services_sections.faqs.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('services_sections.faqs.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Repeater::make('services_sections.faqs.items')
                                            ->label('Questions & Answers')
                                            ->schema([
                                                TextInput::make('question')->label('Question')->required(),
                                                Textarea::make('answer')->label('Answer')->rows(3)->required(),
                                            ])
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'Question')
                                            ->addActionLabel('Add Question')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // ==========================================
                        // Case Study Page Section Tabs
                        // ==========================================
                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'case-study')
                            ->schema([
                                Section::make('Hero Section')
                                    ->schema([
                                        self::activeToggle('case_study_hero.is_active'),
                                        TextInput::make('case_study_hero.mini_title')
                                            ->label('Badge / Mini Title')
                                            ->default('Case Studies')
                                            ->required()
                                            ->columnSpanFull(),
                                        Textarea::make('case_study_hero.main_title')
                                            ->label('Main Headline')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Textarea::make('case_study_hero.description')
                                            ->label('Subtitle')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::QuestionMarkCircle)
                            ->visible(fn (?Page $record) => $record?->slug === 'case-study')
                            ->schema([
                                Section::make('FAQs')
                                    ->schema([
                                        self::activeToggle('case_study_faqs.is_active'),
                                        TextInput::make('case_study_faqs.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('case_study_faqs.subtitle')
                                            ->label('Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Repeater::make('case_study_faqs.items')
                                            ->label('FAQ Items')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('question')
                                                    ->label('Question')
                                                    ->required()
                                                    ->columnSpanFull(),
                                                Textarea::make('answer')
                                                    ->label('Answer')
                                                    ->rows(3)
                                                    ->required()
                                                    ->columnSpanFull(),
                                            ])
                                            ->collapsible()
                                            ->reorderableWithDragAndDrop()
                                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'FAQ')
                                            ->addActionLabel('Add FAQ')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // ==========================================
                        // Blog Page Section Tab
                        // ==========================================
                        Tab::make('Blog Hero')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'blog')
                            ->schema([
                                Section::make('Blog Hero Header')
                                    ->description('Badge label with glowing red dot, main headline, narrative description, and active status toggle.')
                                    ->schema([
                                        TextInput::make('blog_hero.mini_title')
                                            ->label('Badge / Mini Title')
                                            ->default('Our Blogs')
                                            ->required(),
                                        Toggle::make('blog_hero.is_active')
                                            ->label('Active / Visible on Blog Page')
                                            ->default(true),
                                        Textarea::make('blog_hero.main_title')
                                            ->label('Main Section Headline')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        Textarea::make('blog_hero.description')
                                            ->label('Intro Narrative / Sub-description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // ==========================================
                        // Contact Page Section Tabs
                        // ==========================================
                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'contact')
                            ->schema([
                                Section::make('Hero Section')
                                    ->schema([
                                        self::activeToggle('contact_hero.is_active'),
                                        TextInput::make('contact_hero.mini_title')
                                            ->label('Badge / Mini Title')
                                            ->default('Contact Us')
                                            ->required()
                                            ->columnSpanFull(),
                                        Textarea::make('contact_hero.main_title')
                                            ->label('Main Headline')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Contact Details')
                            ->icon(Heroicon::Phone)
                            ->visible(fn (?Page $record) => $record?->slug === 'contact')
                            ->schema([
                                Section::make('Contact Details')
                                    ->schema([
                                        self::activeToggle('contact_details.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('contact_details.heading')
                                            ->label('Heading')
                                            ->colorOnly()
                                            ->height(65)
                                            ->extraFieldWrapperAttributes(['style' => 'max-width: 460px;'])
                                            ->columnSpanFull(),
                                        Textarea::make('contact_details.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                        TextInput::make('contact_details.phone')
                                            ->label('Phone Number')
                                            ->default('+971 50 555 9646'),
                                        TextInput::make('contact_details.email')
                                            ->label('Email Address')
                                            ->email(),
                                        TextInput::make('contact_details.address')
                                            ->label('Office Address'),
                                        TextInput::make('contact_details.submit_button_text')
                                            ->label('Submit Button Text')
                                            ->default('Submit Message'),
                                    ])->columns(2),
                            ]),

                        // ==========================================
                        // Industries Main Page Section Tabs (/industries)
                        // ==========================================
                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Hero Section')
                                    ->footerActions([self::saveAction('industries_hero', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.hero.is_active'),
                                        TextInput::make('industries_sections.hero.title')
                                            ->label('Title'),
                                        TextInput::make('industries_sections.hero.subtitle')
                                            ->label('Subtitle'),
                                        Textarea::make('industries_sections.hero.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.hero.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('industries_sections.hero.button_link')
                                            ->label('Button Link'),
                                        TextInput::make('industries_sections.hero.banner_text')
                                            ->label('Breadcrumb Banner Text')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Software Solution')
                            ->icon(Heroicon::DevicePhoneMobile)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('All-in-One Software Solution')
                                    ->footerActions([self::saveAction('industries_software', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.software.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('industries_sections.software.title')
                                            ->label('Title')
                                            ->colorOnly()
                                            ->height(80)
                                            ->columnSpanFull(),
                                        \App\Filament\Components\SummernoteEditor::make('industries_sections.software.content')
                                            ->label('Content')
                                            ->height(320)
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.software.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('industries_sections.software.button_link')
                                            ->label('Button Link'),
                                        \App\Filament\Components\ImageField::make('industries_sections.software.image', 'Side Image', 'industries')
                                            ->label('Side Image')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Reputation Software')
                            ->icon(Heroicon::Squares2x2)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Reputation Management Software')
                                    ->footerActions([self::saveAction('industries_reputation', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.reputation.is_active'),
                                        TextInput::make('industries_sections.reputation.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.reputation.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Repeater::make('industries_sections.reputation.cards')
                                            ->label('Feature Cards')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->rows(3),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                            ->addActionLabel('Add Card')
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.reputation.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('industries_sections.reputation.button_link')
                                            ->label('Button Link'),
                                    ])->columns(2),
                            ]),

                        Tab::make('3 Easy Steps')
                            ->icon(Heroicon::ListBullet)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Get Started in 3 Easy Steps')
                                    ->footerActions([self::saveAction('industries_steps', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.steps.is_active'),
                                        TextInput::make('industries_sections.steps.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('industries_sections.steps.subtitle')
                                            ->label('Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Repeater::make('industries_sections.steps.items')
                                            ->label('Steps')
                                            ->schema([
                                                Textarea::make('description')
                                                    ->label('Step Text')
                                                    ->rows(2)
                                                    ->required(),
                                                \App\Filament\Components\ImageField::make('icon', 'Step Icon', 'industries')
                                                    ->label('Icon / Logo'),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => \Illuminate\Support\Str::limit($state['description'] ?? 'Step', 45))
                                            ->addActionLabel('Add Step')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Marketing Services')
                            ->icon(Heroicon::Briefcase)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Small Business Marketing Services')
                                    ->footerActions([self::saveAction('industries_marketing_services', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.marketing_services.is_active'),
                                        Textarea::make('industries_sections.marketing_services.title')
                                            ->label('Title')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.marketing_services.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Repeater::make('industries_sections.marketing_services.cards')
                                            ->label('Service Cards')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->rows(3),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                            ->addActionLabel('Add Card')
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.marketing_services.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('industries_sections.marketing_services.button_link')
                                            ->label('Button Link'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Affordable Services')
                            ->icon(Heroicon::CurrencyDollar)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Affordable Marketing Services')
                                    ->footerActions([self::saveAction('industries_affordable', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.affordable.is_active'),
                                        TextInput::make('industries_sections.affordable.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.affordable.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Textarea::make('industries_sections.affordable.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Repeater::make('industries_sections.affordable.cards')
                                            ->label('Cards')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->rows(3),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                            ->addActionLabel('Add Card')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Why Choose')
                            ->icon(Heroicon::ShieldCheck)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Why Choose')
                                    ->footerActions([self::saveAction('industries_why_choose', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.why_choose.is_active'),
                                        Textarea::make('industries_sections.why_choose.heading')
                                            ->label('Title')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.why_choose.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        Textarea::make('industries_sections.why_choose.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.why_choose.closing_line')
                                            ->label('Closing Line')
                                            ->columnSpanFull(),
                                        Repeater::make('industries_sections.why_choose.cards')
                                            ->label('Cards')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Description')
                                                    ->rows(3),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                            ->addActionLabel('Add Card')
                                            ->columnSpanFull(),
                                        TextInput::make('industries_sections.why_choose.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('industries_sections.why_choose.button_link')
                                            ->label('Button Link'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::DocumentText)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('Long Content')
                                    ->footerActions([self::saveAction('industries_long_content', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.long_content.is_active'),
                                        \App\Filament\Components\SummernoteEditor::make('industries_sections.long_content.content')
                                            ->label('Content')
                                            ->height(420)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::ChatBubbleLeftRight)
                            ->visible(fn (?Page $record) => $record?->slug === 'industries')
                            ->schema([
                                Section::make('FAQs')
                                    ->footerActions([self::saveAction('industries_faqs', 'Save Changes')])->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        self::activeToggle('industries_sections.faqs.is_active'),
                                        TextInput::make('industries_sections.faqs.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('industries_sections.faqs.description')
                                            ->label('Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Repeater::make('industries_sections.faqs.items')
                                            ->label('Questions')
                                            ->schema([
                                                TextInput::make('question')
                                                    ->label('Question')
                                                    ->required()
                                                    ->columnSpanFull(),
                                                Textarea::make('answer')
                                                    ->label('Answer')
                                                    ->rows(3)
                                                    ->required()
                                                    ->columnSpanFull(),
                                            ])
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'Question')
                                            ->addActionLabel('Add Question')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('SEO')
                            ->icon(Heroicon::MagnifyingGlass)
                            ->schema([
                                Section::make('SEO')
                                    ->footerActions([
                                        self::saveAction('seo', 'Save Changes')
                                            ->visible(fn (?Page $record): bool => in_array($record?->slug, ['home', 'industries', 'services'], true)),
                                    ])
                                    ->footerActionsAlignment(\Filament\Support\Enums\Alignment::End)
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label('SEO Title')
                                            ->columnSpanFull(),
                                        Textarea::make('meta_description')
                                            ->rows(3)
                                            ->columnSpanFull()
                                            ->label('Meta Description'),
                                    ])->columns(1),
                            ]),
                    ]),
            ]);
    }
}
