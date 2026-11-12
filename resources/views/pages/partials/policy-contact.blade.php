<ul class="mt-2 space-y-1">
    <li>Business: <strong>{{ setting('store_name', config('app.name')) }}</strong></li>
    @if (setting('store_phone'))
        <li>Phone: <a href="tel:{{ setting('store_phone') }}" class="text-emerald-600 hover:underline">{{ setting('store_phone') }}</a></li>
    @endif
    @if (setting('whatsapp_number'))
        <li>WhatsApp: <a href="https://wa.me/{{ setting('whatsapp_number') }}" target="_blank" rel="noopener" class="text-emerald-600 hover:underline">{{ setting('whatsapp_number') }}</a></li>
    @endif
    @if (setting('store_email'))
        <li>Email: <a href="mailto:{{ setting('store_email') }}" class="text-emerald-600 hover:underline">{{ setting('store_email') }}</a></li>
    @endif
    <li>Address: {{ setting('store_address', 'Sri Lanka') }}</li>
</ul>
