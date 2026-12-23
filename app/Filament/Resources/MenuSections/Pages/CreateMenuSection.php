<?php

namespace App\Filament\Resources\MenuSections\Pages;

use App\Filament\Resources\MenuSections\MenuSectionResource;
use App\Support\ImageUrl;
use Filament\Resources\Pages\CreateRecord;

class CreateMenuSection extends CreateRecord
{
    protected static string $resource = MenuSectionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ImageUrl::normalizeArray($data);
    }
}

