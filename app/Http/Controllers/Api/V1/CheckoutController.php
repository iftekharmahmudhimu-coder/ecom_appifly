<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Checkout\ApplyPromoRequest;
use App\Http\Requests\Api\V1\Checkout\ConfirmCheckoutRequest;
use App\Http\Requests\Api\V1\Checkout\SummaryRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Services\Api\CheckoutService;
use App\Support\ApiResponder;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    use ApiResponder;

    public function __construct(private readonly CheckoutService $checkoutService)
    {
    }

    public function summary(SummaryRequest $request)
    {
        try {
            $summary = $this->checkoutService->summary(
                $request->validated('items'),
                $request->input('promo_code'),
                (float) $request->input('discount_amount', 0)
            );

            return $this->success([
                'sub_total' => $summary['sub_total'],
                'manual_discount_amount' => $summary['manual_discount_amount'],
                'promo_discount_amount' => $summary['promo_discount_amount'],
                'tax_amount' => $summary['tax_amount'],
                'total_amount' => $summary['total_amount'],
                'items' => $summary['items'],
            ], 'Summary calculated');
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Summary calculation failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function applyPromo(ApplyPromoRequest $request)
    {
        try {
            [$promo, $discount] = $this->checkoutService->resolvePromoDiscount(
                $request->string('promo_code')->toString(),
                (float) $request->input('sub_total')
            );

            return $this->success([
                'promo_code' => $promo->code,
                'discount' => $discount,
                'discount_type' => $promo->discount_type,
            ], 'Promo applied');
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Promo apply failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function confirm(ConfirmCheckoutRequest $request)
    {
        try {
            $order = $this->checkoutService->createOrder((int) $request->user()->id, $request->validated());
            return $this->success(new OrderResource($order), 'Checkout confirmed', 201);
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Checkout confirm failed', 500, ['message' => $e->getMessage()]);
        }
    }
}
