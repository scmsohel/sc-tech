<?php

namespace App\Filament\Support;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * Form pieces shared by the content resources (projects, blog, docs).
 */
class ContentForm
{
    /** Title field that fills the slug field automatically when creating. */
    public static function title(string $name = 'title', string $label = 'Title'): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->required()
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(function (Set $set, ?string $state, string $operation): void {
                if ($operation === 'create') {
                    $set('slug', Str::slug($state ?? ''));
                }
            });
    }

    public static function slug(): TextInput
    {
        return TextInput::make('slug')
            ->required()
            ->maxLength(255)
            ->unique(ignoreRecord: true)
            ->helperText('The page address. Created from the title; change only if you need to.');
    }

    /** An image upload that stores publicly in /storage. */
    public static function image(string $name, string $directory, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->maxSize(5120);
    }

    /** Draft / publish settings. */
    public static function publishing(bool $featured = false, bool $sortOrder = false): Section
    {
        $fields = [
            Select::make('status')
                ->options([
                    'draft' => 'Draft (hidden)',
                    'published' => 'Published (visible)',
                ])
                ->default('draft')
                ->required()
                ->helperText('Draft stays hidden from visitors.'),
            DateTimePicker::make('published_at')
                ->label('Publish date')
                ->helperText('Leave empty to publish immediately. A future date schedules it.'),
        ];

        if ($featured) {
            $fields[] = Toggle::make('is_featured')
                ->label('Featured on the homepage')
                ->default(false);
        }

        if ($sortOrder) {
            $fields[] = TextInput::make('sort_order')
                ->label('Order')
                ->numeric()
                ->default(0)
                ->helperText('Smaller numbers come first.');
        }

        return Section::make('Publishing')->columns(2)->schema($fields);
    }

    /** Optional search-engine fields. */
    public static function seo(bool $withImage = true): Section
    {
        $fields = [
            TextInput::make('seo_title')
                ->label('SEO title')
                ->maxLength(70)
                ->helperText('Leave empty to use the title.'),
            Textarea::make('seo_description')
                ->label('SEO description')
                ->rows(2)
                ->maxLength(170)
                ->helperText('Shown in Google results. Leave empty to use the summary.'),
        ];

        if ($withImage) {
            $fields[] = self::image('og_image', 'seo', 'Share image (social media)');
        }

        return Section::make('Search engines (SEO)')
            ->description('Optional.')
            ->collapsed()
            ->schema($fields);
    }
}
