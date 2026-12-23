<?php

namespace App\Filament\Concerns;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

trait HasPageHeaderActions
{
    public function getHeading(): string
    {
        return '';
    }

    public function canCreateAnother(): bool
    {
        return false;
    }

    protected static function backToListLabel(): string
    {
        return 'Back to List';
    }

    protected function livePageUrl(): ?string
    {
        return null;
    }

    protected function getHeaderActions(): array
    {
        $actions = [
            Action::make('back_to_list')
                ->label(static::backToListLabel())
                ->icon(Heroicon::ArrowLeft)
                ->color('gray')
                ->outlined()
                ->extraAttributes(['class' => 'cms-header-btn'])
                ->url(static::getResource()::getUrl('index')),
        ];

        $liveUrl = $this->livePageUrl();
        if (filled($liveUrl)) {
            $actions[] = Action::make('view_live_page')
                ->label('View Live Page')
                ->icon(Heroicon::ArrowTopRightOnSquare)
                ->color('gray')
                ->outlined()
                ->extraAttributes(['class' => 'cms-header-btn'])
                ->url($liveUrl)
                ->openUrlInNewTab();
        }

        return $actions;
    }
}

