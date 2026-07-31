@php
    $productOgImage = $product->images->isNotEmpty() ? $product->images->first()->url : null;
    $productDesc    = $product->meta_description
        ?? $product->short_description
        ?? \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 155);
    $jsonLd = json_encode([
        '@context'    => 'https://schema.org/',
        '@type'       => 'Product',
        'name'        => $product->name,
        'description' => $productDesc,
        'sku'         => $product->sku,
        'image'       => $productOgImage,
        'brand'       => ['@type' => 'Brand', 'name' => $product->brand?->name ?? ''],
        'offers'      => [
            '@type'        => 'Offer',
            'url'          => route('products.show', $product->slug),
            'priceCurrency'=> 'LKR',
            'price'        => (string) ($product->current_price ?? $product->price),
            'availability' => $product->stock_quantity > 0
                                ? 'https://schema.org/InStock'
                                : 'https://schema.org/OutOfStock',
        ],
    ]);
@endphp
<x-layouts.storefront
    :title="$product->meta_title ?? $product->name"
    :description="$productDesc"
    :og-image="$productOgImage"
    og-type="product"
    :canonical="route('products.show', $product->slug)"
>
    <x-slot name="head">
        <script type="application/ld+json">{!! $jsonLd !!}</script>
    </x-slot>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        <nav class="mb-6 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a>
            <span class="mx-1">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-emerald-600">Shop</a>
            @if ($product->category)
                <span class="mx-1">/</span>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-emerald-600">{{ $product->category->name }}</a>
            @endif
            <span class="mx-1">/</span>
            <span class="text-gray-700">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {{-- Gallery --}}
            <div x-data="{ active: 0 }">
                <div class="aspect-square w-full overflow-hidden rounded-lg border border-gray-200 bg-white">
                    @if ($product->images->isNotEmpty())
                        @foreach ($product->images as $i => $image)
                            <img x-show="active === {{ $i }}" src="{{ $image->url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        @endforeach
                    @else
                        <div class="flex h-full w-full items-center justify-center text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75 8.69 9.31a1.5 1.5 0 0 1 2.12 0l3.44 3.44m0 0 1.94-1.94a1.5 1.5 0 0 1 2.12 0l3.44 3.44M2.25 4.5h19.5A.75.75 0 0 1 22.5 5.25v13.5a.75.75 0 0 1-.75.75H2.25a.75.75 0 0 1-.75-.75V5.25a.75.75 0 0 1 .75-.75Zm10.5 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                            </svg>
                        </div>
                    @endif
                </div>

                @if ($product->images->count() > 1)
                    <div class="mt-4 grid grid-cols-5 gap-3">
                        @foreach ($product->images as $i => $image)
                            <button
                                type="button"
                                @click="active = {{ $i }}"
                                class="aspect-square overflow-hidden rounded-md border-2"
                                :class="active === {{ $i }} ? 'border-emerald-600' : 'border-transparent'"
                            >
                                <img src="{{ $image->url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div
                x-data="productVariantPicker(
                    @js($variantsData),
                    {{ $defaultVariantId ?? 'null' }},
                    {{ $product->current_price }},
                    {{ $product->price }},
                    {{ $product->stock_quantity }}
                )"
            >
                @if ($product->brand)
                    <p class="text-sm font-medium uppercase tracking-wide text-emerald-600">{{ $product->brand->name }}</p>
                @endif

                <h1 class="mt-1 text-3xl font-bold text-gray-900">{{ $product->name }}</h1>

                <div class="mt-4 flex items-center gap-3">
                    <span class="text-2xl font-bold text-gray-900" x-text="formatPrice(price)"></span>
                    <span class="text-lg text-gray-400 line-through" x-show="onSale" x-text="formatPrice(comparePrice)"></span>
                </div>

                @if ($product->short_description)
                    <p class="mt-4 text-gray-600">{{ $product->short_description }}</p>
                @endif

                @if ($product->variants->isNotEmpty())
                    <div class="mt-6">
                        <label for="variant" class="block text-sm font-medium text-gray-900">Options</label>
                        <select id="variant" x-model.number="selected" class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach ($product->variants as $variant)
                                <option value="{{ $variant->id }}">{{ $variant->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <p class="mt-4 text-sm">
                    <template x-if="stock > 0">
                        <span class="font-medium text-emerald-600" x-text="'In stock (' + stock + ' available)'"></span>
                    </template>
                    <template x-if="stock <= 0">
                        <span class="font-medium text-red-600">Out of stock</span>
                    </template>
                </p>

                <form action="{{ route('cart.store') }}" method="POST" class="mt-6 flex items-end gap-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    @if ($product->variants->isNotEmpty())
                        <input type="hidden" name="variant_id" x-model.number="selected">
                    @endif

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-900">Qty</label>
                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            x-model.number="quantity"
                            min="1"
                            :max="stock"
                            class="mt-2 w-20 rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        >
                    </div>

                    <button
                        type="submit"
                        :disabled="stock < 1"
                        class="rounded-md bg-emerald-600 px-6 py-2 text-sm font-semibold text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>

        @if ($product->description)
            <div class="mt-16 max-w-3xl">
                <h2 class="text-xl font-bold text-gray-900">Description</h2>
                <p class="mt-4 text-gray-600 whitespace-pre-line">{{ $product->description }}</p>
            </div>
        @endif

        {{-- Reviews --}}
        <div class="mt-16" id="reviews">
            <div class="flex items-center gap-4 mb-6">
                <h2 class="text-xl font-bold text-gray-900">Customer Reviews</h2>
                @if ($product->approvedReviews->isNotEmpty())
                    <div class="flex items-center gap-1.5">
                        @php $avg = round($product->approvedReviews->avg('rating'), 1); @endphp
                        <div class="flex text-amber-400 text-lg">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $avg)
                                    <span>★</span>
                                @elseif ($i - 0.5 <= $avg)
                                    <span class="opacity-60">★</span>
                                @else
                                    <span class="text-gray-300">★</span>
                                @endif
                            @endfor
                        </div>
                        <span class="text-sm text-gray-500">{{ $avg }} / 5 ({{ $product->approvedReviews->count() }} {{ Str::plural('review', $product->approvedReviews->count()) }})</span>
                    </div>
                @endif
            </div>

            @if (session('review_success'))
                <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('review_success') }}
                </div>
            @endif
            @if (session('review_error'))
                <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('review_error') }}
                </div>
            @endif

            @if ($product->approvedReviews->isNotEmpty())
                <div class="space-y-6 mb-10">
                    @foreach ($product->approvedReviews as $review)
                        <div class="border-b border-gray-100 pb-6">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <span class="font-medium text-gray-900">{{ $review->name }}</span>
                                    <span class="ml-2 text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex text-amber-400">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            @if ($review->title)
                                <p class="mt-1 font-medium text-gray-800">{{ $review->title }}</p>
                            @endif
                            <p class="mt-1 text-sm text-gray-600">{{ $review->body }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 mb-8">No reviews yet. Be the first to leave one!</p>
            @endif

            {{-- Write a review --}}
            <div class="rounded-lg border border-gray-200 bg-white p-6 max-w-xl">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Write a Review</h3>
                <form action="{{ route('products.reviews.store', $product->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    {{-- Star rating --}}
                    <div x-data="{ rating: {{ old('rating', 0) }} }">
                        <label class="block text-sm font-medium text-gray-900 mb-1">Rating <span class="text-red-500">*</span></label>
                        <div class="flex gap-1 text-2xl cursor-pointer">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" @click="rating = {{ $i }}"
                                        :class="rating >= {{ $i }} ? 'text-amber-400' : 'text-gray-300'"
                                        class="transition-colors hover:text-amber-400">★</button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" :value="rating">
                        @error('rating') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                                   class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                                   class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-900">Review title</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Great product!"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-900">Review <span class="text-red-500">*</span></label>
                        <textarea name="body" rows="4" required placeholder="Share your experience with this product…"
                                  class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('body') }}</textarea>
                        @error('body') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="rounded-md bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        Submit Review
                    </button>
                </form>
            </div>
        </div>

        @if ($relatedProducts->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-xl font-bold text-gray-900">You may also like</h2>
                <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        <x-storefront.product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layouts.storefront>
