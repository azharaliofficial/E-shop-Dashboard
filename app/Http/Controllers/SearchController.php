<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    use InventoryData;

    public function index(Request $request)
    {
        $query = Store_Product::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('product_name', 'like', "%{$request->search}%")
                  ->orWhere('category', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('stock')) {
            if ($request->stock == 'low') {
                $query->where('stock_qty', '<=', 5);
            } elseif ($request->stock == 'in') {
                $query->where('stock_qty', '>', 5);
            } elseif ($request->stock == 'out') {
                $query->where('stock_qty', '=', 0);
            }
        }

        $product = $query->latest()->paginate(10);

        return view('admin.inventrypage', array_merge(
            $this->getCommonData(),
            compact('product')
        ));
    }
}