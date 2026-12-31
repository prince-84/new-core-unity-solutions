<?php

namespace App\Filament\Resources\FooterSections\Pages;

use App\Filament\Resources\FooterSections\FooterSectionResource;
use App\Models\FooterSection;
use Filament\Resources\Pages\EditRecord;

class EditFooterSection extends EditRecord
{
    protected static string $resource = FooterSectionResource::class;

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
        $data['about_text'] = $data['about_text'] ?? FooterSection::defaultAboutText();
        $data['call_label'] = $data['call_label'] ?? 'CALL';
        $data['phone'] = $data['phone'] ?? '+1 786 992 4808';
        $data['facebook_url'] = $data['facebook_url'] ?? 'https://www.facebook.com/coreunitysolutions';
        $data['instagram_url'] = $data['instagram_url'] ?? 'https://www.instagram.com/coreunitysolutions/';
        $data['youtube_url'] = $data['youtube_url'] ?? 'https://www.youtube.com/@coreunitysolutions';
        $data['linkedin_url'] = $data['linkedin_url'] ?? 'https://www.linkedin.com/company/coreunitysolutions';
        $data['tiktok_url'] = $data['tiktok_url'] ?? 'https://www.tiktok.com/@coreunitysolutions?lang=en';
        $data['heading'] = $data['heading'] ?? 'Growing Businesses Since 2005';
        if (empty($data['copyright_text']) || $data['copyright_text'] === 'Â© 2026. CoreUnity Solutions') {
            $data['copyright_text'] = 'Â© 2026 - CoreUnity Solutions';
        }
        $data['top_links'] = !empty($data['top_links']) ? $data['top_links'] : $this->record->resolved_top_links;
        $data['city_col_1'] = !empty($data['city_col_1']) ? $data['city_col_1'] : $this->record->resolved_city_col_1;
        $data['city_col_2'] = !empty($data['city_col_2']) ? $data['city_col_2'] : $this->record->resolved_city_col_2;
        $data['city_col_3'] = !empty($data['city_col_3']) ? $data['city_col_3'] : $this->record->resolved_city_col_3;
        $data['city_col_4'] = !empty($data['city_col_4']) ? $data['city_col_4'] : $this->record->resolved_city_col_4;
        $data['bottom_links'] = !empty($data['bottom_links']) ? $data['bottom_links'] : $this->record->resolved_bottom_links;

        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::footer());
        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function getRedirectUrl(): ?string
    {
        return null;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::footer());
        foreach (['navbar_logo', 'whatsapp_icon', 'phone_icon', 'watermark_image'] as $column) {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('footer_sections', $column)) unset($data[$column]);
        }
        return \App\Support\ImageUrl::normalizeArray($data);
    }
}
