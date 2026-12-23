<?php

namespace App\Filament\Resources\Posts\Schemas;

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

class PostForm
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
                Tabs::make('Blog')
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
                                            ->label('Blog Title')
                                            ->placeholder('e.g. How to Get Your Local Business on Google Maps')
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
                                            ->placeholder('e.g. detail'),
                                        Select::make('category')
                                            ->label('Category')
                                            ->options([
                                                'SEO' => 'SEO',
                                                'Reputation' => 'Reputation',
                                                'Paid Media' => 'Paid Media',
                                                'Content' => 'Content',
                                                'Web Design' => 'Web Design',
                                            ])
                                            ->placeholder('Select Category')
                                            ->searchable()
                                            ->native(false)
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
                                        ImageField::make('detail_sections.hero.bg_image', 'Cover Image', 'blogs')
                                            ->label('Cover Image')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Content')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                Section::make('Article Content')
                                    ->schema([
                                        self::activeToggle('detail_sections.content.is_active'),
                                        Textarea::make('detail_sections.content.article_title')
                                            ->label('Article Heading')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        SummernoteEditor::make('detail_sections.content.body')
                                            ->label('Content')
                                            ->height(460)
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
        $ds = is_array($data['detail_sections'] ?? null) ? $data['detail_sections'] : [];

        if (isset($ds['faqs']['items']) && is_array($ds['faqs']['items'])) {
            $ds['faqs']['items'] = array_values(array_filter(
                $ds['faqs']['items'],
                static fn ($item): bool => is_array($item)
                    && (trim((string) ($item['question'] ?? '')) !== '' || trim((string) ($item['answer'] ?? '')) !== '')
            ));
        }

        $data['detail_sections'] = ImageUrl::normalizeArray($ds);

        if (! empty($data['is_published'])) {
            $data['published_at'] = $data['published_at'] ?? now();
        } else {
            $data['published_at'] = null;
        }

        return $data;
    }
}
