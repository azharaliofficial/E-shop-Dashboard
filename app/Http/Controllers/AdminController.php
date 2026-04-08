<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class AdminController extends Controller
{
   function show() {
    $admin = Auth::user();

    $totalRevenue = DB::table('customer_order')->where('status', 'delivered')->sum('total_amount');
    $totalOrders = DB::table('customer_order')->count();
    $netProfit = DB::table('customer_order')
        ->join('store_products', 'customer_order.product_id', '=', 'store_products.id')
        ->where('customer_order.status', 'delivered')
        ->select(DB::raw('SUM(customer_order.total_amount - store_products.costprice) as profit'))
        ->first()->profit ?? 0;

    $topSellers = DB::table('customer_order')
        ->join('store_products', 'customer_order.product_id', '=', 'store_products.id')
        ->select('store_products.product_name', 'store_products.product_photo', 
                 DB::raw('COUNT(customer_order.id) as units_sold'),
                 DB::raw('SUM(customer_order.total_amount) as total_earned'))
        ->groupBy('store_products.id', 'store_products.product_name', 'store_products.product_photo')
        ->orderBy('units_sold', 'desc')->take(3)->get();

    $salesData = DB::table('customer_order')
        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_amount) as total'))
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month')->all();

    $chartFinalData = [];
    for ($i = 1; $i <= 12; $i++) {
        $chartFinalData[] = $salesData[$i] ?? 0;
    }

    return view('admin.admindashboard', compact('admin', 'totalRevenue', 'totalOrders', 'netProfit', 'topSellers', 'chartFinalData'));
}
}