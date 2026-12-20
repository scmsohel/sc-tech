<?php

namespace App\Filament\Resources\Licenses;

use App\Filament\Resources\Licenses\Pages\ManageLicenses;
use App\Modules\Store\Models\License;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/** Licence keys created when orders are paid. Super-admin only (LicensePolicy). */
class LicenseResource extends Resource
{
    protected static ?string $model = License::class;

    protected static ?string $slug = 'licenses';

    protected static ?string $navigationLabel = 'Licences';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static string|UnitEnum|null $navigationGroup = 'Store';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'key';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('key')->searchable()->copyable()->weight('bold'),
                TextColumn::make('product.title')->label('Product'),
                TextColumn::make('email')->searchable(),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'danger')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('expires_at')->label('Expires')->dateTime()->placeholder('Never'),
                TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['active' => 'Active', 'revoked' => 'Revoked']),
            ])
            ->recordActions([
                Action::make('revoke')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (License $record): bool => $record->status === License::STATUS_ACTIVE)
                    ->action(function (License $record): void {
                        $record->update(['status' => License::STATUS_REVOKED]);
                        Notification::make()->title('Licence revoked')->success()->send();
                    }),
                Action::make('activate')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (License $record): bool => $record->status === License::STATUS_REVOKED)
                    ->action(fn (License $record) => $record->update(['status' => License::STATUS_ACTIVE])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLicenses::route('/'),
        ];
    }
}
