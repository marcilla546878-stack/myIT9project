@extends('admin.navbar')

@section('content')
<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

    <!-- PRODUCTS -->
    <div class="col-md-4">
        <div class="card shadow-sm p-4 text-center">
            <i class="bi bi-bag fs-1 text-primary"></i>
            <h3 class="mt-2">{{ $totalProducts ?? '0' }}</h3>
            <p class="text-muted">Total Products</p>
            <a href="{{ route('admin.products') }}" class="btn btn-primary btn-sm">Manage Products</a>
        </div>
    </div>

    <!-- USERS -->
    <div class="col-md-4">
        <div class="card shadow-sm p-4 text-center">
            <i class="bi bi-people fs-1 text-success"></i>
            <h3 class="mt-2">{{ $totalUsers ?? '0' }}</h3>
            <p class="text-muted">Total Users</p>
            <a href="{{ route('admin.users') }}" class="btn btn-primary btn-sm">Manage Users</a>
        </div>
    </div>

    <!-- ORDERS -->
    <div class="col-md-4">
        <div class="card shadow-sm p-4 text-center">
            <i class="bi bi-cart-check fs-1 text-warning"></i>
            <h3 class="mt-2">0</h3>
            <p class="text-muted">Total Orders</p>
            <a href="{{ route('admin.orders') }}" class="btn btn-primary btn-sm">Manage Orders</a>
        </div>
    </div>

</div>

@endsection
