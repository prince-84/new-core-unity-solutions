<?php

namespace App\Filament\Resources\MenuSections;

use App\Filament\Resources\MenuSections\Pages\CreateMenuSection;
use App\Filament\Resources\MenuSections\Pages\EditMenuSection;
use App\Filament\Resources\MenuSections\Pages\ListMenuSections;
use App\Filament\Resources\MenuSections\Schemas\MenuSectionForm;
use App\Models\MenuSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class MenuSectionResource extends Resource
{
    protected static ?string $model = MenuSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Bars3;

    protected static ?string $navigationLabel = 'Menu';

    protected static ?string $modelLabel = 'Menu';

    protected static ?string $pluralModelLabel = 'Menu';

    public static function form(Schema $schema): Schema
    {
        return MenuSectionForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenuSections::route('/'),
            'create' => CreateMenuSection::route('/create'),
            'edit' => EditMenuSection::route('/{record}/edit'),
        ];
    }
}

