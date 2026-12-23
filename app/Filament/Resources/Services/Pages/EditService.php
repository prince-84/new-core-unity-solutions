<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Filament\Resources\Services\ServiceResource;
use App\Models\Service;
use App\Support\ImageUrl;
use Filament\Resources\Pages\EditRecord;

class EditService extends EditRecord
{
    use HasPageHeaderActions;

    protected static string $resource = ServiceResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Services';
    }

    protected function livePageUrl(): ?string
    {
        $slug = ltrim((string) ($this->record->slug ?? ''), '/');

        return $slug !== '' ? url('/services/' . $slug) : null;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($this->record->slug ?? null) === 'detail' && empty($data['detail_sections'])) {
            $data['detail_sections'] = Service::defaultDetailSections();
        }
        if (empty($data['detail_sections']['roi_social']['bg_image'])) {
            $data['detail_sections']['roi_social']['bg_image'] = 'sd-bg.png';
        }

        // Convert legacy Repeater items into compact Summernote bullet lists on edit.
        foreach (['left_items' => 'left_content', 'right_items' => 'right_content'] as $listKey => $htmlKey) {
            if (empty($data['detail_sections']['why_strategy'][$htmlKey])
                && ! empty($data['detail_sections']['why_strategy'][$listKey])
                && is_array($data['detail_sections']['why_strategy'][$listKey])) {
                $lis = array_map(
                    static fn ($item): string => '<li>' . e(is_array($item) ? ($item['text'] ?? '') : (string) $item) . '</li>',
                    $data['detail_sections']['why_strategy'][$listKey]
                );
                $data['detail_sections']['why_strategy'][$htmlKey] = '<ul>' . implode('', $lis) . '</ul>';
            }
        }

        return ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return ServiceForm::cleanData($data);
    }
}
