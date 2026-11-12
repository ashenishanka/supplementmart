<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        if (cart()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $items    = cart()->items();
        $subtotal = cart()->subtotal();

        $shippingFee           = (float) setting('shipping_fee', 0);
        $freeShippingThreshold = setting('free_shipping_threshold');

        if ($freeShippingThreshold !== null && $subtotal >= (float) $freeShippingThreshold) {
            $shippingFee = 0;
        }

        $total     = $subtotal + $shippingFee;
        $districts = config('sri-lanka.districts');
        $payhereEnabled = filled(payhere()['merchant_id']);

        return view('checkout.index', compact(
            'items', 'subtotal', 'shippingFee', 'total',
            'freeShippingThreshold', 'districts', 'payhereEnabled'
        ));
    }

    public function store(Request $request)
    {
        if (cart()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $payhereEnabled = filled(payhere()['merchant_id']);

        $validated = $request->validate([
            'customer_name'  => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'address_line1'  => ['required', 'string', 'max:255'],
            'address_line2'  => ['nullable', 'string', 'max:255'],
            'city'           => ['required', 'string', 'max:255'],
            'district'       => ['required', 'string', Rule::in(config('sri-lanka.districts'))],
            'postal_code'    => ['nullable', 'string', 'max:10'],
            'payment_method' => ['required', Rule::in(array_filter(['cod', 'bank_transfer', $payhereEnabled ? 'payhere' : null]))],
            'coupon_code'    => ['nullable', 'string', 'max:50'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'accept_terms'   => ['accepted'],
        ], [
            'accept_terms.accepted' => 'Please accept the Terms & Conditions, Privacy Policy and Refund & Return Policy to place your order.',
        ]);

        $items = cart()->items();

        [$order, $coupon] = DB::transaction(function () use ($validated, $items) {
            $subtotal      = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $stockRecord = $item->variant
                    ? ProductVariant::where('id', $item->variant->id)->lockForUpdate()->first()
                    : Product::where('id', $item->product->id)->lockForUpdate()->first();

                if ($stockRecord->stock_quantity < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Sorry, \"{$item->product->name}\" only has {$stockRecord->stock_quantity} left in stock.",
                    ]);
                }

                $stockRecord->decrement('stock_quantity', $item->quantity);

                $lineTotal  = $item->price * $item->quantity;
                $subtotal  += $lineTotal;

                $orderItemsData[] = [
                    'product_id'         => $item->product->id,
                    'product_variant_id' => $item->variant?->id,
                    'product_name'       => $item->product->name,
                    'variant_name'       => $item->variant?->name,
                    'sku'                => $item->variant?->sku ?? $item->product->sku,
                    'price'              => $item->price,
                    'quantity'           => $item->quantity,
                    'line_total'         => $lineTotal,
                ];
            }

            $shippingFee           = (float) setting('shipping_fee', 0);
            $freeShippingThreshold = setting('free_shipping_threshold');

            if ($freeShippingThreshold !== null && $subtotal >= (float) $freeShippingThreshold) {
                $shippingFee = 0;
            }

            // Apply coupon
            $coupon         = null;
            $discountAmount = 0;
            $couponCode     = strtoupper(trim($validated['coupon_code'] ?? ''));

            if ($couponCode) {
                $coupon = Coupon::where('code', $couponCode)->lockForUpdate()->first();

                if ($coupon && $coupon->isValid($subtotal)) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                    $coupon->increment('uses_count');
                } else {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'Coupon code is invalid or no longer available.',
                    ]);
                }
            }

            $total = max(0, $subtotal + $shippingFee - $discountAmount);

            $order = Order::create([
                'user_id'         => auth()->id(),
                'order_number'    => Order::generateOrderNumber(),
                'status'          => 'pending',
                'payment_method'  => $validated['payment_method'],
                'payment_status'  => 'pending',
                'subtotal'        => $subtotal,
                'shipping_fee'    => $shippingFee,
                'discount_amount' => $discountAmount,
                'total'           => $total,
                'currency'        => 'LKR',
                'shipping_address' => [
                    'recipient_name' => $validated['customer_name'],
                    'phone'          => $validated['customer_phone'],
                    'address_line1'  => $validated['address_line1'],
                    'address_line2'  => $validated['address_line2'] ?? null,
                    'city'           => $validated['city'],
                    'district'       => $validated['district'],
                    'postal_code'    => $validated['postal_code'] ?? null,
                ],
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'coupon_code'    => $couponCode ?: null,
                'notes'          => $validated['notes'] ?? null,
            ]);

            $order->items()->createMany($orderItemsData);

            return [$order, $coupon];
        });

        cart()->clear();

        if ($validated['payment_method'] === 'payhere') {
            $ph   = payhere();
            $hash = strtoupper(md5(
                $ph['merchant_id'] .
                $order->order_number .
                number_format((float) $order->total, 2, '.', '') .
                'LKR' .
                strtoupper(md5($ph['merchant_secret']))
            ));

            return view('checkout.payhere-redirect', compact('order', 'ph', 'hash'));
        }

        try {
            Mail::to($order->customer_email)->send(new OrderConfirmationMail($order->load('items')));
        } catch (\Throwable) {
            // Mail failure must not break the order flow
        }

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('orders.confirmation', compact('order'));
    }
}
