<?php

namespace App\Filament\Resources\CityPages\Tables;

use App\Models\CityPage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CityPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // "Showing 1 to 1 of 1 results" wali line khatam: city pages
            // kam hote hain, saari list ek hi page par.
            ->paginated(false)
            ->defaultSort('title', 'asc')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->label('City'),
                TextColumn::make('slug')
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => '/' . ltrim($state, '/'))
                    ->label('URL'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'public' ? 'success' : 'gray')
                    ->formatStateUsing(fn (?string $state): string => $state === 'public' ? 'Public' : 'Draft')
                    ->sortable()
                    ->label('Status'),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-m-arrow-right-circle')
                    ->color('success')
                    ->url(fn (CityPage $record): string => url('/' . ltrim($record->slug, '/')))
                    ->openUrlInNewTab(),
                EditAction::make(),
                // Standard Filament delete: pehle confirm modal aata hai.
                DeleteAction::make(),
            ]);
    }
}
