<?php

namespace App\Http\Controllers;

use App\Models\Customer_Order;
use App\Models\Store_Product; // Ye lazmi add karein
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Transaction ke liye behtar hai

class RecOrderController extends Controller
{
    public function show(Request $request)
    {
        $query = Customer_Order::with('product');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('id', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('product_name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('status') && $request->status != 'all' && $request->status != 'All Status') {
            $query->where('status', $request->status);
        }

        $allOrders = $query->orderBy('id', 'desc')->get();

        $totalOrders = Customer_Order::count();
        $deliveredCount = Customer_Order::where('status', 'delivered')->count();
        $pendingCount = Customer_Order::where('status', 'pending')->count();
        $revenue = Customer_Order::where('status', 'delivered')->sum('total_amount');

        return view('admin.orderspage', compact('allOrders', 'totalOrders', 'deliveredCount', 'pendingCount', 'revenue'));
    }


    public function updateStatus($id)
    {
        $order = Customer_Order::findOrFail($id);

        if ($order->status !== 'delivered') {

            $product = Store_Product::find($order->product_id);

            if ($product) {

                $product->decrement('stock_qty', $order->product_qty);
            }

            $order->status = 'delivered';
            $order->save();

            return back()->with('success', 'Order Delivered! Inventory stock has been updated.');
        }

        return back()->with('info', 'This order is already marked as delivered.');
    }

    public function destroy($id)
    {
        $order = Customer_Order::findOrFail($id);
        $order->delete();
        return back()->with('success', 'Order deleted successfully!');
    }
}
