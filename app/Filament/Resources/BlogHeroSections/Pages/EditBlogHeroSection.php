<?php

namespace App\Filament\Resources\BlogHeroSections\Pages;

use App\Filament\Resources\BlogHeroSections\BlogHeroSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditBlogHeroSection extends EditRecord
{
    protected static string $resource = BlogHeroSectionResource::class;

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
