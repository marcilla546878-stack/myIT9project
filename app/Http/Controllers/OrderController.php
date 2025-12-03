<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Routing\Controller as BaseController;
class OrderController extends BaseController
{
    public function checkout(Request $r)
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->route('cart.index')->with('error','Cart empty');

        $total = collect($cart)->reduce(function($carry,$item){
            return $carry + ($item['product_price'] * $item['quantity']);
        }, 0);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending'
        ]);

        foreach($cart as $item){
            OrderItem::create([
                'order_id' => $order->order_id,
                'user_id' => Auth::id(),
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'status' => 'pending'
            ]);

            // reduce product quantity (optional)
            $p = Product::find($item['product_id']);
            if($p){
                $p->decrement('quantity', $item['quantity']);
            }
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->order_ID)->with('success','Order placed');
    }

    public function show($id)
    {
        $order = Order::with('items.product')->where('order_id',$id)->firstOrFail();
        return view('orders.show', compact('order'));
    }
}
