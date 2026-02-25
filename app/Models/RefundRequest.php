<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefundRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_name',
        'shop_name',
        'amount',
        'status',
        'payment_status',
        'return_date',
    ];
}

