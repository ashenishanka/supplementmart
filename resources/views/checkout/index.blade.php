<x-layouts.storefront title="Checkout - {{ config('app.name') }}">
@php $errors ??= new \Illuminate\Support\ViewErrorBag; @endphp
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST"
              x-data="{
                  couponCode: '{{ old('coupon_code') }}',
                  couponLoading: false,
                  couponApplied: null,
                  couponError: '',
                  subtotal: {{ $subtotal }},
                  shippingFee: {{ $shippingFee }},
                  get discount() { return this.couponApplied ? this.couponApplied.discount : 0 },
                  get total() { return Math.max(0, this.subtotal + this.shippingFee - this.discount) },
                  async applyCoupon() {
                      if (! this.couponCode.trim()) return;
                      this.couponLoading = true;
                      this.couponError = '';
                      this.couponApplied = null;
                      try {
                          const res = await fetch('{{ route('coupon.validate') }}?code=' + encodeURIComponent(this.couponCode) + '&subtotal=' + this.subtotal);
                          const data = await res.json();
                          if (data.valid) { this.couponApplied = data; this.couponCode = data.code; }
                          else { this.couponError = data.message; }
                      } catch { this.couponError = 'Could not apply coupon. Try again.'; }
                      this.couponLoading = false;
                  },
                  removeCoupon() { this.couponApplied = null; this.couponCode = '{{ old('coupon_code') }}'; this.couponError = ''; }
              }"
              class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf

            @error('cart')
                <div class="lg:col-span-3 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    {{ $message }}
                </div>
            @enderror

            <div class="lg:col-span-2 space-y-6">
                {{-- Contact Details --}}
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Contact Details</h2>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block text-sm font-medium text-gray-900">Full Name</label>
                            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('customer_name') border-red-400 @enderror">
                            @error('customer_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-gray-900">Email</label>
                            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" required
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('customer_email') border-red-400 @enderror">
                            @error('customer_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-gray-900">Phone</label>
                            <input type="tel" name="customer_phone" id="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('customer_phone') border-red-400 @enderror">
                            @error('customer_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Shipping Address --}}
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Shipping Address</h2>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="address_line1" class="block text-sm font-medium text-gray-900">Address Line 1</label>
                            <input type="text" name="address_line1" id="address_line1" value="{{ old('address_line1') }}" required
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('address_line1') border-red-400 @enderror">
                            @error('address_line1') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address_line2" class="block text-sm font-medium text-gray-900">Address Line 2 <span class="text-gray-400">(optional)</span></label>
                            <input type="text" name="address_line2" id="address_line2" value="{{ old('address_line2') }}"
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-900">City / Town</label>
                            <input type="text" name="city" id="city" value="{{ old('city') }}" required
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('city') border-red-400 @enderror">
                            @error('city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="district" class="block text-sm font-medium text-gray-900">District</label>
                            <select name="district" id="district" required
                                    class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 @error('district') border-red-400 @enderror">
                                <option value="">Select district</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district }}" @selected(old('district') === $district)>{{ $district }}</option>
                                @endforeach
                            </select>
                            @error('district') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="postal_code" class="block text-sm font-medium text-gray-900">Postal Code <span class="text-gray-400">(optional)</span></label>
                            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code') }}"
                                   class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-900">Order Notes <span class="text-gray-400">(optional)</span></label>
                            <textarea name="notes" id="notes" rows="3" class="mt-2 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Payment Method</h2>
                    @error('payment_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    <div class="mt-4 space-y-3">
                        <label class="flex items-start gap-3 rounded-md border border-gray-200 p-4 cursor-pointer hover:border-emerald-500 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="payment_method" value="cod" required
                                   @checked(old('payment_method', 'cod') === 'cod')
                                   class="mt-1 text-emerald-600 focus:ring-emerald-500">
                            <span>
                                <span class="block font-medium text-gray-900">Cash on Delivery</span>
                                <span class="block text-sm text-gray-500">Pay with cash when your order is delivered.</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-3 rounded-md border border-gray-200 p-4 cursor-pointer hover:border-emerald-500 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="payment_method" value="bank_transfer"
                                   @checked(old('payment_method') === 'bank_transfer')
                                   class="mt-1 text-emerald-600 focus:ring-emerald-500">
                            <span>
                                <span class="block font-medium text-gray-900">Bank Transfer</span>
                                <span class="block text-sm text-gray-500">We'll send you our bank account details after placing your order.</span>
                            </span>
                        </label>
                        @if ($payhereEnabled)
                        <label class="flex items-start gap-3 rounded-md border border-gray-200 p-4 cursor-pointer hover:border-emerald-500 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="payment_method" value="payhere"
                                   @checked(old('payment_method') === 'payhere')
                                   class="mt-1 text-emerald-600 focus:ring-emerald-500">
                            <span>
                                <span class="block font-medium text-gray-900">PayHere — Card / Online Banking</span>
                                <span class="block text-sm text-gray-500">Pay securely with Visa, Mastercard, or online banking via PayHere.</span>
                            </span>
                        </label>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Order Summary sidebar --}}
            <div class="lg:col-span-1">
                <div class="rounded-lg border border-gray-200 bg-white p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900">Order Summary</h2>

                    <ul class="mt-4 space-y-3 text-sm divide-y divide-gray-100">
                        @foreach ($items as $item)
                            <li class="flex justify-between gap-4 pt-3 first:pt-0">
                                <span class="text-gray-600">
                                    {{ $item->product->name }}
                                    @if ($item->variant)
                                        <span class="block text-xs text-gray-400">{{ $item->variant->name }}</span>
                                    @endif
                                    <span class="text-xs text-gray-400">Qty: {{ $item->quantity }}</span>
                                </span>
                                <span class="font-medium text-gray-900 whitespace-nowrap">{{ money($item->subtotal) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Coupon code --}}
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div x-show="! couponApplied">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Coupon code</label>
                            <div class="flex gap-2">
                                <input type="text" x-model="couponCode"
                                       placeholder="e.g. WELCOME10"
                                       @keydown.enter.prevent="applyCoupon()"
                                       style="text-transform:uppercase"
                                       class="flex-1 min-w-0 rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                <button type="button" @click="applyCoupon()"
                                        :disabled="couponLoading || ! couponCode.trim()"
                                        class="shrink-0 rounded-md bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-700 disabled:opacity-50">
                                    <span x-show="! couponLoading">Apply</span>
                                    <span x-show="couponLoading" x-cloak>…</span>
                                </button>
                            </div>
                            <p x-show="couponError" x-text="couponError" x-cloak class="mt-1 text-xs text-red-600"></p>
                            @error('coupon_code')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div x-show="couponApplied" x-cloak class="flex items-center justify-between rounded-md bg-emerald-50 border border-emerald-200 px-3 py-2">
                            <span class="text-sm text-emerald-700 font-medium" x-text="couponApplied?.message"></span>
                            <button type="button" @click="removeCoupon()" class="ml-2 text-emerald-500 hover:text-emerald-700 text-xs font-semibold">Remove</button>
                        </div>
                        {{-- Carries the applied code to the server --}}
                        <input type="hidden" name="coupon_code" :value="couponApplied ? couponApplied.code : ''">
                    </div>

                    {{-- Totals --}}
                    <dl class="mt-4 space-y-2 border-t border-gray-200 pt-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Subtotal</dt>
                            <dd class="font-medium text-gray-900">{{ money($subtotal) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Shipping</dt>
                            <dd class="font-medium text-gray-900">{{ $shippingFee > 0 ? money($shippingFee) : 'Free' }}</dd>
                        </div>
                        <div x-show="couponApplied" x-cloak class="flex justify-between text-emerald-600">
                            <dt>Discount</dt>
                            <dd class="font-medium">− Rs. <span x-text="discount.toFixed(2)"></span></dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold text-gray-900">
                            <dt>Total</dt>
                            <dd>Rs. <span x-text="total.toFixed(2)"></span></dd>
                        </div>
                    </dl>

                    <label class="mt-6 flex items-start gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="accept_terms" value="1" required @checked(old('accept_terms'))
                               class="mt-0.5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <span>I have read and agree to the
                            <a href="{{ route('terms') }}" target="_blank" class="text-emerald-600 hover:underline">Terms &amp; Conditions</a>,
                            <a href="{{ route('privacy-policy') }}" target="_blank" class="text-emerald-600 hover:underline">Privacy Policy</a> and
                            <a href="{{ route('refund-policy') }}" target="_blank" class="text-emerald-600 hover:underline">Refund &amp; Return Policy</a>.</span>
                    </label>
                    @error('accept_terms') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                    <button type="submit"
                            class="mt-4 block w-full rounded-md bg-emerald-600 px-6 py-3 text-center text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        Place Order
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.storefront>
