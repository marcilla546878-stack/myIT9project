@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>My Orders</h2>
    <hr>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="80">ID</th>
                <th>Date</th>
                <th width="120">Amount</th>
                <th width="120">Status</th>
                <th width="120">View</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    <td>₱{{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->status }}</td>

                    <td>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">
                            View
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
