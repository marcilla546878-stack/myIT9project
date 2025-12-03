@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card shadow p-4">
        <h3 class="mb-4">Add New Product</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="product_price" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="Men Bag">Men Bag</option>
                    <option value="Women Bag">Women Bag</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Image URL (from Google)</label>
                <input type="text" name="product_image" class="form-control" placeholder="Paste image link here" required>
                <small class="text-muted">Example: https://example.com/bag.jpg</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="product_desc" class="form-control" rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
@endsection
