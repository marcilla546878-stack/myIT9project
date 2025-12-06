@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Create Delivery</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <form action="{{ route('admin.delivery.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Order</label>
            <select name="order_id" class="form-select">
                @foreach($orders as $order)
                    <option value="{{ $order->order_id }}">
                        Order #{{ $order->order_id }} — {{ $order->user->name ?? 'Unknown' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Delivery Address</label>
            <textarea name="delivery_address" class="form-control"></textarea>
        </div>

        <button class="btn btn-primary">Save Delivery</button>
    </form>

</div>
@endsection
