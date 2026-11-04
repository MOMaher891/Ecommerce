<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Services\EgyptianLocations;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('Shop Catalog');
    }

    public static function getModelLabel(): string
    {
        return __('Product');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Products');
    }

    public static function getNavigationLabel(): string
    {
        return __('Products');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('General Information'))
                    ->description(__('Primary garment information, SKU, and category classification.'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('name')
                                ->label(__('Product Name'))
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                    if ($operation === 'create') {
                                        $set('slug', Str::slug($state));
                                    }
                                }),

                            TextInput::make('slug')
                                ->label(__('Slug'))
                                ->required()
                                ->maxLength(255)
                                ->unique(Product::class, 'slug', ignoreRecord: true),

                            TextInput::make('sku')
                                ->label(__('SKU Code'))
                                ->required()
                                ->unique(Product::class, 'sku', ignoreRecord: true)
                                ->default(fn () => 'ATELIER-'.strtoupper(Str::random(6))),
                        ]),

                        Grid::make(4)->schema([
                            Select::make('category_id')
                                ->label(__('Category'))
                                ->relationship('category', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            TextInput::make('price')
                                ->label(__('Price'))
                                ->numeric()
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->required(),

                            TextInput::make('compare_at_price')
                                ->label(__('Compare At Price (Discount)'))
                                ->numeric()
                                ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                ->helperText(__('Original retail price for showing discount percentage.')),

                            TextInput::make('stock_quantity')
                                ->label(__('Stock Quantity'))
                                ->numeric()
                                ->default(0)
                                ->required(),
                        ]),

                        Grid::make(2)->schema([
                            Toggle::make('is_active')
                                ->label(__('Published & Visible in Storefront'))
                                ->default(true),

                            Toggle::make('featured')
                                ->label(__('Featured in Spotlight / Hero'))
                                ->default(false),
                        ]),

                        RichEditor::make('description')
                            ->label(__('Garment Description & Fabric Details'))
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'bulletList',
                                'italic',
                                'orderedList',
                                'redo',
                                'undo',
                            ]),
                    ]),

                Section::make(__('Product Imagery'))
                    ->description(__('Multi-image gallery with sort order and primary cover selection.'))
                    ->schema([
                        Repeater::make('images')
                            ->relationship('images')
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label(__('Product Image'))
                                    ->image()
                                    ->disk('public')
                                    ->directory('products')
                                    ->visibility('public')
                                    ->imageEditor()
                                    ->openable()
                                    ->downloadable()
                                    ->maxSize(10240)
                                    ->columnSpan(2)
                                    ->required()
                                    ->helperText(__('Upload an image from your device (JPG, PNG, WebP) up to 10MB.')),

                                Toggle::make('is_primary')
                                    ->label(__('Primary Cover Image'))
                                    ->inline(false)
                                    ->default(false),

                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0)
                                    ->label(__('Sort Order')),
                            ])
                            ->columns(4)
                            ->reorderable('sort_order')
                            ->defaultItems(1)
                            ->addActionLabel(__('Add Gallery Image')),
                    ]),

                Section::make(__('Clothing Variants'))
                    ->description(__('Sizes, tailored colorways, variant SKUs, and specific stock allocations.'))
                    ->schema([
                        Repeater::make('variants')
                            ->relationship('variants')
                            ->schema([
                                Select::make('size')
                                    ->label(__('Size'))
                                    ->options([
                                        'XS' => 'XS',
                                        'S' => 'S',
                                        'M' => 'M',
                                        'L' => 'L',
                                        'XL' => 'XL',
                                        'XXL' => 'XXL',
                                    ])
                                    ->required(),

                                TextInput::make('color_name')
                                    ->label(__('Colorway Name'))
                                    ->placeholder('e.g. Noir, Slate, Ivory')
                                    ->required(),

                                ColorPicker::make('color_hex')
                                    ->label(__('Color Swatch')),

                                TextInput::make('sku')
                                    ->label(__('Variant SKU'))
                                    ->placeholder('e.g. SL-OVR-M-BLK'),

                                TextInput::make('stock_quantity')
                                    ->label(__('Stock Quantity'))
                                    ->numeric()
                                    ->default(10)
                                    ->required(),

                                TextInput::make('additional_price')
                                    ->label(__('Additional Price'))
                                    ->numeric()
                                    ->prefix(fn () => app()->getLocale() === 'ar' ? 'ج.م ' : 'EGP ')
                                    ->default(0.00),
                            ])
                            ->columns(6)
                            ->defaultItems(2)
                            ->addActionLabel(__('Add Variant (Size/Color)')),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('primaryImage.image_path')
                    ->label(__('Thumbnail'))
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl('https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=150&q=80'),

                TextColumn::make('name')
                    ->label(__('Product Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('sku')
                    ->label(__('SKU'))
                    ->searchable()
                    ->sortable()
                    ->color('gray'),

                TextColumn::make('category.name')
                    ->label(__('Category'))
                    ->sortable()
                    ->badge(),

                TextColumn::make('price')
                    ->label(__('Price'))
                    ->formatStateUsing(fn ($state) => EgyptianLocations::currency((float) $state))
                    ->sortable(),

                TextColumn::make('compare_at_price')
                    ->label(__('Old Price'))
                    ->formatStateUsing(fn ($state) => $state ? EgyptianLocations::currency((float) $state) : '-')
                    ->color('gray'),

                TextColumn::make('stock_quantity')
                    ->label(__('Stock'))
                    ->sortable()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    }),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->sortable(),

                IconColumn::make('featured')
                    ->label(__('Featured'))
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label(__('Category'))
                    ->relationship('category', 'name'),

                TernaryFilter::make('is_active')
                    ->label(__('Active status')),

                TernaryFilter::make('featured')
                    ->label(__('Featured in Spotlight')),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
