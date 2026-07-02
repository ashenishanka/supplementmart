<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Mail\OrderProcessingMail;
use App\Mail\OrderShippedMail;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Mail;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('mark_processing')
                ->label('Mark as Processing')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn (): bool => $this->record->status === 'pending')
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->record->update(['status' => 'processing']);
                    try {
                        Mail::to($this->record->customer_email)
                            ->send(new OrderProcessingMail($this->record->load('items')));
                    } catch (\Throwable) {
                        // Email failure must not block status update
                    }
                    Notification::make()->title('Order marked as Processing. Customer notified.')->success()->send();
                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Action::make('mark_shipped')
                ->label('Mark as Shipped')
                ->icon('heroicon-o-truck')
                ->color('info')
                ->visible(fn (): bool => $this->record->status === 'processing')
                ->requiresConfirmation()
                ->modalDescription('This will mark the order as shipped and send a shipping notification email to the customer.')
                ->action(function (): void {
                    $this->record->update(['status' => 'shipped']);
                    try {
                        Mail::to($this->record->customer_email)
                            ->send(new OrderShippedMail($this->record->load('items')));
                    } catch (\Throwable) {
                        // Email failure should not block status update
                    }
                    Notification::make()->title('Order marked as Shipped. Customer notified.')->success()->send();
                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Action::make('mark_delivered')
                ->label('Mark as Delivered')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->visible(fn (): bool => $this->record->status === 'shipped')
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->record->update([
                        'status' => 'delivered',
                        'payment_status' => $this->record->payment_method === 'cod' ? 'paid' : $this->record->payment_status,
                    ]);
                    Notification::make()->title('Order marked as Delivered.')->success()->send();
                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Action::make('mark_paid')
                ->label('Mark as Paid')
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->visible(fn (): bool => $this->record->payment_status === 'pending' && $this->record->payment_method === 'bank_transfer')
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->record->update(['payment_status' => 'paid']);
                    Notification::make()->title('Payment marked as received.')->success()->send();
                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Action::make('cancel')
                ->label('Cancel Order')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn (): bool => ! in_array($this->record->status, ['delivered', 'cancelled']))
                ->requiresConfirmation()
                ->modalDescription('This will cancel the order. This action cannot be undone.')
                ->action(function (): void {
                    $this->record->update(['status' => 'cancelled']);
                    Notification::make()->title('Order cancelled.')->warning()->send();
                    $this->redirect($this->getResource()::getUrl('view', ['record' => $this->record]));
                }),

            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->components([
                        Section::make('Order')
                            ->columnSpan(1)
                            ->components([
                                TextEntry::make('order_number')->label('Order #'),
                                TextEntry::make('status')->badge()
                                    ->color(fn (string $state) => match ($state) {
                                        'delivered' => 'success',
                                        'processing', 'shipped' => 'info',
                                        'cancelled' => 'danger',
                                        default => 'warning',
                                    }),
                                TextEntry::make('payment_method')
                                    ->formatStateUsing(fn (string $state) => match ($state) {
                                        'cod' => 'Cash on Delivery',
                                        'bank_transfer' => 'Bank Transfer',
                                        'payhere' => 'PayHere',
                                        default => $state,
                                    }),
                                TextEntry::make('payment_status')->badge()
                                    ->color(fn (string $state) => match ($state) {
                                        'paid' => 'success',
                                        'pending' => 'warning',
                                        'failed', 'refunded' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('created_at')->label('Placed at')->dateTime(),
                            ]),
                        Section::make('Customer')
                            ->columnSpan(1)
                            ->components([
                                TextEntry::make('customer_name')->label('Name'),
                                TextEntry::make('customer_email')->label('Email'),
                                TextEntry::make('customer_phone')->label('Phone'),
                                TextEntry::make('user.name')->label('Account')->placeholder('Guest'),
                            ]),
                        Section::make('Shipping address')
                            ->columnSpan(1)
                            ->components([
                                TextEntry::make('shipping_address.recipient_name')->label('Recipient'),
                                TextEntry::make('shipping_address.phone')->label('Phone'),
                                TextEntry::make('shipping_address.address_line1')->label('Address line 1'),
                                TextEntry::make('shipping_address.address_line2')->label('Address line 2')->placeholder('—'),
                                TextEntry::make('shipping_address.city')->label('City'),
                                TextEntry::make('shipping_address.district')->label('District'),
                                TextEntry::make('shipping_address.postal_code')->label('Postal code')->placeholder('—'),
                            ]),
                    ]),
                Section::make('Totals')
                    ->columns(3)
                    ->components([
                        TextEntry::make('subtotal')->money('LKR'),
                        TextEntry::make('shipping_fee')->label('Shipping')->money('LKR'),
                        TextEntry::make('total')->money('LKR'),
                    ]),
                Section::make('Notes')
                    ->visible(fn ($record) => filled($record->notes))
                    ->components([
                        TextEntry::make('notes')->hiddenLabel(),
                    ]),
            ]);
    }
}
