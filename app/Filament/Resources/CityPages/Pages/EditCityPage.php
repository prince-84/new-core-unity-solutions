<?php

namespace App\Filament\Resources\CityPages\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\CityPages\CityPageResource;
use App\Filament\Resources\CityPages\Schemas\CityPageForm;
use Filament\Resources\Pages\EditRecord;

class EditCityPage extends EditRecord
{
    use HasPageHeaderActions;

    protected static string $resource = CityPageResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Cities';
    }

    protected function livePageUrl(): ?string
    {
        $slug = ltrim((string) ($this->record->slug ?? ''), '/');

        return $slug !== '' ? url('/city/' . $slug) : null;
    }

    /**
     * Save Changes + Cancel ek hi row mein, sab se neeche right side
     * (bilkul Global Section editors jaisa, maslan EditOurClientsSection;
     * .fi-form-actions CSS in ko right par rakhti hai). Ye row tabs ke
     * neeche hai, is liye har section kholne par wohi ek row dikhti hai --
     * section ke andar/upar koi alag Save nahi hai.
     */
    protected function getFormActions(): array
    {
        return [$this->getSaveFormAction()->label('Save Changes'), $this->getCancelFormAction()];
    }

    // City ek hi record hai, is liye neeche wala Save Changes poori
    // page save karta hai -- sirf Title aur Slug required hain,
    // koi khaali section save nahi rok sakta.

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // GLOBAL RULE: Karachi defaults yahan kabhi merge nahi hote --
        // khaali city edit par bhi khaali hi khulti hai, aur khaali ki
        // hui text khaali rehti hai. Sirf image paths saaf hote hain.
        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return CityPageForm::cleanData($data);
    }
}
