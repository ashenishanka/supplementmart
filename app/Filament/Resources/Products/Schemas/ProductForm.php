<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product details')
                    ->columns(2)
                    ->components([
                        TextInput::make('name')
                            ->helperText('The product name customers see in the store.')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug($state ?? '')))
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->helperText('The web address name for this product, e.g. gold-standard-whey. Filled in automatically from the name. Changing it later breaks old links.')
                            ->required()
                            ->unique(Product::class, 'slug', ignoreRecord: true),
                        TextInput::make('sku')
                            ->helperText('Your own unique stock code for this product, e.g. WHEY-1KG-CHOC.')
                            ->label('SKU')
                            ->required()
                            ->unique(Product::class, 'sku', ignoreRecord: true),
                        Select::make('category_id')
                            ->helperText('Where customers find this product in the shop.')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('brand_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload(),
                        Textarea::make('short_description')
                            ->helperText('One or two sentences shown near the price on the product page.')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
                Section::make('Pricing & inventory')
                    ->columns(2)
                    ->components([
                        TextInput::make('price')
                            ->helperText('The normal price, before any discount.')
                            ->label('Price (LKR)')
                            ->required()
                            ->numeric()
                            ->prefix('Rs.'),
                        TextInput::make('sale_price')
                            ->helperText('Optional. The discounted price customers pay. Must be lower than the price. Leave empty if not on sale.')
                            ->label('Sale price (LKR)')
                            ->numeric()
                            ->prefix('Rs.'),
                        TextInput::make('stock_quantity')
                            ->helperText('How many you have to sell. 0 shows as out of stock. If the product has variants, each variant has its own stock.')
                            ->label('Stock quantity')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->helperText('When OFF, customers cannot see this product.')
                            ->label('Active (visible in store)')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->helperText('When ON, the product can appear in the featured section of the home page.')
                            ->label('Featured product')
                            ->default(false),
                    ]),
                Section::make('SEO')
                    ->columns(2)
                    ->collapsed()
                    ->components([
                        TextInput::make('meta_title')
                            ->helperText('Optional. The title shown in Google results. Leave empty to use the product name.'),
                        TextInput::make('meta_description')
                            ->helperText('Optional. The short text shown under the title in Google. Leave empty to use the short description.'),
                    ]),
            ]);
    }
}
