<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Models\Post;
use App\Support\ImageUrl;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    use HasPageHeaderActions;

    protected static string $resource = PostResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Blogs';
    }

    protected function livePageUrl(): ?string
    {
        $slug = ltrim((string) ($this->record->slug ?? ''), '/');

        return $slug !== '' ? url('/blog/' . $slug) : null;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (($this->record->slug ?? null) === 'detail' && empty($data['detail_sections'])) {
            $data['detail_sections'] = Post::defaultDetailSections();
        }

        return ImageUrl::normalizeArray($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $isPublishing = ! empty($data['is_published']);
        $wasPublished = (bool) ($this->record->is_published ?? false);

        if ($isPublishing && (! $wasPublished || empty($this->record->published_at))) {
            $data['published_at'] = now();
        } elseif ($isPublishing) {
            $data['published_at'] = $this->record->published_at;
        }

        return PostForm::cleanData($data);
    }
}
