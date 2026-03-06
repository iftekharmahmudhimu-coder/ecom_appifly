<?php

namespace App\Services\Api;

use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function summary(array $itemsInput, ?string $promoCode = null, float $manualDiscount = 0): array
    {
        $products = Product::query()
            ->whereIn('id', collect($itemsInput)->pluck('product_id')->all())
            ->get()
            ->keyBy('id');

        $items = [];
        $subTotal = 0.0;

        foreach ($itemsInput as $item) {
            $product = $products->get((int) $item['product_id']);
            if (!$product || !$product->is_active) {
                throw ValidationException::withMessages(['items' => ['One or more products are unavailable.']]);
            }

            $qty = max(1, (int) $item['quantity']);
            $price = (float) ($product->discount_price ?: $product->price);
            $lineTotal = round($price * $qty, 2);
            $subTotal += $lineTotal;

            $items[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'sku' => $product->sku,
                'quantity' => $qty,
                'unit_price' => $price,
                'line_total' => $lineTotal,
            ];
        }

        $manualDiscount = min(max($manualDiscount, 0), $subTotal);
        $promoDiscount = 0.0;
        $promo = null;

        if (!empty($promoCode)) {
            [$promo, $promoDiscount] = $this->resolvePromoDiscount(trim($promoCode), $subTotal - $manualDiscount);
        }

        $taxAmount = 0.0;
        $total = max(round($subTotal - $manualDiscount - $promoDiscount + $taxAmount, 2), 0);

        return [
            'items' => $items,
            'sub_total' => round($subTotal, 2),
            'manual_discount_amount' => round($manualDiscount, 2),
            'promo_discount_amount' => round($promoDiscount, 2),
            'tax_amount' => round($taxAmount, 2),
            'total_amount' => round($total, 2),
            'promo' => $promo,
        ];
    }

    public function createOrder(int $userId, array $payload): Order
    {
        return DB::transaction(function () use ($userId, $payload) {
            $summary = $this->summary(
                $payload['items'],
                $payload['promo_code'] ?? null,
                (float) ($payload['discount_amount'] ?? 0)
            );

            $products = Product::query()
                ->whereIn('id', collect($summary['items'])->pluck('product_id')->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($summary['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                if (!$product || $product->quantity < (int) $item['quantity']) {
                    throw ValidationException::withMessages(['items' => ["Insufficient stock for product ID {$item['product_id']}"]]);
                }
            }

            $order = Order::create([
                'user_id' => $userId,
                'customer_address_id' => $payload['customer_address_id'] ?? null,
                'promo_code_id' => $summary['promo']?->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => 'pending',
                'sub_total' => $summary['sub_total'],
                'total_amount' => $summary['total_amount'],
                'currency' => strtoupper((string) ($payload['currency'] ?? 'USD')),
                'payment_method' => (string) $payload['payment_method'],
                'payment_status' => 'pending',
                'promo_code' => $summary['promo']?->code,
                'manual_discount_amount' => $summary['manual_discount_amount'],
                'promo_discount_amount' => $summary['promo_discount_amount'],
                'tax_amount' => $summary['tax_amount'],
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($summary['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                $product->decrement('quantity', (int) $item['quantity']);

                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'sku' => $item['sku'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_discount' => 0,
                    'line_tax' => 0,
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order->fresh(['items']);
        });
    }

    public function resolvePromoDiscount(string $code, float $baseAmount): array
    {
        $promo = PromoCode::query()->where('code', strtoupper($code))->where('is_active', true)->first();
        if (!$promo) {
            throw ValidationException::withMessages(['promo_code' => ['Invalid promo code.']]);
        }

        $now = now();
        if ($promo->starts_at && $now->lt($promo->starts_at)) {
            throw ValidationException::withMessages(['promo_code' => ['Promo code is not active yet.']]);
        }

        if ($promo->ends_at && $now->gt($promo->ends_at)) {
            throw ValidationException::withMessages(['promo_code' => ['Promo code has expired.']]);
        }

        if ($baseAmount < (float) $promo->min_order_amount) {
            throw ValidationException::withMessages(['promo_code' => ['Minimum order amount not reached for this code.']]);
        }

        $discount = $promo->discount_type === PromoCode::TYPE_PERCENTAGE
            ? ($baseAmount * (float) $promo->discount_value) / 100
            : (float) $promo->discount_value;

        if ($promo->max_discount_amount !== null) {
            $discount = min($discount, (float) $promo->max_discount_amount);
        }

        return [$promo, round(min($discount, $baseAmount), 2)];
    }
}
