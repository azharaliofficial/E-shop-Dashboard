<?php

namespace App\Http\Controllers;

use App\Models\Customer_Order;
use Illuminate\Http\Request;

class CustomerDetailController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id'    => 'required|exists:store_products,id',
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|numeric',
            'address'       => 'required|string',
            'city'          => 'required|string',
            'province'      => 'required|string',
            'product_qty'   => 'required|integer|min:1', 
            'total_amount'  => 'required|numeric',      
            'note'          => 'nullable|string',     
        ]);

        Customer_Order::create([
            'product_id'     => $request->product_id,
            'customer_name'  => $request->customer_name,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'city'           => $request->city,
            'province'       => $request->province,
            'note'           => $request->note,
            'product_qty'    => $request->product_qty,    
            'total_amount'   => $request->total_amount,   
            'payment_method' => 'COD',
            'status'         => 'pending',               
        ]);

        return redirect()->back()->with([
            'success'    => true,
            'order_name' => $request->customer_name,
        ]);
    }
}