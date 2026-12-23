<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\Pages\PageResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    use HasPageHeaderActions;

    protected static string $resource = PageResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Pages';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['hero_headline'] = $data['hero_headline'] ?? ($data['title'] ?? 'Welcome');
        return $data;
    }
}
