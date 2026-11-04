<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Services\EgyptianLocations;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('Shop Management');
    }

    public static function getModelLabel(): string
    {
        return __('Order');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Orders');
    }

    public static function getNavigationLabel(): string
    {
        return __('Orders');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('Order State & Workflow'))
                    ->description(__('Lifecycle status and payment gateway records.'))
                    ->schema([
                        Grid::make(4)->schema([
                            Placeholder::make('order_number')
                                ->label(__('Order Reference'))
                                ->content(fn (?Order $record): string => $record?->order_number ?? __('Auto-generated on creation')),

                            Select::make('status')
                                ->label(__('Order Status'))
                                ->options([
                                    Order::STATUS_PENDING => __('Pending Review'),
                                    Order::STATUS_CONFIRMED => __('Confirmed / In Preparation'),
                                    Order::STATUS_SHIPPED => __('Out for Delivery / Shipped'),
                                    Order::STATUS_DELIVERED => __('Delivered to Client'),
                                    Order::STATUS_CANCELLED => __('Cancelled & Voided'),
                                ])
                                ->required()
                                ->selectablePlaceholder(false),

                            Select::make('payment_status')
                                ->label(__('Payment Status'))
                                ->options([
                                    'Pending' => __('Pending Settlement'),
                                    'Paid' => __('Captured & Paid'),
                                    'Failed' => __('Payment Failed'),
                                    'Refunded' => __('Refunded'),
                                ])
                                ->required(),

                            TextInput::make('payment_method')
                                ->label(__('Payment Channel'))
                                ->disabled(),
                        ]),
                    ]),

                Section::make(__('Client Information & Delivery Snapshot'))
                    ->description(__('Frozen snapshot of recipient contact and courier instructions.'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('user_name')
                                ->label(__('Client Name'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->user?->name ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),

                            TextInput::make('user_email')
                                ->label(__('Registered Gmail'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->user?->email ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),

                            TextInput::make('user_phone')
                                ->label(__('Profile Phone'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->user?->phone ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),
                        ]),

                        Grid::make(3)->schema([
                            TextInput::make('recipient_name')
                                ->label(__('Recipient Contact'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->address?->recipient_name ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),

                            TextInput::make('delivery_phone')
                                ->label(__('Delivery Mobile'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->address?->phone_number ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),

                            TextInput::make('governorate')
                                ->label(__('Governorate'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->address?->governorate ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),
                        ]),

                        Grid::make(2)->schema([
                            TextInput::make('city')
                                ->label(__('City / District'))
                                ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->address?->city ?? '-'))
                                ->dehydrated(false)
                                ->disabled(),

                            TextInput::make('street_address')
                                ->label(__('Street & Building Details'))
                                ->afterStateHydrated(function (TextInput $component, ?Order $record) {
                                    $addr = $record?->address;
                                    if (! $addr) {
                                        $component->state('-');

                                        return;
                                    }
                                    $parts = array_filter([
                                        $addr->street_address,
                                        $addr->building_number ? __('Building No.').' '.$addr->building_number : null,
                                        $addr->floor_apartment ? __('Floor / Apartment').' '.$addr->floor_apartment : null,
                                    ]);
                                    $component->state(implode('، ', $parts) ?: '-');
                                })
                                ->dehydrated(false)
                                ->disabled(),
                        ]),

                        TextInput::make('delivery_notes')
                            ->label(__('Delivery Gate / Intercom Notes'))
                            ->afterStateHydrated(fn (TextInput $component, ?Order $record) => $component->state($record?->address?->notes ?? '-'))
                            ->dehydrated(false)
                            ->disabled()
                            ->columnSpanFull(),
                    ]),

                Section::make(__('Purchased Garments'))
                    ->description(__('Snapshot of ordered items, sizes, custom shades, and historical prices.'))
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                TextInput::make('product_name')
                                    ->label(__('Garment Name'))
                                    ->disabled()
                                    ->columnSpan(2),

                                TextInput::make('unit_price')
                                    ->label(__('Unit Price'))
                                    ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                    ->disabled(),

                                TextInput::make('quantity')
                                    ->label(__('Quantity'))
                                    ->disabled(),

                                TextInput::make('total')
                                    ->label(__('Line Total'))
                                    ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                    ->disabled(),
                            ])
                            ->columns(5)
                            ->disableItemCreation()
                            ->disableItemDeletion(),
                    ]),

                Section::make(__('Financial Ledger'))
                    ->schema([
                        Grid::make(4)->schema([
                            TextInput::make('subtotal')
                                ->label(__('Subtotal'))
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->disabled(),

                            TextInput::make('discount_amount')
                                ->label(__('Discount'))
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->disabled(),

                            TextInput::make('shipping_fee')
                                ->label(__('Courier Fee'))
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->disabled(),

                            TextInput::make('total')
                                ->label(__('Grand Total'))
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->extraInputAttributes(['class' => 'font-bold text-lg'])
                                ->disabled(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label(__('Order #'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('user.name')
                    ->label(__('Client'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('address.governorate')
                    ->label(__('Destination'))
                    ->badge()
                    ->color('gray'),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_SHIPPED => 'warning',
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('total')
                    ->label(__('Total'))
                    ->formatStateUsing(fn ($state) => EgyptianLocations::currency((float) $state))
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('payment_method')
                    ->label(__('Payment'))
                    ->badge()
                    ->color('gray'),

                TextColumn::make('payment_status')
                    ->label(__('Pay Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Failed' => 'danger',
                        'Refunded' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label(__('Placed At'))
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('Status'))
                    ->options([
                        Order::STATUS_PENDING => __('Pending Review'),
                        Order::STATUS_CONFIRMED => __('Confirmed'),
                        Order::STATUS_SHIPPED => __('Shipped'),
                        Order::STATUS_DELIVERED => __('Delivered'),
                        Order::STATUS_CANCELLED => __('Cancelled'),
                    ]),

                SelectFilter::make('payment_status')
                    ->label(__('Pay Status'))
                    ->options([
                        'Pending' => __('Pending Settlement'),
                        'Paid' => __('Captured & Paid'),
                        'Refunded' => __('Refunded'),
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                // Status Transition Quick Action with Email Notification
                Action::make('updateStatus')
                    ->label(__('Advance Status'))
                    ->icon('heroicon-m-arrow-path')
                    ->color('primary')
                    ->form([
                        Select::make('new_status')
                            ->label(__('New Workflow Status'))
                            ->options([
                                Order::STATUS_PENDING => __('Pending Review'),
                                Order::STATUS_CONFIRMED => __('Confirm Order'),
                                Order::STATUS_SHIPPED => __('Mark as Out for Delivery / Shipped'),
                                Order::STATUS_DELIVERED => __('Mark as Delivered'),
                                Order::STATUS_CANCELLED => __('Cancel Order'),
                            ])
                            ->default(fn (Order $record): string => $record->status)
                            ->required(),

                        Select::make('payment_status')
                            ->label(__('Payment Status'))
                            ->options([
                                'Pending' => __('Pending Settlement'),
                                'Paid' => __('Captured & Paid'),
                                'Refunded' => __('Refunded'),
                                'Failed' => __('Payment Failed'),
                            ])
                            ->default(fn (Order $record): string => $record->payment_status)
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $old = $record->status;
                        $record->update([
                            'status' => $data['new_status'],
                            'payment_status' => $data['payment_status'],
                        ]);

                        // Send status change notification to customer
                        if ($record->user) {
                            $record->user->notify(new OrderStatusUpdatedNotification($record, $old));
                        }

                        Notification::make()
                            ->title(__('Order Status Advanced'))
                            ->body(__('Order :num shifted to :status. Client email dispatched.', ['num' => $record->order_number, 'status' => $data['new_status']]))
                            ->success()
                            ->send();
                    }),

                // Print Packing Slip / Thermal Receipt
                Action::make('printSlip')
                    ->label(__('Thermal Slip'))
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (Order $record): string => route('orders.packing-slip', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
