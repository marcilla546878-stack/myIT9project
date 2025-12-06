@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Delivery Records</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.delivery.create') }}" class="btn btn-primary mb-3">Create Delivery</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Delivery ID</th>
            <th>Order ID</th>
            <th>Status</th>
            <th>Address</th>
            <th>Update</th>
        </tr>
        </thead>
        <tbody>
        @foreach($deliveries as $delivery)
            <tr>
                <td>{{ $delivery->delivery_id }}</td>
                <td>{{ $delivery->order_id }}</td>
                <td>{{ $delivery->delivery_status }}</td>
                <td>{{ $delivery->delivery_address }}</td>
                <td>
                    <form action="{{ route('admin.delivery.update', $delivery->delivery_id) }}"
                          method="POST">
                        @csrf @method('PUT')
                        <select name="delivery_status" class="form-select form-select-sm">
                            <option {{ $delivery->delivery_status=='Pending'?'selected':'' }}>Pending</option>
                            <option {{ $delivery->delivery_status=='On The Way'?'selected':'' }}>On The Way</option>
                            <option {{ $delivery->delivery_status=='Delivered'?'selected':'' }}>Delivered</option>
                        </select>
                        <button class="btn btn-success btn-sm mt-1">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
@endsection
