@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Orders</h2>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
            <th width="120">Action</th>
        </tr>
        </thead>

        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                <td>{{ $order->order_status }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order->order_id) }}"
                       class="btn btn-primary btn-sm">View</a>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>
</div>
@endsection
