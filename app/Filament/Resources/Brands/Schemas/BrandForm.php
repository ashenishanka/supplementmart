<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\Brand;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->helperText('The brand name customers see in the store.')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug($state ?? ''))),
                TextInput::make('slug')
                    ->helperText('The web address name for this brand, e.g. optimum-nutrition. Filled in automatically from the name. Changing it later breaks old links.')
                    ->required()
                    ->unique(Brand::class, 'slug', ignoreRecord: true),
                FileUpload::make('logo')
                    ->image()
                    ->directory('brands'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->helperText('When OFF, this brand is hidden from the shop filter. Its products stay visible.')
                    ->default(true),
            ]);
    }
}
