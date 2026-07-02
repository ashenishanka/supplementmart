<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>We're preparing your order – {{ $order->order_number }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#111827;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:32px 16px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">

      {{-- Header --}}
      <tr>
        <td style="background:#059669;border-radius:8px 8px 0 0;padding:32px 40px;text-align:center;">
          <p style="margin:0;font-size:22px;font-weight:700;color:#ffffff;letter-spacing:0.5px;">{{ config('app.name') }}</p>
          <p style="margin:8px 0 0;font-size:13px;color:#a7f3d0;">{{ setting('address', 'Sri Lanka') }}</p>
        </td>
      </tr>

      {{-- Body --}}
      <tr>
        <td style="background:#ffffff;padding:40px;">

          <p style="margin:0 0 8px;font-size:24px;font-weight:700;color:#111827;">We're on it! 🛠️</p>
          <p style="margin:0 0 24px;font-size:15px;color:#6b7280;">
            Hi {{ $order->customer_name }}, great news — we've received your order and our team is now preparing it for dispatch.
          </p>

          {{-- Status timeline --}}
          <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px;">
            <tr>
              <td align="center" style="padding:0 8px;">
                <div style="width:32px;height:32px;background:#059669;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:14px;font-weight:700;">✓</div>
                <p style="margin:6px 0 0;font-size:11px;color:#059669;font-weight:600;">Order Placed</p>
              </td>
              <td style="border-top:2px solid #059669;vertical-align:middle;"></td>
              <td align="center" style="padding:0 8px;">
                <div style="width:32px;height:32px;background:#059669;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:14px;font-weight:700;">✓</div>
                <p style="margin:6px 0 0;font-size:11px;color:#059669;font-weight:600;">Processing</p>
              </td>
              <td style="border-top:2px dashed #d1d5db;vertical-align:middle;"></td>
              <td align="center" style="padding:0 8px;">
                <div style="width:32px;height:32px;background:#e5e7eb;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#9ca3af;font-size:14px;font-weight:700;">3</div>
                <p style="margin:6px 0 0;font-size:11px;color:#9ca3af;">Shipped</p>
              </td>
              <td style="border-top:2px dashed #d1d5db;vertical-align:middle;"></td>
              <td align="center" style="padding:0 8px;">
                <div style="width:32px;height:32px;background:#e5e7eb;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#9ca3af;font-size:14px;font-weight:700;">4</div>
                <p style="margin:6px 0 0;font-size:11px;color:#9ca3af;">Delivered</p>
              </td>
            </tr>
          </table>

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
                @else PayHere @endif
              </td>
            </tr>
          </table>

          {{-- Bank transfer reminder --}}
          @if ($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:6px;padding:16px;margin-bottom:24px;">
            <tr><td style="font-size:13px;color:#047857;">
              <strong>Reminder:</strong> please transfer <strong>{{ money($order->total) }}</strong> to
              <strong>{{ setting('bank_name', 'our bank account') }}</strong>
              ({{ setting('bank_account_number', '-') }}) using order number <strong>{{ $order->order_number }}</strong> as the reference.
            </td></tr>
          </table>
          @endif

          <p style="margin:0;font-size:14px;color:#6b7280;">
            We'll send you another email as soon as your order ships. If you have any questions, contact us at
            <a href="mailto:{{ setting('contact_email', config('mail.from.address')) }}" style="color:#059669;text-decoration:none;">{{ setting('contact_email', config('mail.from.address')) }}</a>
            @if (setting('store_phone')) or call <strong>{{ setting('store_phone') }}</strong>@endif.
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
