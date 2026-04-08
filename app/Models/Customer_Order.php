<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Store_Product;

class Customer_Order extends Model
{
    protected $table = 'customer_order';

    protected $fillable = [
        'product_id',
        'customer_name',
        'phone',
        'address',
        'city',
        'province',
        'note',
        'payment_method',
        'status',
        'total_amount',
        'product_qty',
    ];

    public function product()
    {
        return $this->belongsTo(Store_Product::class, 'product_id');
    }
}
