<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CustomerAddress;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\PromoCode;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_address_id',
        'promo_code_id',
        'order_number',
        'status',
        'sub_total',
        'total_amount',
        'currency',
        'payment_method',
        'payment_status',
        'payment_reference',
        'promo_code',
        'manual_discount_amount',
        'promo_discount_amount',
        'tax_amount',
        'notes',
    ];

    protected $casts = [
        'sub_total' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'manual_discount_amount' => 'decimal:2',
        'promo_discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customerAddress()
    {
        return $this->belongsTo(CustomerAddress::class, 'customer_address_id');
    }

    /**
     * Get order line items.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber()
    {
        $prefix = 'ORD-';
        $timestamp = time();
        $random = rand(1000, 9999);
        return $prefix . $timestamp . $random;
    }
}
