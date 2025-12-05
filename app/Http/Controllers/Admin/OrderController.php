<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($order_id)
    {
        $order = Order::with(['user', 'items.product'])
            ->findOrFail($order_id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus($order_id, Request $request)
    {
        $order = Order::findOrFail($order_id);

        $order->order_status = $request->order_status;
        $order->save();

        return back()->with('success', 'Order status updated!');
    }
}
