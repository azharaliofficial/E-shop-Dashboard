<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    function show(){
        $shoes = Store_Product::where('category' ,'shoes' )->get();
        $clothes = Store_Product::where('category' ,'clothes' )->get();
        $jewellery = Store_Product::where('category' ,'jewellery' )->get();
        return view('home.productpage' , compact('shoes' , 'clothes' , 'jewellery'));
        
    }
}
