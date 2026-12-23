<?php

namespace App\Filament\Resources\ServicesHeroSections\Pages;

use App\Filament\Resources\ServicesHeroSections\ServicesHeroSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditServicesHeroSection extends EditRecord
{
    protected static string $resource = ServicesHeroSectionResource::class;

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
