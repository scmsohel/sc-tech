<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Modules\Store\Models\Order;
use App\Modules\Store\Support\Money;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/** Customer orders. Super-admin only (OrderPolicy). Orders are never created or deleted by hand. */
class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $slug = 'orders';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static string|UnitEnum|null $navigationGroup = 'Store';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'number';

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

    /** Number of payments waiting for the admin to check. */
    public static function getNavigationBadge(): ?string
    {
        try {
            $count = Order::query()->where('status', Order::STATUS_AWAITING)->count();
        } catch (\Throwable) {
            return null;
        }

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    /** The "Mark as paid" action, used in the list and on the order page. */
    public static function markPaidAction(): Action
    {
        return Action::make('markPaid')
            ->label('Mark as paid')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->requiresConfirmation()
            ->modalDescription('Only do this after you saw the money arrive in your bKash/Nagad/Rocket account. The buyer gets the download links and licence keys right away.')
            ->visible(fn (Order $record): bool => $record->canBeMarkedPaid())
            ->action(function (Order $record): void {
                $record->markPaid();
                Notification::make()->title('Order marked as paid')->success()->send();
            });
    }

    public static function cancelAction(): Action
    {
        return Action::make('cancelOrder')
            ->label('Cancel order')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->requiresConfirmation()
            ->visible(fn (Order $record): bool => ! $record->isPaid() && $record->status !== Order::STATUS_CANCELLED)
            ->action(function (Order $record): void {
                $record->cancel();
                Notification::make()->title('Order cancelled')->success()->send();
            });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Order')->columns(2)->schema([
                TextInput::make('number')->label('Order number'),
                TextInput::make('status')
                    ->formatStateUsing(fn ($state): string => Order::STATUSES[$state] ?? (string) $state),
                TextInput::make('total')->label('Total (৳)')
                    ->formatStateUsing(fn ($state): string => Money::format((int) $state)),
                DateTimePicker::make('paid_at')->label('Paid at'),
            ]),
            Section::make('Customer')->columns(2)->schema([
                TextInput::make('customer_name')->label('Name'),
                TextInput::make('customer_email')->label('Email'),
                TextInput::make('customer_phone')->label('Phone'),
            ]),
            Section::make('Payment')->columns(2)->schema([
                TextInput::make('payment_method')->label('Method'),
                TextInput::make('payment_sender')->label('Sender number'),
                TextInput::make('payment_trx_id')->label('Transaction ID (TrxID)'),
                DateTimePicker::make('payment_submitted_at')->label('Submitted at'),
            ]),
            Section::make('Items')->schema([
                Repeater::make('items')
                    ->relationship()
                    ->schema([
                        TextInput::make('title'),
                        TextInput::make('unit_price')->label('Price (৳)')
                            ->formatStateUsing(fn ($state): string => Money::format((int) $state)),
                    ])
                    ->columns(2)
                    ->addable(false)->deletable(false)->reorderable(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')->label('Order')->searchable()->weight('bold'),
                TextColumn::make('customer_name')->label('Customer')->searchable(),
                TextColumn::make('total')->formatStateUsing(fn ($state): string => Money::format((int) $state)),
                TextColumn::make('payment_method')->label('Method')->badge()->placeholder('-'),
                TextColumn::make('payment_trx_id')->label('TrxID')->searchable()->placeholder('-'),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_PAID => 'success',
                        Order::STATUS_AWAITING => 'warning',
                        Order::STATUS_CANCELLED => 'gray',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => Order::STATUSES[$state] ?? $state),
                TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Order::STATUSES),
            ])
            ->recordActions([
                ViewAction::make(),
                self::markPaidAction(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }
}
