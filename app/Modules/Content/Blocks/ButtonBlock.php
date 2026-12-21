<?php

namespace App\Modules\Content\Blocks;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

/** A call-to-action button inside an article. */
class ButtonBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'button';
    }

    public static function getLabel(): string
    {
        return 'Button';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalDescription('A button that links to a page.')
            ->schema([
                TextInput::make('label')->required()->maxLength(60),
                TextInput::make('url')->label('Link (https://... or /page)')->required()->maxLength(500),
                Select::make('style')->options(['solid' => 'Solid (purple)', 'outline' => 'Outline'])->default('solid')->required(),
            ]);
    }

    /** Only http(s) links and site paths are allowed. */
    public static function safeUrl(?string $url): string
    {
        $url = trim((string) $url);

        return (preg_match('#^(https?://|/(?!/))#i', $url) === 1) ? $url : '#';
    }

    public static function toPreviewHtml(array $config): string
    {
        return '<span style="display:inline-block;background:#6d3ff2;color:#fff;border-radius:999px;padding:8px 20px;font-weight:600">'
            .e($config['label'] ?? 'Button').'</span>';
    }

    public static function toHtml(array $config, array $data): string
    {
        $outline = ($config['style'] ?? 'solid') === 'outline';

        return '<p class="sc-btn-wrap"><a class="sc-btn'.($outline ? ' sc-btn-outline' : '').'" href="'.e(self::safeUrl($config['url'] ?? '')).'">'
            .e((string) ($config['label'] ?? '')).'</a></p>';
    }
}
