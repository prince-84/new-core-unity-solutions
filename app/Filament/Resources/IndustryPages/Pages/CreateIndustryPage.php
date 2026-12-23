<?php

namespace App\Filament\Resources\IndustryPages\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\IndustryPages\IndustryPageResource;
use App\Filament\Resources\IndustryPages\Schemas\IndustryPageForm;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateIndustryPage extends CreateRecord
{
    use HasPageHeaderActions;

    protected static string $resource = IndustryPageResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Industries';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save_changes')
                ->label('Save Changes')
                ->color('primary')
                ->action(fn ($livewire) => $livewire->saveIndustryPage()),
            $this->getCancelFormAction(),
        ];
    }

    public function saveIndustryPage(): void
    {
        $this->create();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return IndustryPageForm::cleanData($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}

