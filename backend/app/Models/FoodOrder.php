<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodOrder extends Model
{
    protected $fillable = [
        'order_code',
        'type',
        'customer_name',
        'customer_email',
        'phone',
        'delivery_mode',
        'address',
        'notes',
        'total_amount',
        'items_json',
        'status',
    ];

    protected $casts = [
        'items_json' => 'array',
    ];
}
