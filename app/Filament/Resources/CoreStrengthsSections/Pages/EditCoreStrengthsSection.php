<?php

namespace App\Filament\Resources\CoreStrengthsSections\Pages;

use App\Filament\Resources\CoreStrengthsSections\CoreStrengthsSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditCoreStrengthsSection extends EditRecord
{
    protected static string $resource = CoreStrengthsSectionResource::class;

    public function getHeading(): string
    {
        return '';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return \App\Support\CmsImageDefaults::fillScalars(\App\Support\ImageUrl::normalizeArray($data), \App\Support\CmsImageDefaults::coreStrengths());
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return \App\Support\CmsImageDefaults::fillScalars(\App\Support\ImageUrl::normalizeArray($data), \App\Support\CmsImageDefaults::coreStrengths());
    }
}
