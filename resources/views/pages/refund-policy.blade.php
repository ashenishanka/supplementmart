@php $refundDays = (int) setting('refund_days', 7); @endphp
<x-layouts.storefront
    title="Refund & Return Policy"
    description="{{ config('app.name') }}'s refund and return policy. Learn how to return products and get a refund or exchange."
    :canonical="route('refund-policy')"
>
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-14">

        <h1 class="text-3xl font-bold text-gray-900">Refund &amp; Return Policy</h1>
        <p class="mt-2 text-sm text-gray-400">Last updated: {{ now()->format('d F Y') }}</p>

        <div class="mt-8 space-y-8 text-gray-600 leading-relaxed">

            <section>
                <h2 class="text-lg font-semibold text-gray-900">1. Our Commitment</h2>
                <p class="mt-2">We want you to be completely satisfied with every purchase from {{ config('app.name') }}.
                If you are not happy with your order for any reason, please contact us within the timeframe
                described below and we will do our best to resolve the issue.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">2. Return Eligibility</h2>
                <p class="mt-2">You may return a product within <strong>{{ $refundDays }} days</strong> of delivery if:</p>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li>The product is <strong>sealed and unopened</strong> in its original packaging.</li>
                    <li>The product is <strong>damaged or defective</strong> upon arrival.</li>
                    <li>You received the <strong>wrong item</strong> due to a fulfilment error on our part.</li>
                </ul>
                <p class="mt-3">We cannot accept returns of opened, used, or partially consumed products due to
                health and safety regulations, unless the product is defective.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">3. Non-Returnable Items</h2>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li>Opened or used supplements</li>
                    <li>Products purchased on clearance or final sale</li>
                    <li>Items damaged due to misuse or improper storage after delivery</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">4. How to Initiate a Return</h2>
                <p class="mt-2">To request a return:</p>
                <ol class="mt-2 list-decimal list-inside space-y-2">
                    <li>Contact us within {{ $refundDays }} days of receiving your order via
                        @if (setting('whatsapp_number'))
                            <a href="https://wa.me/{{ setting('whatsapp_number') }}" class="text-emerald-600 hover:underline">WhatsApp</a> or
                        @endif
                        @if (setting('store_email'))
                            <a href="mailto:{{ setting('store_email') }}" class="text-emerald-600 hover:underline">{{ setting('store_email') }}</a>
                        @else
                            email
                        @endif
                        with your order number and photos of the item.
                    </li>
                    <li>Our team will review your request and respond within 1–2 business days.</li>
                    <li>If approved, we will arrange for collection or provide a return address.</li>
                    <li>Once we receive and inspect the returned item, we will process your refund or exchange.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">5. Refunds</h2>
                <p class="mt-2">Approved refunds will be processed within <strong>5–7 business days</strong> after we receive the returned product. Refunds are issued via the original payment method:</p>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li><strong>Bank Transfer orders:</strong> refunded to the same bank account.</li>
                    <li><strong>Cash on Delivery orders:</strong> refunded via bank transfer (you will need to provide your account details).</li>
                </ul>
                <p class="mt-3">Shipping costs are non-refundable unless the return is due to our error.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">6. Damaged or Wrong Items</h2>
                <p class="mt-2">If your order arrives damaged or you received the wrong item, please contact us
                <strong>within 48 hours of delivery</strong> with a photo of the item and packaging.
                We will arrange a replacement or full refund at no additional cost to you.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">7. Contact Us</h2>
                <p class="mt-2">For any questions about this policy, reach us at:</p>
                <ul class="mt-2 space-y-1">
                    @if (setting('store_phone'))
                        <li>Phone: <a href="tel:{{ setting('store_phone') }}" class="text-emerald-600 hover:underline">{{ setting('store_phone') }}</a></li>
                    @endif
                    @if (setting('store_email'))
                        <li>Email: <a href="mailto:{{ setting('store_email') }}" class="text-emerald-600 hover:underline">{{ setting('store_email') }}</a></li>
                    @endif
                    <li>Address: {{ setting('store_address', '220, Colombo Road, Mahamodara, Galle, Sri Lanka') }}</li>
                </ul>
            </section>

        </div>

    </div>
</x-layouts.storefront>
