<?php

namespace App\Filament\Resources\Showcase;

use App\Filament\Resources\Showcase\Pages\CreateShowcaseItem;
use App\Filament\Resources\Showcase\Pages\EditShowcaseItem;
use App\Filament\Resources\Showcase\Pages\ListShowcaseItems;
use App\Filament\Support\ContentForm;
use App\Modules\Content\Models\ShowcaseItem;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Projects, bots and services (one list, with tabs).
 */
class ShowcaseItemResource extends Resource
{
    protected static ?string $model = ShowcaseItem::class;

    protected static ?string $slug = 'showcase-items';

    protected static ?string $navigationLabel = 'Projects, Bots & Services';

    protected static ?string $modelLabel = 'item';

    protected static ?string $pluralModelLabel = 'projects, bots & services';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Basics')->columns(2)->schema([
                Select::make('type')
                    ->options(ShowcaseItem::TYPES)
                    ->default(ShowcaseItem::TYPE_PROJECT)
                    ->required(),
                Select::make('state')
                    ->label('Label on the card')
                    ->options(ShowcaseItem::STATES)
                    ->default('active')
                    ->required(),
                ContentForm::title(),
                ContentForm::slug(),
                TextInput::make('tagline')
                    ->maxLength(255)
                    ->helperText('One short line shown on the card.')
                    ->columnSpanFull(),
                Select::make('category_id')
                    ->label('Category')
                    ->relationship(
                        name: 'category',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('type', 'showcase'),
                    )
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')->required()->maxLength(255),
                        Hidden::make('type')->default('showcase'),
                    ]),
                Select::make('tags')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')->required()->maxLength(255),
                    ]),
            ]),

            Section::make('Details')->schema([
                RichEditor::make('description')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('showcase/attachments'),
                TagsInput::make('features')
                    ->placeholder('Type a feature, press Enter')
                    ->helperText('Short bullet points, for example "Works offline".'),
            ]),

            Section::make('Images')->columns(2)->schema([
                ContentForm::image('cover_image', 'showcase', 'Cover image'),
                ContentForm::image('gallery', 'showcase/gallery', 'Gallery (screenshots)')
                    ->multiple()
                    ->reorderable(),
            ]),

            Section::make('Link')->columns(2)->schema([
                TextInput::make('external_url')
                    ->label('Link (website, demo or bot)')
                    ->url()
                    ->maxLength(255),
                TextInput::make('external_label')
                    ->label('Button text')
                    ->maxLength(60)
                    ->placeholder('Visit site'),
            ]),

            ContentForm::publishing(featured: true, sortOrder: true),
            ContentForm::seo(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('cover_url')->label('Cover')->square()->imageSize(48),
                TextColumn::make('title')->searchable()->sortable()->weight('bold'),
                TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ShowcaseItem::TYPES[$state] ?? $state),
                TextColumn::make('state')
                    ->label('Card label')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => ShowcaseItem::STATES[$state] ?? $state),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                IconColumn::make('is_featured')->label('Featured')->boolean(),
                TextColumn::make('published_at')->label('Publish date')->dateTime()->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
                TernaryFilter::make('is_featured')->label('Featured'),
            ])
            ->recordActions([
                Action::make('publish')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (ShowcaseItem $record): bool => $record->status !== 'published')
                    ->action(fn (ShowcaseItem $record) => $record->update(['status' => 'published'])),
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
            'index' => ListShowcaseItems::route('/'),
            'create' => CreateShowcaseItem::route('/create'),
            'edit' => EditShowcaseItem::route('/{record}/edit'),
        ];
    }
}
