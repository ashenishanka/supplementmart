@php
    $tagline   = setting('about_tagline', "Sri Lanka's trusted source for premium gym & sports nutrition");
    $storyRaw  = setting('about_story');
    $storyDefault = config('app.name') . " was born out of a simple frustration: genuine, high-quality sports nutrition was hard to find in Sri Lanka, and what was available was either overpriced or of questionable authenticity. We set out to change that.\n\nBased in Galle, we source directly from trusted manufacturers and distributors so every product you receive is 100% authentic — the same formula you'd find in any international supplement store, at a price that makes sense for Sri Lankan athletes and fitness enthusiasts.\n\nWhether you're a competitive bodybuilder, a weekend warrior, or just starting your fitness journey, we have the right products, the right advice, and the right prices to support your goals.";
    $storyParagraphs = array_filter(explode("\n", $storyRaw ?: $storyDefault));
@endphp

<x-layouts.storefront
    title="About Us"
    :description="'Learn about ' . config('app.name') . ' — ' . $tagline"
    :canonical="route('about')"
>
    {{-- Hero --}}
    <div class="bg-emerald-700 text-white">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-16 text-center">
            <h1 class="text-4xl font-bold tracking-tight">About {{ setting('store_name', config('app.name')) }}</h1>
            <p class="mt-4 text-lg text-emerald-100">{{ $tagline }}</p>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-14 space-y-12">

        {{-- Story --}}
        <section>
            <h2 class="text-2xl font-bold text-gray-900">Our Story</h2>
            <div class="mt-4 space-y-4 text-gray-600 leading-relaxed">
                @foreach ($storyParagraphs as $para)
                    @if (trim($para))
                        <p>{{ trim($para) }}</p>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- Values --}}
        <section>
            <h2 class="text-2xl font-bold text-gray-900">Why Choose Us</h2>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">100% Authentic</h3>
                    <p class="mt-2 text-sm text-gray-500">Every product is sourced directly from authorised distributors — no fakes, no grey-market imports.</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Island-wide Delivery</h3>
                    <p class="mt-2 text-sm text-gray-500">Fast delivery to all 25 districts. Cash on delivery available — pay only when your order arrives.</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <div class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Expert Support</h3>
                    <p class="mt-2 text-sm text-gray-500">Not sure which product is right for you? Our team is available via WhatsApp and phone to help you decide.</p>
                </div>
            </div>
        </section>

        {{-- Location --}}
        <section>
            <h2 class="text-2xl font-bold text-gray-900">Find Us</h2>
            <div class="mt-4 rounded-lg border border-gray-200 bg-white p-6 text-sm text-gray-600 space-y-1">
                <p class="font-semibold text-gray-900">{{ setting('store_name', config('app.name')) }}</p>
                <p>{{ setting('store_address', '220, Colombo Road, Mahamodara, Galle, Sri Lanka') }}</p>
                @if (setting('store_phone'))
                    <p>Phone: <a href="tel:{{ setting('store_phone') }}" class="text-emerald-600 hover:underline">{{ setting('store_phone') }}</a></p>
                @endif
                @if (setting('store_email'))
                    <p>Email: <a href="mailto:{{ setting('store_email') }}" class="text-emerald-600 hover:underline">{{ setting('store_email') }}</a></p>
                @endif
            </div>
        </section>

        <div class="text-center pt-4">
            <a href="{{ route('shop.index') }}" class="inline-block rounded-md bg-emerald-600 px-8 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                Shop Now
            </a>
        </div>

    </div>
</x-layouts.storefront>
