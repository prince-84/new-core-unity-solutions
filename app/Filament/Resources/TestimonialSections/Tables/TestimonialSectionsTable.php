<?php

namespace App\Filament\Resources\TestimonialSections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('main_title')->label('Title')->limit(40),
                TextColumn::make('author_name')->label('Name')->searchable(),
                TextColumn::make('author_role')->label('Role'),
                IconColumn::make('is_active')->label('Active')->boolean(),
                TextColumn::make('updated_at')->label('Last Updated')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->emptyStateHeading('Nothing here yet')
            ->emptyStateDescription('')
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
