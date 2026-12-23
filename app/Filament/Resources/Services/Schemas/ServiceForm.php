<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Components\ImageField;
use App\Filament\Components\SummernoteEditor;
use App\Support\ImageUrl;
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

class ServiceForm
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
                Tabs::make('Service')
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
                                            ->label('Service Title')
                                            ->placeholder('e.g. Digital Marketing Strategy Development')
                                            ->live(debounce: 250)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, ?string $old, string $operation): void {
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
                                            ->placeholder('e.g. digital-marketing-strategy-development'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Hero Section')
                            ->icon(Heroicon::Photo)
                            ->schema([
                                Section::make('Hero Section')
                                    ->schema([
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
                                    ])->columns(2),
                            ]),

                        Tab::make('Intro Strategy')
                            ->icon(Heroicon::Sparkles)
                            ->schema([
                                Section::make('Intro Strategy Section')
                                    ->schema([
                                        self::activeToggle('detail_sections.intro.is_active'),
                                        TextInput::make('detail_sections.intro.badge')
                                            ->label('Badge Text')
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.intro.title')
                                            ->label('Title')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        TextInput::make('detail_sections.intro.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.intro.content')
                                            ->label('Content')
                                            ->height(200)
                                            ->columnSpanFull(),
                                        ImageField::make('detail_sections.intro.image', 'Side Image', 'services')
                                            ->label('Side Image')
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.intro.bottom_heading')
                                            ->label('Bottom Heading')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.intro.bottom_content')
                                            ->label('Bottom Content')
                                            ->height(160)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('ROI Social Media')
                            ->icon(Heroicon::ChartBar)
                            ->schema([
                                Section::make('ROI Driven Social Media Advertising')
                                    ->schema([
                                        self::activeToggle('detail_sections.roi_social.is_active'),
                                        Textarea::make('detail_sections.roi_social.title')
                                            ->label('Title')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        ImageField::make('detail_sections.roi_social.bg_image', 'Background Pattern', 'services')
                                            ->label('Background Pattern')
                                            ->default('sd-bg.png')
                                            ->columnSpanFull(),
                                        Repeater::make('detail_sections.roi_social.accordions')
                                            ->label('Accordion Items')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('title')->label('Title')->columnSpanFull(),
                                                Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
                                                TextInput::make('button_text')->label('Button Text'),
                                                TextInput::make('button_link')->label('Button Link'),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Accordion')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('SMM Growth')
                            ->icon(Heroicon::ArrowTrendingUp)
                            ->schema([
                                Section::make('Experience Growth with Leading SMM')
                                    ->schema([
                                        self::activeToggle('detail_sections.smm_growth.is_active'),
                                        Textarea::make('detail_sections.smm_growth.title')
                                            ->label('Title')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.smm_growth.description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Repeater::make('detail_sections.smm_growth.stats')
                                            ->label('Stat Cards')
                                            ->addActionLabel('Add Stat Card')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('number')->label('Number (e.g. 100+)'),
                                                TextInput::make('label')->label('Label'),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Why Strategy')
                            ->icon(Heroicon::ShieldCheck)
                            ->schema([
                                Section::make('Why You Need to Start With Strategy')
                                    ->schema([
                                        self::activeToggle('detail_sections.why_strategy.is_active'),
                                        TextInput::make('detail_sections.why_strategy.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        TextInput::make('detail_sections.why_strategy.subtitle')
                                            ->label('Subtitle')
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.why_strategy.intro_content')
                                            ->label('Intro Content')
                                            ->height(200)
                                            ->columnSpanFull(),
                                        TextInput::make('detail_sections.why_strategy.left_title')
                                            ->label('Left Card Title (Green)')
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.why_strategy.left_content')
                                            ->label('Left Card Items (Green)')
                                            ->height(220)
                                            ->columnSpanFull(),
                                        TextInput::make('detail_sections.why_strategy.right_title')
                                            ->label('Right Card Title (Red)')
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.why_strategy.right_content')
                                            ->label('Right Card Items (Red)')
                                            ->height(220)
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.why_strategy.outro_text')
                                            ->label('Bottom Note')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Our Process')
                            ->icon(Heroicon::ListBullet)
                            ->schema([
                                Section::make('Our Process')
                                    ->schema([
                                        self::activeToggle('detail_sections.process.is_active'),
                                        TextInput::make('detail_sections.process.badge')
                                            ->label('Badge Text'),
                                        TextInput::make('detail_sections.process.title')
                                            ->label('Title'),
                                        Repeater::make('detail_sections.process.steps')
                                            ->label('Process Steps')
                                            ->addActionLabel('Add Step')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('title')->label('Title'),
                                                Textarea::make('description')->label('Description')->rows(2),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Step')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Long Content')
                            ->icon(Heroicon::DocumentText)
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
                            ->icon(Heroicon::ChatBubbleLeftRight)
                            ->schema([
                                Section::make('FAQs')
                                    ->schema([
                                        self::activeToggle('detail_sections.faqs.is_active'),
                                        TextInput::make('detail_sections.faqs.title')
                                            ->label('Title')
                                            ->columnSpanFull(),
                                        Textarea::make('detail_sections.faqs.description')
                                            ->label('Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Repeater::make('detail_sections.faqs.items')
                                            ->label('Questions & Answers')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('question')->label('Question'),
                                                Textarea::make('answer')->label('Answer')->rows(3),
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
                                Section::make('SEO Meta')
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
        $cleanList = static function (array $items, array $keys): array {
            return array_values(array_filter(
                $items,
                static function ($item) use ($keys): bool {
                    if (! is_array($item)) {
                        return false;
                    }
                    foreach ($keys as $k) {
                        if (trim(strip_tags((string) ($item[$k] ?? ''))) !== '' || ! empty($item[$k])) {
                            return true;
                        }
                    }

                    return false;
                }
            ));
        };

        $ds = is_array($data['detail_sections'] ?? null) ? $data['detail_sections'] : [];

        if (isset($ds['roi_social']['accordions']) && is_array($ds['roi_social']['accordions'])) {
            $ds['roi_social']['accordions'] = $cleanList($ds['roi_social']['accordions'], ['title', 'description', 'button_text']);
        }
        if (isset($ds['smm_growth']['stats']) && is_array($ds['smm_growth']['stats'])) {
            $ds['smm_growth']['stats'] = $cleanList($ds['smm_growth']['stats'], ['number', 'label']);
        }
        if (isset($ds['why_strategy']['left_items']) && is_array($ds['why_strategy']['left_items'])) {
            $ds['why_strategy']['left_items'] = $cleanList($ds['why_strategy']['left_items'], ['text']);
        }
        if (isset($ds['why_strategy']['right_items']) && is_array($ds['why_strategy']['right_items'])) {
            $ds['why_strategy']['right_items'] = $cleanList($ds['why_strategy']['right_items'], ['text']);
        }
        if (isset($ds['process']['steps']) && is_array($ds['process']['steps'])) {
            $ds['process']['steps'] = $cleanList($ds['process']['steps'], ['title', 'description']);
        }
        if (isset($ds['faqs']['items']) && is_array($ds['faqs']['items'])) {
            $ds['faqs']['items'] = $cleanList($ds['faqs']['items'], ['question', 'answer']);
        }

        $data['detail_sections'] = ImageUrl::normalizeArray($ds);

        return $data;
    }
}
