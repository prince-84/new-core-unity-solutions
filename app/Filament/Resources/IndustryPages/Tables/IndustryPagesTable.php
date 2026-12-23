<?php

namespace App\Filament\Resources\IndustryPages\Tables;

use App\Models\IndustryPage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IndustryPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->defaultSort('title', 'asc')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->label('Industry'),
                TextColumn::make('slug')
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => '/industries/' . ltrim($state, '/'))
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
                    ->url(fn (IndustryPage $record): string => url('/industries/' . $record->slug))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}

