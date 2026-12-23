<?php

namespace App\Filament\Resources\OurWorkSections\Schemas;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;


class OurWorkSectionForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Our Work')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Header')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                Section::make('Heading')                                    ->schema([
                                        Toggle::make('is_active')->label('Active')->default(true)->inline(true)->extraFieldWrapperAttributes(['class' => 'cms-active-row'])->columnSpanFull(),
                                        TextInput::make('mini_title')
                                            ->label('Badge')
                                            ->default('OUR WORK')
                                            ->required(),
                                        TextInput::make('main_title')
                                            ->label('Title')
                                            ->default('10+ yrs of expertise in providing innovative solutions')
                                            ->required()
                                            ->columnSpan(2),
                                    ])->columns(2),
                            ]),

                        Tab::make('Work')
                            ->icon(Heroicon::Briefcase)
                            ->schema([
                                Section::make('Categories')
                                                                        ->schema([
                                        Repeater::make('categories')
                                            ->label('Categories')
                                            ->schema([
                                                TextInput::make('label')
                                                    ->label('Name')
                                                    ->required(),
                                                TextInput::make('id')
                                                    ->label('Category ID')
                                                    ->required(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Category')
                                            ->addActionLabel('Add Category')
                                            ->default(\App\Models\OurWorkSection::defaultCategories())
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Cards')
                                                                        ->schema([
                                        Repeater::make('cards')
                                            ->label('Cards')
                                            ->default(\App\Models\OurWorkSection::defaultCards())
                                            ->itemLabel(fn (array $state): ?string => (!empty($state['title']) ? strip_tags(str_replace(["\r\n", "\r", "\n", '<br>', '<br/>', '<br />'], ' ', $state['title'])) : 'Card'))
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->addActionLabel('Add Card')
                                            ->cloneable(false)
                                            ->schema([
                                                Select::make('category')
                                                    ->label('Category')
                                                    ->options(['website' => 'Website', 'mobile-app' => 'Mobile App', 'smm' => 'SMM', 'ppc' => 'PPC', 'print' => 'PRINT', 'seo' => 'SEO', 'branding' => 'BRANDING'])
                                                    ->required(),
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required(),
                                                TextInput::make('stat_number')
                                                    ->label('Number')
                                                    ->required(),
                                                Textarea::make('stat_desc')
                                                    ->label('Text')
                                                    ->rows(2)
                                                    ->columnSpanFull(),
                                                TextInput::make('button_text')
                                                    ->label('Button Text')
                                                    ->default('View Case Study')
                                                    ->required(),
                                                TextInput::make('button_link')
                                                    ->label('Button Link')
                                                    ->required(),
                                                \App\Filament\Components\ImageField::make('image', 'Image', 'work'),
                                                \App\Filament\Components\ImageField::make('bg_image', 'Background Image', 'work', 'white_bg.png'),
                                            ])
                                            ->columns(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
