<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $finalPrice = $this->discount_price ?: $this->price;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'price' => (float) $this->price,
            'discount_price' => $this->discount_price !== null ? (float) $this->discount_price : null,
            'final_price' => (float) $finalPrice,
            'quantity' => (int) $this->quantity,
            'image_url' => $this->image_url,
            'thumbnail' => $this->thumbnail,
            'is_active' => (bool) $this->is_active,
            'approval_status' => $this->approval_status,
            'category' => $this->whenLoaded('category', fn() => new CategoryResource($this->category)),
            'brand' => $this->whenLoaded('brand', fn() => new BrandResource($this->brand)),
        ];
    }
}
