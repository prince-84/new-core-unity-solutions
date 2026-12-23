<?php

namespace App\Filament\Resources\AboutHeroSections\Pages;

use App\Filament\Resources\AboutHeroSections\AboutHeroSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditAboutHeroSection extends EditRecord
{
    protected static string $resource = AboutHeroSectionResource::class;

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
