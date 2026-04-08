<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class updateController extends Controller
{
    function update(Request $request, $id)
{
    $product = Store_Product::findOrFail($id);

    $request->validate([
        'product_name' => 'required|string',
        'costprice'    => 'required|numeric',
        'saleprice'    => 'required|numeric',
        'category'     => 'required',
        'product_photo'=> 'nullable|mimes:jpg,png,jpeg,avif',
        'stock_qty'    => 'required|integer',
        'description'  => 'required|max:255',
    ]);

    if ($request->hasFile('product_photo')) {
        if ($product->product_photo && Storage::disk('public')->exists($product->product_photo)) {
            Storage::disk('public')->delete($product->product_photo);
        }

        $extension = $request->file('product_photo')->getClientOriginalExtension();
        $imageName = Str::slug($request->product_name, '_') . '_' . time() . '.' . $extension;
        $product->product_photo = $request->file('product_photo')->storeAs('images', $imageName, 'public');
    }

    if ($product->qr_code && Storage::disk('public')->exists($product->qr_code)) {
        Storage::disk('public')->delete($product->qr_code);
    }

    $productSlug = Str::slug($request->product_name, '_');
    $qrFilName   = 'qrcodes/' . $productSlug . time() . '.svg';
    
    $qrSavePath  = storage_path('app/public/' . $qrFilName);

    if (!file_exists(storage_path('app/public/qrcodes'))) {
        mkdir(storage_path('app/public/qrcodes'), 0777, true);
    }

    $qrdata = "Product:{$request->product_name}|Category:{$request->category}|SalePrice:{$request->saleprice}|Id:{$id}";

    QrCode::format('svg')
        ->size(300)
        ->errorCorrection('H')
        ->generate($qrdata, $qrSavePath);

    $product->product_name = $request->product_name;
    $product->category     = $request->category;
    $product->costprice    = $request->costprice;
    $product->saleprice    = $request->saleprice;
    $product->stock_qty    = $request->stock_qty;
    $product->description  = $request->description;
    $product->qr_code      = $qrFilName; 
    
    $product->save();

    return redirect('/inventory')->with('success', 'Product and QR Code updated successfully!');
}
}