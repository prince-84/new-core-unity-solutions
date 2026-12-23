<?php

namespace App\Filament\Resources\MenuSections\Schemas;

use App\Filament\Components\ImageField;
use App\Models\MenuSection;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class MenuSectionForm
{
    protected static function linkFields(string $defaultType = 'internal'): array
    {
        return [
            Select::make('link_type')
                ->label('Link Type')
                ->options([
                    'internal' => 'Internal Page / Route',
                    'custom' => 'Custom URL',
                ])
                ->default($defaultType)
                ->native(false)
                ->live()
                ->required(),
            Select::make('internal_url')
                ->label('Internal Page')
                ->options(fn (): array => MenuSection::internalLinkOptions())
                ->searchable()
                ->preload()
                ->visible(fn (Get $get): bool => ($get('link_type') ?? $defaultType) === 'internal'),
            TextInput::make('custom_url')
                ->label('Custom URL')
                ->placeholder('/services/custom-page or https://...')
                ->visible(fn (Get $get): bool => ($get('link_type') ?? $defaultType) === 'custom'),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Menu')
                    ->vertical()
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Top Navbar & CTA')
                            ->icon(Heroicon::AdjustmentsHorizontal)
                            ->schema([
                                Section::make('Top Navbar & Action Buttons')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->inline(true)
                                            ->extraFieldWrapperAttributes(['class' => 'cms-active-row'])
                                            ->columnSpanFull(),
                                        ImageField::make('logo', 'Navbar Logo', 'menu')
                                            ->label('Navbar Logo')
                                            ->default('logo.png')
                                            ->columnSpanFull(),
                                        TextInput::make('cta_text')
                                            ->label('CTA Button Text')
                                            ->default('Speak to an expert'),
                                        TextInput::make('cta_link')
                                            ->label('CTA Button Link')
                                            ->placeholder('#expert-modal or /contact'),
                                        TextInput::make('whatsapp_url')
                                            ->label('WhatsApp Link')
                                            ->placeholder('https://wa.me/971505559646'),
                                        TextInput::make('phone_url')
                                            ->label('Phone Link')
                                            ->placeholder('tel:+971505559646'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Main Menu Links')
                            ->icon(Heroicon::Link)
                            ->schema([
                                Section::make('Main Navbar Links')
                                    ->schema([
                                        Repeater::make('nav_links')
                                            ->label('Menu Links')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('Label')
                                                    ->required(),
                                                ...self::linkFields('internal'),
                                                Toggle::make('has_mega_menu')
                                                    ->label('Show Mega Menu (Services Dropdown)')
                                                    ->default(false),
                                                Toggle::make('is_active')
                                                    ->label('Active')
                                                    ->default(true),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Menu Link')
                                            ->addActionLabel('Add Menu Link')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Services Mega Menu')
                            ->icon(Heroicon::Squares2x2)
                            ->schema([
                                Section::make('Services Mega Menu (4 Columns)')
                                    ->schema([
                                        Repeater::make('mega_menu_categories')
                                            ->label('Categories')
                                            ->defaultItems(0)
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Category Title')
                                                    ->required(),
                                                Select::make('column')
                                                    ->label('Column')
                                                    ->options([
                                                        1 => 'Column 1',
                                                        2 => 'Column 2',
                                                        3 => 'Column 3',
                                                        4 => 'Column 4',
                                                    ])
                                                    ->default(1)
                                                    ->native(false)
                                                    ->required(),
                                                Select::make('icon')
                                                    ->label('Icon')
                                                    ->options(MenuSection::iconOptions())
                                                    ->default('megaphone')
                                                    ->searchable()
                                                    ->native(false),
                                                Toggle::make('is_active')
                                                    ->label('Active')
                                                    ->default(true),
                                                ...self::linkFields('custom'),
                                                Repeater::make('items')
                                                    ->label('Sub Links')
                                                    ->defaultItems(0)
                                                    ->schema([
                                                        TextInput::make('label')
                                                            ->label('Link Text')
                                                            ->required(),
                                                        ...self::linkFields('internal'),
                                                        Toggle::make('is_active')
                                                            ->label('Active')
                                                            ->default(true),
                                                    ])
                                                    ->columns(2)
                                                    ->reorderableWithDragAndDrop()
                                                    ->collapsible()
                                                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Sub Link')
                                                    ->addActionLabel('Add Sub Link')
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => isset($state['title']) ? ('Col ' . ($state['column'] ?? 1) . ': ' . $state['title']) : 'Category')
                                            ->addActionLabel('Add Category')
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}

