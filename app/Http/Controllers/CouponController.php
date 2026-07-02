<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function validate(Request $request): JsonResponse
    {
        $code     = strtoupper(trim($request->input('code', '')));
        $subtotal = (float) $request->input('subtotal', 0);

        if (! $code) {
            return response()->json(['valid' => false, 'message' => 'Enter a coupon code.']);
        }

        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon) {
            return response()->json(['valid' => false, 'message' => 'Coupon code not found.']);
        }

        if (! $coupon->isValid($subtotal)) {
            if ($coupon->expires_at?->isPast()) {
                return response()->json(['valid' => false, 'message' => 'This coupon has expired.']);
            }
            if ($coupon->max_uses !== null && $coupon->uses_count >= $coupon->max_uses) {
                return response()->json(['valid' => false, 'message' => 'This coupon has reached its usage limit.']);
            }
            if ($coupon->min_order_amount !== null && $subtotal < (float) $coupon->min_order_amount) {
                return response()->json([
                    'valid'   => false,
                    'message' => 'Minimum order of Rs. ' . number_format((float) $coupon->min_order_amount, 2) . ' required.',
                ]);
            }
            return response()->json(['valid' => false, 'message' => 'This coupon is not valid.']);
        }

        $discount = $coupon->calculateDiscount($subtotal);
        $label    = $coupon->type === 'percentage'
            ? number_format((float) $coupon->value, 0) . '% off'
            : 'Rs. ' . number_format((float) $coupon->value, 2) . ' off';

        return response()->json([
            'valid'    => true,
            'code'     => $coupon->code,
            'label'    => $label,
            'discount' => $discount,
            'message'  => "Coupon applied — {$label}!",
        ]);
    }
}
