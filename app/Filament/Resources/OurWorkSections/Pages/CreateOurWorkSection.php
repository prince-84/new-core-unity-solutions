<?php

namespace App\Filament\Resources\OurWorkSections\Pages;

use App\Filament\Resources\OurWorkSections\OurWorkSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOurWorkSection extends CreateRecord
{
    protected static string $resource = OurWorkSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
