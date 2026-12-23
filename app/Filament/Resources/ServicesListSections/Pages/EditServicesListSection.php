<?php

namespace App\Filament\Resources\ServicesListSections\Pages;

use App\Filament\Resources\ServicesListSections\ServicesListSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditServicesListSection extends EditRecord
{
    protected static string $resource = ServicesListSectionResource::class;

    public function getHeading(): string
    {
        return '';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
