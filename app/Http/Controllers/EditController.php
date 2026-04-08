<?php

namespace App\Http\Controllers;

use App\Models\Store_Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\HttpCache\Store;

class EditController extends Controller
{
    //
    function edit($id){
        $product = Store_Product::findorFail($id);
        return view('admin.edit' , compact('product'));
    }
}
