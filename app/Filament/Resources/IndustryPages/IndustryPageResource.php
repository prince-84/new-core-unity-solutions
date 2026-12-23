<?php

namespace App\Filament\Resources\IndustryPages;

use App\Filament\Resources\IndustryPages\Pages\CreateIndustryPage;
use App\Filament\Resources\IndustryPages\Pages\EditIndustryPage;
use App\Filament\Resources\IndustryPages\Pages\ListIndustryPages;
use App\Filament\Resources\IndustryPages\Schemas\IndustryPageForm;
use App\Filament\Resources\IndustryPages\Tables\IndustryPagesTable;
use App\Models\IndustryPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IndustryPageResource extends Resource
{
    protected static ?string $model = IndustryPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Industries';

    protected static ?string $modelLabel = 'Industry';

    protected static ?string $pluralModelLabel = 'Industries';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return IndustryPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IndustryPagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIndustryPages::route('/'),
            'create' => CreateIndustryPage::route('/create'),
            'edit' => EditIndustryPage::route('/{record}/edit'),
        ];
    }
}

