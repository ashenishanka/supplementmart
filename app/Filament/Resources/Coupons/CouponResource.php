<?php

namespace App\Filament\Resources\Coupons;

use App\Filament\Resources\Coupons\Pages\CreateCoupon;
use App\Filament\Resources\Coupons\Pages\EditCoupon;
use App\Filament\Resources\Coupons\Pages\ListCoupons;
use App\Models\Coupon;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static \UnitEnum|string|null $navigationGroup = 'Store';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')
                ->helperText('What customers type at checkout, e.g. SAVE10.')
                ->label('Coupon Code')
                ->required()
                ->maxLength(50)
                ->unique(ignoreRecord: true)
                ->extraInputAttributes(['style' => 'text-transform:uppercase'])
                ->afterStateUpdated(fn ($state, $set) => $set('code', strtoupper((string) $state)))
                ->live(debounce: 300)
                ->columnSpan(1),

            Select::make('type')
                ->helperText('Percentage takes a % off the order. Fixed takes a set amount in rupees off.')
                ->label('Discount Type')
                ->options([
                    'percentage' => 'Percentage (%)',
                    'fixed'      => 'Fixed Amount (LKR)',
                ])
                ->required()
                ->columnSpan(1),

            TextInput::make('value')
                ->helperText('Numbers only. For example, 10 means 10% off or Rs. 10 off, depending on the discount type.')
                ->label('Discount Value')
                ->numeric()
                ->required()
                ->minValue(0)
                ->step(0.01)
                ->columnSpan(1),

            TextInput::make('min_order_amount')
                ->helperText('The order must be at least this much to use the coupon.')
                ->label('Min. Order Amount (LKR)')
                ->numeric()
                ->nullable()
                ->minValue(0)
                ->step(0.01)
                ->placeholder('No minimum')
                ->columnSpan(1),

            TextInput::make('max_uses')
                ->helperText('Total number of times the coupon can be used, by all customers together.')
                ->label('Max Uses')
                ->numeric()
                ->nullable()
                ->integer()
                ->minValue(1)
                ->placeholder('Unlimited')
                ->columnSpan(1),

            DateTimePicker::make('expires_at')
                ->helperText('The coupon stops working after this date and time.')
                ->label('Expires At')
                ->nullable()
                ->placeholder('Never expires')
                ->columnSpan(1),

            Toggle::make('is_active')
                ->helperText('When OFF, customers cannot use this coupon.')
                ->label('Active')
                ->default(true)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'percentage' ? 'Percentage' : 'Fixed')
                    ->color(fn ($state) => $state === 'percentage' ? 'info' : 'warning'),

                TextColumn::make('value')
                    ->label('Value')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->type === 'percentage'
                            ? "{$state}%"
                            : 'Rs. ' . number_format((float) $state, 2)
                    ),

                TextColumn::make('min_order_amount')
                    ->label('Min Order')
                    ->formatStateUsing(fn ($state) => $state ? 'Rs. ' . number_format((float) $state, 2) : '—'),

                TextColumn::make('uses_count')
                    ->label('Uses')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->max_uses
                            ? "{$state} / {$record->max_uses}"
                            : (string) $state
                    ),

                TextColumn::make('expires_at')
                    ->label('Expires')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Never')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([EditAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCoupons::route('/'),
            'create' => CreateCoupon::route('/create'),
            'edit'   => EditCoupon::route('/{record}/edit'),
        ];
    }
}
