@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Add Product</h2>

    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="product_name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="product_price" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" class="form-control">
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control">
        </div>

        <div class="mb-3">
            <label>Image Path</label>
            <input type="text" name="product_image" class="form-control">
        </div>

        <button class="btn btn-primary">Add Product</button>
    </form>

</div>
@endsection
