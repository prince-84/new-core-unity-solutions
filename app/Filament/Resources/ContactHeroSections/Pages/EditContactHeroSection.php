<?php

namespace App\Filament\Resources\ContactHeroSections\Pages;

use App\Filament\Resources\ContactHeroSections\ContactHeroSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditContactHeroSection extends EditRecord
{
    protected static string $resource = ContactHeroSectionResource::class;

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
