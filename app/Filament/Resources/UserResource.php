<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return __('Clientele & Access');
    }

    public static function getModelLabel(): string
    {
        return __('Customer / User');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Customers & Users');
    }

    public static function getNavigationLabel(): string
    {
        return __('Customers & Users');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('Profile & Role Privileges'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('name')
                                ->label(__('Full Legal Name'))
                                ->required()
                                ->maxLength(255),

                            TextInput::make('email')
                                ->label(__('Gmail Address'))
                                ->email()
                                ->required()
                                ->maxLength(255)
                                ->unique(User::class, 'email', ignoreRecord: true),

                            TextInput::make('phone')
                                ->label(__('Phone Number')),
                        ]),

                        Grid::make(2)->schema([
                            Select::make('role')
                                ->label(__('Role'))
                                ->options([
                                    'customer' => __('Customer'),
                                    'admin' => __('Admin Curator'),
                                ])
                                ->required(),

                            TextInput::make('provider_type')
                                ->label(__('Auth Provider'))
                                ->placeholder(__('Standard Email / Google'))
                                ->disabled(),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Full Legal Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label(__('Gmail Address'))
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('role')
                    ->label(__('Role'))
                    ->badge()
                    ->color(fn (string $state): string => $state === 'admin' ? 'danger' : 'primary'),

                TextColumn::make('orders_count')
                    ->label(__('Orders Placed'))
                    ->counts('orders')
                    ->sortable(),

                IconColumn::make('email_verified_at')
                    ->label(__('Verified'))
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Joined'))
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label(__('Role'))
                    ->options([
                        'admin' => __('Administrators'),
                        'customer' => __('Customers'),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
