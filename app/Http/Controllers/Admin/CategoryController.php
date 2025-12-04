<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('category_id', 'desc')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        Category::create(['category_name' => $request->category_name]);

        return back()->with('success', 'Category added!');
    }

    public function destroy($category_id)
    {
        Category::destroy($category_id);

        return back()->with('success', 'Category removed!');
    }
}
