@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Order #{{ $order->id }}</h2>
    <hr>

    <p><strong>Total:</strong> ₱{{ number_format($order->total, 2) }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('Y-m-d') }}</p>

    <hr>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>

</div>
@endsection
