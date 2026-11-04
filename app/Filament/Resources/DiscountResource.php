<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiscountResource\Pages;
use App\Models\Discount;
use App\Services\EgyptianLocations;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DiscountResource extends Resource
{
    protected static ?string $model = Discount::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('Marketing & Promotions');
    }

    public static function getModelLabel(): string
    {
        return __('Discount Coupon');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Discount Coupons');
    }

    public static function getNavigationLabel(): string
    {
        return __('Discount Coupons');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('Campaign Rules & Value'))
                    ->description(__('Voucher codes, percentage/fixed calculations, and activation constraints.'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('code')
                                ->label(__('Voucher Code'))
                                ->required()
                                ->extraInputAttributes(['style' => 'text-transform: uppercase'])
                                ->maxLength(50)
                                ->unique(Discount::class, 'code', ignoreRecord: true),

                            Select::make('type')
                                ->label(__('Discount Type'))
                                ->options([
                                    'percentage' => __('Percentage Discount (%)'),
                                    'fixed' => __('Fixed Amount Off (EGP)'),
                                ])
                                ->default('percentage')
                                ->required(),

                            TextInput::make('value')
                                ->label(__('Discount Value'))
                                ->numeric()
                                ->required(),
                        ]),

                        Grid::make(3)->schema([
                            TextInput::make('min_cart_value')
                                ->label(__('Minimum Cart Subtotal'))
                                ->numeric()
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->helperText(__('Order subtotal required to activate coupon.')),

                            TextInput::make('max_discount_amount')
                                ->label(__('Cap / Maximum Discount Amount'))
                                ->numeric()
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->helperText(__('Upper ceiling for percentage coupons.')),

                            TextInput::make('usage_limit')
                                ->label(__('Total Usage Ceiling'))
                                ->numeric()
                                ->helperText(__('Leave empty for unlimited claims.')),
                        ]),

                        Grid::make(2)->schema([
                            DateTimePicker::make('starts_at')
                                ->label(__('Campaign Launch Date & Time'))
                                ->native(false),

                            DateTimePicker::make('expires_at')
                                ->label(__('Campaign Expiry Date & Time'))
                                ->native(false),
                        ]),

                        Toggle::make('is_active')
                            ->label(__('Voucher Active & Claimable'))
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('Code'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('type')
                    ->label(__('Type'))
                    ->badge()
                    ->color(fn (string $state): string => $state === 'percentage' ? 'info' : 'success'),

                TextColumn::make('value')
                    ->label(__('Discount'))
                    ->formatStateUsing(fn (Discount $record): string => $record->type === 'percentage'
                        ? "{$record->value}%"
                        : EgyptianLocations::currency((float) $record->value)),

                TextColumn::make('min_cart_value')
                    ->label(__('Min Bag'))
                    ->formatStateUsing(fn ($state) => $state ? EgyptianLocations::currency((float) $state) : __('None'))
                    ->placeholder(__('None')),

                TextColumn::make('used_count')
                    ->label(__('Redemptions'))
                    ->formatStateUsing(fn (Discount $record): string => $record->usage_limit
                        ? "{$record->used_count} / {$record->usage_limit}"
                        : "{$record->used_count}"),

                TextColumn::make('expires_at')
                    ->label(__('Expires At'))
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->placeholder(__('Never')),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(__('Active only')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListDiscounts::route('/'),
            'create' => Pages\CreateDiscount::route('/create'),
            'edit' => Pages\EditDiscount::route('/{record}/edit'),
        ];
    }
}
