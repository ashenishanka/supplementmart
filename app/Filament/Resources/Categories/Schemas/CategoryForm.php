<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->helperText('The category name customers see in the store.')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug($state ?? ''))),
                TextInput::make('slug')
                    ->helperText('The web address name for this category, e.g. whey-protein. Filled in automatically from the name. Changing it later breaks old links.')
                    ->required()
                    ->unique(Category::class, 'slug', ignoreRecord: true),
                Select::make('parent_id')
                    ->helperText('Optional. Choose one to make this a sub-category. Leave empty for a main category.')
                    ->label('Parent category')
                    ->relationship(
                        name: 'parent',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query, ?Category $record) => $record
                            ? $query->whereKeyNot($record->getKey())
                            : $query,
                    )
                    ->searchable()
                    ->preload(),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->directory('categories'),
                Toggle::make('is_active')
                    ->helperText('When OFF, this category is hidden from store menus. Its products stay visible.')
                    ->default(true),
                TextInput::make('sort_order')
                    ->helperText('Lower numbers show first, e.g. 0 appears before 1.')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
