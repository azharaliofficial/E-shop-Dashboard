<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
   public function inventory()
{
   $product = Store_Product::latest()->paginate(10);
   $totalproducts = Store_Product::count();
   $lowstock = Store_Product::where('stock_qty','<=',5)->count();
   $instock = Store_Product::where('stock_qty','>',5)->count();
   $categories = Store_Product::distinct('category')->count();
   return view ('admin.inventrypage' , compact('product' , 'totalproducts' , 'lowstock' , 'instock' , 'categories'));
}

   
    public function softDelete($id)
    {
        Store_Product::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Product add in trash');
    }

    public function trash()
    {
        $trashedProducts = Store_Product::onlyTrashed()->latest()->get();
        return view('admin.trash', compact('trashedProducts'));
    }


    public function restore($id)
    {
        Store_Product::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('inventory.trash')->with('success', 'Product will be restore ');
    }


    public function forceDelete($id)
    {
        Store_Product::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('inventory.trash')->with('success', 'Product will delete parmanently');
    }
}
