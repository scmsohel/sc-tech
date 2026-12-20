<?php

namespace App\Filament\Resources\HomepageSections;

use App\Filament\Resources\HomepageSections\Pages\EditHomepageSection;
use App\Filament\Resources\HomepageSections\Pages\ListHomepageSections;
use App\Filament\Support\ContentForm;
use App\Modules\Content\Models\HomepageSection;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Texts, images and buttons of the homepage blocks. The blocks are fixed
 * (created by the seeder); here you edit, hide and reorder them.
 */
class HomepageSectionResource extends Resource
{
    protected static ?string $model = HomepageSection::class;

    protected static ?string $slug = 'homepage-sections';

    protected static ?string $navigationLabel = 'Homepage';

    protected static ?string $modelLabel = 'homepage block';

    protected static ?string $pluralModelLabel = 'homepage blocks';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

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
            Section::make('Homepage block')
                ->columns(2)
                ->schema([
                    Toggle::make('is_enabled')
                        ->label('Show on the homepage')
                        ->default(true),
                    TextInput::make('sort_order')
                        ->label('Order')
                        ->numeric()
                        ->default(0)
                        ->helperText('Smaller numbers come first.'),
                    TextInput::make('eyebrow')
                        ->label('Small label above the heading')
                        ->maxLength(100)
                        ->columnSpanFull(),
                    Textarea::make('heading')
                        ->rows(2)
                        ->helperText('Hero block: write two lines. The second line is shown in colour.')
                        ->columnSpanFull(),
                    Textarea::make('subheading')
                        ->label('Text under the heading')
                        ->rows(3)
                        ->columnSpanFull(),
                    Textarea::make('body')
                        ->label('Extra text')
                        ->helperText('Testimonial block: the quote (put the name in "Text under the heading"). Payment gateway block: one bullet point per line.')
                        ->rows(3)
                        ->columnSpanFull(),
                    TextInput::make('button_text')->label('Button text')->maxLength(60),
                    TextInput::make('button_url')->label('Button link')->maxLength(255),
                    TextInput::make('secondary_button_text')->label('Second button text')->maxLength(60),
                    TextInput::make('secondary_button_url')->label('Second button link')->maxLength(255),
                    ContentForm::image('image', 'homepage', 'Image')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Block')->weight('bold'),
                TextColumn::make('heading')->limit(50),
                ToggleColumn::make('is_enabled')->label('Shown'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomepageSections::route('/'),
            'edit' => EditHomepageSection::route('/{record}/edit'),
        ];
    }
}
