<?php

namespace App\Filament\Actions;

use App\Enums\SharePlatform;
use App\Models\Article;
use App\Support\Sharing\SocialMeta;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;

class ShareArticleAction
{
    public static function make(): Action
    {
        return Action::make('share')
            ->icon('heroicon-o-share')
            ->color('info')
            // Unpublished articles return 404, so they cannot be shared
            ->visible(fn (Article $record): bool => $record->isPublished())
            ->modalHeading('Share')
            ->modalWidth(Width::Large)
            ->modalContent(fn (Article $record) => view('filament.actions.share-article', [
                'meta' => SocialMeta::fromArticle($record),
                'platforms' => SharePlatform::cases(),
            ]))
            // The modal only displays links, so there is nothing to submit
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close');
    }
}
