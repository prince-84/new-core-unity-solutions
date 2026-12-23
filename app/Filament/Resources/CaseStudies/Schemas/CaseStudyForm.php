<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use App\Filament\Components\ImageField;
use App\Filament\Components\SummernoteEditor;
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

class CaseStudyForm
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

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Case Study')
                    ->vertical()
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')
                            ->icon(Heroicon::Cog6Tooth)
                            ->schema([
                                Section::make('General Information')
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
                                            ->label('Case Study Title')
                                            ->placeholder('e.g. Stories of strategy, creativity, and measurable impact.')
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
                                            ->label('Slug')
                                            ->placeholder('e.g. detail'),
                                        Select::make('category')
                                            ->label('Category')
                                            ->options([
                                                'website' => 'WEBSITE',
                                                'mobile-app' => 'MOBILE APP',
                                                'smm' => 'SMM',
                                                'ppc' => 'PPC',
                                                'print' => 'PRINT',
                                                'seo' => 'SEO',
                                                'branding' => 'BRANDING',
                                            ])
                                            ->placeholder('Select Category')
                                            ->searchable()
                                            ->native(false),
                                        TextInput::make('detail_sections.card.tagline')
                                            ->label('Tagline')
                                            ->placeholder('e.g. Increase in qualified leads'),
                                        TextInput::make('detail_sections.card.percentage')
                                            ->label('Percentage')
                                            ->placeholder('e.g. 450%'),
                                        ImageField::make('detail_sections.card.image', 'Card Image (SVG / PNG)', 'case-studies')
                                            ->label('Card Image (SVG / PNG)')
                                            ->acceptedFileTypes(['image/svg+xml', 'image/png'])
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->schema([
                                Section::make('Hero Section')
                                    ->schema([
                                        self::activeToggle('detail_sections.hero.is_active'),
                                        TextInput::make('detail_sections.hero.badge')
                                            ->label('Badge Text')
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.hero.title')
                                            ->label('Title')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.hero.subtitle')
                                            ->label('Subtitle')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Case Study Content')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                Section::make('Case Study Content')
                                    ->schema([
                                        self::activeToggle('detail_sections.content.is_active'),
                                        ImageField::make('detail_sections.content.image', 'Featured Image', 'case-studies')
                                            ->label('Featured Image')
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.content.body')
                                            ->label('Body Content')
                                            ->height(480)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('CTA Banner')
                            ->icon(Heroicon::Megaphone)
                            ->schema([
                                Section::make('CTA Banner')
                                    ->schema([
                                        self::activeToggle('detail_sections.cta.is_active'),
                                        TextInput::make('detail_sections.cta.title')
                                            ->label('Title'),
                                        TextInput::make('detail_sections.cta.subtitle')
                                            ->label('Subtitle'),
                                        TextInput::make('detail_sections.cta.button_text')
                                            ->label('Button Text'),
                                        TextInput::make('detail_sections.cta.button_link')
                                            ->label('Button Link'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::BookOpen)
                            ->schema([
                                Section::make('Long Content')
                                    ->schema([
                                        self::activeToggle('detail_sections.long_content.is_active'),
                                        SummernoteEditor::make('detail_sections.long_content.content')
                                            ->label('Content')
                                            ->height(420)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('FAQs')
                            ->icon(Heroicon::QuestionMarkCircle)
                            ->schema([
                                Section::make('FAQs')
                                    ->schema([
                                        self::activeToggle('detail_sections.faqs.is_active'),
                                        TextInput::make('detail_sections.faqs.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.faqs.subtitle')
                                            ->label('Subtitle')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Repeater::make('detail_sections.faqs.items')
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

                        Tab::make('SEO')
                            ->icon(Heroicon::MagnifyingGlass)
                            ->schema([
                                Section::make('SEO Metadata')
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label('SEO Title')
                                            ->columnSpanFull(),
                                        Textarea::make('meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function cleanData(array $data): array
    {
        if (isset($data['detail_sections']) && is_array($data['detail_sections'])) {
            $data['detail_sections'] = \App\Support\ImageUrl::normalizeArray($data['detail_sections']);
        }

        return $data;
    }
}
