<?php

namespace App\Filament\Resources\Media;

use App\Filament\Resources\Media\Pages\ManageMedia;
use App\Modules\Content\Models\Media;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Number;
use UnitEnum;

/**
 * Media library: upload images once, copy the link, use it anywhere.
 */
class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static ?string $slug = 'media';

    protected static ?string $navigationLabel = 'Media';

    protected static ?string $modelLabel = 'file';

    protected static ?string $pluralModelLabel = 'media';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Library';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('path')
                ->label('Image')
                ->image()
                ->disk('public')
                ->directory('media')
                ->visibility('public')
                ->maxSize(10240)
                ->required()
                ->columnSpanFull(),
            TextInput::make('name')
                ->maxLength(255)
                ->helperText('Leave empty to use the file name.'),
            TextInput::make('alt')
                ->label('Alt text')
                ->maxLength(255)
                ->helperText('Describe the image in a few words (helps accessibility and SEO).'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('url')->label('Preview')->square()->imageSize(56),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('alt')->toggleable(),
                TextColumn::make('size')
                    ->formatStateUsing(fn ($state): string => $state ? Number::fileSize((int) $state) : '-'),
                TextColumn::make('link')
                    ->label('Link')
                    ->state(fn (Media $record): ?string => $record->url)
                    ->copyable()
                    ->copyMessage('Link copied')
                    ->limit(30)
                    ->toggleable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMedia::route('/'),
        ];
    }
}
