<?php

namespace App\Filament\Resources\TeamSections\Pages;

use App\Filament\Resources\TeamSections\TeamSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTeamSection extends CreateRecord
{
    protected static string $resource = TeamSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
