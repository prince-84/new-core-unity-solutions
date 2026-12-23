<?php

namespace App\Filament\Resources\AboutIntroSections\Pages;

use App\Filament\Resources\AboutIntroSections\AboutIntroSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditAboutIntroSection extends EditRecord
{
    protected static string $resource = AboutIntroSectionResource::class;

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
