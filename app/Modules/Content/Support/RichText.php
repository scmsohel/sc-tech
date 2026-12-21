<?php

namespace App\Modules\Content\Support;

use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\HtmlString;
use Throwable;

/**
 * Safe HTML for text written in the admin rich editor.
 * Filament's renderer removes scripts and unsafe attributes. If it ever fails,
 * the text is escaped instead, so nothing unsafe can reach a visitor.
 */
class RichText
{
    public static function html(?string $value): HtmlString
    {
        if (blank($value)) {
            return new HtmlString('');
        }

        try {
            return new HtmlString(RichContentRenderer::make($value)->textColors(RichEditorConfig::colors())->customBlocks(RichEditorConfig::blocks())->toHtml());
        } catch (Throwable) {
            return new HtmlString(nl2br(e(strip_tags($value))));
        }
    }

    /** Plain text from rich text (for summaries and meta descriptions). */
    public static function plain(?string $value, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $value))));

        return \Illuminate\Support\Str::limit($text, $limit);
    }
}
