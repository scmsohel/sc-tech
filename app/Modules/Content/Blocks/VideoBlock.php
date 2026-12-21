<?php

namespace App\Modules\Content\Blocks;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Forms\Components\TextInput;

/** A YouTube video (paste the normal link). */
class VideoBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'video';
    }

    public static function getLabel(): string
    {
        return 'YouTube video';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalDescription('Paste a YouTube link.')
            ->schema([
                TextInput::make('url')->label('YouTube link')->required()->maxLength(300)
                    ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                        if (self::youtubeId($value) === null) {
                            $fail('This does not look like a YouTube link.');
                        }
                    }),
            ]);
    }

    public static function youtubeId(?string $url): ?string
    {
        if (preg_match('#(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', (string) $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function toPreviewHtml(array $config): string
    {
        return '<div style="background:#161433;color:#fff;border-radius:12px;padding:28px;text-align:center">▶ YouTube video<br><small>'
            .e($config['url'] ?? '').'</small></div>';
    }

    public static function toHtml(array $config, array $data): string
    {
        $id = self::youtubeId($config['url'] ?? '');
        if ($id === null) {
            return '';
        }

        return '<div class="sc-video"><iframe src="https://www.youtube-nocookie.com/embed/'.$id.'" title="Video" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>';
    }
}
