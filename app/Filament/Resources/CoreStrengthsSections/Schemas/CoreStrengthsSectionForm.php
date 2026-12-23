<?php

namespace App\Filament\Resources\CoreStrengthsSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CoreStrengthsSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Core Strengths Section')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Content')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                Section::make('Section Header')
                                    ->description('Badge, main headline, and section visibility.')
                                    ->schema([
                                        TextInput::make('mini_title')
                                            ->label('Badge / Mini Title')
                                            ->default('Our Core Strengths')
                                            ->required(),
                                        TextInput::make('main_title')
                                            ->label('Main Section Headline')
                                            ->default('What Makes Our Digital Marketing Agency Stand Out?')
                                            ->required()
                                            ->columnSpan(2),
                                        \App\Filament\Components\ImageField::make('bg_image', 'Right Background Pattern Image', 'strengths', 'bg_image.png'),
                                        Toggle::make('is_active')
                                            ->label('Active / Visible on Home Page')
                                            ->default(true),
                                    ])->columns(2),

                                Section::make('6 Key Strength Points')
                                    ->description('Editable strength blocks: 01 to 06 with number, title, and description.')
                                    ->schema([
                                        Repeater::make('points')
                                            ->label('Strength Points (01 to 06)')
                                            ->schema([
                                                TextInput::make('number')
                                                    ->label('Number Badge (e.g. 01)')
                                                    ->required(),
                                                TextInput::make('title')
                                                    ->label('Strength Title')
                                                    ->required(),
                                                Textarea::make('description')
                                                    ->label('Brief Description')
                                                    ->required()
                                                    ->rows(2)
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Media')
                            ->icon(Heroicon::Photo)
                            ->schema([
                                Section::make('Center Collage (6 Images)')
                                    ->description('Center column marketing funnels, team, and client showcase collage images.')
                                    ->schema([
                                        \App\Filament\Components\ImageField::make('collage_image_1', 'Collage Image 1 (Marketing Funnels)', 'strengths', 'clip_1_group.png'),
                                        \App\Filament\Components\ImageField::make('collage_image_2', 'Collage Image 2 (Summer Collection)', 'strengths', 'clip_2_group.png'),
                                        \App\Filament\Components\ImageField::make('collage_image_3', 'Collage Image 3 (Team Banner)', 'strengths', 'clip_3_group.png'),
                                        \App\Filament\Components\ImageField::make('collage_image_4', 'Collage Image 4 (Business Woman)', 'strengths', 'clip_4_group.png'),
                                        \App\Filament\Components\ImageField::make('collage_image_5', 'Collage Image 5 (Tech Products)', 'strengths', 'clip_5_group.png'),
                                        \App\Filament\Components\ImageField::make('collage_image_6', 'Collage Image 6 (Fitness Marketing)', 'strengths', 'clip_6_group.png'),
                                    ])->columns(3),
                            ]),
                    ]),
            ]);
    }
}
