<?php

namespace App\Filament\Resources\BlogSections\Schemas;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;


class BlogSectionForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Blog')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Heading')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                Section::make('Heading')                                    ->schema([
                                        Toggle::make('is_active')->label('Active')->default(true)->inline(true)->extraFieldWrapperAttributes(['class' => 'cms-active-row'])->columnSpanFull(),
                                        TextInput::make('mini_title')
                                            ->label('Badge')
                                            ->default('Our Blog')
                                            ->required(),
                                        Textarea::make('main_title')
                                            ->label('Title')
                                            ->default("What's going on in the\nindustry?")
                                            ->rows(2)
                                            ->required()
                                            ->columnSpanFull(),
                                        TextInput::make('overlay_text')
                                            ->label('Button Text')
                                            ->default("View Full\nBlog")
                                            ->required(),
                                    ])->columns(2),

                                Section::make('Icons')
                                                                        ->collapsible()
                                    ->schema([
                                        \App\Filament\Components\ImageField::make('date_icon', 'Date Icon', 'blog', 'calendar_image.png'),
                                        \App\Filament\Components\ImageField::make('category_icon', 'Category Icon', 'blog', 'file_image.png'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Posts')
                            ->icon(Heroicon::Newspaper)
                            ->schema([
                                Section::make('Posts')
                                                                        ->schema([
                                        Repeater::make('posts')
                                            ->label('Posts')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Title')
                                                    ->required()
                                                    ->columnSpan(2),
                                                TextInput::make('category')
                                                    ->label('Category')
                                                    ->default('Local SEO')
                                                    ->required(),
                                                TextInput::make('date')
                                                    ->label('Date')
                                                    ->default('January 10, 2022')
                                                    ->required(),
                                                TextInput::make('slug')
                                                    ->label('Link')
                                                    ->required(),
                                                \App\Filament\Components\ImageField::make('image', 'Image', 'blog'),
                                                Textarea::make('excerpt')
                                                    ->label('Text')
                                                    ->rows(2)
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(3)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Post')
                                            ->addActionLabel('Add Post')
                                            ->default(\App\Models\BlogSection::defaultPosts())
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
