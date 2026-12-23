<?php

namespace App\Filament\Resources\OurClientsSections\Pages;

use App\Filament\Resources\OurClientsSections\OurClientsSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOurClientsSection extends CreateRecord
{
    protected static string $resource = OurClientsSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
