<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redirecting to PayHere…</title>
    <style>
        body { font-family: sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f0fdf4; margin: 0; }
        .box { text-align: center; }
        .spinner { width: 40px; height: 40px; border: 4px solid #d1fae5; border-top-color: #059669; border-radius: 50%; animation: spin 0.8s linear infinite; margin: 0 auto 1rem; }
        @keyframes spin { to { transform: rotate(360deg); } }
        p { color: #6b7280; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="box">
        <div class="spinner"></div>
        <p>Redirecting you to PayHere to complete your payment…</p>
    </div>

    <form id="payhere-form" method="POST" action="{{ $ph['endpoint'] }}">
        <input type="hidden" name="merchant_id"   value="{{ $ph['merchant_id'] }}">
        <input type="hidden" name="return_url"     value="{{ route('payhere.return', $order->order_number) }}">
        <input type="hidden" name="cancel_url"     value="{{ route('payhere.cancel') }}">
        <input type="hidden" name="notify_url"     value="{{ route('payhere.notify') }}">
        <input type="hidden" name="order_id"       value="{{ $order->order_number }}">
        <input type="hidden" name="items"          value="{{ $order->items->pluck('product_name')->implode(', ') }}">
        <input type="hidden" name="currency"       value="LKR">
        <input type="hidden" name="amount"         value="{{ number_format((float) $order->total, 2, '.', '') }}">
        <input type="hidden" name="first_name"     value="{{ explode(' ', $order->customer_name, 2)[0] }}">
        <input type="hidden" name="last_name"      value="{{ explode(' ', $order->customer_name, 2)[1] ?? '' }}">
        <input type="hidden" name="email"          value="{{ $order->customer_email }}">
        <input type="hidden" name="phone"          value="{{ $order->customer_phone }}">
        <input type="hidden" name="address"        value="{{ $order->shipping_address['address_line1'] ?? '' }}">
        <input type="hidden" name="city"           value="{{ $order->shipping_address['city'] ?? '' }}">
        <input type="hidden" name="country"        value="Sri Lanka">
        <input type="hidden" name="hash"           value="{{ $hash }}">
    </form>

    <script>document.getElementById('payhere-form').submit();</script>
</body>
</html>
