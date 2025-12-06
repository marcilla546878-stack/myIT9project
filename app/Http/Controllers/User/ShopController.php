<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Delivery;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    // Show all products in shop
   public function shop(Request $request)
{
    $query = Product::query();

    if ($request->categories) {
        $query->where('categories', $request->categories);
    }

    $products = $query->orderBy('created_at', 'desc')->get();
    return view('user.shop', compact('products'));
}

    // View product details
    public function productDetails($id)
    {
        $products = Product::findOrFail($id);
        return view('user.product-details', compact('product'));
    }

    // Order directly (create order without cart)
    public function orderNow($id)
    {
        $products = Product::findOrFail($id);

        $orders = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $products->product_price,
            'status' => 'Pending'
        ]);

        OrderItem::create([
            'order_id' => $orders->id,
            'product_id' => $products->id,
            'quantity' => 1,
            'price' => $products->product_price
        ]);

        Payment::create([
            'order_id' => $orders->id,
            'payment_status' => 'Unpaid'
        ]);

        Delivery::create([
            'order_id' => $orders->id,
            'delivery_status' => 'Preparing'
        ]);

        return redirect()->route('user.orders')->with('success', 'Order placed successfully!');
    }

    // View orders
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->get();
        return view('user.orders', compact('orders'));
    }

    // View delivery
    public function delivery()
    {
        $delivery = Delivery::whereHas('order', function ($query) {
            $query->where('user_id', Auth::id());
        })->with('order')->get();

        return view('user.delivery', compact('delivery'));
    }

    // View payments
    public function payment()
    {
        $payments = Payment::whereHas('order', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('order')->get();

        return view('user.payment', compact('payments'));
    }
}
