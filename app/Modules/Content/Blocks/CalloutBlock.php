<?php

namespace App\Modules\Content\Blocks;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

/** A coloured information box: Info / Tip / Warning / Success. */
class CalloutBlock extends RichContentCustomBlock
{
    public const TONES = ['info' => 'Info (blue)', 'tip' => 'Tip (purple)', 'warning' => 'Warning (orange)', 'success' => 'Success (green)'];

    public static function getId(): string
    {
        return 'callout';
    }

    public static function getLabel(): string
    {
        return 'Callout box';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalDescription('A coloured box to make an important note stand out.')
            ->schema([
                Select::make('tone')->options(self::TONES)->default('info')->required(),
                TextInput::make('title')->maxLength(120),
                Textarea::make('text')->required()->rows(3)->maxLength(1000),
            ]);
    }

    public static function toPreviewHtml(array $config): string
    {
        $title = e($config['title'] ?? '');
        $text = e($config['text'] ?? '');

        return '<div style="border:1px solid #c9bdfb;background:#f4f1ff;border-radius:12px;padding:12px 16px">'
            .($title !== '' ? "<strong>{$title}</strong><br>" : '').$text.'</div>';
    }

    public static function toHtml(array $config, array $data): string
    {
        $tone = array_key_exists($config['tone'] ?? '', self::TONES) ? $config['tone'] : 'info';
        $title = trim((string) ($config['title'] ?? ''));

        return '<div class="sc-callout" data-tone="'.e($tone).'">'
            .($title !== '' ? '<p class="sc-callout-title">'.e($title).'</p>' : '')
            .'<p>'.nl2br(e((string) ($config['text'] ?? ''))).'</p></div>';
    }
}
