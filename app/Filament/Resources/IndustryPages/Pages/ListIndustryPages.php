<?php

namespace App\Filament\Resources\IndustryPages\Pages;

use App\Filament\Resources\IndustryPages\IndustryPageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIndustryPages extends ListRecords
{
    protected static string $resource = IndustryPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Add Industry'),
        ];
    }
}

