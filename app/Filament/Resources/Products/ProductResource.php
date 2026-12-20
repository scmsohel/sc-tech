<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Support\ContentForm;
use App\Modules\Store\Models\Product;
use App\Modules\Store\Support\Money;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use UnitEnum;

/** Products of the digital store. */
class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $slug = 'products';

    protected static ?string $navigationLabel = 'Products';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Store';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Product')->columns(2)->schema([
                ContentForm::title(),
                ContentForm::slug(),
                TextInput::make('tagline')->maxLength(255)->columnSpanFull(),
                RichEditor::make('description')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('store/attachments')
                    ->columnSpanFull(),
                ContentForm::image('cover_image', 'store', 'Cover image')->columnSpanFull(),
            ]),

            Section::make('Price')->columns(2)->schema([
                TextInput::make('price')
                    ->label('Price (৳ taka)')
                    ->numeric()->minValue(0)->required()->default(0)
                    ->helperText('0 = free. Example: 499 or 499.50')
                    ->formatStateUsing(fn ($state) => $state === null ? null : $state / 100)
                    ->dehydrateStateUsing(fn ($state) => Money::toPaisa($state)),
                TextInput::make('compare_price')
                    ->label('Old price (৳ taka, crossed out)')
                    ->numeric()->minValue(0)
                    ->helperText('Optional. Shown crossed out next to the price.')
                    ->formatStateUsing(fn ($state) => $state === null ? null : $state / 100)
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Money::toPaisa($state) : null),
            ]),

            Section::make('What the buyer gets')->columns(2)->schema([
                Select::make('kind')
                    ->label('Type')
                    ->options(Product::KINDS)
                    ->default(Product::KIND_DOWNLOAD)
                    ->required()
                    ->live(),
                TextInput::make('billing_days')
                    ->label('Subscription length (days)')
                    ->numeric()->minValue(1)
                    ->helperText('For example 30 for monthly, 365 for yearly.')
                    ->visible(fn (Get $get): bool => $get('kind') === Product::KIND_SUBSCRIPTION)
                    ->required(fn (Get $get): bool => $get('kind') === Product::KIND_SUBSCRIPTION),
                FileUpload::make('files')
                    ->label('Files to download')
                    ->multiple()
                    ->disk('local')
                    ->directory('store/files')
                    ->visibility('private')
                    ->maxSize(61440)
                    ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => Str::random(8).'-'
                        .Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'
                        .strtolower($file->getClientOriginalExtension()))
                    ->helperText('Stored privately. Buyers can download only after you mark their order as paid. Max 60 MB each.')
                    ->columnSpanFull(),
                TextInput::make('download_limit')
                    ->label('Downloads allowed per file')
                    ->numeric()->minValue(1)->default(5)
                    ->helperText('Per order. Leave empty for unlimited.'),
            ]),

            ContentForm::publishing(featured: true, sortOrder: true),
            ContentForm::seo(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')->searchable()->weight('bold'),
                TextColumn::make('kind')->badge()
                    ->formatStateUsing(fn (string $state): string => Product::KINDS[$state] ?? $state),
                TextColumn::make('price')->formatStateUsing(fn ($state): string => Money::format((int) $state)),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                IconColumn::make('is_featured')->label('Featured')->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
            ])
            ->recordActions([
                Action::make('publish')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Product $record): bool => $record->status !== 'published')
                    ->action(fn (Product $record) => $record->update(['status' => 'published'])),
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
