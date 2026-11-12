@php
    $store       = setting('store_name', config('app.name'));
    $shippingFee = (float) setting('shipping_fee', 0);
    $freeOver    = setting('free_shipping_threshold');
@endphp
<x-layouts.storefront
    title="Terms & Conditions"
    description="The terms and conditions for buying from {{ config('app.name') }}, covering orders, pricing, payment, delivery and returns."
    :canonical="route('terms')"
>
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-14">

        <h1 class="text-3xl font-bold text-gray-900">Terms &amp; Conditions</h1>
        <p class="mt-2 text-sm text-gray-400">Last updated: 12 November 2026</p>

        <div class="mt-8 space-y-8 text-gray-600 leading-relaxed">

            <section>
                <h2 class="text-lg font-semibold text-gray-900">1. About These Terms</h2>
                <p class="mt-2">These Terms &amp; Conditions apply to your use of the website {{ preg_replace('#^https?://#', '', url('/')) }}
                and to every purchase you make from {{ $store }} ("we", "us", "our"). By using the website or placing an order,
                you agree to these terms, our <a href="{{ route('privacy-policy') }}" class="text-emerald-600 hover:underline">Privacy Policy</a>
                and our <a href="{{ route('refund-policy') }}" class="text-emerald-600 hover:underline">Refund &amp; Return Policy</a>.
                If you do not agree, please do not use the website.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">2. Eligibility and Accounts</h2>
                <p class="mt-2">You must be at least 18 years old, or have the consent of a parent or guardian, to place an order.
                You can check out as a guest or create an account. If you create an account, you are responsible for keeping your
                password safe and for all activity under your account. Please give accurate contact and delivery details.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">3. Products</h2>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li>We sell genuine sports nutrition products, supplements and fitness accessories. Product images are for illustration, and packaging may vary from the image shown.</li>
                    <li>Product descriptions and nutritional information come from the manufacturer. Always read the label before use.</li>
                    <li>Our products are food supplements and are <strong>not intended to diagnose, treat, cure or prevent any disease</strong>.
                        Consult a doctor before use if you are pregnant, nursing, under 18, taking medication or have a medical condition.
                        Do not exceed the recommended dose.</li>
                    <li>All products are subject to availability. If an item you ordered is out of stock, we will contact you to offer a replacement or a full refund.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">4. Pricing</h2>
                <p class="mt-2">All prices are shown in <strong>Sri Lankan Rupees (LKR)</strong> and include any applicable taxes.
                Delivery charges are shown separately at checkout. We may change prices at any time, but the price you pay is the price
                shown when you placed your order. If a product is listed at an obviously wrong price because of an error, we may cancel
                the order and give you a full refund.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">5. Orders</h2>
                <p class="mt-2">When you place an order you will receive an order number and a confirmation. Your order is an offer to buy,
                and a contract is formed once we confirm and dispatch it. We may refuse or cancel an order, for example if a product is
                unavailable, the delivery details cannot be verified, or we suspect fraud. If we cancel an order you have already paid for,
                we will refund you in full.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">6. Payment</h2>
                <p class="mt-2">We accept the following payment methods:</p>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li><strong>Credit and debit cards and online banking</strong> (Visa, Mastercard and other methods offered by PayHere). Online payments are processed securely by PayHere, and we do not store your card details.</li>
                    <li><strong>Bank transfer.</strong> We will send our bank details after you place your order. Your order is processed once the payment is received.</li>
                    <li><strong>Cash on delivery.</strong> You pay the courier in cash when your order arrives.</li>
                </ul>
                <p class="mt-3">Card payments are charged in LKR. Your bank may apply its own fees for some cards.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">7. Delivery</h2>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li>We deliver to all 25 districts in Sri Lanka. We do not currently ship outside Sri Lanka.</li>
                    <li>Orders are usually delivered within <strong>2–5 working days</strong> after confirmation. Remote areas, public holidays and courier delays can make delivery take longer.</li>
                    <li>
                        Delivery charge:
                        @if ($shippingFee > 0 && $freeOver)
                            {{ money($shippingFee) }} per order, and free for orders over {{ money($freeOver) }}.
                        @elseif ($shippingFee > 0)
                            {{ money($shippingFee) }} per order.
                        @else
                            free.
                        @endif
                        The final charge is always shown at checkout before you pay.
                    </li>
                    <li>Please check your order when it arrives. Report any damaged, missing or wrong items within 48 hours, as described in our Refund &amp; Return Policy.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">8. Cancellations, Returns and Refunds</h2>
                <p class="mt-2">You may cancel an order free of charge before it is dispatched by contacting us. Returns and refunds,
                including refunds for card payments, are handled under our
                <a href="{{ route('refund-policy') }}" class="text-emerald-600 hover:underline">Refund &amp; Return Policy</a>.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">9. Coupons and Promotions</h2>
                <p class="mt-2">Coupon codes and promotions are subject to their stated conditions and expiry dates, cannot be exchanged
                for cash, and cannot be combined unless stated otherwise. We may withdraw a promotion at any time.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">10. Use of the Website</h2>
                <p class="mt-2">You agree not to misuse the website. This includes attempting unauthorised access, interfering with its
                operation, posting false or abusive reviews, or using it for fraud. All content on the website, including text, logos
                and images, belongs to us or our suppliers and may not be copied without permission. Product brand names belong to
                their respective owners.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">11. Limitation of Liability</h2>
                <p class="mt-2">To the extent allowed by law, our total liability for any order is limited to the amount you paid for that
                order. We are not liable for indirect losses, or for any harm caused by using a product against the manufacturer's
                directions or medical advice. Nothing in these terms limits your rights under Sri Lankan consumer protection law.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">12. Governing Law</h2>
                <p class="mt-2">These terms are governed by the laws of the Democratic Socialist Republic of Sri Lanka. Any dispute is
                subject to the jurisdiction of the courts of Sri Lanka.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">13. Changes to These Terms</h2>
                <p class="mt-2">We may update these terms from time to time. The version on this page at the time you place your order applies to that order.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">14. Contact Us</h2>
                <p class="mt-2">For any questions about these terms, reach us at:</p>
                @include('pages.partials.policy-contact')
            </section>

        </div>

    </div>
</x-layouts.storefront>
