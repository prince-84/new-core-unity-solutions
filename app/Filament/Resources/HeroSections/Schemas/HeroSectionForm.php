<?php

namespace App\Filament\Resources\HeroSections\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class HeroSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Hero: sab vertical, ek ke neeche ek. Ek hi Save button.
                Section::make('Hero Section')
                    ->schema([
                        Toggle::make('is_active')->label('Active')->default(true)->inline(true)->extraFieldWrapperAttributes(['class' => 'cms-active-row'])->columnSpanFull(),
                        Textarea::make('title')->label('Title')->required()->rows(2)
                            ->default('We are a bold and innovative digital agency based in the UAE.')
                            ->columnSpanFull(),
                        TextInput::make('button_text')->label('Button Text')->default('Schedule a call'),
                        TextInput::make('button_link')->label('Button Link')->default('#contact'),
                        \App\Filament\Components\ImageField::make('button_icon', 'Button Icon', 'hero', 'Core Unity Logo-05.svg'),
                        \App\Filament\Components\ImageField::make('globe_image', 'Globe Image', 'hero', 'earth_globe.png'),
                        TextInput::make('global_presence_label')->label('Global Presence Label')
                            ->default('Our Global Presence')->columnSpanFull(),
                        Repeater::make('global_presence')->label('Countries')->addActionLabel('Add Country')
                            ->schema([TextInput::make('country')->label('Country')->required()])
                            ->grid(4)->reorderableWithDragAndDrop()
                            ->extraAttributes(['class' => 'compact-repeater'])
                            ->default([['country' => 'USA'], ['country' => 'UAE'], ['country' => 'Saudi Arabia'], ['country' => 'Pakistan']])
                            ->columnSpanFull(),
                        Repeater::make('media_logos')->label('Press Logos')->addActionLabel('Add Logo')
                            ->default(\App\Models\HeroSection::defaultMediaLogos())
                            ->schema([
                                \App\Filament\Components\ImageField::make('image', 'Image', 'hero/logos'),
                                TextInput::make('title')->label('Name')->required(),
                                TextInput::make('url')->label('Link'),
                            ])
                            ->columns(3)->reorderableWithDragAndDrop()->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Press Logo')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
