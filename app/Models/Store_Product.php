<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store_Product extends Model
{
    //
    use SoftDeletes;
    protected $table='store_products';
    
    protected $fillable = [
        'product_name',
        'category',
        'costprice',
        'saleprice',
        'stock_qty',
        'product_photo',
        'qr_code',
        'description',
    ];
}
