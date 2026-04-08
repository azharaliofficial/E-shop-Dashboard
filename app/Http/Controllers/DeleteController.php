<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store_Product;

class DeleteController extends Controller
{
    //
    function delete(Request $request){
        $delete = Store_Product::where('id' , $request->product_name)->delete();
        return view('admin.inventrypage' , compact('delete'));
    }
}
