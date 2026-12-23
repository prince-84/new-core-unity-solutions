<?php

namespace App\Filament\Resources\TeamSections\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Simple chota editor (Our Clients jaisa): koi tab nahi, ek hi column.
 * Uper heading (badge + title) ek block mein, neeche saare members
 * grid mein choti tiles. Photo par click = change,
 * header pakar kar drag = aage-peeche.
 */
class TeamSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Our Team')
                    ->schema([
                        Toggle::make('is_active')->label('Active')->default(true)->inline(true)->extraFieldWrapperAttributes(['class' => 'cms-active-row'])->columnSpanFull(),
                        TextInput::make('mini_title')
                            ->label('Badge')
                            ->default('Our Passionate Team')
                            ->required(),
                        Textarea::make('main_title')
                            ->label('Title')
                            ->default("The Brilliant Minds Behind\nOur Success")
                            ->rows(2)
                            ->required(),
                    ])->columns(2)->columnSpanFull(),

                Section::make('Members')
                    ->schema([
                        Repeater::make('members')
                            ->hiddenLabel()
                            ->schema([
                                \App\Filament\Components\ImageField::make('image', 'Photo', 'team')->hiddenLabel(),
                                TextInput::make('name')
                                    ->hiddenLabel()
                                    ->placeholder('Name')
                                    ->required()
                                    ->extraAttributes(['class' => 'logo-name-input']),
                                TextInput::make('role')
                                    ->hiddenLabel()
                                    ->placeholder('Role')
                                    ->required()
                                    ->extraAttributes(['class' => 'logo-name-input']),
                                // Purani photo key ho to save par zaya na ho.
                                Hidden::make('photo'),
                            ])
                            ->columns(1)
                            ->grid(['default' => 2, 'md' => 3, 'xl' => 4])
                            ->reorderableWithDragAndDrop()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Member')
                            ->addActionLabel('Add Member')
                            ->default(\App\Models\TeamSection::defaultMembers())
                            ->extraAttributes(['class' => 'logo-grid-repeater'])
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                Section::make('Badge Icon')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        \App\Filament\Components\ImageField::make('badge_logo', 'Icon', 'team', 'red_logoimage.png'),
                    ])->columnSpanFull(),
            ]);
    }
}
