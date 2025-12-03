@extends('layouts.app')  //Need to update 

@section('title', 'My Order')

@section('content')
<div class="container">
    <h2 class="mb-4">🛒 My Order</h2>

    {{-- Show alerts --}}
    @include('partials.alerts')

    @if(!$cart || count($order) === 0)
        <div class="alert alert-info">Your order is empty.</div>
    @else
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th width="150">Quantity</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @php $grandTotal = 0; @endphp

                @foreach($order as $item)
                    @php
                        $total = $item['product_price'] * $item['quantity'];
                        $grandTotal += $total;
                    @endphp

                    <tr>
                        <td>
                            <img src="{{ $item['product_image'] }}" width="70" height="70" style="object-fit: cover">
                        </td>

                        <td>{{ $item['product_name'] }}</td>

                        <td>₱ {{ number_format($item['product_price'], 2) }}</td>

                        <td>
                            <form action="{{ route('order.update', $item['product_id']) }}" method="POST" class="d-flex">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control w-50">
                                <button class="btn btn-sm btn-primary ms-2">Update</button>
                            </form>
                        </td>

                        <td>₱ {{ number_format($total, 2) }}</td>

                        <td>
                            <form action="{{ route('order.remove', $item['product_id']) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <h4>Grand Total: <strong>₱ {{ number_format($grandTotal, 2) }}</strong></h4>

            @auth
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <button class="btn btn-success btn-lg mt-3">Proceed to Checkout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-warning btn-lg mt-3">Login to Checkout</a>
            @endauth
        </div>
    @endif
</div>
@endsection
