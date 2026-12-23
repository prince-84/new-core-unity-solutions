<?php

namespace App\Filament\Resources\ContactDetailsSections\Pages;

use App\Filament\Resources\ContactDetailsSections\ContactDetailsSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditContactDetailsSection extends EditRecord
{
    protected static string $resource = ContactDetailsSectionResource::class;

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
