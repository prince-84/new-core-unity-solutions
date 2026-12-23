<?php

namespace App\Filament\Resources\BlogSections\Pages;

use App\Filament\Resources\BlogSections\BlogSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBlogSection extends CreateRecord
{
    protected static string $resource = BlogSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
