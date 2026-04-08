<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    function showProducts(){
        $shoes= Store_Product::where('category' , 'shoes')->first();
        $clothes = Store_Product::where('category' , 'clothes')->first();
        $jewellery = Store_Product::where('category' , 'jewellery')->first();
        return view('home.homepage',  compact( 'shoes' , 'clothes' , 'jewellery'));
    }
}
