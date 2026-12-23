<?php

namespace App\Filament\Resources\ServicesSections\Pages;

use App\Filament\Resources\ServicesSections\ServicesSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditServicesSection extends EditRecord
{
    protected static string $resource = ServicesSectionResource::class;

    public function getHeading(): string
    {
        return '';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return \App\Support\CmsImageDefaults::fillScalars(\App\Support\ImageUrl::normalizeArray($data), \App\Support\CmsImageDefaults::servicesLegacy());
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars(\App\Support\ImageUrl::normalizeArray($data), \App\Support\CmsImageDefaults::servicesLegacy());
        // UI cards json se render hoti hai: legacy fields ko cards mein bhi sync karo.
        $cards = $this->record->orderedCards();
        foreach ($cards as $i => $card) {
            if (($card['design'] ?? '') === 'websites') {
                $cards[$i]['icon'] = $data['card_1_icon']; $cards[$i]['image'] = $data['card_1_image'];
                $cards[$i]['title'] = $data['card_1_title'] ?? $card['title'];
                $cards[$i]['description'] = $data['card_1_description'] ?? $card['description'];
            } elseif (($card['design'] ?? '') === 'growth') {
                $cards[$i]['image'] = $data['card_2_bg_image'];
                $cards[$i]['title_highlight'] = $data['card_2_title_highlight'] ?? $card['title_highlight'];
                $cards[$i]['title'] = $data['card_2_title_main'] ?? $card['title'];
                $cards[$i]['links'] = $data['card_2_links'] ?? $card['links'];
            } elseif (($card['design'] ?? '') === 'digital') {
                $cards[$i]['icon'] = $data['card_3_icon']; $cards[$i]['image'] = $data['card_3_image'];
                $cards[$i]['title'] = $data['card_3_title'] ?? $card['title'];
                $cards[$i]['description'] = $data['card_3_description'] ?? $card['description'];
                $cards[$i]['badge_text'] = $data['card_3_badge_text'] ?? $card['badge_text'];
            }
        }
        $data['cards'] = $cards;
        return $data;
    }
}
