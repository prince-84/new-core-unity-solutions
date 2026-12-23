<?php

namespace App\Filament\Resources\IndustryPages\Schemas;

use App\Filament\Components\ImageField;
use App\Filament\Components\SummernoteEditor;
use App\Models\IndustryPage;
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
 * Industry detail editor — exact same architecture as CityPageForm:
 * vertical section list on left, form on right, Active toggle at top-right,
 * Save Changes + Cancel at bottom-right.
 * Global sections (Our Work, Our Clients, Testimonials, Inquiry Form) are excluded.
 */
class IndustryPageForm
{
    protected static function activeToggle(string $path): Toggle
    {
        return Toggle::make($path)
            ->label('Active')
            ->default(true)
            ->inline(true)
            ->extraFieldWrapperAttributes(['class' => 'cms-active-row'])
            ->columnSpanFull();
    }

    protected static function section(string $title, array $schema, int $columns = 2): Section
    {
        return Section::make($title)
            ->schema($schema)
            ->columns($columns);
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Industry')
                    ->columnSpanFull()
                    ->vertical(true)
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::Cog6Tooth)
                            ->schema([
                                self::section('General Information', [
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
                                        ->label('Industry Title')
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
                                        ->label('Slug'),
                                ]),
                            ]),

                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->schema([
                                self::section('Hero Section', [
                                    self::activeToggle('detail_sections.hero.is_active'),
                                    TextInput::make('detail_sections.hero.title')
                                        ->label('Title')
                                        ->columnSpanFull(),
                                    Textarea::make('detail_sections.hero.subtitle')
                                        ->label('Subtitle')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.hero.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.hero.button_link')
                                        ->label('Button Link'),
                                    TextInput::make('detail_sections.hero.banner_text')
                                        ->label('Breadcrumb Banner Text')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Local Software')
                            ->icon(Heroicon::ComputerDesktop)
                            ->schema([
                                self::section('Local Reputation Software', [
                                    self::activeToggle('detail_sections.local_software.is_active'),
                                    SummernoteEditor::make('detail_sections.local_software.title')
                                        ->label('Title')
                                        ->colorOnly()
                                        ->height(80)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.local_software.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    SummernoteEditor::make('detail_sections.local_software.content')
                                        ->label('Content')
                                        ->height(260)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.local_software.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.local_software.button_link')
                                        ->label('Button Link'),
                                    ImageField::make('detail_sections.local_software.image', 'Side Image', 'industries')
                                        ->label('Side Image')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Trust Strip')
                            ->icon(Heroicon::Star)
                            ->schema([
                                self::section('Review & Trust Badges Strip', [
                                    self::activeToggle('detail_sections.trust_strip.is_active'),
                                    Repeater::make('detail_sections.trust_strip.items')
                                        ->label('Badges')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('value')->label('Value'),
                                            TextInput::make('label')->label('Text'),
                                            Toggle::make('show_stars')->label('Stars')->default(false),
                                        ])
                                        ->columns(3)
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => trim(($state['value'] ?? '') . ' ' . ($state['label'] ?? '')) ?: 'Badge')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('All-in-One Platform')
                            ->icon(Heroicon::DevicePhoneMobile)
                            ->schema([
                                self::section('All-in-One Reputation Software', [
                                    self::activeToggle('detail_sections.all_in_one.is_active'),
                                    SummernoteEditor::make('detail_sections.all_in_one.title')
                                        ->label('Title')
                                        ->colorOnly()
                                        ->height(80)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.all_in_one.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    SummernoteEditor::make('detail_sections.all_in_one.content')
                                        ->label('Content')
                                        ->height(240)
                                        ->columnSpanFull(),
                                    ImageField::make('detail_sections.all_in_one.image', 'Side Image', 'industries')
                                        ->label('Side Image')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Platform Features')
                            ->icon(Heroicon::CheckCircle)
                            ->schema([
                                self::section('Platform Features', [
                                    self::activeToggle('detail_sections.platform_features.is_active'),
                                    TextInput::make('detail_sections.platform_features.title')
                                        ->label('Heading')
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.platform_features.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    Repeater::make('detail_sections.platform_features.features_list')
                                        ->label('Features Checklist')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('text')->label('Feature'),
                                        ])
                                        ->reorderableWithDragAndDrop()
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.platform_features.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.platform_features.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Red CTA Banner')
                            ->icon(Heroicon::Sparkles)
                            ->schema([
                                self::section('Red CTA Banner', [
                                    self::activeToggle('detail_sections.red_cta.is_active'),
                                    Textarea::make('detail_sections.red_cta.title')
                                        ->label('Title')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    SummernoteEditor::make('detail_sections.red_cta.content')
                                        ->label('Content')
                                        ->height(240)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.red_cta.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.red_cta.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Why Needed')
                            ->icon(Heroicon::ShieldCheck)
                            ->schema([
                                self::section('Why Your Business Needs Platform', [
                                    self::activeToggle('detail_sections.why_needed.is_active'),
                                    TextInput::make('detail_sections.why_needed.title')
                                        ->label('Title')
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.why_needed.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    Textarea::make('detail_sections.why_needed.description')
                                        ->label('Description')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                    Repeater::make('detail_sections.why_needed.cards')
                                        ->label('Feature Cards')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('title')->label('Title'),
                                            Textarea::make('description')->label('Description')->rows(3),
                                        ])
                                        ->columns(2)
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card')
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.why_needed.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.why_needed.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Software Comparison')
                            ->icon(Heroicon::Squares2x2)
                            ->schema([
                                self::section('Software Comparison Rows', [
                                    self::activeToggle('detail_sections.comparison.is_active'),
                                    Textarea::make('detail_sections.comparison.title')
                                        ->label('Title')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.comparison.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    Textarea::make('detail_sections.comparison.description')
                                        ->label('Intro Description')
                                        ->rows(4)
                                        ->columnSpanFull(),
                                    Repeater::make('detail_sections.comparison.rows')
                                        ->label('Feature Rows')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('title')->label('Row Title')->columnSpanFull(),
                                            SummernoteEditor::make('content')->label('Content')->height(180)->columnSpanFull(),
                                            ImageField::make('image', 'Mockup Image', 'industries')->label('Mockup Image')->columnSpanFull(),
                                        ])
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Row')
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.comparison.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.comparison.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Feedback Steps')
                            ->icon(Heroicon::ListBullet)
                            ->schema([
                                self::section('Customer Feedback 4 Steps', [
                                    self::activeToggle('detail_sections.feedback_steps.is_active'),
                                    Textarea::make('detail_sections.feedback_steps.title')
                                        ->label('Title')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.feedback_steps.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    SummernoteEditor::make('detail_sections.feedback_steps.intro_text')
                                        ->label('Top Intro Content')
                                        ->height(160)
                                        ->columnSpanFull(),
                                    Repeater::make('detail_sections.feedback_steps.steps')
                                        ->label('Steps')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('label')->label('Step Label'),
                                            Textarea::make('description')->label('Description')->rows(3),
                                        ])
                                        ->columns(2)
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Step')
                                        ->columnSpanFull(),
                                    SummernoteEditor::make('detail_sections.feedback_steps.outro_text')
                                        ->label('Bottom Content')
                                        ->height(160)
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.feedback_steps.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.feedback_steps.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Why Choose')
                            ->icon(Heroicon::ShieldCheck)
                            ->schema([
                                self::section('Why Choose', [
                                    self::activeToggle('detail_sections.why_choose.is_active'),
                                    TextInput::make('detail_sections.why_choose.heading')
                                        ->label('Title')
                                        ->columnSpanFull(),
                                    TextInput::make('detail_sections.why_choose.subtitle')
                                        ->label('Subtitle')
                                        ->columnSpanFull(),
                                    Textarea::make('detail_sections.why_choose.description')
                                        ->label('Description')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                    Repeater::make('detail_sections.why_choose.cards')
                                        ->label('Cards')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('title')
                                                ->label('Title'),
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
                                    TextInput::make('detail_sections.why_choose.button_text')
                                        ->label('Button Text'),
                                    TextInput::make('detail_sections.why_choose.button_link')
                                        ->label('Button Link'),
                                ]),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                self::section('Long Content', [
                                    self::activeToggle('detail_sections.long_content.is_active'),
                                    SummernoteEditor::make('detail_sections.long_content.content')
                                        ->label('Content')
                                        ->height(420)
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::ChatBubbleLeftRight)
                            ->schema([
                                self::section('FAQs', [
                                    self::activeToggle('detail_sections.faqs.is_active'),
                                    TextInput::make('detail_sections.faqs.title')
                                        ->label('Title')
                                        ->columnSpanFull(),
                                    Textarea::make('detail_sections.faqs.description')
                                        ->label('Description')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    Repeater::make('detail_sections.faqs.items')
                                        ->label('Questions')
                                        ->defaultItems(0)
                                        ->schema([
                                            TextInput::make('question')
                                                ->label('Question')
                                                ->columnSpanFull(),
                                            Textarea::make('answer')
                                                ->label('Answer')
                                                ->rows(3)
                                                ->columnSpanFull(),
                                        ])
                                        ->reorderableWithDragAndDrop()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'Question')
                                        ->addActionLabel('Add Question')
                                        ->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('SEO')
                            ->icon(Heroicon::MagnifyingGlass)
                            ->schema([
                                self::section('SEO', [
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

    public static function cleanData(array $data): array
    {
        if (! empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        }

        $data['status'] = in_array($data['status'] ?? 'draft', ['public', true], true) ? 'public' : 'draft';

        // Drop completely empty repeater items so newly created pages stay clean.
        $lists = [
            'trust_strip' => 'items',
            'all_in_one' => 'features_list',
            'why_needed' => 'cards',
            'comparison' => 'rows',
            'feedback_steps' => 'steps',
            'why_choose' => 'cards',
            'faqs' => 'items',
        ];

        foreach ($lists as $sec => $key) {
            if (! isset($data['detail_sections'][$sec][$key]) || ! is_array($data['detail_sections'][$sec][$key])) {
                continue;
            }
            $clean = [];
            foreach ($data['detail_sections'][$sec][$key] as $item) {
                if (! is_array($item)) {
                    continue;
                }
                foreach ($item as $v) {
                    if ((is_string($v) && trim($v) !== '') || (is_bool($v) && $v === true)) {
                        $clean[] = $item;
                        break;
                    }
                }
            }
            $data['detail_sections'][$sec][$key] = $clean;
        }

        return $data;
    }
}

