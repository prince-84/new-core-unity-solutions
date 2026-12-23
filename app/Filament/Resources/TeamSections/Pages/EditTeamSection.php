<?php

namespace App\Filament\Resources\TeamSections\Pages;

use App\Filament\Resources\TeamSections\TeamSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditTeamSection extends EditRecord
{
    protected static string $resource = TeamSectionResource::class;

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

    protected function getRedirectUrl(): ?string
    {
        return null;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['mini_title'] = $data['mini_title'] ?: 'Our Passionate Team';
        $data['main_title'] = $data['main_title'] ?: "The Brilliant Minds Behind\nOur Success";
        if (empty($data['members'])) {
            $data['members'] = \App\Models\TeamSection::defaultMembers();
        }

        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::team());
        $data['members'] = \App\Support\CmsImageDefaults::fillItems($data['members'] ?? null, \App\Models\TeamSection::defaultMembers(), ['image'], ['name']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::team());
        $data['members'] = \App\Support\CmsImageDefaults::fillItems($data['members'] ?? null, \App\Models\TeamSection::defaultMembers(), ['image'], ['name']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }
}
