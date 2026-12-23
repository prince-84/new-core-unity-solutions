<?php

namespace App\Filament\Resources\CrmForms\Pages;

use App\Filament\Resources\CrmForms\CrmFormResource;
use Filament\Resources\Pages\EditRecord;

class EditCrmForm extends EditRecord
{
    protected static string $resource = CrmFormResource::class;

    public function getHeading(): string
    {
        return '';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
