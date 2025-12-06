@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2>Admin Dashboard</h2>
    <hr>

    <div class="row">

        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h4>Total Users</h4>
                <p class="display-6">{{ $totalUsers }}</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h4>Total Products</h4>
                <p class="display-6">{{ $totalProducts }}</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h4>Total Orders</h4>
                <p class="display-6">{{ $totalOrders }}</p>
            </div>
        </div>

    </div>

</div>
@endsection
