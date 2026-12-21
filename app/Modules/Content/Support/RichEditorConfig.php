<?php

namespace App\Modules\Content\Support;

use App\Modules\Content\Blocks\ButtonBlock;
use App\Modules\Content\Blocks\CalloutBlock;
use App\Modules\Content\Blocks\VideoBlock;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;

/**
 * One place that decides what the admin text editor can do.
 * Every editor (blog, docs, projects/bots/services, products) uses it,
 * and the public site renders with the same colour list (see RichText).
 */
class RichEditorConfig
{
    /** @return array<string, TextColor> */
    public static function colors(): array
    {
        return [
            'brand' => TextColor::make('Purple', '#6d3ff2', darkColor: '#a48bff'),
            'success' => TextColor::make('Green', '#16a34a', darkColor: '#4ade80'),
            'warning' => TextColor::make('Orange', '#ea580c', darkColor: '#fb923c'),
            'danger' => TextColor::make('Red', '#dc2626', darkColor: '#f87171'),
            'info' => TextColor::make('Blue', '#0284c7', darkColor: '#38bdf8'),
            'muted' => TextColor::make('Grey', '#64748b', darkColor: '#94a3b8'),
        ];
    }

    /** @return array<int, class-string> */
    public static function blocks(): array
    {
        return [CalloutBlock::class, ButtonBlock::class, VideoBlock::class];
    }

    public static function apply(RichEditor $editor, string $attachmentsDir): RichEditor
    {
        return $editor
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory($attachmentsDir)
            ->toolbarButtons([
                ['h2', 'h3', 'h4', 'lead'],
                ['bold', 'italic', 'underline', 'strike', 'highlight', 'textColor', 'small'],
                ['alignStart', 'alignCenter', 'alignEnd'],
                ['bulletList', 'orderedList', 'blockquote', 'horizontalRule'],
                ['link', 'attachFiles', 'table', 'details'],
                ['code', 'codeBlock', 'clearFormatting'],
                ['undo', 'redo'],
            ])
            ->textColors(self::colors())
            ->customBlocks(self::blocks())
            ->extraInputAttributes(['style' => 'min-height: 26rem;'])
            ->helperText('Tip: use the toolbar to add headings, colours, highlights, lists, tables and images. Select text first, then click a button.');
    }
}
