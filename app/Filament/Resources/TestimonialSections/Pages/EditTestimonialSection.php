<?php

namespace App\Filament\Resources\TestimonialSections\Pages;

use App\Filament\Resources\TestimonialSections\Schemas\TestimonialSectionForm;
use App\Filament\Resources\TestimonialSections\TestimonialSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditTestimonialSection extends EditRecord
{
    protected static string $resource = TestimonialSectionResource::class;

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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (empty($data['cards'])) {
            $data['cards'] = $this->record->resolved_cards;
        }

        $data = \App\Support\CmsImageDefaults::fillScalars($data, ['light_bg_image' => 'white_bg.png']);
        $data['cards'] = \App\Support\CmsImageDefaults::fillItems($data['cards'] ?? null, \App\Models\TestimonialSection::defaultCards(), ['photo'], ['name']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars($data, ['light_bg_image' => 'white_bg.png']);
        if (!\Illuminate\Support\Facades\Schema::hasColumn('testimonial_sections', 'light_bg_image')) unset($data['light_bg_image']);
        $data['cards'] = \App\Support\CmsImageDefaults::fillItems($data['cards'] ?? null, \App\Models\TestimonialSection::defaultCards(), ['photo'], ['name']);
        return TestimonialSectionForm::syncLegacyColumns(\App\Support\ImageUrl::normalizeArray($data));
    }

    protected function getRedirectUrl(): ?string
    {
        return null;
    }
}
