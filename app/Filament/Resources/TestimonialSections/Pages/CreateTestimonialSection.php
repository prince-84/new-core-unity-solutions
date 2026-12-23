<?php

namespace App\Filament\Resources\TestimonialSections\Pages;

use App\Filament\Resources\TestimonialSections\Schemas\TestimonialSectionForm;
use App\Filament\Resources\TestimonialSections\TestimonialSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestimonialSection extends CreateRecord
{
    protected static string $resource = TestimonialSectionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return TestimonialSectionForm::syncLegacyColumns($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
