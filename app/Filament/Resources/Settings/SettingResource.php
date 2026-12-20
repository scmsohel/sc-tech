<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\EditSetting;
use App\Filament\Resources\Settings\Pages\ListSettings;
use App\Modules\Settings\Models\Setting;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Site-wide settings (tagline, contact email, social links ...). Super-admin only.
 * The settings themselves are created by the seeder; here you change their values.
 */
class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $slug = 'settings';

    protected static ?string $navigationLabel = 'Settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'label';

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

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')
                ->disabled()
                ->dehydrated(false),
            TextInput::make('value')
                ->label('Value')
                ->maxLength(500)
                ->url(fn (?Setting $record): bool => $record?->type === 'url')
                ->email(fn (?Setting $record): bool => $record?->type === 'email')
                ->visible(fn (?Setting $record): bool => ! in_array($record?->type, ['textarea', 'toggle'], true)),
            Toggle::make('value')
                ->label('On')
                ->formatStateUsing(fn ($state): bool => $state === '1')
                ->dehydrateStateUsing(fn ($state): string => $state ? '1' : '0')
                ->visible(fn (?Setting $record): bool => $record?->type === 'toggle'),
            Textarea::make('value')
                ->label('Value')
                ->rows(3)
                ->maxLength(1000)
                ->visible(fn (?Setting $record): bool => $record?->type === 'textarea'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('group')
            ->columns([
                TextColumn::make('group')->badge()->sortable(),
                TextColumn::make('label')->searchable(),
                TextColumn::make('value')->limit(60)->placeholder('(empty)')
                    ->formatStateUsing(fn ($state, Setting $record) => $record->type === 'toggle' ? ($state === '1' ? 'On' : 'Off') : $state),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSettings::route('/'),
            'edit' => EditSetting::route('/{record}/edit'),
        ];
    }
}
