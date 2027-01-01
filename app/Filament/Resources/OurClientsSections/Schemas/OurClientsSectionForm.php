<?php

namespace App\Filament\Resources\OurClientsSections\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Simple chota editor: uper heading (badge + title) ek hi block mein,
 * neeche saari logo images grid mein. Image par click = change,
 * header pakar kar drag = aage-peeche. Link input nahi hai
 * (purana link data Hidden field se save par mehfooz rehta hai).
 */
class OurClientsSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Our Clients')
                    ->schema([
                        Toggle::make('is_active')->label('Active')->default(true)->inline(true)->extraFieldWrapperAttributes(['class' => 'cms-active-row'])->columnSpanFull(),
                        TextInput::make('mini_title')
                            ->label('Badge')
                            ->default('Our Clients')
                            ->required(),
                        Textarea::make('main_title')
                            ->label('Title')
                            ->default("5-Star Rated, Works\nwith CoreUnity Solutions")
                            ->rows(2)
                            ->required(),
                    ])->columns(2)->columnSpanFull(),

                Section::make('Logos')
                    ->schema([
                        Repeater::make('client_logos')
                            ->hiddenLabel()
                            ->schema([
                                \App\Filament\Components\ImageField::make('image', 'Image', 'clients')->hiddenLabel(),
                                TextInput::make('name')
                                    ->hiddenLabel()
                                    ->placeholder('Name')
                                    ->extraAttributes(['class' => 'logo-name-input']),
                                // Link ka input nahi, lekin purana link data save par zaya na ho.
                                Hidden::make('url'),
                            ])
                            ->columns(1)
                            ->grid(['default' => 2, 'md' => 3, 'xl' => 4])
                            ->reorderableWithDragAndDrop()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Logo')
                            ->addActionLabel('Add Logo')
                            ->default(\App\Models\OurClientsSection::defaultLogos())
                            ->extraAttributes(['class' => 'logo-grid-repeater'])
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                Section::make('Globe / Background')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        \App\Filament\Components\ImageField::make('globe_image', 'Globe Image', 'clients', 'globe2.gif'),
                        Textarea::make('globe_text')
                            ->label('Globe Text')
                            ->default("500+ Clients\nworldwide")
                            ->rows(2),
                        \App\Filament\Components\ImageField::make('bg_image', 'Background Image', 'clients', 'grid_bg.png'),
                    ])->columns(3)->columnSpanFull(),
            ]);
    }
}
