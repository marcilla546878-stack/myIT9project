@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Payments</h2>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Payment ID</th>
            <th>Order ID</th>
            <th>Amount</th>
            <th>Date</th>
            <th width="120">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($payments as $pay)
            <tr>
                <td>{{ $pay->payment_id }}</td>
                <td>{{ $pay->order_id }}</td>
                <td>₱{{ number_format($pay->amount,2) }}</td>
                <td>{{ $pay->created_at }}</td>
                <td>
                    <a href="{{ route('admin.payments.show', $pay->payment_id) }}"
                       class="btn btn-primary btn-sm">View</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
@endsection
