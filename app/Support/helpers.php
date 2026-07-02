<?php

use App\Models\Setting;
use App\Support\Cart;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('cart')) {
    function cart(): Cart
    {
        return app(Cart::class);
    }
}

if (! function_exists('payhere')) {
    /**
     * Returns the active PayHere credentials based on the current mode.
     * @return array{mode: string, merchant_id: string, merchant_secret: string, endpoint: string}
     */
    function payhere(): array
    {
        $mode = Setting::get('payhere_mode', 'sandbox');

        return [
            'mode'            => $mode,
            'merchant_id'     => Setting::get("payhere_{$mode}_merchant_id", ''),
            'merchant_secret' => Setting::get("payhere_{$mode}_merchant_secret", ''),
            'endpoint'        => $mode === 'live'
                ? 'https://www.payhere.lk/pay/checkout'
                : 'https://sandbox.payhere.lk/pay/checkout',
        ];
    }
}

if (! function_exists('money')) {
    function money(mixed $amount): string
    {
        return 'Rs. '.number_format((float) $amount, 2);
    }
}
