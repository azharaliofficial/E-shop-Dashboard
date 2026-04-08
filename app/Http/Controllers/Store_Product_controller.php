<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode; 

class Store_Product_controller extends Controller
{
    function addproduct(Request $request)
    {
        
        $request->validate([
            'product_name'  => 'required|string|min:4',
            'category'      => 'required',
            'costprice'     => 'required|numeric|min:0',
            'saleprice'     => 'required|numeric|min:0',
            'stock_qty'     => 'required|integer|min:0',
            'product_photo' => 'required|mimes:jpeg,png,jpg,webp,avif|max:2048',
            'description'   => 'required|string|min:5',
        ]);

        
        $extension = $request->file('product_photo')->getClientOriginalExtension();
        $imageName = Str::slug($request->product_name, '_') . '.' . $extension;
        $imagePath = $request->file('product_photo')->storeAs('images', $imageName, 'public');

        
        $productSlug = Str::slug($request->product_name, '_');
        $qrFilName   = 'qrcodes/' . $productSlug .time() . '.svg';
        $qrPath      = storage_path('app/public/' . $qrFilName);

      
        $product = Store_Product::create([
            'product_name'  => $request->product_name,
            'category'      => $request->category,
            'costprice'     => $request->costprice,
            'saleprice'     => $request->saleprice,
            'stock_qty'     => $request->stock_qty,
            'product_photo' => $imagePath,
            'qr_code'       => $qrFilName, 
            'description'   => $request->description,
        ]);

        
        $qrdata = "Product:{$product->product_name}|Category:{$product->category}|SalePrice:{$product->saleprice}|Id:{$product->id}";

      
        if (!file_exists(storage_path('app/public/qrcodes'))) {
            mkdir(storage_path('app/public/qrcodes'), 0777, true);
        }

        // QR Generate
        QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($qrdata, $qrPath);

        // return "successful";
        return redirect()->back()
            ->with('success', 'Product added successfully!')
            ->with('qr', $qrFilName);
    }
}