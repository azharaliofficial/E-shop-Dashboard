<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;

trait InventoryData
{
    protected function getCommonData()
    {
        return [
            'totalproducts' => Store_Product::count(),
            'lowstock'      => Store_Product::where('stock_qty', '<=', 5)->count(),
            'instock'       => Store_Product::where('stock_qty', '>', 5)->count(),
            'categories'    => Store_Product::distinct('category')->count(),
        ];
    }
}