@php $store = setting('store_name', config('app.name')); @endphp
<x-layouts.storefront
    title="Privacy Policy"
    description="How {{ config('app.name') }} collects, uses and protects your personal information."
    :canonical="route('privacy-policy')"
>
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-14">

        <h1 class="text-3xl font-bold text-gray-900">Privacy Policy</h1>
        <p class="mt-2 text-sm text-gray-400">Last updated: 12 November 2026</p>

        <div class="mt-8 space-y-8 text-gray-600 leading-relaxed">

            <section>
                <h2 class="text-lg font-semibold text-gray-900">1. Introduction</h2>
                <p class="mt-2">{{ $store }} ("we", "us", "our") operates the website {{ preg_replace('#^https?://#', '', url('/')) }}.
                This Privacy Policy explains what personal information we collect when you visit our website or place an order,
                how we use it, and the choices you have. By using our website you agree to the practices described here.
                We handle personal data in line with the Personal Data Protection Act, No. 9 of 2022 of Sri Lanka.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">2. Information We Collect</h2>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li><strong>Contact and delivery details:</strong> your name, phone number, email address and delivery address when you place an order or create an account.</li>
                    <li><strong>Account details:</strong> your login email and a securely hashed password if you register.</li>
                    <li><strong>Order details:</strong> the products you buy, order totals, payment method chosen and order notes.</li>
                    <li><strong>Reviews:</strong> any product reviews you submit, along with the name you provide.</li>
                    <li><strong>Technical data:</strong> your IP address, browser type and pages visited, collected automatically to keep the site secure and working.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">3. Payment Information</h2>
                <p class="mt-2">Card and online banking payments are processed by <strong>PayHere</strong> (PayHere (Pvt) Ltd), a PCI DSS compliant
                payment gateway. When you pay online you are redirected to PayHere's secure payment page and your card details are entered
                directly with PayHere. <strong>We never see or store your full card number, CVV or online banking credentials.</strong>
                We only receive confirmation of whether the payment succeeded, along with a payment reference.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">4. How We Use Your Information</h2>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li>To process, deliver and support your orders, including returns and refunds.</li>
                    <li>To contact you about your order by phone, SMS, WhatsApp or email.</li>
                    <li>To manage your account and show your order history.</li>
                    <li>To prevent fraud and keep our website secure.</li>
                    <li>To improve our products, services and website.</li>
                    <li>To send you offers or updates, only where you have agreed to receive them. You can opt out at any time.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">5. Sharing Your Information</h2>
                <p class="mt-2">We do not sell or rent your personal information. We share it only where needed to run our business:</p>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    <li><strong>Delivery partners</strong> receive your name, phone number and address to deliver your order.</li>
                    <li><strong>PayHere</strong> receives the details needed to process your online payment.</li>
                    <li><strong>Service providers</strong> such as our web hosting and email providers, who process data on our behalf.</li>
                    <li><strong>Authorities</strong> where we are required to do so by law.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">6. Cookies</h2>
                <p class="mt-2">We use essential cookies to keep you signed in, remember your shopping cart and protect forms against misuse.
                These cookies are needed for the website to work. You can block cookies in your browser settings, but parts of the site,
                such as the cart and checkout, may stop working.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">7. Data Security and Retention</h2>
                <p class="mt-2">Our website uses HTTPS encryption, and access to customer data is limited to authorised staff.
                We keep order records for as long as needed to fulfil orders, handle returns and meet our legal, tax and accounting
                obligations. Account information is kept until you ask us to delete your account.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">8. Your Rights</h2>
                <p class="mt-2">You may ask us to access, correct or delete the personal information we hold about you, or to stop sending
                you marketing messages. To make a request, contact us using the details below. We may need to keep some information
                where the law requires it, for example order and payment records.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">9. Children</h2>
                <p class="mt-2">Our website is not intended for children under 18, and we do not knowingly collect personal information from them.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">10. Changes to This Policy</h2>
                <p class="mt-2">We may update this Privacy Policy from time to time. The latest version will always be on this page,
                with the date it was last updated.</p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-gray-900">11. Contact Us</h2>
                <p class="mt-2">For any questions about this policy or your personal information, reach us at:</p>
                @include('pages.partials.policy-contact')
            </section>

        </div>

    </div>
</x-layouts.storefront>
