<?php

namespace App\Filament\Resources\ServicesIndustriesSections\Pages;

use App\Filament\Resources\ServicesIndustriesSections\ServicesIndustriesSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditServicesIndustriesSection extends EditRecord
{
    protected static string $resource = ServicesIndustriesSectionResource::class;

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
