<?php

namespace App\Filament\Resources\CaseStudies\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\CaseStudies\Schemas\CaseStudyForm;
use Filament\Resources\Pages\CreateRecord;

class CreateCaseStudy extends CreateRecord
{
    use HasPageHeaderActions;

    protected static string $resource = CaseStudyResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Case Studies';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['project_title'] = $data['project_title'] ?? ($data['title'] ?? '');
        $data['client_name'] = $data['client_name'] ?? 'CoreUnity Solutions';
        $data['challenge_text'] = $data['challenge_text'] ?? '';
        $data['solution_text'] = $data['solution_text'] ?? '';

        return CaseStudyForm::cleanData($data);
    }
}
