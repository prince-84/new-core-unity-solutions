<?php

namespace App\Filament\Resources\CaseStudyHeroSections\Pages;

use App\Filament\Resources\CaseStudyHeroSections\CaseStudyHeroSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditCaseStudyHeroSection extends EditRecord
{
    protected static string $resource = CaseStudyHeroSectionResource::class;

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
