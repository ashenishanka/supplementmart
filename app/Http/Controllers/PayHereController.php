<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PayHereController extends Controller
{
    public function notify(Request $request): Response
    {
        $ph = payhere();

        $merchantId     = $ph['merchant_id'];
        $merchantSecret = $ph['merchant_secret'];
        $orderId        = $request->input('order_id');
        $payhereAmount  = $request->input('payhere_amount');
        $payhereCurrency = $request->input('payhere_currency');
        $statusCode     = (int) $request->input('status_code');
        $receivedSig    = strtoupper($request->input('md5sig', ''));

        // Verify signature
        $localSig = strtoupper(md5(
            $merchantId .
            $orderId .
            $payhereAmount .
            $payhereCurrency .
            $statusCode .
            strtoupper(md5($merchantSecret))
        ));

        if ($receivedSig !== $localSig) {
            return response('Invalid signature', 400);
        }

        $order = Order::where('order_number', $orderId)->first();

        if (! $order) {
            return response('Order not found', 404);
        }

        $order->update([
            'payment_status' => match ($statusCode) {
                2       => 'paid',
                0       => 'pending',
                default => 'failed',
            },
        ]);

        return response('OK', 200);
    }

    public function return(string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('orders.confirmation', compact('order'));
    }

    public function cancel()
    {
        return redirect()->route('cart.index')
            ->with('error', 'Payment was cancelled. Your order has not been placed.');
    }
}
