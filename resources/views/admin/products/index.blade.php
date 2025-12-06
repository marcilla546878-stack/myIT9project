@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Products</h2>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">Add Product</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Category</th>
            <th width="150">Actions</th>
        </tr>
        </thead>

        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->product_id }}</td>
                <td>{{ $p->product_name }}</td>
                <td>₱{{ number_format($p->product_price, 2) }}</td>
                <td>{{ $p->quantity }}</td>
                <td>{{ $p->category }}</td>
                <td>
                    <a href="{{ route('admin.products.edit', $p->product_id) }}" class="btn btn-info btn-sm">Edit</a>
                    <form action="{{ route('admin.products.destroy', $p->product_id) }}"
                          method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete product?')">Del</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>
@endsection
