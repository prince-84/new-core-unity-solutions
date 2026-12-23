<?php

namespace App\Filament\Resources\OurClientsSections\Pages;

use App\Filament\Resources\OurClientsSections\OurClientsSectionResource;
use Filament\Resources\Pages\EditRecord;

class EditOurClientsSection extends EditRecord
{
    protected static string $resource = OurClientsSectionResource::class;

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

    protected function getRedirectUrl(): ?string
    {
        return null;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['mini_title'] = $data['mini_title'] ?: 'Our Clients';
        $data['main_title'] = $data['main_title'] ?: "5-Star Rated, Works\nwith CoreUnity Solutions";
        $data['globe_text'] = $data['globe_text'] ?: "500+ Clients\nworldwide";
        if (empty($data['client_logos'])) {
            $data['client_logos'] = \App\Models\OurClientsSection::defaultLogos();
        }

        if (!empty($data['client_logos']) && is_array($data['client_logos'])) {
            $normalized = [];
            foreach ($data['client_logos'] as $item) {
                if (is_string($item)) {
                    $cleanName = ucwords(str_replace(['_', '-'], ' ', pathinfo($item, PATHINFO_FILENAME)));
                    $img = $item;
                    if (!str_starts_with($img, 'clients/')) {
                        $basename = basename($img);
                        if (\Illuminate\Support\Facades\File::exists(storage_path('app/public/clients/' . $basename))) {
                            $img = 'clients/' . $basename;
                        }
                    }
                    $normalized[] = [
                        'image' => $img,
                        'name' => $cleanName,
                        'url' => null,
                    ];
                } elseif (is_array($item)) {
                    $img = $item['image'] ?? ($item['logo_image'] ?? ($item['logo'] ?? null));
                    if ($img && !str_starts_with($img, 'clients/')) {
                        $basename = basename($img);
                        if (\Illuminate\Support\Facades\File::exists(storage_path('app/public/clients/' . $basename))) {
                            $img = 'clients/' . $basename;
                        }
                    }
                    $normalized[] = [
                        'image' => $img,
                        'name' => $item['name'] ?? ($item['title'] ?? 'Client Partner'),
                        'url' => $item['url'] ?? null,
                    ];
                }
            }
            $data['client_logos'] = $normalized;
        }

        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::ourClients());
        $data['client_logos'] = \App\Support\CmsImageDefaults::fillItems($data['client_logos'] ?? null, \App\Models\OurClientsSection::defaultLogos(), ['image'], ['name']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = \App\Support\CmsImageDefaults::fillScalars($data, \App\Support\CmsImageDefaults::ourClients());
        $data['client_logos'] = \App\Support\CmsImageDefaults::fillItems($data['client_logos'] ?? null, \App\Models\OurClientsSection::defaultLogos(), ['image'], ['name']);
        return \App\Support\ImageUrl::normalizeArray($data);
    }
}
