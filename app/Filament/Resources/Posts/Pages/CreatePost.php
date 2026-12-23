<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Concerns\HasPageHeaderActions;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Posts\Schemas\PostForm;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use HasPageHeaderActions;

    protected static string $resource = PostResource::class;

    protected static function backToListLabel(): string
    {
        return 'Back to Blogs';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = $data['user_id'] ?? auth()->id() ?? \App\Models\User::query()->orderBy('id')->value('id');
        $data['content'] = $data['content'] ?? '';

        if (! empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return PostForm::cleanData($data);
    }
}
