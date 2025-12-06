@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Payment #{{ $payment->payment_id }}</h2>

    <p><b>Order ID:</b> {{ $payment->order_id }}</p>
    <p><b>Amount:</b> ₱{{ $payment->amount }}</p>
    <p><b>Date:</b> {{ $payment->created_at }}</p>

</div>
@endsection
