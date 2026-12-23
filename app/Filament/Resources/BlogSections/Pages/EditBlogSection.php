<?php

namespace App\Filament\Resources\BlogSections\Pages;

use App\Filament\Resources\BlogSections\BlogSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditBlogSection extends EditRecord
{
    protected static string $resource = BlogSectionResource::class;

    public function getHeading(): string
    {
        return '';
    }

    /** Ek hi Save Changes button: section ke sab se neeche, right side. */
    protected function getFormActions(): array
    {
        return [$this->getSaveFormAction()->label('Save Changes'), $this->getCancelFormAction()];
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::blog());
        $data['posts'] = \App\Support\CmsImageDefaults::fillItems($data['posts'] ?? null, \App\Models\BlogSection::defaultPosts(), ['image'], ['title']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::blog());
        $data['posts'] = \App\Support\CmsImageDefaults::fillItems($data['posts'] ?? null, \App\Models\BlogSection::defaultPosts(), ['image'], ['title']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }
}
