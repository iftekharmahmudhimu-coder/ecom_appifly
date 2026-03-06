<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Payment\CallbackRequest;
use App\Http\Requests\Api\V1\Payment\InitPaymentRequest;
use App\Models\Order;
use App\Support\ApiResponder;
use Throwable;

class PaymentController extends Controller
{
    use ApiResponder;

    public function init(InitPaymentRequest $request)
    {
        try {
            $order = Order::findOrFail((int) $request->input('order_id'));
            if ((int) $order->user_id !== (int) $request->user()->id) {
                return $this->error('Order not found', 404);
            }

            $gateway = (string) $request->input('gateway');
            $reference = 'PAY-' . now()->format('YmdHis') . '-' . $order->id;
            $order->update([
                'payment_method' => $gateway,
                'payment_reference' => $reference,
                'payment_status' => 'pending',
            ]);

            return $this->success([
                'order_id' => $order->id,
                'gateway' => $gateway,
                'reference' => $reference,
                'redirect_url' => $request->input('return_url'),
            ], 'Payment initialized');
        } catch (Throwable $e) {
            return $this->error('Payment init failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function status(Order $order)
    {
        if ((int) $order->user_id !== (int) request()->user()->id) {
            return $this->error('Order not found', 404);
        }

        return $this->success([
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'payment_reference' => $order->payment_reference,
        ], 'Payment status fetched');
    }

    public function callback(CallbackRequest $request, string $gateway)
    {
        try {
            $order = Order::findOrFail((int) $request->input('order_id'));

            $order->update([
                'payment_method' => $gateway,
                'payment_status' => $request->string('status')->toString(),
                'payment_reference' => $request->input('reference') ?: $order->payment_reference,
                'status' => $request->string('status')->toString() === 'paid' ? 'processing' : $order->status,
            ]);

            return $this->success([
                'order_id' => $order->id,
                'payment_status' => $order->payment_status,
            ], 'Payment callback processed');
        } catch (Throwable $e) {
            return $this->error('Payment callback failed', 500, ['message' => $e->getMessage()]);
        }
    }
}
