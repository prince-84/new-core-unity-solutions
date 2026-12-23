<?php

namespace App\Filament\Resources\FooterSections\Pages;

use App\Filament\Resources\FooterSections\FooterSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFooterSection extends CreateRecord
{
    protected static string $resource = FooterSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
