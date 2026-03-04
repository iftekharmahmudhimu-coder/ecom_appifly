<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'currency' => $this->currency,
            'sub_total' => (float) ($this->sub_total ?? 0),
            'total_amount' => (float) $this->total_amount,
            'tax_amount' => (float) ($this->tax_amount ?? 0),
            'manual_discount_amount' => (float) ($this->manual_discount_amount ?? 0),
            'promo_discount_amount' => (float) ($this->promo_discount_amount ?? 0),
            'notes' => $this->notes,
            'created_at' => optional($this->created_at)->toISOString(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
