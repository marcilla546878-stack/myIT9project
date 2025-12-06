@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Order #{{ $order->order_id }}</h2>

    <p><b>Customer:</b> {{ $order->user->name }}</p>
    <p><b>Status:</b> {{ $order->order_status }}</p>

    <form action="{{ route('admin.orders.updateStatus', $order->order_id) }}"
          method="POST" class="mb-3">
        @csrf @method('PUT')

        <select name="order_status" class="form-select w-25 d-inline-block">
            <option>Pending</option>
            <option>Approved</option>
            <option>Declined</option>
        </select>
        <button class="btn btn-success">Update Status</button>
    </form>

    <h4>Items</h4>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>
        </thead>

        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>₱{{ number_format($item->product->product_price, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
@endsection
