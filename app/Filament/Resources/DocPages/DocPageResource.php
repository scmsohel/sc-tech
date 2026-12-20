<?php

namespace App\Filament\Resources\DocPages;

use App\Filament\Resources\DocPages\Pages\CreateDocPage;
use App\Filament\Resources\DocPages\Pages\EditDocPage;
use App\Filament\Resources\DocPages\Pages\ListDocPages;
use App\Filament\Support\ContentForm;
use App\Modules\Content\Models\DocPage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/** Documentation pages (a simple tree: a page can have a parent). */
class DocPageResource extends Resource
{
    protected static ?string $model = DocPage::class;

    protected static ?string $slug = 'doc-pages';

    protected static ?string $navigationLabel = 'Docs';

    protected static ?string $modelLabel = 'doc page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page')->columns(2)->schema([
                ContentForm::title(),
                ContentForm::slug(),
                Select::make('parent_id')
                    ->label('Parent page')
                    ->options(fn (?Model $record) => DocPage::query()
                        ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                        ->orderBy('title')
                        ->pluck('title', 'id'))
                    ->searchable()
                    ->placeholder('None (top level)')
                    ->helperText('Choose a parent to nest this page under it.'),
                TextInput::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Smaller numbers come first.'),
                TextInput::make('summary')
                    ->maxLength(255)
                    ->helperText('One line shown in the docs menu and search results.')
                    ->columnSpanFull(),
                RichEditor::make('body')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('docs/attachments')
                    ->columnSpanFull(),
            ]),

            ContentForm::publishing(),
            ContentForm::seo(withImage: false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->weight('bold'),
                TextColumn::make('parent.title')->label('Parent')->placeholder('-'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('sort_order')->label('Order')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
            ])
            ->recordActions([
                Action::make('publish')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (DocPage $record): bool => $record->status !== 'published')
                    ->action(fn (DocPage $record) => $record->update(['status' => 'published'])),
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
            'index' => ListDocPages::route('/'),
            'create' => CreateDocPage::route('/create'),
            'edit' => EditDocPage::route('/{record}/edit'),
        ];
    }
}
