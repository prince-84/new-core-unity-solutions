<?php

namespace App\Filament\Resources\CaseStudies\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\CaseStudies\Schemas\CaseStudyForm;
use App\Models\CaseStudy;
use App\Support\ImageUrl;
use Filament\Resources\Pages\EditRecord;

class EditCaseStudy extends EditRecord
{
    use HasPageHeaderActions;

    protected static string $resource = CaseStudyResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Case Studies';
    }

    protected function livePageUrl(): ?string
    {
        $slug = ltrim((string) ($this->record->slug ?? ''), '/');

        return $slug !== '' ? url('/case-study/' . $slug) : null;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($this->record->slug ?? null) === 'detail' && empty($data['detail_sections'])) {
            $data['detail_sections'] = CaseStudy::defaultDetailSections();
        }

        return ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['project_title'] = $data['title'] ?? ($this->record->project_title ?? '');
        $data['client_name'] = $this->record->client_name ?: 'CoreUnity Solutions';

        return CaseStudyForm::cleanData($data);
    }
}
