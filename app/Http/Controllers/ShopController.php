<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\Product;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('created_at','desc')->paginate(12);

        return view('shop', compact('products'));
    }
}
