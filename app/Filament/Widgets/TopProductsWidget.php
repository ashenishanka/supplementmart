<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopProductsWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Top 10 Best-Selling Products (All Time)')
            ->query(
                OrderItem::query()
                    ->selectRaw('product_name, SUM(quantity) as units_sold, SUM(line_total) as revenue')
                    ->groupBy('product_name')
                    ->orderByDesc('units_sold')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('product_name')
                    ->label('Product')
                    ->searchable(),

                TextColumn::make('units_sold')
                    ->label('Units Sold')
                    ->sortable(),

                TextColumn::make('revenue')
                    ->label('Revenue')
                    ->formatStateUsing(fn ($state) => 'Rs. ' . number_format((float) $state, 2))
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
