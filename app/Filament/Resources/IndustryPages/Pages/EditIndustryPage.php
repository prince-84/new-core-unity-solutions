<?php

namespace App\Filament\Resources\IndustryPages\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\IndustryPages\IndustryPageResource;
use App\Filament\Resources\IndustryPages\Schemas\IndustryPageForm;
use Filament\Resources\Pages\EditRecord;

class EditIndustryPage extends EditRecord
{
    use HasPageHeaderActions;

    protected static string $resource = IndustryPageResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Industries';
    }

    protected function livePageUrl(): ?string
    {
        $slug = ltrim((string) ($this->record->slug ?? ''), '/');

        return $slug !== '' ? url('/industries/' . $slug) : null;
    }

    protected function getFormActions(): array
    {
        return [$this->getSaveFormAction()->label('Save Changes'), $this->getCancelFormAction()];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($this->record->slug ?? null) === 'detail') {
            $defaults = \App\Models\IndustryPage::defaultDetailSections();
            $saved = is_array($data['detail_sections'] ?? null) ? $data['detail_sections'] : [];

            // Backward-compat: migrate legacy all_in_one.features_* into standalone platform_features tab on edit.
            if (empty($saved['platform_features']) && is_array($saved['all_in_one'] ?? null)) {
                $all = $saved['all_in_one'];
                if (! empty($all['features_title']) || ! empty($all['features_subtitle']) || ! empty($all['features_list']) || ! empty($all['button_text'])) {
                    $saved['platform_features'] = [
                        'is_active' => $all['is_active'] ?? true,
                        'title' => $all['features_title'] ?? '',
                        'subtitle' => $all['features_subtitle'] ?? '',
                        'features_list' => $all['features_list'] ?? [],
                        'button_text' => $all['button_text'] ?? '',
                        'button_link' => $all['button_link'] ?? '',
                    ];
                }
            }

            foreach ($defaults as $sectionKey => $sectionDefaults) {
                if (! isset($saved[$sectionKey]) || ! is_array($saved[$sectionKey]) || $saved[$sectionKey] === []) {
                    $saved[$sectionKey] = $sectionDefaults;
                } elseif (is_array($sectionDefaults)) {
                    foreach ($sectionDefaults as $fieldKey => $fieldDefault) {
                        if (! array_key_exists($fieldKey, $saved[$sectionKey])) {
                            $saved[$sectionKey][$fieldKey] = $fieldDefault;
                        }
                    }
                }
            }

            $data['detail_sections'] = $saved;
        } else {
            // Backward-compat: migrate legacy all_in_one.features_* into standalone platform_features tab on edit.
            $ds = $data['detail_sections'] ?? [];
            if (is_array($ds) && empty($ds['platform_features']) && is_array($ds['all_in_one'] ?? null)) {
                $all = $ds['all_in_one'];
                if (! empty($all['features_title']) || ! empty($all['features_subtitle']) || ! empty($all['features_list']) || ! empty($all['button_text'])) {
                    $data['detail_sections']['platform_features'] = [
                        'is_active' => $all['is_active'] ?? true,
                        'title' => $all['features_title'] ?? '',
                        'subtitle' => $all['features_subtitle'] ?? '',
                        'features_list' => $all['features_list'] ?? [],
                        'button_text' => $all['button_text'] ?? '',
                        'button_link' => $all['button_link'] ?? '',
                    ];
                }
            }
        }

        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return IndustryPageForm::cleanData($data);
    }
}

