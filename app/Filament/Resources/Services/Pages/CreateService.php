<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Filament\Resources\Services\ServiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateService extends CreateRecord
{
    use HasPageHeaderActions;

    protected static string $resource = ServiceResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Services';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ServiceForm::cleanData($data);
    }
}
