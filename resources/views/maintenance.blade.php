<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Under Maintenance – {{ config('app.name') }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f0fdf4;
            color: #111827;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
        }
        .logo { font-size: 1.5rem; font-weight: 700; color: #059669; letter-spacing: -0.5px; margin-bottom: 2rem; }
        .icon { width: 72px; height: 72px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
        h1 { font-size: 1.75rem; font-weight: 700; color: #111827; }
        p { margin-top: 0.75rem; font-size: 1rem; color: #6b7280; max-width: 400px; line-height: 1.6; }
        .contact { margin-top: 2rem; font-size: 0.875rem; color: #6b7280; }
        .contact a { color: #059669; text-decoration: none; }
        .contact a:hover { text-decoration: underline; }
        .badge { display: inline-block; margin-top: 1.5rem; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.875rem; border-radius: 9999px; }
    </style>
</head>
<body>
    <div class="logo">{{ config('app.name') }}</div>

    <div class="icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#059669">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
        </svg>
    </div>

    <h1>We'll be back soon</h1>
    <p>{{ config('app.name') }} is currently undergoing maintenance. We're working hard to improve your experience and will be back online shortly.</p>

    <span class="badge">Under Maintenance</span>

    @if (setting('store_phone') || setting('store_email'))
    <div class="contact">
        <p>Need help in the meantime?</p>
        @if (setting('store_phone'))
            <p style="margin-top:0.25rem">Call us: <a href="tel:{{ setting('store_phone') }}">{{ setting('store_phone') }}</a></p>
        @endif
        @if (setting('whatsapp_number'))
            <p style="margin-top:0.25rem"><a href="https://wa.me/{{ setting('whatsapp_number') }}">Chat on WhatsApp</a></p>
        @endif
        @if (setting('store_email'))
            <p style="margin-top:0.25rem">Email: <a href="mailto:{{ setting('store_email') }}">{{ setting('store_email') }}</a></p>
        @endif
    </div>
    @endif
</body>
</html>
