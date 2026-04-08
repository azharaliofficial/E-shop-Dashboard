<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;

class OrderCustomerController extends Controller
{
    //
    function show($id){
        $product = Store_Product::findOrFail($id);
        return view('home.customerorderpage' , compact('product'));
    }
}
