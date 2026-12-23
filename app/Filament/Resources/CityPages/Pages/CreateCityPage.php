<?php

namespace App\Filament\Resources\CityPages\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\CityPages\CityPageResource;
use App\Filament\Resources\CityPages\Schemas\CityPageForm;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateCityPage extends CreateRecord
{
    use HasPageHeaderActions;

    protected static string $resource = CityPageResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Cities';
    }

    /**
     * Save Changes + Cancel ek hi row mein, sab se neeche right side
     * (EditCityPage jaisa; .fi-form-actions CSS in ko right par rakhti
     * hai). Ye row tabs ke neeche hai, is liye har section kholne par
     * wohi ek row dikhti hai -- section ke andar/upar koi alag Save
     * nahi hai. Save Changes wohi Action hai jo pehle section footer
     * mein tha, sirf jagah badli hai.
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save_changes')
                ->label('Save Changes')
                ->color('primary')
                ->action(fn ($livewire) => $livewire->saveCityPage()),
            $this->getCancelFormAction(),
        ];
    }

    /** Neeche wala Save Changes: nayi city create kar deta hai. */
    public function saveCityPage(): void
    {
        $this->create();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return CityPageForm::cleanData($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
