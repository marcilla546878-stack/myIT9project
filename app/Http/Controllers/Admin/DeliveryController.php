<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    // List all deliveries
    public function index()
    {
        $deliveries = Delivery::with('order')->orderBy('created_at', 'desc')->get();
        return view('admin.deliveries.index', compact('deliveries'));
    }

    // Show form to create delivery
    public function create()
    {
        return view('admin.deliveries.create');
    }

    // Store new delivery
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|numeric',
            'delivery_address' => 'required|string',
        ]);

        Delivery::create($request->all());

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Delivery record created!');
    }

    // Edit delivery
    public function edit($delivery_id)
    {
        $delivery = Delivery::findOrFail($delivery_id);
        return view('admin.deliveries.edit', compact('delivery'));
    }

    // Update delivery
    public function update(Request $request, $delivery_id)
    {
        $delivery = Delivery::findOrFail($delivery_id);

        $delivery->update($request->all());

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Delivery updated successfully!');
    }

    // Delete delivery
    public function destroy($delivery_id)
    {
        Delivery::findOrFail($delivery_id)->delete();

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Delivery record deleted!');
    }

    // Update delivery status
    public function updateStatus(Request $request, $delivery_id)
    {
        $delivery = Delivery::findOrFail($delivery_id);

        $delivery->status = $request->status;

        if ($request->status === 'delivered') {
            $delivery->delivered_at = now();
        }

        $delivery->save();

        return redirect()->back()->with('success', 'Status updated!');
    }
}
