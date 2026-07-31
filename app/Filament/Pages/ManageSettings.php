<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.manage-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    /** @var array<string, mixed> */
    public ?array $data = [];

    // Form field name → settings key (only needed when they differ)
    private const KEY_MAP = [
        'store_whatsapp' => 'whatsapp_number',
    ];

    public function mount(): void
    {
        $this->form->fill([
            // Site mode
            'maintenance_mode' => (bool) Setting::get('maintenance_mode', false),

            // Store info
            'store_name'    => Setting::get('store_name', config('app.name')),
            'store_phone'   => Setting::get('store_phone'),
            'store_whatsapp' => Setting::get('whatsapp_number'),
            'store_email'   => Setting::get('store_email'),
            'store_address' => Setting::get('store_address'),

            // Bank transfer
            'bank_name'           => Setting::get('bank_name'),
            'bank_account_name'   => Setting::get('bank_account_name'),
            'bank_account_number' => Setting::get('bank_account_number'),
            'bank_branch'         => Setting::get('bank_branch'),

            // Shipping
            'shipping_fee'           => Setting::get('shipping_fee', '0'),
            'free_shipping_threshold' => Setting::get('free_shipping_threshold'),

            // PayHere
            'payhere_mode'                    => Setting::get('payhere_mode', 'sandbox'),
            'payhere_sandbox_merchant_id'     => Setting::get('payhere_sandbox_merchant_id'),
            'payhere_sandbox_merchant_secret' => Setting::get('payhere_sandbox_merchant_secret'),
            'payhere_live_merchant_id'        => Setting::get('payhere_live_merchant_id'),
            'payhere_live_merchant_secret'    => Setting::get('payhere_live_merchant_secret'),

            // Shop
            'show_brand_filter' => (bool) Setting::get('show_brand_filter', true),

            // Page content
            'about_tagline'    => Setting::get('about_tagline'),
            'about_story'      => Setting::get('about_story'),
            'business_hours'   => Setting::get('business_hours'),
            'refund_days'      => Setting::get('refund_days', '7'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Site mode')
                    ->description('When maintenance mode is ON, visitors see a "We\'ll be back soon" page. Admins can still browse the full site normally.')
                    ->components([
                        Toggle::make('maintenance_mode')
                            ->label('Maintenance mode')
                            ->helperText('Turn ON while updating the site. Turn OFF when ready to go live.')
                            ->onColor('danger')
                            ->offColor('success'),
                    ]),

                Section::make('Store information')
                    ->columns(2)
                    ->components([
                        TextInput::make('store_name')
                            ->label('Store name')
                            ->required(),
                        TextInput::make('store_phone')
                            ->label('Contact phone')
                            ->tel(),
                        TextInput::make('store_whatsapp')
                            ->label('WhatsApp number')
                            ->helperText('International format without +, e.g. 94771234567')
                            ->tel(),
                        TextInput::make('store_email')
                            ->label('Contact email')
                            ->email(),
                        Textarea::make('store_address')
                            ->label('Store address')
                            ->columnSpanFull(),
                    ]),

                Section::make('Bank transfer details')
                    ->description('Shown to customers who choose Bank Transfer at checkout.')
                    ->columns(2)
                    ->components([
                        TextInput::make('bank_name'),
                        TextInput::make('bank_account_name')->label('Account name'),
                        TextInput::make('bank_account_number')->label('Account number'),
                        TextInput::make('bank_branch')->label('Branch'),
                    ]),

                Section::make('Shipping')
                    ->columns(2)
                    ->components([
                        TextInput::make('shipping_fee')
                            ->label('Shipping fee (LKR)')
                            ->numeric()
                            ->prefix('Rs.')
                            ->required(),
                        TextInput::make('free_shipping_threshold')
                            ->label('Free shipping over (LKR)')
                            ->numeric()
                            ->prefix('Rs.'),
                    ]),

                Section::make('PayHere payment gateway')
                    ->description('Get credentials from payhere.lk → Login → Domains & Credentials. Sandbox and Live accounts have separate IDs and secrets.')
                    ->columns(2)
                    ->components([
                        Select::make('payhere_mode')
                            ->label('Active mode')
                            ->options(['sandbox' => 'Sandbox (testing — no real money)', 'live' => 'Live (real payments)'])
                            ->required()
                            ->columnSpanFull()
                            ->helperText('Switch to Live only when you are ready to accept real payments.'),

                        TextInput::make('payhere_sandbox_merchant_id')
                            ->label('Sandbox — Merchant ID')
                            ->helperText('From sandbox.payhere.lk'),
                        TextInput::make('payhere_sandbox_merchant_secret')
                            ->label('Sandbox — Merchant Secret')
                            ->password()
                            ->revealable()
                            ->helperText('From sandbox.payhere.lk'),

                        TextInput::make('payhere_live_merchant_id')
                            ->label('Live — Merchant ID')
                            ->helperText('From payhere.lk'),
                        TextInput::make('payhere_live_merchant_secret')
                            ->label('Live — Merchant Secret')
                            ->password()
                            ->revealable()
                            ->helperText('From payhere.lk'),
                    ]),

                Section::make('Shop')
                    ->description('Control which filters are shown on the shop page.')
                    ->components([
                        Toggle::make('show_brand_filter')
                            ->label('Show brand filter')
                            ->helperText('When OFF, the Brands filter sidebar is hidden from the shop page.'),
                    ]),

                Section::make('Page content')
                    ->description('Text shown on the About, Contact, and Refund Policy pages.')
                    ->components([
                        TextInput::make('about_tagline')
                            ->label('About page — tagline')
                            ->placeholder("Sri Lanka's trusted source for premium gym & sports nutrition")
                            ->columnSpanFull(),
                        Textarea::make('about_story')
                            ->label('About page — our story')
                            ->helperText('Each paragraph on a new line. Leave blank to use the default text.')
                            ->rows(6)
                            ->columnSpanFull(),
                        Textarea::make('business_hours')
                            ->label('Business hours (shown on Contact page)')
                            ->placeholder("Monday – Saturday: 8:00 AM – 7:00 PM\nSunday: 9:00 AM – 5:00 PM")
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('refund_days')
                            ->label('Return window (days)')
                            ->helperText('Number of days customers have to request a return.')
                            ->numeric()
                            ->suffix('days'),
                    ]),
            ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::set(self::KEY_MAP[$key] ?? $key, $value);
        }

        Notification::make()->title('Settings saved')->success()->send();
    }
}
