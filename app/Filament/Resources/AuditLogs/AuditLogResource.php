<?php

namespace App\Filament\Resources\AuditLogs;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Read-only list of who did what. Visible to super-admin only (see AuditLogPolicy).
 */
class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'audit log entry';

    protected static ?string $pluralModelLabel = 'audit log';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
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

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime()->sortable(),
                TextColumn::make('user.name')->label('Who')->placeholder('-'),
                TextColumn::make('event')->badge()->sortable(),
                TextColumn::make('subject')
                    ->state(fn (AuditLog $record): string => $record->auditable_type
                        ? class_basename($record->auditable_type).' #'.$record->auditable_id
                        : '-'),
                TextColumn::make('details')
                    ->state(fn (AuditLog $record): string => Str::limit(
                        (string) json_encode($record->new_values ?? $record->old_values ?? []),
                        90,
                    ))
                    ->wrap(),
                TextColumn::make('ip_address')->label('IP')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event')->options([
                    'created' => 'created',
                    'updated' => 'updated',
                    'deleted' => 'deleted',
                    'roles.assigned' => 'roles.assigned',
                    'roles.changed' => 'roles.changed',
                    'login' => 'login',
                    'logout' => 'logout',
                    'login_failed' => 'login_failed',
                ]),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuditLogs::route('/'),
        ];
    }
}
