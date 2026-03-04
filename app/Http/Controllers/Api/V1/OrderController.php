<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Order\StoreOrderRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use App\Services\Api\CheckoutService;
use App\Support\ApiResponder;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderController extends Controller
{
    use ApiResponder;

    public function __construct(private readonly CheckoutService $checkoutService)
    {
    }

    public function index()
    {
        $orders = request()->user()->orders()->with('items')->paginate(15);

        return $this->success(OrderResource::collection($orders)->response()->getData(true)['data'], 'Orders fetched', 200, [
            'current_page' => $orders->currentPage(),
            'last_page' => $orders->lastPage(),
            'per_page' => $orders->perPage(),
            'total' => $orders->total(),
        ]);
    }

    public function show(Order $order)
    {
        if ((int) $order->user_id !== (int) request()->user()->id) {
            return $this->error('Order not found', 404);
        }

        return $this->success(new OrderResource($order->load('items')), 'Order fetched');
    }

    public function store(StoreOrderRequest $request)
    {
        try {
            $order = $this->checkoutService->createOrder((int) $request->user()->id, $request->validated());
            return $this->success(new OrderResource($order), 'Order created', 201);
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Order create failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function cancel(Order $order)
    {
        try {
            if ((int) $order->user_id !== (int) request()->user()->id) {
                return $this->error('Order not found', 404);
            }

            if (!in_array($order->status, ['pending', 'processing'], true)) {
                return $this->error('Order cannot be cancelled in current status', 422);
            }

            $order->update(['status' => 'cancelled']);
            return $this->success(new OrderResource($order->fresh('items')), 'Order cancelled');
        } catch (Throwable $e) {
            return $this->error('Order cancel failed', 500, ['message' => $e->getMessage()]);
        }
    }
}
