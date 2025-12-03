<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends BaseController
{
    
    public function index()
    {
        $products = Product::orderBy('created_at','desc')->paginate(12);
        return view('admin.products.index', compact('products'));
    }

    

    public function create()
    {
        return view('admin.products.create');
    }

    
    public function store(Request $request)
{
    $request->validate([
        'product_name' => 'required',
        'product_price' => 'required|numeric',
        'product_image' => 'required',
        'category' => 'required',
        'quantity' => 'required|integer',
    ]);

    Product::create([
        'product_name' => $request->product_name,
        'product_price' => $request->product_price,
        'product_desc' => $request->product_desc,
        'product_image' => $request->product_image, 
        'category' => $request->category,
        'quantity' => $request->quantity,
        'status' => 'Available'
    ]);

    return redirect()->back()->with('success', 'Product added successfully!');
}

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $r, Product $product)
    {
        $r->validate(['product_name'=>'required','product_price'=>'required|numeric']);
        $product->update($r->only(['product_name','product_price','product_desc','product_image','category','status','quantity']));
        return redirect()->route('admin.products.index')->with('success','Product updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success','Deleted');
    }

    
}
