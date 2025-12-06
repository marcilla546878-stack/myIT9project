@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Edit Product</h2>

    <form action="{{ route('admin.products.update', $product->product_id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="product_name" value="{{ $product->product_name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="product_price" value="{{ $product->product_price }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" value="{{ $product->category }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="text" name="product_image" value="{{ $product->product_image }}" class="form-control">
        </div>

        <button class="btn btn-success">Save Changes</button>
    </form>

</div>
@endsection
