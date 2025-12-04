<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::with('order')->get();
        return view('admin.delivery.index', compact('deliveries'));
    }

    public function create()
    {
        $orders = Order::where('order_status', 'Approved')->get();
        return view('admin.delivery.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'        => 'required',
            'delivery_address'=> 'required',
        ]);

        Delivery::create([
            'order_id'        => $request->order_id,
            'delivery_status' => 'Pending',
            'delivery_address'=> $request->delivery_address,
        ]);

        return redirect()->route('admin.delivery.index')
            ->with('success', 'Delivery record created!');
    }

    public function update(Request $request, $delivery_id)
    {
        Delivery::findOrFail($delivery_id)->update([
            'delivery_status' => $request->delivery_status
        ]);

        return back()->with('success', 'Delivery updated!');
    }
}
