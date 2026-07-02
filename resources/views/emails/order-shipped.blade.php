<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Your Order Has Been Shipped – {{ $order->order_number }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#111827;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:32px 16px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">

      {{-- Header --}}
      <tr>
        <td style="background:#059669;border-radius:8px 8px 0 0;padding:32px 40px;text-align:center;">
          <p style="margin:0;font-size:22px;font-weight:700;color:#ffffff;letter-spacing:0.5px;">
            {{ config('app.name') }}
          </p>
          <p style="margin:8px 0 0;font-size:13px;color:#a7f3d0;">
            {{ setting('address', 'Sri Lanka') }}
          </p>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="background:#ffffff;padding:40px;">

          <p style="margin:0 0 8px;font-size:24px;font-weight:700;color:#111827;">Your order is on its way! 🚚</p>
          <p style="margin:0 0 24px;font-size:15px;color:#6b7280;">
            Hi {{ $order->customer_name }}, great news — your order <strong>{{ $order->order_number }}</strong> has been shipped and is heading to you.
          </p>

          {{-- Order meta --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border-radius:6px;padding:16px;margin-bottom:28px;">
            <tr>
              <td style="padding:4px 0;font-size:13px;color:#6b7280;width:50%;">Order number</td>
              <td style="padding:4px 0;font-size:13px;font-weight:600;color:#111827;">{{ $order->order_number }}</td>
            </tr>
            <tr>
              <td style="padding:4px 0;font-size:13px;color:#6b7280;">Order total</td>
              <td style="padding:4px 0;font-size:13px;font-weight:600;color:#059669;">{{ money($order->total) }}</td>
            </tr>
            <tr>
              <td style="padding:4px 0;font-size:13px;color:#6b7280;">Payment</td>
              <td style="padding:4px 0;font-size:13px;color:#111827;">
                @if ($order->payment_method === 'cod') Cash on Delivery
                @elseif ($order->payment_method === 'bank_transfer') Bank Transfer
                @else PayHere
                @endif
              </td>
            </tr>
          </table>

          {{-- Items --}}
          <p style="margin:0 0 12px;font-size:14px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:0.5px;">Items in This Shipment</p>
          <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:24px;">
            <tr style="background:#f3f4f6;">
              <th style="text-align:left;padding:8px 12px;font-size:12px;color:#6b7280;font-weight:600;border-bottom:1px solid #e5e7eb;">Product</th>
              <th style="text-align:center;padding:8px 12px;font-size:12px;color:#6b7280;font-weight:600;border-bottom:1px solid #e5e7eb;">Qty</th>
            </tr>
            @foreach ($order->items as $item)
            <tr>
              <td style="padding:10px 12px;font-size:14px;color:#111827;border-bottom:1px solid #f3f4f6;">
                {{ $item->product_name }}
                @if ($item->variant_name)
                  <span style="display:block;font-size:12px;color:#9ca3af;">{{ $item->variant_name }}</span>
                @endif
              </td>
              <td style="padding:10px 12px;font-size:14px;color:#111827;text-align:center;border-bottom:1px solid #f3f4f6;">{{ $item->quantity }}</td>
            </tr>
            @endforeach
          </table>

          {{-- Shipping address --}}
          <p style="margin:0 0 8px;font-size:14px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:0.5px;">Delivering To</p>
          <p style="margin:0 0 24px;font-size:14px;color:#4b5563;line-height:1.8;">
            {{ $order->shipping_address['recipient_name'] ?? $order->customer_name }}<br>
            {{ $order->shipping_address['address_line1'] ?? '' }}<br>
            @if (!empty($order->shipping_address['address_line2']))
              {{ $order->shipping_address['address_line2'] }}<br>
            @endif
            {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['district'] ?? '' }}<br>
            {{ $order->shipping_address['phone'] ?? $order->customer_phone }}
          </p>

          @if ($order->payment_method === 'cod')
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:6px;padding:16px;margin-bottom:24px;">
            <tr><td style="font-size:13px;color:#047857;">
              Reminder: please have <strong>{{ money($order->total) }}</strong> ready in cash for our delivery rider.
            </td></tr>
          </table>
          @endif

          <p style="margin:0;font-size:14px;color:#6b7280;">
            Questions? Contact us at
            <a href="mailto:{{ setting('contact_email', config('mail.from.address')) }}" style="color:#059669;text-decoration:none;">{{ setting('contact_email', config('mail.from.address')) }}</a>
            or call <strong>{{ setting('phone', '') }}</strong>.
          </p>

        </td>
      </tr>

      {{-- Footer --}}
      <tr>
        <td style="background:#f9fafb;border-top:1px solid #e5e7eb;border-radius:0 0 8px 8px;padding:24px 40px;text-align:center;">
          <p style="margin:0;font-size:12px;color:#9ca3af;">
            &copy; {{ date('Y') }} {{ config('app.name') }} &middot; {{ setting('address', 'Sri Lanka') }}
          </p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>

</body>
</html>
