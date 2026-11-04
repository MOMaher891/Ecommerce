<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Services\EgyptianLocations;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->with(['user', 'address'])
                    ->latest()
                    ->limit(6)
            )
            ->heading(__('Latest Store Orders'))
            ->description(__('Direct overview of the most recent purchases and their fulfillment status'))
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label(__('Order Reference'))
                    ->weight('bold')
                    ->copyable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('Client Name'))
                    ->default(fn (Order $record) => $record->address?->recipient_name ?? '-')
                    ->searchable(),

                Tables\Columns\TextColumn::make('total')
                    ->label(__('Total'))
                    ->formatStateUsing(fn ($state) => EgyptianLocations::currency((float) $state))
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('Order Status'))
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        Order::STATUS_PENDING => __('Pending Review'),
                        Order::STATUS_CONFIRMED => __('Confirmed / In Preparation'),
                        Order::STATUS_SHIPPED => __('Out for Delivery / Shipped'),
                        Order::STATUS_DELIVERED => __('Delivered to Client'),
                        Order::STATUS_CANCELLED => __('Cancelled & Voided'),
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_PENDING => 'warning',
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_SHIPPED => 'primary',
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label(__('Payment Status'))
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'Paid' => __('Captured & Paid'),
                        'Pending' => __('Pending Settlement'),
                        'Failed' => __('Payment Failed'),
                        'Refunded' => __('Refunded'),
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Paid' => 'success',
                        'Pending' => 'warning',
                        'Failed', 'Refunded' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('Placed At'))
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label(__('Edit / View'))
                    ->icon('heroicon-m-eye')
                    ->url(fn (Order $record): string => OrderResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
