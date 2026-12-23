<?php

namespace App\Filament\Resources\MenuSections\Pages;

use App\Filament\Resources\MenuSections\MenuSectionResource;
use Filament\Resources\Pages\ListRecords;

class ListMenuSections extends ListRecords
{
    protected static string $resource = MenuSectionResource::class;

    public function mount(): void
    {
        $record = static::getModel()::query()->orderBy('id')->first();

        if ($record) {
            $this->redirect(MenuSectionResource::getUrl('edit', ['record' => $record]));
            return;
        }

        $this->redirect(MenuSectionResource::getUrl('create'));
    }
}

